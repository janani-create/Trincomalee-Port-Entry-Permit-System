@extends('layouts.app')

@section('title', 'Database Backup Management')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<style>
    .user-dashboard-card { 
        background: #fff; 
        border-radius: 1rem; 
        box-shadow: 0 3px 15px rgba(0,0,0,0.08); 
        padding: 2rem; 
        margin-bottom: 2rem; 
        border: 1px solid #cbd5e1; 
    }
    .user-dashboard-title { 
        font-size: 1.75rem; 
        font-weight: 700; 
        color: #13314C; 
    }
    .summary-card {
        padding: 1.5rem;
        text-align: center;
        border-radius: 0.75rem;
        box-shadow: 0 3px 15px rgba(0,0,0,0.05);
        background-color: #fff;
        border: 1px solid #cbd5e1;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .summary-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 15px rgba(0,0,0,0.1);
    }
    .summary-card h5 { 
        font-size: 0.95rem; 
        color: #13314C; 
        font-weight: 700; 
        margin-bottom: 0.75rem; 
    }
    .summary-card h3 { 
        font-size: 2.2rem; 
        font-weight: 700; 
        color: #13314C; 
        margin-bottom: 0.5rem; 
    }
    .user-dashboard-table { 
        background: #fff; 
        border-radius: 0.75rem; 
        overflow: hidden; 
        box-shadow: 0 2px 8px rgba(0,0,0,0.04); 
    }
    .user-dashboard-table th { 
        background: #f1f5f9; 
        color: #13314C; 
        font-weight: 600; 
        border-bottom: 2px solid #e2e8f0; 
        padding: 0.75rem 1rem; 
    }
    .user-dashboard-table td { 
        background: #f8fafc; 
        color: #333; 
        vertical-align: middle; 
        padding: 0.75rem 1rem; 
    }
    .user-dashboard-table tr:hover td {
        background-color: #eef7ff;
    }
    .badge-db {
        font-size: 0.8rem;
        font-weight: 600;
        padding: 0.4rem 0.8rem;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .badge-db-name {
        background-color: #f1f5f9;
        color: #13314C;
        border: 1px solid #cbd5e1;
    }
    .badge-db-driver {
        background-color: #e8f5e9;
        color: #2e7d32;
        border: 1px solid #c8e6c9;
    }
    .terminal-mockup {
        background-color: #0f172a;
        color: #38bdf8;
        border-radius: 0.5rem;
        border: 1px solid #334155;
        padding: 1rem;
        font-family: SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 0.85rem;
        margin-top: 0.5rem;
    }
</style>

<div class="container py-4">
    <!-- Main Card wrapper -->
    <div class="user-dashboard-card">
        <!-- Header -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4 pb-3 border-bottom" style="border-color: #cbd5e1 !important;">
            <div>
                <div class="user-dashboard-title d-flex align-items-center gap-2">
                    <i class="bi bi-cloud-arrow-down-fill"></i>
                    <span>Database Backup Management</span>
                </div>
                <p class="text-muted mb-0 mt-1" style="font-size: 0.9rem;">Generate, download, and manage system database SQL backups.</p>
            </div>
            
            <div class="d-flex align-items-center gap-2">
                <span class="badge-db badge-db-name">
                    <i class="bi bi-database"></i> DB: {{ $databaseName }}
                </span>
                <span class="badge-db badge-db-driver">
                    <i class="bi bi-check-circle-fill"></i> MySQL
                </span>
            </div>
        </div>

        <!-- Summary Cards Grid -->
        <div class="row mb-4 g-3">
            <div class="col-md-3 col-sm-6">
                <div class="summary-card">
                    <h5>TOTAL TABLES</h5>
                    <h3>{{ $tableCount }}</h3>
                    <div class="text-muted" style="font-size: 0.85rem;">
                        <i class="bi bi-grid-3x3-gap-fill text-dark"></i> Database Schema
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 col-sm-6">
                <div class="summary-card">
                    <h5>LIVE RECORDS</h5>
                    <h3>{{ number_format($totalRows) }}</h3>
                    <div class="text-muted" style="font-size: 0.85rem;">
                        <i class="bi bi-database-fill-down text-success"></i> Rows Count
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 col-sm-6">
                <div class="summary-card">
                    <h5>DATABASE SIZE</h5>
                    <h3>{{ $totalSize >= 1024 ? number_format($totalSize / 1024, 2) . ' MB' : $totalSize . ' KB' }}</h3>
                    <div class="text-muted" style="font-size: 0.85rem;">
                        <i class="bi bi-hdd-network-fill text-warning"></i> Data & Index Size
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="summary-card">
                    <h5>PHYSICAL FILES</h5>
                    <h3>{{ $uploadFilesSize >= (1024 * 1024) ? number_format($uploadFilesSize / (1024 * 1024), 2) . ' MB' : ($uploadFilesSize >= 1024 ? number_format($uploadFilesSize / 1024, 2) . ' KB' : $uploadFilesSize . ' B') }}</h3>
                    <div class="text-muted" style="font-size: 0.85rem;">
                        <i class="bi bi-images text-primary"></i> {{ number_format($uploadFilesCount) }} Uploaded Files
                    </div>
                </div>
            </div>
        </div>

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Download Action Options Grid -->
        <div class="row g-4 mb-4">
            <!-- Option 1: Full System Backup (ZIP) -->
            <div class="col-lg-7">
                <div class="p-4 rounded-3 h-100 d-flex flex-column justify-content-between" style="background-color: #f0f7ff; border: 2px solid #13314C; box-shadow: 0 4px 12px rgba(19, 49, 76, 0.08);">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge" style="background-color: #13314C; font-size: 0.78rem; font-weight: 600; padding: 0.4rem 0.8rem; border-radius: 6px;">
                                <i class="bi bi-stars text-warning me-1"></i> RECOMMENDED • ALL-IN-ONE
                            </span>
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1" style="font-size: 0.8rem;">
                                ZIP Archive
                            </span>
                        </div>
                        <h4 class="font-semibold mb-2" style="color: #13314C;">
                            <i class="bi bi-file-earmark-zip-fill text-primary me-2"></i>Full System Backup (.ZIP)
                        </h4>
                        <p class="text-muted mb-3" style="font-size: 0.9rem;">
                            Downloads a single compressed archive package containing both the <strong>MySQL Database SQL dump</strong> and all <strong>user-uploaded physical files</strong> (NICs, photos, driving licenses, documents).
                        </p>
                        
                        <div class="bg-white p-3 rounded-2 border mb-3" style="font-size: 0.88rem;">
                            <div class="d-flex align-items-center mb-2 text-dark">
                                <i class="bi bi-check-circle-fill text-success me-2 fs-6"></i>
                                <span><strong>Complete MySQL Database:</strong> Tables, schemas, and live rows</span>
                            </div>
                            <div class="d-flex align-items-center mb-2 text-dark">
                                <i class="bi bi-check-circle-fill text-success me-2 fs-6"></i>
                                <span><strong>All Uploaded Media:</strong> Pass photos, NIC copies, licences & docs ({{ number_format($uploadFilesCount) }} files)</span>
                            </div>
                            <div class="d-flex align-items-center text-dark">
                                <i class="bi bi-check-circle-fill text-success me-2 fs-6"></i>
                                <span><strong>Restore Instructions:</strong> Included text manual inside the archive</span>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('admin.backup.downloadFull') }}" class="btn btn-primary btn-lg w-100 py-2" style="border-radius: 0.5rem; background-color: #13314C; border-color: #13314C; font-weight: 600;">
                        <i class="bi bi-cloud-arrow-down-fill me-2"></i> Download Full Backup (.ZIP)
                    </a>
                </div>
            </div>

            <!-- Option 2: Database Only Backup (SQL) -->
            <div class="col-lg-5">
                <div class="p-4 rounded-3 h-100 d-flex flex-column justify-content-between" style="background-color: #f8fafc; border: 1px solid #cbd5e1;">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-secondary-subtle text-dark border px-2 py-1" style="font-size: 0.78rem; font-weight: 600;">
                                DATABASE ONLY
                            </span>
                            <span class="badge bg-light text-muted border px-2 py-1" style="font-size: 0.8rem;">
                                SQL File
                            </span>
                        </div>
                        <h4 class="font-semibold text-dark mb-2">
                            <i class="bi bi-filetype-sql text-secondary me-2"></i>Database Only (.SQL)
                        </h4>
                        <p class="text-muted mb-3" style="font-size: 0.9rem;">
                            Downloads only the raw SQL dump without physical uploaded files. Ideal for quick database backups and table structure checks.
                        </p>

                        <div class="bg-white p-3 rounded-2 border mb-3" style="font-size: 0.88rem;">
                            <div class="d-flex align-items-center mb-2 text-dark">
                                <i class="bi bi-check-circle-fill text-primary me-2 fs-6"></i>
                                <span><strong>MySQL Database Dump:</strong> Complete SQL script</span>
                            </div>
                            <div class="d-flex align-items-center mb-2 text-muted">
                                <i class="bi bi-dash-circle text-muted me-2 fs-6"></i>
                                <span><em>Excludes physical image/document files</em></span>
                            </div>
                            <div class="d-flex align-items-center text-dark">
                                <i class="bi bi-lightning-charge-fill text-warning me-2 fs-6"></i>
                                <span><strong>Lightweight & Fast:</strong> Direct SQL download</span>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('admin.backup.download') }}" class="btn btn-outline-secondary btn-lg w-100 py-2" style="border-radius: 0.5rem; font-weight: 600;">
                        <i class="bi bi-file-earmark-arrow-down me-2"></i> Download Database (.SQL)
                    </a>
                </div>
            </div>
        </div>

        <!-- Restore Instructions -->
        <div class="p-3 mb-4 rounded-3" style="background-color: #f8fafc; border: 1px solid #dee2e6;">
            <h5 class="mb-3 text-dark font-semibold">
                <i class="bi bi-arrow-counterclockwise text-dark me-2"></i> System Restore & Recovery Instructions
            </h5>
            
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="bg-white p-3 rounded-2 border h-100">
                        <h6 class="text-primary font-semibold mb-2">
                            <i class="bi bi-file-earmark-zip-fill me-1"></i> Restoring from Full Backup (.ZIP)
                        </h6>
                        <ol class="text-muted ps-3 mb-0" style="font-size: 0.86rem; line-height: 1.6;">
                            <li>Extract the downloaded <code>.zip</code> archive.</li>
                            <li>Import <code>database/{{ $databaseName }}_backup.sql</code> into MySQL using phpMyAdmin or CLI.</li>
                            <li>Copy all contents inside <code>storage_app_public/</code> (e.g. <code>permits/</code> and <code>temp/</code>) directly into your project's <code>storage/app/public/</code> folder.</li>
                            <li>Run <code>php artisan storage:link</code> in your terminal if setting up on a fresh server.</li>
                        </ol>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="bg-white p-3 rounded-2 border h-100">
                        <h6 class="text-secondary font-semibold mb-2">
                            <i class="bi bi-terminal-fill me-1"></i> Restoring Database via Terminal (CLI)
                        </h6>
                        <p class="text-muted mb-2" style="font-size: 0.86rem;">
                            Run the command below in your PowerShell or Linux terminal:
                        </p>
                        <div class="terminal-mockup m-0 py-2 px-3" style="font-size: 0.8rem;">
                            mysql -u [username] -p {{ $databaseName }} &lt; database_backup.sql
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tables Overview -->
        <div>
            <h5 class="mb-3 text-dark font-semibold">
                <i class="bi bi-table text-dark me-2"></i> Database Tables Schema Overview
            </h5>
            <div class="table-responsive">
                <table class="table user-dashboard-table align-middle">
                    <thead>
                        <tr>
                            <th style="width: 10%;">#</th>
                            <th>Table Name</th>
                            <th class="text-end" style="width: 25%;">Rows Count</th>
                            <th class="text-end" style="width: 25%;">Data Size</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tables as $index => $table)
                            <tr>
                                <td class="text-muted font-semibold">{{ $index + 1 }}</td>
                                <td class="font-semibold" style="color: #0f172a;">{{ $table->table }}</td>
                                <td class="text-end font-semibold text-dark">{{ number_format($table->rows) }}</td>
                                <td class="text-end text-muted font-semibold">
                                    {{ $table->size >= 1024 ? number_format($table->size / 1024, 2) . ' MB' : $table->size . ' KB' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
