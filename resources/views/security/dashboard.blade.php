<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    
    <link rel="icon" type="image/png" href="{{ asset('images/Sri_Lanka_Ports_Authority_logo.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/Sri_Lanka_Ports_Authority_logo.png') }}">
    
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Gate Security - SLPA</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <style>
        body {
            background-color: #f0f4f8;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #1a2b4c;
        }

        /* Header */
        .header {
            background: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e2e8f0;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .header-logo {
            height: 60px;
        }

        .header-title-wrapper {
            display: flex;
            flex-direction: column;
        }

        .header-title {
            font-size: 1.5rem;
            font-weight: 800;
            color: #0f2942;
            margin: 0;
            line-height: 1.1;
        }

        .header-subtitle {
            font-size: 1.2rem;
            font-weight: 800;
            color: #f6a704;
            margin: 0;
            line-height: 1.1;
        }
        
        .header-desc {
            font-size: 0.75rem;
            font-weight: 700;
            color: #64748b;
            letter-spacing: 0.5px;
            margin-top: 4px;
            text-transform: uppercase;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .system-online {
            background-color: #e2f0e8;
            color: #188a42;
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            border: 1px solid #cce8d6;
        }

        .system-online::before {
            content: '';
            display: inline-block;
            width: 8px;
            height: 8px;
            background-color: #1e8e3e;
            border-radius: 50%;
        }
        
        .live-clock {
            background-color: #f8fafc;
            color: #0f2942;
            padding: 0.3rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .user-role-text {
            text-align: right;
        }

        .user-name {
            font-weight: 800;
            font-size: 0.95rem;
            color: #0f2942;
            margin: 0;
            line-height: 1.2;
        }

        .user-role {
            font-size: 0.85rem;
            color: #64748b;
            margin: 0;
            line-height: 1.2;
        }

        .logout-btn {
            background-color: transparent;
            color: #475569;
            border: 1px solid #cbd5e1;
            padding: 0.5rem 1.2rem;
            border-radius: 20px;
            font-weight: 700;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
            transition: all 0.2s;
        }

        .logout-btn:hover {
            background-color: #fef2f2;
            color: #dc2626;
            border-color: #fca5a5;
        }

        /* Main Content */
        .main-container {
            padding: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .card-custom {
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.06);
            border: 1px solid rgba(0, 0, 0, 0.04);
        }

        /* Recent Permits */
        .recent-permits-card {
            height: 100%;
            min-height: 400px;
        }

        .recent-permits-header {
            padding: 1.2rem 1.5rem;
            border-bottom: 1px solid #e2e8f0;
            font-weight: 800;
            color: #0f2942;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.95rem;
        }

        .recent-list {
            padding: 1rem;
            display: flex;
            flex-direction: column;
            gap: 0;
        }

        .recent-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem;
            border-bottom: 1px solid #f1f5f9;
            cursor: pointer;
            transition: background 0.2s;
            animation: fadeInLeft 0.4s ease-out forwards;
        }

        .recent-item:last-child {
            border-bottom: none;
        }
        
        .recent-item:hover {
            background-color: #f8fafc;
            transform: translateX(4px);
            transition: all 0.2s ease;
        }

        .recent-item-info {
            display: flex;
            flex-direction: column;
            width: 100%;
        }

        .recent-item-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
        }

        .recent-item-id {
            font-weight: 800;
            color: #0f2942;
            font-size: 1rem;
        }
        
        .recent-item-name {
            font-size: 0.85rem;
            color: #334155;
            font-weight: 600;
            margin-top: 4px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 100%;
        }

        .recent-item-vehicle {
            font-size: 0.75rem;
            color: #64748b;
            margin-top: 2px;
        }

        .recent-item-time {
            font-size: 0.75rem;
            color: #94a3b8;
            font-weight: 600;
            margin-top: 4px;
        }

        .recent-status-icon.invalid {
            color: #dc3545; /* Red */
            font-size: 1.2rem;
        }
        
        .recent-status-icon.valid {
            color: #198754; /* Green */
            font-size: 1.2rem;
        }

        /* Scan Section */
        .scan-card-wrapper {
            position: relative;
            margin-top: 24px; /* for floating icon */
        }
        
        .scan-card {
            padding: 4rem 4rem 3rem 4rem;
            text-align: center;
            position: relative;
        }

        .shield-icon-wrapper {
            position: absolute;
            top: -28px;
            left: 50%;
            transform: translateX(-50%);
            background: #f0f4f8;
            border-radius: 50%;
            padding: 4px;
        }

        .shield-icon {
            width: 52px;
            height: 52px;
            background: white;
            color: #0f2942;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            border: 2px solid #0f2942;
            animation: pulseSoft 2.5s infinite;
            transition: transform 0.3s ease;
        }

        .shield-icon:hover {
            transform: scale(1.1) rotate(5deg);
        }

        .scan-title {
            font-size: 1.8rem;
            font-weight: 800;
            color: #0f2942;
            margin-bottom: 0.3rem;
        }

        .scan-subtitle {
            color: #64748b;
            font-size: 0.95rem;
            margin-bottom: 2.5rem;
            font-weight: 500;
        }

        .input-wrapper {
            position: relative;
            max-width: 550px;
            margin: 0 auto 1.5rem auto;
        }

        .input-wrapper .bi-qr-code-scan {
            position: absolute;
            left: 1.2rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 1.4rem;
        }

        .scan-input {
            width: 100%;
            padding: 1.2rem 1.2rem 1.2rem 3.5rem;
            font-size: 1.3rem;
            font-weight: 800;
            border: 2px solid #cbd5e1;
            border-radius: 8px;
            color: #0f2942;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .scan-input:focus {
            border-color: #0f2942;
            box-shadow: 0 0 0 3px rgba(15, 41, 66, 0.1);
        }

        .action-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            max-width: 550px;
            margin: 0 auto;
        }

        .btn-verify {
            background-color: #0f2942;
            color: white;
            border: none;
            padding: 1rem 2rem;
            border-radius: 8px;
            font-weight: 700;
            font-size: 1.05rem;
            flex: 2;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }

        .btn-verify:hover {
            background-color: #0f172a;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(15, 41, 66, 0.2);
        }

        .btn-clear {
            background-color: #f8fafc;
            color: #475569;
            border: 1px solid #e2e8f0;
            padding: 1rem 2rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1.05rem;
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }

        .btn-clear:hover {
            background-color: #f1f5f9;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }

        .error-message {
            background-color: #f8d7da;
            color: #721c24;
            padding: 1rem;
            border-radius: 6px;
            max-width: 550px;
            margin: 1.5rem auto 0 auto;
            font-weight: 700;
            font-size: 0.95rem;
            text-align: center;
            display: none;
        }

        .error-message.show {
            display: block;
        }
        
        .success-message {
            background-color: #d4edda;
            color: #155724;
            padding: 1rem;
            border-radius: 6px;
            max-width: 550px;
            margin: 1.5rem auto 0 auto;
            font-weight: 700;
            font-size: 0.95rem;
            text-align: center;
            display: none;
        }

        .success-message.show {
            display: block;
        }

        .footer-shortcuts {
            text-align: center;
            margin-top: 2.5rem;
            color: #64748b;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .shortcut-key {
            background-color: #e2e8f0;
            padding: 0.2rem 0.6rem;
            border-radius: 4px;
            color: #475569;
            margin: 0 0.3rem;
            font-size: 0.8rem;
            font-weight: 700;
        }

        .shortcut-separator {
            margin: 0 0.8rem;
            color: #cbd5e1;
        }

        /* Result Details Styling */
        .result-details-wrapper {
            max-width: 600px;
            margin: 1.5rem auto 0 auto;
            display: none;
            text-align: left;
        }
        .result-details-wrapper.show {
            display: block;
            animation: fadeInUp 0.5s ease-out forwards;
        }
        
        .result-card-inner {
            background: white;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            padding: 1.5rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.2rem;
        }
        
        .info-item {
            display: flex;
            flex-direction: column;
        }
        
        .info-label {
            font-size: 0.75rem;
            color: #64748b;
            font-weight: 700;
            margin-bottom: 0.2rem;
            text-transform: uppercase;
        }
        
        .info-value {
            font-size: 0.95rem;
            color: #0f2942;
            font-weight: 800;
        }

        .yacht-section {
            margin-top: 1.5rem;
            padding-top: 1.2rem;
            border-top: 1px solid #e2e8f0;
            display: none;
        }
        .yacht-section-title {
            font-size: 0.85rem;
            font-weight: 800;
            color: #f6a704;
            margin-bottom: 1rem;
            text-transform: uppercase;
        }
        
        .badge-custom {
            margin-top: 1rem;
            padding: 0.5rem;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
        }
        .badge-custom.success {
            background-color: #dcfce7;
            color: #166534;
        }
        .badge-custom.danger {
            background-color: #fee2e2;
            color: #991b1b;
        }

        /* Action Buttons in Result */
        .result-actions {
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px dashed #cbd5e1;
            display: flex;
            gap: 1rem;
            justify-content: center;
        }
        
        .btn-log-entry {
            background-color: #10b981;
            color: white;
            border: none;
            padding: 0.8rem 1.5rem;
            border-radius: 6px;
            font-weight: 700;
            font-size: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: background 0.2s;
            flex: 1;
            justify-content: center;
        }
        
        .btn-log-entry, .btn-deny-entry {
            transition: all 0.3s ease;
        }
        .btn-log-entry:hover {
            background-color: #059669;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(16, 185, 129, 0.3);
        }
        .btn-deny-entry:hover {
            background-color: #dc2626;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(239, 68, 68, 0.3);
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in-up {
            opacity: 0;
            animation: fadeInUp 0.8s ease-out forwards;
        }
        
        @keyframes fadeInLeft {
            from { opacity: 0; transform: translateX(-15px); }
            to { opacity: 1; transform: translateX(0); }
        }

        @keyframes pulseSoft {
            0% { box-shadow: 0 0 0 0 rgba(15, 41, 66, 0.15); }
            70% { box-shadow: 0 0 0 15px rgba(15, 41, 66, 0); }
            100% { box-shadow: 0 0 0 0 rgba(15, 41, 66, 0); }
        }

        .delay-1 {
            animation-delay: 0.1s;
        }

        .delay-2 {
            animation-delay: 0.3s;
        }
        
        .header-right .btn-outline-primary {
            transition: all 0.3s ease;
        }
        .header-right .btn-outline-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="header-left">
            <img src="{{ asset('images/Sri_Lanka_Ports_Authority_logo.png') }}" alt="SLPA Logo" class="header-logo">
            <div class="header-title-wrapper">
                <h1 class="header-title">SLPA Gate Security</h1>
                <h2 class="header-subtitle">Trincomalee</h2>
                <span class="header-desc">PORT PERMIT VERIFICATION SYSTEM</span>
            </div>
        </div>
        <div class="header-right">
            <a href="{{ route('security.daily_log') }}" class="btn btn-outline-primary" style="font-weight: 600; border-radius: 20px;">
                <i class="bi bi-journal-text"></i> View Today's Log
            </a>
            <div class="live-clock" id="liveClock">
                <i class="bi bi-calendar-event"></i> <span>Loading...</span>
            </div>
            <div class="system-online">System Online</div>
            <div class="user-info">
                <div class="user-role-text">
                    <p class="user-name">{{ auth()->user()->name ?? 'Gate Security' }}</p>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="logout-btn">
                        Logout <i class="bi bi-box-arrow-right"></i>
                    </button>
                </form>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <div class="main-container">
        <div class="row g-4">
            <!-- Left Column: Recent Permits -->
            <div class="col-lg-3 col-md-4">
                <div class="card-custom recent-permits-card animate-fade-in-up delay-1">
                    <div class="recent-permits-header">
                        <i class="bi bi-clock"></i> RECENT PERMITS
                    </div>
                    <div class="recent-list" id="recentList">
                        <div class="text-center text-muted p-4">
                            <i class="bi bi-inbox fs-2 mb-2 d-block opacity-50"></i>
                            <span style="font-size: 0.85rem;">No recent permits scanned yet</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Scan Area -->
            <div class="col-lg-9 col-md-8">
                <div class="scan-card-wrapper animate-fade-in-up delay-2">
                    <div class="card-custom scan-card">
                        <div class="shield-icon-wrapper">
                            <div class="shield-icon">
                                <i class="bi bi-shield-check"></i>
                            </div>
                        </div>
                        
                        <h2 class="scan-title">Scan or Enter Permit Details</h2>
                        <p class="scan-subtitle">Verify by Permit ID, NIC, or Vehicle Number</p>
                        
                        <form id="searchForm">
                            <div class="input-wrapper">
                                <i class="bi bi-qr-code-scan"></i>
                                <input 
                                    type="text" 
                                    id="permitId" 
                                    class="scan-input" 
                                    placeholder="Enter Permit ID, NIC, or Vehicle No" 
                                    autocomplete="off"
                                    autofocus>
                            </div>
                            
                            <div class="action-buttons">
                                <button type="submit" class="btn-verify" id="verifyBtn">
                                    <i class="bi bi-search"></i> VERIFY
                                </button>
                                <button type="button" class="btn-clear" id="clearBtn">
                                    <i class="bi bi-eraser"></i> CLEAR (Esc)
                                </button>
                            </div>
                        </form>

                        <!-- Alerts -->
                        <div id="errorMessage" class="error-message"></div>
                        <div id="successMessage" class="success-message"></div>

                        <!-- Result Details inside the scan card -->
                        <div id="resultDetails" class="result-details-wrapper">
                            <div class="result-card-inner">
                                <div class="info-grid">
                                    <div class="info-item">
                                        <span class="info-label">Permit ID</span>
                                        <span class="info-value" id="displayPermitId"></span>
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">Full Name</span>
                                        <span class="info-value" id="displayFullName"></span>
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">ID Type & Number</span>
                                        <span class="info-value"><span id="displayIdType"></span> - <span id="displayIdNumber"></span></span>
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">Permit Type</span>
                                        <span class="info-value" id="displayPermitType"></span>
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">Valid From</span>
                                        <span class="info-value" id="displayFromDate"></span>
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">Valid Until</span>
                                        <span class="info-value" id="displayToDate"></span>
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">Vehicle</span>
                                        <span class="info-value"><span id="displayVehicleNumber"></span> (<span id="displayVehicleType"></span>)</span>
                                    </div>
                                    <div class="info-item">
                                        <span class="info-label">Company Name</span>
                                        <span class="info-value" id="displayCompanyName"></span>
                                    </div>
                                </div>

                                <!-- Yacht Details -->
                                <div id="yachtDetailsContainer" class="yacht-section">
                                    <div class="yacht-section-title"><i class="bi bi-ship-fill me-2"></i>Yacht Marina Crew Details</div>
                                    <div class="info-grid">
                                        <div class="info-item">
                                            <span class="info-label">Yacht/Vessel Name</span>
                                            <span class="info-value text-primary" id="displayYachtName"></span>
                                        </div>
                                        <div class="info-item">
                                            <span class="info-label">Yacht Agent</span>
                                            <span class="info-value" id="displayYachtAgent"></span>
                                        </div>
                                        <div class="info-item">
                                            <span class="info-label">Passport Nationality</span>
                                            <span class="info-value" id="displayYachtCountry"></span>
                                        </div>
                                        <div class="info-item">
                                            <span class="info-label">Visa Expiry Date</span>
                                            <span class="info-value" id="displayYachtVisa"></span>
                                        </div>
                                    </div>
                                    <div id="displayCustomsClearance" class="badge-custom mt-3"></div>
                                </div>

                                <!-- Action Buttons -->
                                <div id="entryActionButtons" class="result-actions" style="display: none;">
                                    <button type="button" class="btn-log-entry" id="btnAllowEntry">
                                        <i class="bi bi-check2-circle"></i> Allow Entry (Space)
                                    </button>
                                    <button type="button" class="btn-deny-entry" id="btnDenyEntry">
                                        <i class="bi bi-x-circle"></i> Deny Entry
                                    </button>
                                    <button type="button" class="btn btn-warning" id="btnFlagEntry" data-bs-toggle="modal" data-bs-target="#flagModal" style="font-weight: 700;">
                                        <i class="bi bi-flag-fill"></i> Flag
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Footer Shortcuts -->
                        <div class="footer-shortcuts">
                            <span class="shortcut-key">Enter</span> Verify 
                            <span class="shortcut-separator">|</span> 
                            <span class="shortcut-key">Esc</span> Clear 
                            <span class="shortcut-separator">|</span> 
                            <span class="shortcut-key">Space</span> Confirm Entry
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Flag Modal -->
    <div class="modal fade" id="flagModal" tabindex="-1" aria-labelledby="flagModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header bg-warning">
            <h5 class="modal-title" id="flagModalLabel" style="font-weight: 800;"><i class="bi bi-flag-fill"></i> Report Suspicious Activity</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <p>You are about to flag permit <strong id="flagPermitIdDisplay"></strong> for Admin review.</p>
            <div class="mb-3">
              <label for="flagReason" class="form-label" style="font-weight: 700;">Reason for Flagging <span class="text-danger">*</span></label>
              <textarea class="form-control" id="flagReason" rows="3" placeholder="Describe the suspicious activity or mismatch (e.g. ID does not match, suspicious vehicle behavior, expired documents presented)"></textarea>
            </div>
            <div id="flagError" class="text-danger mb-2" style="display: none; font-weight: 600;"></div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="button" class="btn btn-warning" id="btnSubmitFlag" style="font-weight: 700;">Submit Report</button>
          </div>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchForm = document.getElementById('searchForm');
            const permitIdInput = document.getElementById('permitId');
            const clearBtn = document.getElementById('clearBtn');
            const verifyBtn = document.getElementById('verifyBtn');
            const errorMessage = document.getElementById('errorMessage');
            const successMessage = document.getElementById('successMessage');
            const resultDetails = document.getElementById('resultDetails');
            const recentList = document.getElementById('recentList');
            
            const entryActionButtons = document.getElementById('entryActionButtons');
            const btnAllowEntry = document.getElementById('btnAllowEntry');
            const btnDenyEntry = document.getElementById('btnDenyEntry');

            // Live Clock
            function updateLiveClock() {
                const clockElement = document.getElementById('liveClock').querySelector('span');
                const now = new Date();
                
                const dateOptions = { weekday: 'short', year: 'numeric', month: 'short', day: 'numeric' };
                const dateString = now.toLocaleDateString(undefined, dateOptions);
                const timeString = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true });
                
                clockElement.textContent = `${dateString}  |  ${timeString}`;
            }
            setInterval(updateLiveClock, 1000);
            updateLiveClock();

            // Store recent searches (up to 10)
            let recentSearches = [];

            // Search form submission
            searchForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const permitId = permitIdInput.value.trim().toUpperCase();
                
                if (!permitId) {
                    showError('Please enter a Permit ID');
                    return;
                }

                // UI Loading state
                const originalBtnContent = verifyBtn.innerHTML;
                verifyBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Verifying...';
                verifyBtn.disabled = true;
                
                hideMessages();
                resultDetails.classList.remove('show');
                entryActionButtons.style.display = 'none';

                // Make AJAX request
                fetch('{{ route("security.search") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ permit_id: permitId })
                })
                .then(response => response.json())
                .then(data => {
                    verifyBtn.innerHTML = originalBtnContent;
                    verifyBtn.disabled = false;
                    
                    const now = new Date();
                    const timeString = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit' });

                    if (data.success) {
                        displayPermit(data.permit);
                        addToRecent(permitId, data.permit.full_name, data.permit.vehicle_number, timeString, data.permit.is_valid && !data.permit.is_blacklisted);
                    } else {
                        if (data.is_blacklisted) {
                            showError(data.message);
                            addToRecent(permitId, null, null, timeString, false);
                        } else {
                            showError(data.message || 'Permit not found. Please check the Permit ID and try again.');
                            addToRecent(permitId, null, null, timeString, false);
                        }
                    }
                })
                .catch(error => {
                    verifyBtn.innerHTML = originalBtnContent;
                    verifyBtn.disabled = false;
                    showError('Error searching permit. Please try again.');
                    console.error('Error:', error);
                });
            });

            function addToRecent(id, name, vehicle, time, isValid) {
                // Remove existing entry with the same ID to prevent duplicates
                recentSearches = recentSearches.filter(item => item.id !== id);
                
                // Add to beginning
                recentSearches.unshift({ id, name, vehicle, time, isValid });
                // Keep only last 10
                if (recentSearches.length > 10) {
                    recentSearches.pop();
                }
                renderRecent();
            }

            function renderRecent() {
                recentList.innerHTML = '';
                if (recentSearches.length === 0) {
                    recentList.innerHTML = '<div class="text-center text-muted p-4"><i class="bi bi-inbox fs-2 mb-2 d-block opacity-50"></i><span style="font-size: 0.85rem;">No recent permits scanned yet</span></div>';
                    return;
                }
                recentSearches.forEach(item => {
                    const iconClass = item.isValid ? 'bi-check-circle-fill valid' : 'bi-x-circle-fill invalid';
                    const nameHtml = item.name && item.name !== 'N/A' ? `<div class="recent-item-name">${item.name}</div>` : '';
                    const vehicleHtml = item.vehicle && item.vehicle !== 'N/A' ? `<div class="recent-item-vehicle"><i class="bi bi-car-front-fill me-1"></i>${item.vehicle}</div>` : '';
                    
                    const html = `
                        <div class="recent-item" onclick="loadRecent('${item.id}')">
                            <div class="recent-item-info">
                                <div class="recent-item-header">
                                    <span class="recent-item-id">${item.id}</span>
                                    <i class="bi ${iconClass} recent-status-icon"></i>
                                </div>
                                ${nameHtml}
                                ${vehicleHtml}
                                <span class="recent-item-time">${item.time}</span>
                            </div>
                        </div>
                    `;
                    recentList.insertAdjacentHTML('beforeend', html);
                });
            }
            
            // Expose function globally so inline onclick works
            window.loadRecent = function(id) {
                permitIdInput.value = id;
                verifyBtn.click();
            };

            // Clear button and logic
            function clearAll() {
                permitIdInput.value = '';
                resultDetails.classList.remove('show');
                hideMessages();
                entryActionButtons.style.display = 'none';
                permitIdInput.focus();
            }

            clearBtn.addEventListener('click', clearAll);

            // Keyboard shortcuts
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    e.preventDefault();
                    clearAll();
                }
                
                // Allow Entry on Space if buttons are visible
                if (e.key === ' ' && entryActionButtons.style.display !== 'none') {
                    e.preventDefault();
                    btnAllowEntry.click();
                    return;
                }
                
                // If user presses space while NOT in input, maybe focus input? 
                if (e.key === ' ' && document.activeElement !== permitIdInput) {
                    e.preventDefault();
                    permitIdInput.focus();
                }
            });

            // Display permit information
            function displayPermit(permit) {
                if (permit.is_blacklisted) {
                    showError('⚠️ BLACKLISTED: ' + permit.blacklist_reason);
                    entryActionButtons.style.display = 'none';
                } else if (permit.is_valid) {
                    showSuccess(permit.validity_message || 'Permit is valid.');
                    entryActionButtons.style.display = 'flex';
                } else {
                    showError(permit.validity_message || 'Permit is invalid.');
                    entryActionButtons.style.display = 'none';
                }

                // Fill in details
                document.getElementById('displayPermitId').textContent = permit.permit_id || 'N/A';
                document.getElementById('displayFullName').textContent = permit.full_name || 'N/A';
                document.getElementById('displayIdType').textContent = permit.id_type || 'N/A';
                document.getElementById('displayIdNumber').textContent = permit.id_number || 'N/A';
                document.getElementById('displayFromDate').textContent = permit.from_date || 'N/A';
                document.getElementById('displayToDate').textContent = permit.to_date || 'N/A';
                
                const vehNum = permit.vehicle_number || 'N/A';
                const vehType = permit.vehicle_type || 'N/A';
                document.getElementById('displayVehicleNumber').textContent = vehNum;
                document.getElementById('displayVehicleType').textContent = vehType;
                
                document.getElementById('displayCompanyName').textContent = permit.company_name || 'N/A';
                document.getElementById('displayPermitType').textContent = permit.type || 'N/A';

                // Handle Yacht Marina details
                const yachtContainer = document.getElementById('yachtDetailsContainer');
                if (permit.yacht_details) {
                    yachtContainer.style.display = 'block';
                    document.getElementById('displayYachtName').textContent = permit.yacht_details.yacht_name || 'N/A';
                    document.getElementById('displayYachtAgent').textContent = permit.yacht_details.yacht_agent || 'N/A';
                    document.getElementById('displayYachtCountry').textContent = permit.yacht_details.passport_country || 'N/A';
                    document.getElementById('displayYachtVisa').textContent = permit.yacht_details.visa_expiry || 'N/A';
                    
                    const clearanceBadge = document.getElementById('displayCustomsClearance');
                    if (permit.yacht_details.customs_clearance) {
                        clearanceBadge.className = 'badge-custom success mt-3';
                        clearanceBadge.innerHTML = '<i class="bi bi-check-circle-fill"></i> Customs Cleared';
                    } else {
                        clearanceBadge.className = 'badge-custom danger mt-3';
                        clearanceBadge.innerHTML = '<i class="bi bi-x-circle-fill"></i> Pending Customs Clearance';
                    }
                } else {
                    yachtContainer.style.display = 'none';
                }

                resultDetails.classList.add('show');
            }

            function showError(msg) {
                errorMessage.textContent = msg;
                errorMessage.classList.add('show');
                successMessage.classList.remove('show');
            }

            function showSuccess(msg) {
                successMessage.innerHTML = `<i class="bi bi-check-circle-fill me-2"></i> ${msg}`;
                successMessage.classList.add('show');
                errorMessage.classList.remove('show');
            }

            function hideMessages() {
                errorMessage.classList.remove('show');
                successMessage.classList.remove('show');
            }

            // Action button handlers
            btnAllowEntry.addEventListener('click', function() {
                const originalContent = btnAllowEntry.innerHTML;
                btnAllowEntry.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Processing...';
                btnAllowEntry.disabled = true;

                fetch('{{ route("security.log") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        permit_id: permitIdInput.value.trim().toUpperCase(),
                        action: 'entry'
                    })
                })
                .then(response => response.json())
                .then(data => {
                    btnAllowEntry.innerHTML = originalContent;
                    btnAllowEntry.disabled = false;
                    if (data.success) {
                        showSuccess('Entry Logged Successfully!');
                        entryActionButtons.style.display = 'none';
                        permitIdInput.focus();
                        setTimeout(() => clearAll(), 1500);
                    } else {
                        showError(data.message || 'Failed to log entry.');
                    }
                })
                .catch(error => {
                    btnAllowEntry.innerHTML = originalContent;
                    btnAllowEntry.disabled = false;
                    showError('Error logging entry. Please try again.');
                });
            });

            btnDenyEntry.addEventListener('click', function() {
                const originalContent = btnDenyEntry.innerHTML;
                btnDenyEntry.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Processing...';
                btnDenyEntry.disabled = true;

                fetch('{{ route("security.log") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        permit_id: permitIdInput.value.trim().toUpperCase(),
                        action: 'denied'
                    })
                })
                .then(response => response.json())
                .then(data => {
                    btnDenyEntry.innerHTML = originalContent;
                    btnDenyEntry.disabled = false;
                    if (data.success) {
                        showError('Entry Denied and Logged.');
                        entryActionButtons.style.display = 'none';
                        permitIdInput.focus();
                        setTimeout(() => clearAll(), 1500);
                    } else {
                        showError(data.message || 'Failed to log denial.');
                    }
                })
                .catch(error => {
                    btnDenyEntry.innerHTML = originalContent;
                    btnDenyEntry.disabled = false;
                    showError('Error logging denial. Please try again.');
                });
            });

            // Flag Modal Logic
            const flagModal = document.getElementById('flagModal');
            const bsFlagModal = new bootstrap.Modal(flagModal);
            const btnFlagEntry = document.getElementById('btnFlagEntry');
            const btnSubmitFlag = document.getElementById('btnSubmitFlag');
            const flagReason = document.getElementById('flagReason');
            const flagError = document.getElementById('flagError');
            const flagPermitIdDisplay = document.getElementById('flagPermitIdDisplay');

            btnFlagEntry.addEventListener('click', function() {
                flagPermitIdDisplay.textContent = permitIdInput.value.trim().toUpperCase();
                flagReason.value = '';
                flagError.style.display = 'none';
            });

            btnSubmitFlag.addEventListener('click', function() {
                const reason = flagReason.value.trim();
                if (!reason) {
                    flagError.textContent = 'Please provide a reason.';
                    flagError.style.display = 'block';
                    return;
                }

                const originalContent = btnSubmitFlag.innerHTML;
                btnSubmitFlag.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Submitting...';
                btnSubmitFlag.disabled = true;
                flagError.style.display = 'none';

                fetch('{{ route("security.flag") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        permit_id: permitIdInput.value.trim().toUpperCase(),
                        reason: reason
                    })
                })
                .then(response => response.json())
                .then(data => {
                    btnSubmitFlag.innerHTML = originalContent;
                    btnSubmitFlag.disabled = false;
                    if (data.success) {
                        bsFlagModal.hide();
                        showSuccess(data.message || 'Permit Flagged Successfully.');
                        entryActionButtons.style.display = 'none';
                        permitIdInput.focus();
                        setTimeout(() => clearAll(), 2000);
                    } else {
                        flagError.textContent = data.message || 'Failed to submit flag.';
                        flagError.style.display = 'block';
                    }
                })
                .catch(error => {
                    btnSubmitFlag.innerHTML = originalContent;
                    btnSubmitFlag.disabled = false;
                    flagError.textContent = 'Error submitting flag. Please try again.';
                    flagError.style.display = 'block';
                });
            });
        });
    </script>
</body>
</html>
