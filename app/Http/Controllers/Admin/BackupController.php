<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;
use ZipArchive;
use RecursiveIteratorIterator;
use RecursiveDirectoryIterator;

class BackupController extends Controller
{
    /**
     * Show backup dashboard.
     */
    public function index()
    {
        $databaseName = config('database.connections.mysql.database');
        
        $tables = DB::select("
            SELECT 
                TABLE_NAME AS `table`, 
                TABLE_ROWS AS `rows`, 
                ROUND(((data_length + index_length) / 1024), 2) AS `size` 
            FROM information_schema.TABLES 
            WHERE table_schema = ?
        ", [$databaseName]);

        $totalSize = array_sum(array_column($tables, 'size'));
        $totalRows = array_sum(array_column($tables, 'rows'));
        $tableCount = count($tables);

        // Uploaded Physical Files (storage/app/public) statistics
        $uploadsPath = storage_path('app/public');
        $uploadFilesCount = 0;
        $uploadFilesSize = 0; // in bytes

        if (is_dir($uploadsPath)) {
            $iterator = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($uploadsPath, RecursiveDirectoryIterator::SKIP_DOTS)
            );
            foreach ($iterator as $file) {
                if ($file->isFile()) {
                    $uploadFilesCount++;
                    $uploadFilesSize += $file->getSize();
                }
            }
        }

        return view('admin.backup.index', compact(
            'tables', 
            'totalSize', 
            'totalRows', 
            'tableCount', 
            'databaseName',
            'uploadFilesCount',
            'uploadFilesSize'
        ));
    }

