<?php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;
use App\Models\TemporaryPermit;
use App\Models\MonthlyPermit;
use App\Models\VehiclePermit;
use App\Models\Payment;
use App\Models\Permit;

class IdGeneratorHelper
{
    /**
     * Generate unique submission ID with database lock to prevent collisions
     * Format: A + YYMMDD + count (e.g., A25111201)
     * 
     * @return string
     */
    public static function generateSubmissionId(): string
    {
        $datePrefix = 'A' . now()->format('ymd');

        // Use advisory lock
        $lockName = 'submission_id_generation';
        $lockResult = DB::selectOne("SELECT GET_LOCK(?, 10) as locked", [$lockName]);

        if (!$lockResult || !$lockResult->locked) {
            throw new \Exception('Could not obtain lock for submission ID generation');
        }

        try {
            // Get numeric max counter from all permit tables and payments
            // Format: A + YYMMDD (7 chars), counter starts at index 8
            $maxTemp = TemporaryPermit::where('submission_id', 'like', $datePrefix . '%')
                ->selectRaw('MAX(CAST(SUBSTRING(submission_id, 8) AS UNSIGNED)) as max_counter')
                ->value('max_counter');

            $maxMonthly = MonthlyPermit::where('submission_id', 'like', $datePrefix . '%')
                ->selectRaw('MAX(CAST(SUBSTRING(submission_id, 8) AS UNSIGNED)) as max_counter')
                ->value('max_counter');

            $maxVehicle = VehiclePermit::where('submission_id', 'like', $datePrefix . '%')
                ->selectRaw('MAX(CAST(SUBSTRING(submission_id, 8) AS UNSIGNED)) as max_counter')
                ->value('max_counter');

            $maxPayment = Payment::where('submission_id', 'like', $datePrefix . '%')
                ->selectRaw('MAX(CAST(SUBSTRING(submission_id, 8) AS UNSIGNED)) as max_counter')
                ->value('max_counter');

            $maxCounter = max((int)$maxTemp, (int)$maxMonthly, (int)$maxVehicle, (int)$maxPayment);
            $nextNumber = $maxCounter + 1;

            $submissionId = $datePrefix . str_pad($nextNumber, 2, '0', STR_PAD_LEFT);

            return $submissionId;
        } finally {
            DB::selectOne("SELECT RELEASE_LOCK(?) as released", [$lockName]);
        }
    }

    /**
     * Generate unique permit ID with database lock to prevent collisions
     * Format: TYPE + YY + MM + count (e.g., TP2511001)
     * 
     * @param string $type TP, MP, or VH
     * @return string
     */
    public static function generatePermitId(string $type): string
    {
        $activeYear = \App\Models\SystemSetting::where('key', 'active_year')->value('value') ?? now()->format('Y');
        $resetCycle = \App\Models\SystemSetting::where('key', 'permit_id_reset_cycle')->value('value') ?? 'yearly';

        $yearPrefix = substr($activeYear, -2);
        $month = now()->format('m');

        if ($resetCycle === 'monthly') {
            $searchPattern = $type . $yearPrefix . $month . '%';
        } else {
            $searchPattern = $type . $yearPrefix . '%';
        }

        // Determine model based on type
        switch ($type) {
            case 'TP':
                $model = TemporaryPermit::class;
                break;
            case 'MP':
                $model = MonthlyPermit::class;
                break;
            case 'VH':
                $model = VehiclePermit::class;
                break;
            default:
                throw new \Exception("Invalid permit type: $type");
        }

        // Use advisory lock specific to permit type
        $lockName = 'permit_id_generation_' . $type;
        $lockResult = DB::selectOne("SELECT GET_LOCK(?, 10) as locked", [$lockName]);

        if (!$lockResult || !$lockResult->locked) {
            throw new \Exception('Could not obtain lock for permit ID generation');
        }

        try {
            // Get the maximum counter of all permits of this type in the current year (new separate table)
            // Permit prefix is 6 chars (TYPE 2 + YY 2 + MM 2), counter starts at index 7
            $latestNew = $model::where('permit_id', 'like', $searchPattern)
                ->selectRaw('MAX(CAST(SUBSTRING(permit_id, 7) AS UNSIGNED)) as max_counter')
                ->first();

            // Also check the old permits table to prevent duplicate IDs with legacy records
            $latestOld = Permit::where('permit_id', 'like', $searchPattern)
                ->selectRaw('MAX(CAST(SUBSTRING(permit_id, 7) AS UNSIGNED)) as max_counter')
                ->first();

            $nextNumber = 1;

            if ($latestNew && $latestNew->max_counter) {
                $nextNumber = max($nextNumber, $latestNew->max_counter + 1);
            }

            if ($latestOld && $latestOld->max_counter) {
                $nextNumber = max($nextNumber, $latestOld->max_counter + 1);
            }

            $permitId = $type . $yearPrefix . $month . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

            return $permitId;
        } finally {
            DB::selectOne("SELECT RELEASE_LOCK(?) as released", [$lockName]);
        }
    }

