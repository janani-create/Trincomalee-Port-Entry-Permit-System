<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TemporaryPermit;
use App\Models\MonthlyPermit;  
use App\Models\VehiclePermit;
use App\Models\Payment;
use Illuminate\Support\Facades\Log;

class PrintController extends Controller
{
    /**
     * Resolve path to 32-bit Windows Script Host cscript.exe
     */
    private function getCscriptPath(): ?string
    {
        $candidates = [
            'C:\\Windows\\SysWOW64\\cscript.exe',
            'C:\\Windows\\System32\\cscript.exe',
        ];

        foreach ($candidates as $path) {
            if (file_exists($path)) {
                return $path;
            }
        }

        return null;
    }

    /**
     * Display the print view for a given submission using Crystal Reports.
     */
    public function show($submission_id)
    {
        // Query all three tables for this submission_id
        $tempPermits = TemporaryPermit::where('submission_id', $submission_id)->get();
        $monthlyPermits = MonthlyPermit::where('submission_id', $submission_id)->get();
        $vehiclePermits = VehiclePermit::where('submission_id', $submission_id)->get();

        // Merge all permits
        $permits = $tempPermits->concat($monthlyPermits)->concat($vehiclePermits);

        if ($permits->isEmpty()) {
            abort(404, 'No permits found for this submission.');
        }

        $scriptPath = storage_path('reports/crystal_print.vbs');
        $cscriptPath = $this->getCscriptPath();
        $safeSubmissionId = preg_replace('/[^A-Za-z0-9_-]/', '', $submission_id);
        $pdfPath = storage_path('reports/batch_print_' . $safeSubmissionId . '.pdf');

        // Determine permit type
        $permitType = null;
        $activeBatch = collect();

        if ($tempPermits->isNotEmpty() && $monthlyPermits->isEmpty() && $vehiclePermits->isEmpty()) {
            $permitType = 'TP';
            $activeBatch = $tempPermits;
        } elseif ($monthlyPermits->isNotEmpty() && $tempPermits->isEmpty() && $vehiclePermits->isEmpty()) {
            $permitType = 'MP';
            $activeBatch = $monthlyPermits;
        } elseif ($vehiclePermits->isNotEmpty() && $tempPermits->isEmpty() && $monthlyPermits->isEmpty()) {
            $permitType = 'VH';
            $activeBatch = $vehiclePermits;
        }

        if (!$permitType) {
            abort(400, 'Invalid permit combination for Crystal Reports batch printing.');
        }

        if (!$cscriptPath || !file_exists($scriptPath)) {
            Log::error("Crystal Reports configuration error: cscript.exe or crystal_print.vbs missing.");
            abort(500, "Crystal Reports configuration error: script or runtime not found.");
        }

        try {
            if (file_exists($pdfPath)) {
                @unlink($pdfPath);
            }

            $permitIds = $activeBatch->pluck('permit_id')->implode(',');

            if ($permitType === 'VH') {
                $tempId = \DB::table('temporary_permits')->value('id') ?: 1;
                $monthlyId = \DB::table('monthly_permits')->value('id') ?: 1;
                $command = sprintf(
                    '%s //NoLogo %s %s %s %s %s %s',
                    escapeshellarg($cscriptPath),
                    escapeshellarg($scriptPath),
                    escapeshellarg('VH'),
                    escapeshellarg($permitIds),
                    escapeshellarg($pdfPath),
                    escapeshellarg((string)$tempId),
                    escapeshellarg((string)$monthlyId)
                );
            } else {
                $command = sprintf(
                    '%s //NoLogo %s %s %s %s',
                    escapeshellarg($cscriptPath),
                    escapeshellarg($scriptPath),
                    escapeshellarg($permitType),
                    escapeshellarg($permitIds),
                    escapeshellarg($pdfPath)
                );
            }

            $output = shell_exec($command);

            if ($output && stripos($output, 'SUCCESS') !== false && file_exists($pdfPath)) {
                $userId = auth()->id();
                $now = now();
                foreach ($activeBatch as $permit) {
                    $permit->update([
                        'is_printed' => true,
                        'printed_at' => $now,
                        'printed_by' => $userId,
                    ]);
                }

                return response()->file($pdfPath, [
                    'Content-Type' => 'application/pdf',
                    'Content-Disposition' => 'inline; filename="permits_' . $safeSubmissionId . '.pdf"'
                ]);
            }

            Log::error("Crystal Reports Batch Export failed. Output: " . ($output ?: 'none'));
            abort(500, "Crystal Reports Error: Failed to generate official permit PDF. Output: " . ($output ?: 'none'));
        } catch (\Exception $e) {
            Log::error("Crystal Reports Batch Print Exception: " . $e->getMessage());
            abort(500, "Crystal Reports Exception: " . $e->getMessage());
        }
    }

