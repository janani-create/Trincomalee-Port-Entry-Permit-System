<?php

namespace App\Http\Controllers;

use App\Models\Permit;
use Illuminate\Http\Request;

class SecurityController extends Controller
{
    /**
     * Show the security dashboard with simple permit search
     */
    public function index()
    {
        return view('security.dashboard');
    }

    /**
     * Search for permit by permit ID
     */
    public function searchPermit(Request $request)
    {
        $request->validate([
            'permit_id' => 'required|string'
        ]);

        $searchTerm = strtoupper(trim($request->permit_id));
        
        // Search for the permit by Permit ID, NIC/ID Number, or Vehicle Number
        $permit = Permit::where(function($query) use ($searchTerm) {
                $query->where('permit_id', $searchTerm)
                      ->orWhere('id_number', $searchTerm)
                      ->orWhere('vehicle_number', $searchTerm);
            })
            ->with('payment')
            ->orderBy('created_at', 'desc')
            ->first();

        // Direct check if search term is in blacklist (NIC or Vehicle Number)
        $directBlacklist = \App\Models\Blacklist::whereRaw('BINARY `nic` = ?', [$searchTerm])
            ->orWhere('vehicle_number', $searchTerm)
            ->first();

        if (!$permit) {
            if ($directBlacklist) {
                return response()->json([
                    'success' => false,
                    'is_blacklisted' => true,
                    'message' => '⚠️ BLACKLISTED: ' . ($directBlacklist->reason ?? 'Blacklisted'),
                ]);
            }
            
            return response()->json([
                'success' => false,
                'is_blacklisted' => false,
                'message' => 'Permit not found. Please check the ID and try again.'
            ]);
        }

        // Check if permit is valid (active and within date range)
        $today = now()->format('Y-m-d');
        $isValid = false;
        $validityMessage = '';

        if ($permit->status === 'cancelled') {
            $validityMessage = 'CANCELLED - This permit has been cancelled';
        } elseif ($permit->status === 'active') {
            if ($permit->from_date && $permit->to_date) {
                if ($today >= $permit->from_date && $today <= $permit->to_date) {
                    $isValid = true;
                    $validityMessage = 'VALID - Permit is active and within validity period';
                } elseif ($today < $permit->from_date) {
                    $validityMessage = 'NOT YET VALID - Permit starts on ' . date('d M Y', strtotime($permit->from_date));
                } else {
                    $validityMessage = 'EXPIRED - Permit expired on ' . date('d M Y', strtotime($permit->to_date));
                }
            } else {
                $isValid = true;
                $validityMessage = 'VALID - Permit is active';
            }
        } else {
            $validityMessage = 'INACTIVE - Permit status: ' . ucfirst($permit->status);
        }

        // Check if the permit holder/vehicle is blacklisted
        $blacklistEntry = \App\Models\Blacklist::where(function($q) use ($permit) {
            $nic = trim($permit->id_number ?? '');
            $fullName = trim($permit->full_name ?? '');
            $company = strtolower(trim($permit->company_name ?? ''));
            $vehicle = trim($permit->vehicle_number ?? '');

            if (!empty($nic)) {
                $q->orWhereRaw('BINARY `nic` = ?', [$nic]);
            }
            if (!empty($fullName)) {
                $q->orWhere('full_name', $fullName);
            }
            if (!empty($vehicle)) {
                $q->orWhere('vehicle_number', $vehicle);
            }
            if (!empty($company)) {
                $q->orWhere(function($sub) use ($company) {
                    $sub->whereRaw('LOWER(TRIM(company_name)) = ?', [$company])
                        ->where(function($nullQ) {
                            $nullQ->whereNull('nic')->orWhere('nic', '')->orWhereRaw('TRIM(nic) = ""');
                        })
                        ->where(function($nullQ) {
                            $nullQ->whereNull('full_name')->orWhere('full_name', '')->orWhereRaw('TRIM(full_name) = ""');
                        })
                        ->where(function($nullQ) {
                            $nullQ->whereNull('vehicle_number')->orWhere('vehicle_number', '')->orWhereRaw('TRIM(vehicle_number) = ""');
                        });
                });
            }
        })->first();

        $isBlacklisted = $blacklistEntry ? true : false;
        $blacklistReason = $blacklistEntry ? ($blacklistEntry->reason ?? 'Blacklisted') : null;

        // Fetch photo path and yacht details for display if available
        $photoPath = null;
        $yachtDetails = null;

        if ($permit->type === 'TP') {
            $tp = \App\Models\TemporaryPermit::where('permit_id', $permit->permit_id)->first();
            if ($tp) {
                $photoPath = $tp->photo_path;
                if ($tp->is_yacht_crew) {
                    $yachtDetails = [
                        'yacht_name' => $tp->yacht_name,
                        'yacht_agent' => $tp->yacht_agent,
                        'passport_country' => $tp->passport_country,
                        'visa_expiry' => $tp->visa_expiry ? date('d M Y', strtotime($tp->visa_expiry)) : null,
                        'customs_clearance' => (bool)$tp->customs_clearance,
                    ];
                }
            }
        } elseif ($permit->type === 'MP') {
            $mp = \App\Models\MonthlyPermit::where('permit_id', $permit->permit_id)->first();
            if ($mp) {
                $photoPath = $mp->photo_path;
            }
        }

        return response()->json([
            'success' => true,
            'permit' => [
                'permit_id' => $permit->permit_id,
                'full_name' => $permit->full_name,
                'id_type' => strtoupper($permit->id_type),
                'id_number' => $permit->id_number,
                'from_date' => $permit->from_date ? date('d M Y', strtotime($permit->from_date)) : 'N/A',
                'to_date' => $permit->to_date ? date('d M Y', strtotime($permit->to_date)) : 'N/A',
                'status' => ucfirst($permit->status),
                'is_valid' => $isValid,
                'validity_message' => $validityMessage,
                'is_blacklisted' => $isBlacklisted,
                'blacklist_reason' => $blacklistReason,
                'vehicle_number' => $permit->vehicle_number,
                'vehicle_type' => $permit->vehicle_type,
                'company_name' => $permit->company_name,
                'type' => ucfirst($permit->type),
                'photo_path' => $photoPath ? asset('storage/' . $photoPath) : null,
                'yacht_details' => $yachtDetails,
            ]
        ]);
    }

    public function logAction(Request $request)
    {
        $request->validate([
            'permit_id' => 'required|string',
            'action' => 'required|in:entry,denied',
            'notes' => 'nullable|string'
        ]);

        \App\Models\GateLog::create([
            'permit_id' => $request->permit_id,
            'action' => $request->action,
            'user_id' => auth()->id(),
            'notes' => $request->notes,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Action logged successfully'
        ]);
    }

    public function flagPermit(Request $request)
    {
        $request->validate([
            'permit_id' => 'required|string',
            'reason' => 'required|string|max:1000',
        ]);

        \App\Models\SecurityFlag::create([
            'permit_id' => $request->permit_id,
            'reason' => $request->reason,
            'reported_by' => auth()->id(),
            'status' => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Permit flagged and reported successfully.'
        ]);
    }

    public function dailyLog(Request $request)
    {
        $logs = \App\Models\GateLog::with('user')
            ->whereDate('created_at', now()->toDateString())
            ->orderBy('created_at', 'desc')
            ->get();

        // Get permit details for each log
        foreach ($logs as $log) {
            $permit = Permit::where('permit_id', $log->permit_id)->first();
            $log->permit = $permit;
        }

        return view('security.daily_log', compact('logs'));
    }
}