    /**
     * Generate and download SQL backup only.
     */
    public function download()
    {
        $databaseName = config('database.connections.mysql.database');
        $filename = $databaseName . '_backup_' . date('Y-m-d_H-i-s') . '.sql';

        $headers = [
            'Content-Type' => 'application/sql',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($databaseName) {
            $handle = fopen('php://output', 'w');
            $this->writeDumpToStream($handle, $databaseName);
            fclose($handle);
        };

        // Log action using ActivityLogHelper
        \App\Helpers\ActivityLogHelper::logActivity('Downloaded Database SQL Backup', null, null, [
            'database' => $databaseName,
            'filename' => $filename,
        ]);

        return new StreamedResponse($callback, 200, $headers);
    }

    /**
     * Generate and download Full System Backup (ZIP):
     * Includes MySQL Database SQL dump + All Physical Uploaded Files + Restore instructions.
     */
    public function downloadFullBackup()
    {
        @set_time_limit(300);
        @ini_set('memory_limit', '512M');

        $databaseName = config('database.connections.mysql.database');
        $timestamp = date('Y-m-d_H-i-s');
        $zipFilename = $databaseName . '_full_backup_' . $timestamp . '.zip';

        // Prepare temporary storage directory
        $tempDir = storage_path('app/backup_temp');
        if (!file_exists($tempDir)) {
            @mkdir($tempDir, 0755, true);
        }

        $tempSqlPath = $tempDir . '/' . $databaseName . '_backup_' . $timestamp . '.sql';
        $tempZipPath = $tempDir . '/' . $zipFilename;

        try {
            // 1. Generate SQL dump file
            $this->writeDatabaseDumpToFile($tempSqlPath, $databaseName);

            // 2. Initialize ZIP archive
            $zip = new ZipArchive();
            if ($zip->open($tempZipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
                if (file_exists($tempSqlPath)) {
                    @unlink($tempSqlPath);
                }
                return back()->with('error', 'Unable to create backup ZIP archive.');
            }

            // Add SQL Dump to ZIP inside a 'database/' folder
            $zip->addFile($tempSqlPath, 'database/' . $databaseName . '_backup.sql');

            // 3. Add all uploaded physical files from storage/app/public
            // We store them under 'storage_app_public/' inside the archive to clearly indicate the destination directory.
            $storagePublicPath = storage_path('app/public');
            if (is_dir($storagePublicPath)) {
                $files = new RecursiveIteratorIterator(
                    new RecursiveDirectoryIterator($storagePublicPath, RecursiveDirectoryIterator::SKIP_DOTS),
                    RecursiveIteratorIterator::LEAVES_ONLY
                );

                foreach ($files as $file) {
                    if (!$file->isDir()) {
                        $filePath = $file->getRealPath();
                        $subPath = substr($filePath, strlen($storagePublicPath));
                        $zipRelativePath = 'storage_app_public' . str_replace('\\', '/', $subPath);
                        $zip->addFile($filePath, $zipRelativePath);
                    }
                }
            }

            // 4. Add comprehensive RESTORE_INSTRUCTIONS.txt
            $restoreInstructions = "======================================================================\n"
                . " SLPA TRINCOMALEE PORT ENTRY PERMIT SYSTEM\n"
                . " COMPLETE SYSTEM BACKUP (DATABASE + PHYSICAL UPLOADED FILES)\n"
                . "======================================================================\n\n"
                . "Backup Created On : " . date('Y-m-d H:i:s') . "\n"
                . "Database Name     : " . $databaseName . "\n"
                . "Archive Name      : " . $zipFilename . "\n\n"
                . "CONTENTS OF THIS ARCHIVE:\n"
                . "----------------------------------------------------------------------\n"
                . "1. database/" . $databaseName . "_backup.sql\n"
                . "   - Complete MySQL database dump containing all tables, permits, logs, users, etc.\n"
                . "   - Full UTF-8 support (utf8mb4) ensuring all Sinhala, English, and Tamil characters are intact.\n\n"
                . "2. storage_app_public/\n"
                . "   - All physical images and documents uploaded by users\n"
                . "     * permits/photos/ (Pass photos)\n"
                . "     * permits/docs/   (NIC, Driving License, Passport, Police Reports)\n"
                . "     * temp/           (Cart upload files)\n\n"
                . "HOW TO RESTORE THIS BACKUP (STEP-BY-STEP):\n"
                . "----------------------------------------------------------------------\n"
                . "STEP 1: RESTORE DATABASE\n"
                . "  Option A (phpMyAdmin):\n"
                . "    1. Login to phpMyAdmin and select your database ('" . $databaseName . "').\n"
                . "    2. Click the 'Import' tab.\n"
                . "    3. Click 'Choose File' and select 'database/" . $databaseName . "_backup.sql'.\n"
                . "    4. Click 'Import' (or 'Go') at the bottom.\n\n"
                . "  Option B (MySQL Terminal / PowerShell):\n"
                . "    mysql -u [username] -p " . $databaseName . " < database/" . $databaseName . "_backup.sql\n\n"
                . "STEP 2: RESTORE PHYSICAL FILES (PHOTOS & DOCUMENTS)\n"
                . "  1. Extract this ZIP archive.\n"
                . "  2. Copy all files and folders inside 'storage_app_public/'\n"
                . "     (namely 'permits/' and 'temp/')\n"
                . "  3. Paste them directly into your Laravel project directory at:\n"
                . "     <YOUR_PROJECT_PATH>/storage/app/public/\n\n"
                . "STEP 3: ENSURE STORAGE SYMLINK IS ACTIVE\n"
                . "  If deploying onto a new or fresh server, run this command in terminal:\n"
                . "  php artisan storage:link\n\n"
                . "======================================================================\n";

            $zip->addFromString('RESTORE_INSTRUCTIONS.txt', $restoreInstructions);
            $zip->close();

            // Delete temporary SQL dump file as it is already compressed into the ZIP
            if (file_exists($tempSqlPath)) {
                @unlink($tempSqlPath);
            }

            // Log activity
            $zipSize = file_exists($tempZipPath) ? filesize($tempZipPath) : 0;
            \App\Helpers\ActivityLogHelper::logActivity('Downloaded Full System Backup (ZIP)', null, null, [
                'database' => $databaseName,
                'filename' => $zipFilename,
                'size_bytes' => $zipSize,
            ]);

            return response()->download($tempZipPath, $zipFilename)->deleteFileAfterSend(true);

        } catch (\Throwable $e) {
            // Clean up temporary files on error
            if (file_exists($tempSqlPath)) {
                @unlink($tempSqlPath);
            }
            if (file_exists($tempZipPath)) {
                @unlink($tempZipPath);
            }

            return back()->with('error', 'Error generating full backup: ' . $e->getMessage());
        }
    }

    /**
     * Helper to write complete database dump to a specified file.
     */
    private function writeDatabaseDumpToFile(string $filePath, string $databaseName): void
    {
        $handle = fopen($filePath, 'w');
        if (!$handle) {
            throw new \Exception("Cannot open file for writing: " . $filePath);
        }

        $this->writeDumpToStream($handle, $databaseName);
        fclose($handle);
    }

    /**
     * High-performance, UTF-8 safe stream dumper.
     * Generates standard MySQL dump with batch multi-row inserts and foreign key safety.
     */
    private function writeDumpToStream($handle, string $databaseName): void
    {
        $pdo = DB::getPdo();
        $tables = DB::select('SHOW FULL TABLES WHERE Table_type = "BASE TABLE"');
        $key = 'Tables_in_' . $databaseName;

        fwrite($handle, "-- ====================================================\n");
        fwrite($handle, "-- Database Backup: " . $databaseName . "\n");
        fwrite($handle, "-- Generated on: " . date('Y-m-d H:i:s') . "\n");
        fwrite($handle, "-- SLPA Trincomalee Port Entry Permit System\n");
        fwrite($handle, "-- ====================================================\n\n");

        // Set character encoding, disable strict foreign keys & unique checks for clean import
        fwrite($handle, "/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;\n");
        fwrite($handle, "/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;\n");
        fwrite($handle, "/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;\n");
        fwrite($handle, "/*!40101 SET NAMES utf8mb4 */;\n");
        fwrite($handle, "/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;\n");
        fwrite($handle, "/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;\n");
        fwrite($handle, "/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;\n");
        fwrite($handle, "/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;\n\n");

        foreach ($tables as $table) {
            $tableName = $table->$key;

            // 1. Table structure
            $createTable = DB::select("SHOW CREATE TABLE `$tableName`")[0];
            $createTableKey = 'Create Table';
            $sql = $createTable->$createTableKey;

            fwrite($handle, "-- ----------------------------------------------------\n");
            fwrite($handle, "-- Table structure for table `$tableName`\n");
            fwrite($handle, "-- ----------------------------------------------------\n");
            fwrite($handle, "DROP TABLE IF EXISTS `$tableName`;\n");
            fwrite($handle, "$sql;\n\n");

            // 2. Table records
            $rows = DB::table($tableName)->get();
            if ($rows->count() > 0) {
                fwrite($handle, "-- Dumping data for table `$tableName`\n");
                fwrite($handle, "/*!40000 ALTER TABLE `$tableName` DISABLE KEYS */;\n");

                // Batch into groups of 100 rows per INSERT statement for speed and reliability
                $chunks = array_chunk($rows->all(), 100);
                foreach ($chunks as $chunk) {
                    $firstRow = (array) $chunk[0];
                    $columns = array_keys($firstRow);
                    $escapedColumns = array_map(fn($col) => "`$col`", $columns);
                    $colList = implode(', ', $escapedColumns);

                    $valueGroups = [];
                    foreach ($chunk as $row) {
                        $rowArray = (array) $row;
                        $vals = [];
                        foreach ($columns as $col) {
                            $val = $rowArray[$col] ?? null;
                            if ($val === null) {
                                $vals[] = 'NULL';
                            } else {
                                $vals[] = $pdo->quote($val);
                            }
                        }
                        $valueGroups[] = "(" . implode(', ', $vals) . ")";
                    }

                    if (!empty($valueGroups)) {
                        fwrite($handle, "INSERT INTO `$tableName` ($colList) VALUES\n" . implode(",\n", $valueGroups) . ";\n");
                    }
                }

                fwrite($handle, "/*!40000 ALTER TABLE `$tableName` ENABLE KEYS */;\n\n");
            }
        }

        // Restore environment variables
        fwrite($handle, "/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;\n");
        fwrite($handle, "/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;\n");
        fwrite($handle, "/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;\n");
        fwrite($handle, "/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;\n");
        fwrite($handle, "/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;\n");
        fwrite($handle, "/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;\n");
        fwrite($handle, "/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;\n");
    }
}

