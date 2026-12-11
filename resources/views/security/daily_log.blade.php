<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    
    <link rel="icon" type="image/png" href="{{ asset('images/Sri_Lanka_Ports_Authority_logo.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/Sri_Lanka_Ports_Authority_logo.png') }}">
    
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Daily Log - SLPA</title>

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
            max-width: 1400px;
            margin: 0 auto;
        }

        .card-custom {
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.06);
            border: 1px solid rgba(0, 0, 0, 0.04);
            padding: 2rem;
        }

        .table-wrapper {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }

        .table th {
            background-color: #f8fafc;
            color: #475569;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.8rem;
            padding: 1rem;
            border-bottom: 2px solid #e2e8f0;
        }

        .table td {
            padding: 1rem;
            vertical-align: middle;
            color: #1e293b;
            border-bottom: 1px solid #e2e8f0;
        }

        .badge-entry {
            background-color: #dcfce7;
            color: #166534;
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-weight: 700;
            font-size: 0.8rem;
        }

        .badge-denied {
            background-color: #fee2e2;
            color: #991b1b;
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-weight: 700;
            font-size: 0.8rem;
        }

        /* Back Button Custom */
        .back-btn-custom {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: white;
            color: #475569;
            border: 1px solid #cbd5e1;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
            margin-bottom: 1rem;
        }

        .back-btn-custom:hover {
            background-color: #0f2942;
            color: white;
            border-color: #0f2942;
            transform: translateX(-6px);
            box-shadow: 0 4px 10px rgba(15, 41, 66, 0.2);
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
                <h2 class="header-subtitle">Daily Shift Log</h2>
                <span class="header-desc">{{ \Carbon\Carbon::now()->format('l, jS F Y') }}</span>
            </div>
        </div>
        <div class="header-right">
            <div class="live-clock" id="liveClock">
                <i class="bi bi-calendar-event"></i> <span>Loading...</span>
            </div>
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
        <a href="{{ route('security.dashboard') }}" class="back-btn-custom" title="Back to Scan">
            <i class="bi bi-arrow-left fs-5"></i>
        </a>
        
        <div class="card-custom">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 style="font-weight: 800; color: #0f2942; margin: 0;">Today's Entries</h3>
                <div>
                    <span class="badge bg-primary rounded-pill px-3 py-2">Total Logs: {{ $logs->count() }}</span>
                </div>
            </div>

            <div class="table-wrapper table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Time</th>
                            <th>Permit ID</th>
                            <th>Name / Details</th>
                            <th>Vehicle Number</th>
                            <th>Action</th>
                            <th>Logged By</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                            <tr>
                                <td>
                                    <strong>{{ $log->created_at->format('h:i:s A') }}</strong><br>
                                    <small class="text-muted">{{ $log->created_at->diffForHumans() }}</small>
                                </td>
                                <td><strong>{{ $log->permit_id }}</strong></td>
                                <td>
                                    @if($log->permit)
                                        <div style="font-weight: 600;">{{ $log->permit->full_name }}</div>
                                        <small class="text-muted">{{ $log->permit->company_name ?? 'N/A' }}</small>
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                                <td>
                                    @if($log->permit && $log->permit->vehicle_number)
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-car-front-fill me-2 text-secondary"></i>
                                            <strong>{{ $log->permit->vehicle_number }}</strong>
                                        </div>
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                                <td>
                                    @if($log->action === 'entry')
                                        <span class="badge-entry"><i class="bi bi-box-arrow-in-right me-1"></i> ENTRY</span>
                                    @else
                                        <span class="badge-denied"><i class="bi bi-slash-circle me-1"></i> DENIED</span>
                                    @endif
                                </td>
                                <td>{{ $log->user->name ?? 'Unknown' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="text-muted mb-2"><i class="bi bi-inbox fs-1"></i></div>
                                    <h5 style="font-weight: 700; color: #64748b;">No entries logged today</h5>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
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
        });
    </script>
</body>
</html>