    /**
     * Generate unique application number with database lock to prevent collisions
     * Format: AP + YYMMDD + count (e.g., AP251112150)
     * 
     * @return string
     */
    public static function generateApplicationNumber(): string
    {
        $numbers = self::generateMultipleApplicationNumbers(1);
        return $numbers[0];
    }

    /**
     * Generate multiple unique application numbers in a single lock
     * This prevents duplicate application numbers when generating for multiple entries
     * 
     * @param int $count Number of application numbers to generate
     * @return array Array of application numbers
     */
    public static function generateMultipleApplicationNumbers(int $count): array
    {
        $datePrefix = 'AP' . now()->format('ymd');

        // Use advisory lock
        $lockName = 'app_number_generation';
        $lockResult = DB::selectOne("SELECT GET_LOCK(?, 10) as locked", [$lockName]);

        if (!$lockResult || !$lockResult->locked) {
            throw new \Exception('Could not obtain lock for application number generation');
        }

        try {
            // Check all permit tables for the highest application number today
            // Use MAX aggregation with CAST to handle numbers beyond 999 and prevent string sorting issues
            // Format: AP + YYMMDD (8 chars), counter starts at index 9
            $maxTemp = DB::table('temporary_permits')
                ->where('application_number', 'like', $datePrefix . '%')
                ->whereNull('deleted_at')
                ->selectRaw('MAX(CAST(SUBSTRING(application_number, 9) AS UNSIGNED)) as max_counter')
                ->value('max_counter');

            $maxMonthly = DB::table('monthly_permits')
                ->where('application_number', 'like', $datePrefix . '%')
                ->whereNull('deleted_at')
                ->selectRaw('MAX(CAST(SUBSTRING(application_number, 9) AS UNSIGNED)) as max_counter')
                ->value('max_counter');

            $maxVehicle = DB::table('vehicle_permits')
                ->where('application_number', 'like', $datePrefix . '%')
                ->whereNull('deleted_at')
                ->selectRaw('MAX(CAST(SUBSTRING(application_number, 9) AS UNSIGNED)) as max_counter')
                ->value('max_counter');

            $maxCounter = max((int)$maxTemp, (int)$maxMonthly, (int)$maxVehicle);
            $nextNumber = $maxCounter + 1;

            // Generate multiple sequential application numbers
            $applicationNumbers = [];
            for ($i = 0; $i < $count; $i++) {
                $applicationNumbers[] = $datePrefix . str_pad($nextNumber + $i, 3, '0', STR_PAD_LEFT);
            }

            return $applicationNumbers;
        } finally {
            DB::selectOne("SELECT RELEASE_LOCK(?) as released", [$lockName]);
        }
    }

    /**
     * Generate unique invoice ID with database lock to prevent collisions
     * Format: INV-[T|M|V] + YY + MM + count (e.g., INV-T251220150)
     * T = Temporary, M = Monthly, V = Vehicle
     * 
     * @param string $permitType The permit type (TP, MP, or VH)
     * @return string
     */
    public static function generateInvoiceId(string $permitType): string
    {
        // Map permit type to invoice type letter
        $typeMap = [
            'TP' => 'T',
            'MP' => 'M',
            'VH' => 'V',
        ];

        if (!isset($typeMap[$permitType])) {
            throw new \Exception("Invalid permit type for invoice generation: $permitType");
        }

        $typeLetter = $typeMap[$permitType];
        $year = now()->format('y');
        $month = now()->format('m');
        $datePrefix = 'INV-' . $typeLetter . $year . $month;

        // Use advisory lock specific to permit type
        $lockName = 'invoice_id_generation_' . $permitType;
        $lockResult = DB::selectOne("SELECT GET_LOCK(?, 10) as locked", [$lockName]);

        if (!$lockResult || !$lockResult->locked) {
            throw new \Exception('Could not obtain lock for invoice ID generation');
        }

        try {
            // Format: INV- + [T|M|V] + YY + MM = 9 chars, counter starts at index 10
            $maxCounter = Payment::where('invoice_id', 'like', $datePrefix . '%')
                ->selectRaw('MAX(CAST(SUBSTRING(invoice_id, 10) AS UNSIGNED)) as max_counter')
                ->value('max_counter');

            $nextNumber = ((int)$maxCounter) + 1;

            $invoiceId = $datePrefix . str_pad($nextNumber, 2, '0', STR_PAD_LEFT);

            return $invoiceId;
        } finally {
            DB::selectOne("SELECT RELEASE_LOCK(?) as released", [$lockName]);
        }
    }
}
