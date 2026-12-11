<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blacklist extends Model
{    /*
     ***********  blacklist fill data*********   
    */
    use HasFactory;

    protected $fillable = [
        'nic',
        'full_name',
        'company_name',
        'vehicle_number',
        'reason',
    ];
    
    public function activities()
    {
        return $this->hasMany(\App\Models\ActivityLog::class, 'model_id')
                    ->where('model', self::class)
                    ->latest();
    }

    /**
     * Check if a person, vehicle, or company is blacklisted.
     *
     * @param array $data Input data containing nic_number/id_number, full_name, company_name, vehicle_number
     * @param string|null $type Optional permit type
     * @return string|null Reason if blacklisted, null otherwise
     */
    public static function checkBlacklist(array $data, ?string $type = null): ?string
    {
        $query = static::query();

        $query->where(function ($q) use ($data) {
            $nic = trim($data['nic_number'] ?? $data['id_number'] ?? $data['nic'] ?? '');
            $fullName = trim($data['full_name'] ?? '');
            $company = strtolower(trim($data['company_name'] ?? ''));
            $vehicle = trim($data['vehicle_number'] ?? '');

            if (!empty($nic)) {
                $q->orWhereRaw('BINARY `nic` = ?', [$nic]);
            }

            if (!empty($fullName)) {
                $q->orWhere('full_name', $fullName);
            }

            if (!empty($company)) {
                // A company is blacklisted only if the record represents a company-level blacklist
                $q->orWhere(function ($sub) use ($company) {
                    $sub->whereRaw('LOWER(TRIM(company_name)) = ?', [$company])
                        ->where(function ($nullQ) {
                            $nullQ->whereNull('nic')->orWhere('nic', '')->orWhereRaw('TRIM(nic) = ""');
                        })
                        ->where(function ($nullQ) {
                            $nullQ->whereNull('full_name')->orWhere('full_name', '')->orWhereRaw('TRIM(full_name) = ""');
                        })
                        ->where(function ($nullQ) {
                            $nullQ->whereNull('vehicle_number')->orWhere('vehicle_number', '')->orWhereRaw('TRIM(vehicle_number) = ""');
                        });
                });
            }

            if (!empty($vehicle)) {
                $q->orWhere('vehicle_number', $vehicle);
            }
        });

        if (!empty($type) && \Illuminate\Support\Facades\Schema::hasColumn('blacklists', 'type')) {
            $query->where('type', $type);
        }

        $entry = $query->first();

        return $entry ? ($entry->reason ?? 'Blacklisted') : null;
    }

}