    /**
     * Display single permit print view using Crystal Reports.
     */
    public function showSingle($type, $id)
    {
        $permit = null;
        switch ($type) {
            case 'TP':
                $permit = TemporaryPermit::findOrFail($id);
                $permit->type = 'TP';
                break;
            case 'MP':
                $permit = MonthlyPermit::findOrFail($id);
                $permit->type = 'MP';
                break;
            case 'VH':
                $permit = VehiclePermit::findOrFail($id);
                $permit->type = 'VH';
                break;
            default:
                abort(404, 'Invalid permit type');
        }

        $scriptPath = storage_path('reports/crystal_print.vbs');
        $cscriptPath = $this->getCscriptPath();
        $safePermitId = preg_replace('/[^A-Za-z0-9_-]/', '', $permit->permit_id);
        $pdfPath = storage_path('reports/permit_' . $safePermitId . '.pdf');

        if (!$cscriptPath || !file_exists($scriptPath)) {
            Log::error("Crystal Reports configuration error: cscript.exe or crystal_print.vbs missing.");
            abort(500, "Crystal Reports configuration error: script or runtime not found.");
        }

        try {
            if (file_exists($pdfPath)) {
                @unlink($pdfPath);
            }

            if ($type === 'VH') {
                $tempId = \DB::table('temporary_permits')->value('id') ?: 1;
                $monthlyId = \DB::table('monthly_permits')->value('id') ?: 1;
                $command = sprintf(
                    '%s //NoLogo %s %s %s %s %s %s',
                    escapeshellarg($cscriptPath),
                    escapeshellarg($scriptPath),
                    escapeshellarg('VH'),
                    escapeshellarg($permit->permit_id),
                    escapeshellarg($pdfPath),
                    escapeshellarg((string)$tempId),
                    escapeshellarg((string)$monthlyId)
                );
            } else {
                $command = sprintf(
                    '%s //NoLogo %s %s %s %s',
                    escapeshellarg($cscriptPath),
                    escapeshellarg($scriptPath),
                    escapeshellarg($type),
                    escapeshellarg($permit->permit_id),
                    escapeshellarg($pdfPath)
                );
            }

            $output = shell_exec($command);

            if ($output && stripos($output, 'SUCCESS') !== false && file_exists($pdfPath)) {
                $permit->update([
                    'is_printed' => true,
                    'printed_at' => now(),
                    'printed_by' => auth()->id(),
                ]);

                return response()->file($pdfPath, [
                    'Content-Type' => 'application/pdf',
                    'Content-Disposition' => 'inline; filename="permit_' . $safePermitId . '.pdf"'
                ]);
            }

            Log::error("Crystal Reports Single Export failed for permit {$permit->permit_id}. Output: " . ($output ?: 'none'));
            abort(500, "Crystal Reports Error: Failed to generate official permit PDF for {$permit->permit_id}. Output: " . ($output ?: 'none'));
        } catch (\Exception $e) {
            Log::error("Crystal Reports Single Print Exception for permit {$permit->permit_id}: " . $e->getMessage());
            abort(500, "Crystal Reports Exception: " . $e->getMessage());
        }
    }
}
