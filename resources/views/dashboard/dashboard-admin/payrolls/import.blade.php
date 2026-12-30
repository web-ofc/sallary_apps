@extends('layouts.master')

@section('title', 'Import Payroll')

@push('css')
<style>
    :root {
        --pl-bg: #f5f6f8;
        --pl-surface: #ffffff;
        --pl-border: #dde2e8;
        --pl-border-soft: #edf0f4;
        --pl-ink: #111827;
        --pl-muted: #5b667a;
        --pl-faint: #9aa3b2;
        --pl-navy: #1b3a5c;
        --pl-navy-hover: #142c47;
        --pl-amber: #9a6700;
        --pl-green: #116329;
        --pl-red: #b42318;
    }

    #kt_app_content,
    #kt_app_toolbar {
        background: var(--pl-bg);
    }

    /* Page Header */
    .pl-page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        flex-wrap: wrap;
        padding: 4px 0 8px;
    }
    .pl-page-title {
        font-size: 1.35rem;
        font-weight: 700;
        color: var(--pl-ink);
        letter-spacing: -0.015em;
        margin: 0;
        line-height: 1.25;
    }
    .pl-page-sub {
        font-size: 12.5px;
        color: var(--pl-muted);
        margin-top: 2px;
    }

    /* Corporate Buttons */
    .pl-btn-navy {
        background: var(--pl-navy);
        color: #fff !important;
        border: 1px solid var(--pl-navy);
        border-radius: 6px;
        font-size: 13px;
        font-weight: 600;
        padding: 7px 14px;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        transition: background 0.15s ease;
        text-decoration: none;
        cursor: pointer;
    }
    .pl-btn-navy:hover { background: var(--pl-navy-hover); border-color: var(--pl-navy-hover); }
    .pl-btn-navy:disabled { opacity: 0.6; cursor: not-allowed; }

    .pl-btn-green {
        background: var(--pl-green);
        color: #fff !important;
        border: 1px solid var(--pl-green);
        border-radius: 6px;
        font-size: 13px;
        font-weight: 600;
        padding: 7px 14px;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        transition: background 0.15s ease;
        cursor: pointer;
    }
    .pl-btn-green:hover { background: #0d4f20; border-color: #0d4f20; }

    .pl-btn-amber {
        background: #b45309;
        color: #fff !important;
        border: 1px solid #b45309;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 600;
        padding: 7px 14px;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        transition: background 0.15s ease;
        cursor: pointer;
    }
    .pl-btn-amber:hover { background: #92400e; border-color: #92400e; }

    .pl-btn-ghost {
        background: var(--pl-surface);
        color: var(--pl-ink) !important;
        border: 1px solid var(--pl-border);
        border-radius: 6px;
        font-size: 13px;
        font-weight: 500;
        padding: 7px 13px;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        transition: all 0.15s ease;
        text-decoration: none;
        cursor: pointer;
    }
    .pl-btn-ghost:hover {
        background: #f8fafc;
        border-color: #c2cad4;
    }

    .pl-btn-danger-ghost {
        background: var(--pl-surface);
        color: var(--pl-red) !important;
        border: 1px solid #f1c6c2;
        border-radius: 6px;
        font-size: 12.5px;
        font-weight: 600;
        padding: 6px 12px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.15s ease;
        cursor: pointer;
    }
    .pl-btn-danger-ghost:hover {
        background: #fef2f2;
        border-color: #e4a19a;
    }

    /* Unified Sheet */
    .pl-sheet {
        background: var(--pl-surface);
        border: 1px solid var(--pl-border);
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 1px 2px rgba(16, 24, 40, 0.04);
    }
    .pl-sheet-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        padding: 13px 18px;
        background: #fafbfc;
        border-bottom: 1px solid var(--pl-border);
    }
    .pl-sheet-title {
        font-size: 14px;
        font-weight: 700;
        color: var(--pl-ink);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .pl-sheet-body {
        padding: 18px;
    }

    /* Dropzone */
    .pl-dropzone {
        position: relative;
        border: 1.5px dashed #cbd5e1;
        border-radius: 8px;
        background: #fafbfc;
        padding: 26px 20px;
        text-align: center;
        transition: all 0.15s ease;
        cursor: pointer;
    }
    .pl-dropzone:hover,
    .pl-dropzone.is-dragover {
        border-color: var(--pl-navy);
        background: #f3f7fb;
    }
    .pl-dropzone.has-file {
        border-style: solid;
        border-color: #9dc3a8;
        background: #f5fbf7;
    }
    .pl-dropzone input[type="file"] {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
    }
    .pl-dropzone-icon {
        width: 42px;
        height: 42px;
        border-radius: 8px;
        background: #eef3f8;
        color: var(--pl-navy);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        margin-bottom: 10px;
    }
    .pl-dropzone.has-file .pl-dropzone-icon {
        background: #e3f4e8;
        color: var(--pl-green);
    }
    .pl-dropzone-title {
        font-size: 13.5px;
        font-weight: 600;
        color: var(--pl-ink);
        margin-bottom: 4px;
    }
    .pl-dropzone-sub {
        font-size: 12px;
        color: var(--pl-muted);
    }
    .pl-file-chip {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-top: 10px;
        padding: 5px 12px;
        border-radius: 99px;
        background: #ffffff;
        border: 1px solid #cce3d2;
        font-size: 12px;
        font-weight: 600;
        color: var(--pl-green);
    }

    /* Guide Panel */
    .pl-guide-box {
        border: 1px solid var(--pl-border);
        border-radius: 8px;
        background: #fafbfc;
        padding: 15px 16px;
        height: 100%;
    }
    .pl-guide-title {
        font-size: 12.5px;
        font-weight: 700;
        color: var(--pl-navy);
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 7px;
    }
    .pl-guide-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 7px;
        font-size: 12.5px;
        color: #334155;
    }
    .pl-guide-list li {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        line-height: 1.45;
    }
    .pl-guide-list li i {
        color: var(--pl-navy);
        margin-top: 3px;
        font-size: 11px;
        flex-shrink: 0;
    }
    .pl-guide-list code {
        background: #edf2f7;
        color: var(--pl-navy);
        padding: 1px 5px;
        border-radius: 4px;
        font-size: 11.5px;
    }
    .pl-guide-note {
        margin-top: 12px;
        padding: 9px 11px;
        border-radius: 6px;
        background: #fffbeb;
        border: 1px solid #f5e2a8;
        color: #7c4a03;
        font-size: 12px;
        line-height: 1.45;
    }

    /* Metric Strip */
    .pl-metric-bar {
        display: flex;
        align-items: stretch;
        flex-wrap: wrap;
        border-bottom: 1px solid var(--pl-border);
        background: #fafbfc;
    }
    .pl-metric-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 11px 18px;
        border-right: 1px solid var(--pl-border);
        cursor: pointer;
        transition: background 0.12s ease;
        user-select: none;
    }
    .pl-metric-item:hover { background: #f1f4f8; }
    .pl-metric-item.is-active {
        background: #eef3f8;
        box-shadow: inset 0 -2px 0 var(--pl-navy);
    }
    .pl-metric-item.is-static { cursor: default; }
    .pl-metric-item.is-static:hover { background: transparent; }
    .pl-metric-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        flex-shrink: 0;
    }
    .pl-metric-label {
        font-size: 12px;
        color: var(--pl-muted);
        font-weight: 500;
    }
    .pl-metric-val {
        font-size: 16px;
        font-weight: 700;
        color: var(--pl-ink);
        font-variant-numeric: tabular-nums;
    }
    .pl-metric-hint {
        font-size: 11px;
        color: var(--pl-faint);
    }
    .pl-metric-note {
        margin-left: auto;
        padding: 11px 16px;
        font-size: 12px;
        color: var(--pl-muted);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* Status Banner inside Results */
    .pl-status-banner {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        padding: 12px 16px;
        border-radius: 7px;
        margin-bottom: 16px;
        font-size: 12.5px;
        line-height: 1.5;
    }
    .pl-status-banner.is-error {
        background: #fef6f6;
        border: 1px solid #f5c9c6;
        color: #7a1c15;
    }
    .pl-status-banner.is-success {
        background: #f3faf5;
        border: 1px solid #c3e4cd;
        color: #114b22;
    }

    /* Error & Valid Tables */
    .pl-table-wrap {
        border: 1px solid var(--pl-border);
        border-radius: 6px;
        overflow: hidden;
    }
    #errorTable,
    #validTable {
        margin: 0 !important;
        border-collapse: separate !important;
        border-spacing: 0 !important;
        font-variant-numeric: tabular-nums;
    }
    #errorTable thead th,
    #validTable thead th {
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        color: #334155;
        background: #f4f6f9;
        border-bottom: 1px solid var(--pl-border) !important;
        border-right: 1px solid var(--pl-border-soft) !important;
        padding: 9px 10px !important;
        white-space: nowrap;
        vertical-align: middle;
    }
    #validTable thead th.pl-th-income { background: #eef4fb; color: #1b3a5c; }
    #validTable thead th.pl-th-deduct { background: #fdf3f2; color: #8c231b; }
    #validTable thead th.pl-th-bpjs   { background: #f3f5f9; color: #334155; }
    #validTable thead th.pl-th-tax    { background: #f5f2fa; color: #4c2d7c; }
    #validTable thead th.pl-th-net    { background: #edf7f1; color: #116329; }

    #errorTable tbody td,
    #validTable tbody td {
        font-size: 12px;
        color: var(--pl-ink);
        padding: 8px 10px !important;
        border-bottom: 1px solid var(--pl-border-soft) !important;
        border-right: 1px solid #f1f4f8 !important;
        vertical-align: middle;
    }
    #errorTable tbody tr:hover td,
    #validTable tbody tr:hover td {
        background-color: #f6f9fc !important;
    }
    #validTable tbody td.pl-col-highlight {
        background: #f7fafd;
        font-weight: 600;
    }
    #validTable tbody td.pl-col-net {
        background: #f4faf6;
        color: var(--pl-green);
        font-weight: 700;
    }
    #validTable tfoot td {
        font-size: 12px;
        font-weight: 700;
        background: #f4f6f9 !important;
        color: var(--pl-navy);
        border-top: 1.5px solid var(--pl-border) !important;
        padding: 9px 10px !important;
        white-space: nowrap;
    }

    /* Friendly Error Pills in Error Table */
    .pl-row-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 2px 8px;
        border-radius: 5px;
        background: #fef2f2;
        border: 1px solid #f5c9c6;
        color: var(--pl-red);
        font-size: 11.5px;
        font-weight: 700;
    }
    .pl-err-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    .pl-err-item {
        display: flex;
        align-items: flex-start;
        gap: 7px;
        font-size: 12.5px;
        color: #7a1c15;
        line-height: 1.45;
    }
    .pl-err-item i {
        color: var(--pl-red);
        margin-top: 3px;
        font-size: 11px;
        flex-shrink: 0;
    }

    /* Type Badges (Gross / Nett) */
    .pl-type-tag {
        display: inline-block;
        font-size: 11px;
        font-weight: 600;
        padding: 2px 8px;
        border-radius: 4px;
        border: 1px solid #bfdbfe;
        color: #1d4ed8;
        background: #eff6ff;
        text-transform: uppercase;
    }
    .pl-type-tag.is-nett {
        border-color: #99f6e4;
        color: #0f766e;
        background: #f0fdfa;
    }
    .pl-zero { color: var(--pl-faint); }
    .pl-badge-muted {
        display: inline-block;
        padding: 2px 7px;
        border-radius: 4px;
        background: #f1f5f9;
        color: #64748b;
        font-size: 11px;
        font-weight: 500;
    }
    .pl-badge-ok {
        display: inline-block;
        padding: 2px 7px;
        border-radius: 4px;
        background: #ecfdf3;
        color: var(--pl-green);
        border: 1px solid #c3e4cd;
        font-size: 11px;
        font-weight: 600;
    }

    /* Action Bar */
    .pl-action-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        padding: 14px 18px;
        background: #fafbfc;
        border-top: 1px solid var(--pl-border);
    }

    /* DataTables cleanup */
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter {
        padding: 10px 14px 6px;
        font-size: 12.5px;
        color: var(--pl-muted);
    }
    .dataTables_wrapper .dataTables_filter input,
    .dataTables_wrapper .dataTables_length select {
        border: 1px solid var(--pl-border);
        border-radius: 6px;
        padding: 4px 8px;
        font-size: 12.5px;
        color: var(--pl-ink);
        background: #fff;
    }
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_paginate {
        padding: 10px 14px;
        font-size: 12px;
        color: var(--pl-muted);
    }
    .DTFC_LeftBodyLiner {
        background-color: #ffffff !important;
    }

    /* Corporate Modal */
    .pl-modal .modal-content {
        border: 1px solid var(--pl-border);
        border-radius: 10px;
        box-shadow: 0 20px 50px rgba(15, 23, 42, 0.16);
        overflow: hidden;
    }
    .pl-modal .modal-header {
        background: #fafbfc;
        border-bottom: 1px solid var(--pl-border);
        padding: 14px 20px;
    }
    .pl-modal .modal-title {
        font-size: 15px;
        font-weight: 700;
        color: var(--pl-ink);
    }

    /* Friendly SweetAlert2 Corporate Override */
    .pl-swal-popup {
        border-radius: 10px !important;
        border: 1px solid var(--pl-border) !important;
        padding: 22px 24px !important;
        font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif !important;
    }
    .pl-swal-title {
        font-size: 16px !important;
        font-weight: 700 !important;
        color: var(--pl-ink) !important;
    }
    .pl-swal-html {
        font-size: 13px !important;
        color: #334155 !important;
    }
    .pl-swal-box {
        border-radius: 7px;
        padding: 12px 14px;
        margin-bottom: 14px;
        font-size: 12.5px;
        line-height: 1.5;
    }
    .pl-swal-box.is-error {
        background: #fef6f6;
        border: 1px solid #f5c9c6;
        color: #7a1c15;
    }
    .pl-swal-box.is-info {
        background: #f4f8fc;
        border: 1px solid #cfe0f2;
        color: #1b3a5c;
    }
    .pl-swal-box.is-warn {
        background: #fffbeb;
        border: 1px solid #f5e2a8;
        color: #7c4a03;
    }
    .pl-swal-box.is-success {
        background: #f3faf5;
        border: 1px solid #c3e4cd;
        color: #114b22;
    }
    .pl-swal-table {
        width: 100%;
        border-collapse: collapse;
        border: 1px solid var(--pl-border);
        font-size: 12px;
        font-variant-numeric: tabular-nums;
    }
    .pl-swal-table th {
        background: #f4f6f9;
        color: #334155;
        font-weight: 600;
        padding: 7px 10px;
        border-bottom: 1px solid var(--pl-border);
        text-align: left;
    }
    .pl-swal-table td {
        padding: 7px 10px;
        border-bottom: 1px solid var(--pl-border-soft);
        vertical-align: top;
    }
</style>
@endpush

@section('content')
<div class="d-flex flex-column flex-column-fluid">
    <!-- Toolbar -->
    <div id="kt_app_toolbar" class="app-toolbar py-3">
        <div id="kt_app_toolbar_container" class="app-container container-fluid">
            <div class="pl-page-header">
                <div>
                    <h1 class="pl-page-title">Import Payroll</h1>
                    <div class="pl-page-sub">
                        <a href="{{ route('dashboard.admin') }}" class="text-muted text-hover-primary">Dashboard</a>
                        <span class="mx-1">/</span>
                        <a href="{{ route('payrolls.index') }}" class="text-muted text-hover-primary">Payroll</a>
                        <span class="mx-1">/</span>
                        <span>Import Excel</span>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="pl-btn-ghost" onclick="downloadTemplate()">
                        <i class="fas fa-file-excel" style="color: var(--pl-green);"></i> Download Template
                    </button>
                    <a href="{{ route('payrolls.index') }}" class="pl-btn-ghost">
                        <i class="fas fa-arrow-left text-muted fs-7"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Content -->
    <div id="kt_app_content" class="app-content flex-column-fluid">
        <div id="kt_app_content_container" class="app-container container-fluid">

            <!-- Upload Sheet -->
            <div class="pl-sheet mb-5" id="uploadCard">
                <div class="pl-sheet-head">
                    <h3 class="pl-sheet-title">
                        <i class="fas fa-upload" style="color: var(--pl-navy);"></i>
                        1. Upload &amp; Validasi File Excel
                    </h3>
                    <span class="text-muted" style="font-size: 12px;">Format: .xlsx, .xls, .csv &bull; Maks. 10 MB</span>
                </div>
                <div class="pl-sheet-body">
                    <div class="row g-4 align-items-stretch">
                        <div class="col-lg-7">
                            <form id="uploadForm" enctype="multipart/form-data" class="h-100 d-flex flex-column justify-content-between">
                                <div class="pl-dropzone" id="excelDropzone">
                                    <input type="file" id="excelFile" name="file" accept=".xlsx,.xls,.csv" required>
                                    <div class="pl-dropzone-icon">
                                        <i class="fas fa-file-excel"></i>
                                    </div>
                                    <div class="pl-dropzone-title" id="dropzoneTitle">Klik untuk memilih file Excel atau tarik file ke sini</div>
                                    <div class="pl-dropzone-sub" id="dropzoneSub">Gunakan template resmi agar urutan kolom &amp; ID karyawan sesuai</div>
                                    <div id="selectedFileChip" style="display: none;"></div>
                                </div>

                                <div class="d-flex align-items-center gap-2 flex-wrap mt-4">
                                    <button type="submit" class="pl-btn-navy" id="btnValidate">
                                        <i class="fas fa-check-circle fs-7"></i> Validasi File
                                    </button>
                                    <button type="button" class="pl-btn-ghost" onclick="downloadTemplate()">
                                        <i class="fas fa-download text-muted fs-7"></i> Download Template
                                    </button>
                                </div>
                            </form>
                        </div>

                        <div class="col-lg-5">
                            <div class="pl-guide-box">
                                <div class="pl-guide-title">
                                    <i class="fas fa-list-check"></i> Panduan Pengisian Excel
                                </div>
                                <ul class="pl-guide-list">
                                    <li><i class="fas fa-circle"></i><span><code>periode</code>: format <code>YYYY-MM</code>, contoh <code>2026-12</code> (wajib).</span></li>
                                    <li><i class="fas fa-circle"></i><span><code>karyawan_id</code>: ambil dari sheet <strong>Karyawans</strong> (wajib).</span></li>
                                    <li><i class="fas fa-circle"></i><span><code>company_id</code>: ambil dari sheet <strong>Companies</strong> (opsional).</span></li>
                                    <li><i class="fas fa-circle"></i><span><code>salary_type</code>: isi <code>gross</code> atau <code>nett</code>.</span></li>
                                    <li><i class="fas fa-circle"></i><span><strong>Semua angka diisi positif</strong> (termasuk potongan CA / BPJS). Sistem otomatis mengonversi potongan ke negatif.</span></li>
                                </ul>
                                <div class="pl-guide-note">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Template berisi 3 sheet: <strong>Payroll</strong>, <strong>Karyawans</strong>, dan <strong>Companies</strong> untuk referensi ID.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Validation Results Sheet -->
            <div class="pl-sheet" id="resultsCard" style="display: none;">
                <div class="pl-sheet-head">
                    <h3 class="pl-sheet-title">
                        <i class="fas fa-clipboard-check" style="color: var(--pl-navy);"></i>
                        2. Hasil Validasi &amp; Preview Data
                    </h3>
                    <button type="button" class="pl-btn-ghost py-1 px-3" style="font-size: 12px;" onclick="resetForm()">
                        <i class="fas fa-redo text-muted fs-8"></i> Upload File Baru
                    </button>
                </div>

                <!-- Compact Metric Bar -->
                <div class="pl-metric-bar" id="summarySection">
                    <div class="pl-metric-item is-static">
                        <span class="pl-metric-dot" style="background: var(--pl-navy);"></span>
                        <span class="pl-metric-label">Total Baris</span>
                        <span class="pl-metric-val" id="totalRows">0</span>
                    </div>
                    <div class="pl-metric-item" id="metricValidTab" onclick="showValidData()">
                        <span class="pl-metric-dot" style="background: var(--pl-green);"></span>
                        <span class="pl-metric-label">Baris Valid</span>
                        <span class="pl-metric-val" id="validRows" style="color: var(--pl-green);">0</span>
                        <span class="pl-metric-hint">(Lihat)</span>
                    </div>
                    <div class="pl-metric-item" id="metricErrorTab" onclick="showErrorData()">
                        <span class="pl-metric-dot" style="background: var(--pl-red);"></span>
                        <span class="pl-metric-label">Baris Error</span>
                        <span class="pl-metric-val" id="errorRows" style="color: var(--pl-red);">0</span>
                        <span class="pl-metric-hint">(Lihat)</span>
                    </div>
                    <div class="pl-metric-note" id="validationDurationNote">
                        <i class="fas fa-info-circle fs-7"></i>
                        <span>Klik <strong>Baris Valid</strong> atau <strong>Baris Error</strong> untuk berpindah tampilan.</span>
                    </div>
                </div>

                <div class="pl-sheet-body">
                    <!-- Error Section -->
                    <div id="errorSection" style="display: none;">
                        <div class="pl-status-banner is-error">
                            <div>
                                <div class="fw-bold mb-1">
                                    <i class="fas fa-exclamation-circle me-1"></i>
                                    Beberapa baris perlu diperbaiki terlebih dahulu
                                </div>
                                <div>Periksa kolom <strong>Keterangan Error</strong> di bawah, perbaiki file Excel Anda, lalu upload ulang — atau lanjutkan hanya memproses baris yang sudah valid.</div>
                            </div>
                            <button type="button" class="pl-btn-danger-ghost" onclick="downloadErrors()">
                                <i class="fas fa-download fs-7"></i> Download Error Report
                            </button>
                        </div>

                        <div class="pl-table-wrap">
                            <div class="table-responsive">
                                <table class="table align-middle mb-0" id="errorTable" style="width: 100%;">
                                    <thead>
                                        <tr>
                                            <th class="text-center" style="width: 90px;">Baris Excel</th>
                                            <th style="width: 110px;">Periode</th>
                                            <th style="width: 115px;">Karyawan ID</th>
                                            <th style="width: 115px;">Company ID</th>
                                            <th>Keterangan Error</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Success Section -->
                    <div id="successSection" style="display: none;">
                        <div class="pl-status-banner is-success" id="validBanner">
                            <div>
                                <div class="fw-bold mb-1">
                                    <i class="fas fa-check-circle me-1"></i>
                                    Data valid siap diproses
                                </div>
                                <div>Klik <strong>Hitung PPh 21 Bulanan</strong> untuk menghitung pajak TER sebelum import, atau pilih <strong>Import PPh 21 Tahunan</strong> khusus periode akhir tahun.</div>
                            </div>
                        </div>

                        <div class="pl-table-wrap">
                            <div class="table-responsive">
                                <table class="table align-middle mb-0 nowrap" id="validTable" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>Periode</th>
                                            <th>Karyawan</th>
                                            <th>Company</th>
                                            <th class="text-center">Tipe</th>
                                            <th class="text-end pl-th-income">Gaji Pokok</th>
                                            <th class="text-end pl-th-income">Monthly KPI</th>
                                            <th class="text-end pl-th-income">Overtime</th>
                                            <th class="text-end pl-th-income">Medical Reimb</th>
                                            <th class="text-end pl-th-income">Insentif Sholat</th>
                                            <th class="text-end pl-th-income">Monthly Bonus</th>
                                            <th class="text-end pl-th-income">Rapel</th>
                                            <th class="text-end pl-th-income">Tunj Pulsa</th>
                                            <th class="text-end pl-th-income">Tunj Kehadiran</th>
                                            <th class="text-end pl-th-income">Tunj Transport</th>
                                            <th class="text-end pl-th-income">Tunj Lainnya</th>
                                            <th class="text-end pl-th-income">Yearly Bonus</th>
                                            <th class="text-end pl-th-income">THR</th>
                                            <th class="text-end pl-th-income">Other</th>
                                            <th class="text-end pl-th-deduct">CA Corporate</th>
                                            <th class="text-end pl-th-deduct">CA Personal</th>
                                            <th class="text-end pl-th-deduct">CA Kehadiran</th>
                                            <th class="text-end pl-th-deduct">BPJS TK</th>
                                            <th class="text-end pl-th-deduct">BPJS Kesehatan</th>
                                            <th class="text-end pl-th-deduct">PPh 21 Deduction</th>
                                            <th class="text-end pl-th-bpjs">BPJS TK JHT 3.7%</th>
                                            <th class="text-end pl-th-bpjs">BPJS TK JHT 2%</th>
                                            <th class="text-end pl-th-bpjs">BPJS TK JKK 0.24%</th>
                                            <th class="text-end pl-th-bpjs">BPJS TK JKM 0.3%</th>
                                            <th class="text-end pl-th-bpjs">BPJS TK JP 2%</th>
                                            <th class="text-end pl-th-bpjs">BPJS TK JP 1%</th>
                                            <th class="text-end pl-th-bpjs">BPJS Kes 4%</th>
                                            <th class="text-end pl-th-bpjs">BPJS Kes 1%</th>
                                            <th class="text-end pl-th-tax">Total Bruto</th>
                                            <th class="text-end pl-th-tax">PPh 21</th>
                                            <th class="text-end pl-th-income">GLH</th>
                                            <th class="text-end pl-th-income">LM</th>
                                            <th class="text-end pl-th-income">Lainnya</th>
                                            <th class="text-end pl-th-income">Tunjangan</th>
                                            <th class="text-end pl-th-net">Total Penerimaan</th>
                                            <th class="text-end pl-th-deduct">Total Potongan</th>
                                            <th class="text-end pl-th-net">Gaji Bersih</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                    <tfoot id="validTableFoot" style="display:none;">
                                        <tr>
                                            <td colspan="4" class="text-start">TOTAL KESELURUHAN</td>
                                            <td class="text-end" id="ft-gaji_pokok">-</td>
                                            <td class="text-end" id="ft-monthly_kpi">-</td>
                                            <td class="text-end" id="ft-overtime">-</td>
                                            <td class="text-end" id="ft-medical_reimbursement">-</td>
                                            <td class="text-end" id="ft-insentif_sholat">-</td>
                                            <td class="text-end" id="ft-monthly_bonus">-</td>
                                            <td class="text-end" id="ft-rapel">-</td>
                                            <td class="text-end" id="ft-tunjangan_pulsa">-</td>
                                            <td class="text-end" id="ft-tunjangan_kehadiran">-</td>
                                            <td class="text-end" id="ft-tunjangan_transport">-</td>
                                            <td class="text-end" id="ft-tunjangan_lainnya">-</td>
                                            <td class="text-end" id="ft-yearly_bonus">-</td>
                                            <td class="text-end" id="ft-thr">-</td>
                                            <td class="text-end" id="ft-other">-</td>
                                            <td class="text-end" id="ft-ca_corporate">-</td>
                                            <td class="text-end" id="ft-ca_personal">-</td>
                                            <td class="text-end" id="ft-ca_kehadiran">-</td>
                                            <td class="text-end" id="ft-bpjs_tenaga_kerja">-</td>
                                            <td class="text-end" id="ft-bpjs_kesehatan">-</td>
                                            <td class="text-end" id="ft-pph_21_deduction">-</td>
                                            <td class="text-end" id="ft-bpjs_tk_jht_3_7">-</td>
                                            <td class="text-end" id="ft-bpjs_tk_jht_2">-</td>
                                            <td class="text-end" id="ft-bpjs_tk_jkk">-</td>
                                            <td class="text-end" id="ft-bpjs_tk_jkm">-</td>
                                            <td class="text-end" id="ft-bpjs_tk_jp_2">-</td>
                                            <td class="text-end" id="ft-bpjs_tk_jp_1">-</td>
                                            <td class="text-end" id="ft-bpjs_kes_4">-</td>
                                            <td class="text-end" id="ft-bpjs_kes_1">-</td>
                                            <td class="text-end" id="ft-total_bruto">-</td>
                                            <td class="text-end" id="ft-pph_21">-</td>
                                            <td class="text-end" id="ft-glh">-</td>
                                            <td class="text-end" id="ft-lm">-</td>
                                            <td class="text-end" id="ft-lainnya">-</td>
                                            <td class="text-end" id="ft-tunjangan">-</td>
                                            <td class="text-end" id="ft-total_penerimaan">-</td>
                                            <td class="text-end" id="ft-total_potongan">-</td>
                                            <td class="text-end" id="ft-gaji_bersih">-</td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Footer -->
                <div class="pl-action-bar">
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <!-- Tombol Hitung PPh21 Bulanan -->
                        <button type="button" class="pl-btn-amber" id="btnCalculatePph21" style="display: none;" onclick="calculatePph21()">
                            <i class="fas fa-calculator fs-7"></i> Hitung PPh 21 Bulanan (<span id="validCountCalc">0</span> data)
                        </button>

                        <!-- Tombol Import Biasa -->
                        <button type="button" class="pl-btn-green" id="btnImport" style="display: none;" onclick="processImport()">
                            <i class="fas fa-check fs-7"></i> Import ke Database (<span id="validCount">0</span> baris)
                        </button>

                        <!-- Tombol Import PPh21 Tahunan (khusus super admin id 1) -->
                        @if(auth()->check() && (int) auth()->id() === 1)
                        <button type="button" class="pl-btn-navy" id="btnImportAnnual" style="display: none;" onclick="processImportAnnual()">
                            <i class="fas fa-calendar-check fs-7"></i> Import PPh 21 Tahunan (<span id="validCountAnnual">0</span> baris)
                        </button>
                        @endif
                    </div>

                    <button type="button" class="pl-btn-ghost" onclick="resetForm()">
                        <i class="fas fa-redo text-muted fs-7"></i> Upload File Baru
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Modal Progress PPh21 -->
<div class="modal fade pl-modal" id="pph21ProgressModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Menghitung PPh 21 Bulanan</h5>
            </div>
            <div class="modal-body text-center py-5">
                <div class="spinner-border mb-3" role="status" style="width: 2.5rem; height: 2.5rem; color: var(--pl-navy);">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <div class="fw-semibold fs-6 text-gray-900 mb-1" id="pph21ProgressText">Memproses data...</div>
                <div class="text-muted fs-7" id="pph21ProgressDetail">Mohon tunggu sebentar</div>

                <div class="progress mt-4" style="height: 10px; background: #edf0f4; border-radius: 99px;">
                    <div class="progress-bar progress-bar-striped progress-bar-animated"
                         id="pph21ProgressBar"
                         role="progressbar"
                         style="width: 0%; background: var(--pl-navy);">
                        <span id="pph21ProgressPercent" class="visually-hidden">0%</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let validTable;
let errorTable;
let validationErrors = [];

const PL_SWAL_BASE = {
    customClass: {
        popup: 'pl-swal-popup',
        title: 'pl-swal-title',
        htmlContainer: 'pl-swal-html text-start'
    },
    confirmButtonColor: '#1b3a5c',
    cancelButtonColor: '#64748b'
};

function notifyToast(type, message) {
    if (typeof toastr !== 'undefined' && typeof toastr[type] === 'function') {
        toastr[type](message);
    }
}

function escapeHtml(str) {
    return String(str ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function extractFriendlyError(xhr, fallback) {
    const json = xhr?.responseJSON;
    if (json?.errors && typeof json.errors === 'object') {
        const list = Object.values(json.errors).flat().filter(Boolean);
        if (list.length > 0) {
            return list.map(m => `<li>${escapeHtml(m)}</li>`).join('');
        }
    }
    if (json?.message) {
        return escapeHtml(json.message);
    }
    if (xhr?.status === 413) {
        return 'Ukuran file terlalu besar. Pastikan ukuran file maksimal 10 MB.';
    }
    if (xhr?.status === 419) {
        return 'Sesi halaman sudah habis. Silakan muat ulang (refresh) halaman lalu coba kembali.';
    }
    if (xhr?.status === 403) {
        return 'Anda tidak memiliki izin untuk menjalankan aksi ini.';
    }
    return escapeHtml(fallback);
}

function showFriendlyErrorDialog(title, xhr, fallback, hint = null) {
    const rawMsg = extractFriendlyError(xhr, fallback);
    const isList = rawMsg.startsWith('<li>');
    const bodyHtml = `
        <div class="pl-swal-box is-error mb-0">
            ${isList ? `<ul class="mb-0 ps-3">${rawMsg}</ul>` : `<div>${rawMsg}</div>`}
        </div>
        ${hint ? `<div class="pl-swal-box is-info mt-3 mb-0"><i class="fas fa-lightbulb me-1"></i> ${hint}</div>` : ''}
    `;

    Swal.fire({
        ...PL_SWAL_BASE,
        icon: 'error',
        title: title,
        html: bodyHtml,
        width: '520px',
        confirmButtonText: 'Mengerti'
    });
}

function formatFileSize(bytes) {
    if (!bytes) return '0 B';
    if (bytes < 1024) return bytes + ' B';
    if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
    return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
}

$(document).ready(function() {
    const $dropzone = $('#excelDropzone');
    const $fileInput = $('#excelFile');

    function updateSelectedFileUI(file) {
        if (!file) {
            $dropzone.removeClass('has-file');
            $('#dropzoneTitle').text('Klik untuk memilih file Excel atau tarik file ke sini');
            $('#dropzoneSub').text('Gunakan template resmi agar urutan kolom & ID karyawan sesuai');
            $('#selectedFileChip').hide().empty();
            return;
        }
        $dropzone.addClass('has-file');
        $('#dropzoneTitle').text('File siap divalidasi');
        $('#dropzoneSub').text('Klik area ini jika ingin mengganti file lain');
        $('#selectedFileChip')
            .html(`<span class="pl-file-chip"><i class="fas fa-check-circle"></i> ${escapeHtml(file.name)} (${formatFileSize(file.size)})</span>`)
            .show();
    }

    $fileInput.on('change', function() {
        updateSelectedFileUI(this.files && this.files[0] ? this.files[0] : null);
    });

    $dropzone.on('dragover dragenter', function(e) {
        e.preventDefault();
        $dropzone.addClass('is-dragover');
    });

    $dropzone.on('dragleave drop', function(e) {
        e.preventDefault();
        $dropzone.removeClass('is-dragover');
    });

    $('#uploadForm').on('submit', function(e) {
        e.preventDefault();
        validateFile();
    });
});

function validateFile() {
    const fileInput = $('#excelFile')[0];

    if (!fileInput.files.length) {
        notifyToast('warning', 'Pilih file Excel terlebih dahulu sebelum validasi.');
        return;
    }

    const file = fileInput.files[0];
    if (file.size > 10 * 1024 * 1024) {
        showFriendlyErrorDialog(
            'Ukuran File Melebihi Batas',
            null,
            'File yang dipilih berukuran ' + formatFileSize(file.size) + '. Batas maksimal upload adalah 10 MB.',
            'Pecah data menjadi beberapa file atau hapus sheet kosong yang tidak diperlukan.'
        );
        return;
    }

    const formData = new FormData();
    formData.append('file', file);

    Swal.fire({
        ...PL_SWAL_BASE,
        title: 'Memvalidasi File Excel',
        html: '<div class="text-center text-muted">Sedang memeriksa struktur kolom, ID karyawan, dan aturan angka...</div>',
        allowOutsideClick: false,
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    $.ajax({
        url: '{{ route("payrolls.import.validate") }}',
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        success: function(response) {
            Swal.close();
            displayValidationResults(response);
        },
        error: function(xhr) {
            Swal.close();
            showFriendlyErrorDialog(
                'Validasi File Gagal',
                xhr,
                'File tidak dapat dibaca. Pastikan format file adalah .xlsx, .xls, atau .csv yang valid.',
                'Pastikan Anda menggunakan template terbaru dari tombol Download Template.'
            );
        }
    });
}

function processImportAnnual() {
    Swal.fire({
        ...PL_SWAL_BASE,
        title: 'Konfirmasi Import PPh 21 Tahunan',
        html: `
            <p class="mb-3">Import <strong>${$('#validCountAnnual').text()}</strong> baris sebagai <strong>periode akhir tahun</strong>?</p>
            <div class="pl-swal-box is-info mb-0">
                <div class="fw-bold mb-1"><i class="fas fa-info-circle me-1"></i> Yang akan terjadi:</div>
                <ul class="mb-0 ps-3">
                    <li>Setiap baris ditandai sebagai periode akhir tahun (<code>is_last_period = 1</code>).</li>
                    <li>Setelah import selesai, Anda langsung diarahkan ke halaman <strong>Perhitungan PPh 21 Tahunan</strong>.</li>
                    <li>PPh 21 akan dihitung berdasarkan PKP setahun penuh (tarif Pasal 17).</li>
                </ul>
            </div>
        `,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, Import Tahunan',
        cancelButtonText: 'Batal',
        width: '560px'
    }).then((result) => {
        if (result.isConfirmed) {
            executeImportAnnual();
        }
    });
}

function executeImportAnnual() {
    Swal.fire({
        ...PL_SWAL_BASE,
        title: 'Mengimport Data Tahunan',
        html: '<div class="text-center text-muted">Sedang memvalidasi PTKP, bracket pajak, dan menyimpan data...</div>',
        allowOutsideClick: false,
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    $.ajax({
        url: '{{ route("payrolls.import.process-annual") }}',
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        success: function(response) {
            Swal.fire({
                ...PL_SWAL_BASE,
                icon: 'success',
                title: 'Import Tahunan Berhasil',
                html: `
                    <div class="pl-swal-box is-success mb-0">
                        <strong>${response.imported_count} data</strong> berhasil diimport sebagai periode akhir tahun dan siap dihitung PPh 21 tahunannya.
                    </div>
                `,
                confirmButtonText: 'Lanjut ke Perhitungan Tahunan',
                confirmButtonColor: '#116329'
            }).then(() => {
                window.location.href = '{{ route("payrolls.calculate-annual.index") }}';
            });
        },
        error: function(xhr) {
            Swal.close();

            if (xhr.status === 422) {
                const response = xhr.responseJSON || {};
                const hasPtkpErrors = response.has_ptkp_errors;
                const hasBracketErrors = response.has_bracket_errors;

                if (hasPtkpErrors && hasBracketErrors) {
                    showCombinedValidationErrors(response);
                } else if (hasPtkpErrors) {
                    showPtkpValidationErrors(response.ptkp_errors, response.ptkp_summary);
                } else if (hasBracketErrors) {
                    showBracketValidationErrors(response.bracket_errors, response.bracket_summary);
                } else {
                    showFriendlyErrorDialog('Import Tahunan Dibatalkan', xhr, 'Terdapat data yang belum memenuhi syarat import tahunan.');
                }
            } else {
                showFriendlyErrorDialog('Import Tahunan Gagal', xhr, 'Terjadi kendala saat menyimpan data ke database.');
            }
        }
    });
}

function showCombinedValidationErrors(response) {
    const ptkpErrors = response.ptkp_errors || [];
    const bracketErrors = response.bracket_errors || [];
    const ptkpSummary = response.ptkp_summary || {};
    const bracketSummary = response.bracket_summary || {};

    let html = `
        <div class="pl-swal-box is-error">
            <div class="fw-bold mb-1"><i class="fas fa-exclamation-triangle me-1"></i> Import belum dapat dilanjutkan</div>
            <div>Lengkapi data berikut terlebih dahulu agar perhitungan PPh 21 tahunan akurat:</div>
            <ul class="mb-0 mt-1 ps-3">
                ${bracketErrors.length > 0 ? '<li><strong>Bracket tarif PPh 21</strong> belum tersedia untuk tahun terkait.</li>' : ''}
                ${ptkpErrors.length > 0 ? `<li><strong>Data PTKP</strong> belum lengkap pada <strong>${ptkpSummary.invalid_ptkp}</strong> karyawan.</li>` : ''}
            </ul>
        </div>
    `;

    if (bracketErrors.length > 0) {
        html += `
            <div class="fw-bold mb-2" style="color: var(--pl-navy);">1. Bracket PPh 21 Belum Tersedia</div>
            <div class="table-responsive mb-3">
                <table class="pl-swal-table">
                    <thead>
                        <tr>
                            <th class="text-center" style="width:90px;">Tahun</th>
                            <th class="text-center" style="width:130px;">Tanggal Dicek</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${bracketErrors.map(error => `
                            <tr>
                                <td class="text-center fw-bold">${escapeHtml(error.year)}</td>
                                <td class="text-center">${escapeHtml(error.date_checked)}</td>
                                <td style="color: var(--pl-red);">${escapeHtml(error.message)}</td>
                            </tr>
                        `).join('')}
                    </tbody>
                </table>
            </div>
        `;
    }

    if (ptkpErrors.length > 0) {
        html += `
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="fw-bold" style="color: var(--pl-navy);">2. Karyawan Tanpa Data PTKP</span>
                <span class="text-muted" style="font-size:12px;">Valid: <strong>${ptkpSummary.valid}</strong> &bull; Bermasalah: <strong style="color:var(--pl-red);">${ptkpSummary.invalid_ptkp}</strong> / ${ptkpSummary.total}</span>
            </div>
            <div class="table-responsive mb-3" style="max-height: 260px; overflow-y: auto;">
                <table class="pl-swal-table">
                    <thead class="sticky-top">
                        <tr>
                            <th class="text-center" style="width:70px;">Baris</th>
                            <th>Karyawan</th>
                            <th class="text-center" style="width:90px;">Periode</th>
                            <th class="text-center" style="width:70px;">Tahun</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${ptkpErrors.map(error => `
                            <tr>
                                <td class="text-center"><span class="pl-row-pill">#${escapeHtml(error.row_index)}</span></td>
                                <td><div class="fw-semibold">${escapeHtml(error.karyawan_nama)}</div><small class="text-muted">ID: ${escapeHtml(error.karyawan_id)}</small></td>
                                <td class="text-center">${escapeHtml(error.periode)}</td>
                                <td class="text-center">${escapeHtml(error.year)}</td>
                                <td style="color: var(--pl-red);">${escapeHtml(error.message)}</td>
                            </tr>
                        `).join('')}
                    </tbody>
                </table>
            </div>
        `;
    }

    html += `
        <div class="pl-swal-box is-info mb-0">
            <div class="fw-bold mb-1"><i class="fas fa-lightbulb me-1"></i> Langkah Perbaikan</div>
            <ol class="mb-0 ps-3">
                ${bracketErrors.length > 0 ? `<li>Tambahkan bracket tarif PPh 21 untuk tahun <strong>${escapeHtml((bracketSummary.years_missing_bracket || []).join(', '))}</strong>.</li>` : ''}
                ${ptkpErrors.length > 0 ? `<li>Lengkapi riwayat PTKP untuk <strong>${ptkpSummary.invalid_ptkp}</strong> karyawan di menu PTKP.</li>` : ''}
                <li>Setelah lengkap, ulangi klik <strong>Import PPh 21 Tahunan</strong>.</li>
            </ol>
        </div>
    `;

    Swal.fire({
        ...PL_SWAL_BASE,
        icon: 'error',
        title: 'Import Tahunan Dibatalkan',
        html: html,
        width: '860px',
        confirmButtonText: 'Tutup'
    });
}

function showPtkpValidationErrors(errors, summary) {
    let html = `
        <div class="pl-swal-box is-error">
            <div class="fw-bold mb-1"><i class="fas fa-users me-1"></i> Data PTKP Belum Lengkap</div>
            <div>Ditemukan <strong>${summary.invalid_ptkp}</strong> dari ${summary.total} baris yang karyawannya belum memiliki data PTKP untuk tahun terkait.</div>
        </div>
        <div class="table-responsive mb-3" style="max-height: 340px; overflow-y: auto;">
            <table class="pl-swal-table">
                <thead class="sticky-top">
                    <tr>
                        <th class="text-center" style="width:70px;">Baris</th>
                        <th>Karyawan</th>
                        <th class="text-center" style="width:90px;">Periode</th>
                        <th class="text-center" style="width:70px;">Tahun</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    ${errors.map(error => `
                        <tr>
                            <td class="text-center"><span class="pl-row-pill">#${escapeHtml(error.row_index)}</span></td>
                            <td><div class="fw-semibold">${escapeHtml(error.karyawan_nama)}</div><small class="text-muted">ID: ${escapeHtml(error.karyawan_id)}</small></td>
                            <td class="text-center">${escapeHtml(error.periode)}</td>
                            <td class="text-center">${escapeHtml(error.year)}</td>
                            <td style="color: var(--pl-red);">${escapeHtml(error.message)}</td>
                        </tr>
                    `).join('')}
                </tbody>
            </table>
        </div>
        <div class="pl-swal-box is-info mb-0">
            <i class="fas fa-lightbulb me-1"></i>
            <strong>Solusi:</strong> Lengkapi data PTKP karyawan di atas terlebih dahulu, lalu ulangi import PPh 21 tahunan.
        </div>
    `;

    Swal.fire({
        ...PL_SWAL_BASE,
        icon: 'error',
        title: 'Validasi PTKP Gagal',
        html: html,
        width: '840px',
        confirmButtonText: 'Tutup'
    });
}

function showBracketValidationErrors(errors, summary) {
    let html = `
        <div class="pl-swal-box is-error">
            <div class="fw-bold mb-1"><i class="fas fa-calculator me-1"></i> Bracket Tarif PPh 21 Belum Tersedia</div>
            <div>Sistem belum menemukan aturan lapisan tarif Pasal 17 untuk tahun <strong>${escapeHtml((summary.years_missing_bracket || []).join(', '))}</strong>.</div>
        </div>
        <div class="table-responsive mb-3">
            <table class="pl-swal-table">
                <thead>
                    <tr>
                        <th class="text-center" style="width:90px;">Tahun</th>
                        <th class="text-center" style="width:130px;">Tanggal Dicek</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    ${errors.map(error => `
                        <tr>
                            <td class="text-center fw-bold">${escapeHtml(error.year)}</td>
                            <td class="text-center">${escapeHtml(error.date_checked)}</td>
                            <td style="color: var(--pl-red);">${escapeHtml(error.message)}</td>
                        </tr>
                    `).join('')}
                </tbody>
            </table>
        </div>
        <div class="pl-swal-box is-info mb-0">
            <i class="fas fa-lightbulb me-1"></i>
            <strong>Solusi:</strong> Tambahkan master bracket PPh 21 dengan <code>effective_start_date</code> yang sesuai (kosongkan <code>effective_end_date</code> bila masih berlaku).
        </div>
    `;

    Swal.fire({
        ...PL_SWAL_BASE,
        icon: 'error',
        title: 'Validasi Bracket Gagal',
        html: html,
        width: '740px',
        confirmButtonText: 'Tutup'
    });
}

function displayValidationResults(response) {
    validationErrors = response.errors || [];

    $('#resultsCard').show();

    $('#totalRows').text(response.summary.total_rows);
    $('#validRows').text(response.summary.valid_rows);
    $('#errorRows').text(response.summary.error_rows);
    $('#validCount').text(response.summary.valid_rows);
    $('#validCountCalc').text(response.summary.valid_rows);
    $('#validCountAnnual').text(response.summary.valid_rows);

    if (response.summary.duration) {
        $('#validationDurationNote').html(
            `<i class="fas fa-clock fs-7"></i><span>Selesai dalam <strong>${escapeHtml(response.summary.duration)}</strong>. Klik tab baris valid/error untuk melihat detail.</span>`
        );
    }

    if (response.summary.error_rows > 0) {
        showErrorData();
        notifyToast('warning', `Validasi selesai: ${response.summary.error_rows} baris error, ${response.summary.valid_rows} baris valid.`);

        if (response.summary.valid_rows > 0) {
            $('#btnCalculatePph21').show();
            $('#btnImport').hide();
            $('#btnImportAnnual').show();
        } else {
            $('#btnCalculatePph21').hide();
            $('#btnImport').hide();
            $('#btnImportAnnual').hide();
        }
    } else {
        showValidData();
        notifyToast('success', `Validasi berhasil: semua ${response.summary.valid_rows} baris valid dan siap diproses.`);
        $('#btnCalculatePph21').show();
        $('#btnImport').hide();
        $('#btnImportAnnual').show();
    }

    $('html, body').animate({
        scrollTop: $('#resultsCard').offset().top - 90
    }, 400);
}

function calculatePph21() {
    Swal.fire({
        ...PL_SWAL_BASE,
        title: 'Hitung PPh 21 Bulanan?',
        html: `
            <p class="mb-2">Sistem akan menghitung PPh 21 bulanan (skema TER &amp; PTKP) untuk <strong>${$('#validCountCalc').text()}</strong> baris valid.</p>
            <div class="pl-swal-box is-info mb-0">
                Hasil Total Bruto, tarif TER, dan PPh 21 akan langsung tampil di tabel preview sebelum Anda import ke database.
            </div>
        `,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, Hitung Sekarang',
        cancelButtonText: 'Batal',
        width: '500px'
    }).then((result) => {
        if (result.isConfirmed) {
            executePph21Calculation();
        }
    });
}

function executePph21Calculation() {
    $('#pph21ProgressModal').modal('show');
    $('#pph21ProgressText').text('Menghitung PPh 21 Bulanan...');
    $('#pph21ProgressDetail').text('Mohon tunggu sebentar');
    $('#pph21ProgressBar').css('width', '0%');
    $('#pph21ProgressPercent').text('0%');

    let progressInterval = null;

    $.ajax({
        url: '{{ route("payrolls.import.calculate-pph21") }}',
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        xhr: function() {
            var xhr = new window.XMLHttpRequest();
            var progress = 0;
            progressInterval = setInterval(function() {
                progress += Math.random() * 15;
                if (progress > 90) {
                    progress = 90;
                    clearInterval(progressInterval);
                }
                updateProgress(progress);
            }, 300);
            return xhr;
        },
        success: function(response) {
            if (progressInterval) clearInterval(progressInterval);
            updateProgress(100);

            setTimeout(function() {
                $('#pph21ProgressModal').modal('hide');

                if (response.success) {
                    const hasFailed = response.results.failed > 0;
                    Swal.fire({
                        ...PL_SWAL_BASE,
                        icon: hasFailed ? 'warning' : 'success',
                        title: hasFailed ? 'Perhitungan Selesai dengan Catatan' : 'Perhitungan PPh 21 Selesai',
                        html: `
                            <table class="pl-swal-table mb-3">
                                <tr>
                                    <td>Berhasil dihitung</td>
                                    <td class="text-end fw-bold" style="color: var(--pl-green);">${response.results.success} data</td>
                                </tr>
                                <tr>
                                    <td>Gagal dihitung</td>
                                    <td class="text-end fw-bold" style="color: ${hasFailed ? 'var(--pl-red)' : 'var(--pl-muted)'};">${response.results.failed} data</td>
                                </tr>
                                <tr style="background:#f8fafc;">
                                    <td class="fw-bold">Total diproses</td>
                                    <td class="text-end fw-bold">${response.results.total} data</td>
                                </tr>
                            </table>
                            ${hasFailed
                                ? '<div class="pl-swal-box is-warn mb-0">Beberapa baris gagal dihitung (biasanya karena data PTKP belum ada). Detail error akan ditampilkan setelah ini.</div>'
                                : '<div class="pl-swal-box is-success mb-0">Semua data berhasil dihitung. Periksa tabel preview lalu klik <strong>Import ke Database</strong>.</div>'
                            }
                        `,
                        confirmButtonText: 'OK'
                    }).then(() => {
                        if (validTable) {
                            validTable.ajax.reload();
                        }

                        $('#btnImport').show();
                        $('#btnCalculatePph21').hide();

                        if (hasFailed) {
                            showCalculationErrors(response.results.details);
                        } else {
                            notifyToast('success', 'PPh 21 berhasil dihitung. Data siap diimport ke database.');
                        }
                    });
                } else {
                    showFriendlyErrorDialog('Perhitungan Gagal', { responseJSON: response }, 'Gagal menghitung PPh 21.');
                }
            }, 400);
        },
        error: function(xhr) {
            if (progressInterval) clearInterval(progressInterval);
            $('#pph21ProgressModal').modal('hide');
            showFriendlyErrorDialog('Perhitungan PPh 21 Gagal', xhr, 'Terjadi kesalahan saat menghitung PPh 21.');
        }
    });
}

function showCalculationErrors(details) {
    const failedDetails = (details || []).filter(d => d.status === 'failed');
    if (failedDetails.length === 0) return;

    const html = `
        <div class="pl-swal-box is-warn">
            <div class="fw-bold mb-1">Sebanyak ${failedDetails.length} data gagal dihitung PPh 21-nya</div>
            <div>Periksa alasan di bawah ini lalu lengkapi data yang kurang sebelum import.</div>
        </div>
        <div class="table-responsive" style="max-height: 340px; overflow-y: auto;">
            <table class="pl-swal-table">
                <thead class="sticky-top">
                    <tr>
                        <th style="width:100px;">Periode</th>
                        <th style="width:110px;">Karyawan ID</th>
                        <th>Penyebab</th>
                    </tr>
                </thead>
                <tbody>
                    ${failedDetails.map(detail => `
                        <tr>
                            <td>${escapeHtml(detail.periode)}</td>
                            <td class="fw-semibold">${escapeHtml(detail.karyawan_id)}</td>
                            <td style="color: var(--pl-red);">${escapeHtml(detail.message)}</td>
                        </tr>
                    `).join('')}
                </tbody>
            </table>
        </div>
    `;

    Swal.fire({
        ...PL_SWAL_BASE,
        icon: 'warning',
        title: 'Detail Error Perhitungan PPh 21',
        html: html,
        width: '780px',
        confirmButtonText: 'Tutup'
    });
}

function updateProgress(percent) {
    percent = Math.min(100, Math.max(0, percent));
    $('#pph21ProgressBar').css('width', percent + '%');
    $('#pph21ProgressPercent').text(Math.round(percent) + '%');

    if (percent < 30) {
        $('#pph21ProgressDetail').text('Memuat data PTKP dan tarif TER...');
    } else if (percent < 60) {
        $('#pph21ProgressDetail').text('Menghitung total bruto dasar...');
    } else if (percent < 90) {
        $('#pph21ProgressDetail').text('Menerapkan formula gross / gross-up...');
    } else {
        $('#pph21ProgressDetail').text('Menyimpan hasil perhitungan...');
    }
}

function showValidData() {
    $('#errorSection').hide();
    $('#successSection').show();
    $('#metricValidTab').addClass('is-active');
    $('#metricErrorTab').removeClass('is-active');

    if (validTable) {
        validTable.destroy();
    }

    validTable = $('#validTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route("payrolls.import.datatable.valid") }}',
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
            },
            dataSrc: function(json) {
                if (json.totals) {
                    renderFooterTotals(json.totals);
                }
                return json.data;
            }
        },
        columns: [
            { data: 'periode', name: 'periode' },
            {
                data: null,
                render: function(data) {
                    return `<div class="fw-semibold text-gray-900">${escapeHtml(data.karyawan_nama)}</div><small class="text-muted">ID: ${escapeHtml(data.absen_karyawan_id)} &bull; NIK: ${escapeHtml(data.karyawan_nik || '-')}</small>`;
                },
                orderable: false
            },
            {
                data: null,
                render: function(data) {
                    return `<div>${escapeHtml(data.company_name || '-')}</div><small class="text-muted">ID: ${escapeHtml(data.absen_company_id || '-')} &bull; ${escapeHtml(data.company_code || '-')}</small>`;
                },
                orderable: false
            },
            {
                data: 'salary_type',
                className: 'text-center',
                render: function(data) {
                    const isNett = String(data || '').toLowerCase() === 'nett';
                    return `<span class="pl-type-tag ${isNett ? 'is-nett' : ''}">${isNett ? 'Nett' : 'Gross'}</span>`;
                }
            },
            { data: 'gaji_pokok', render: formatRupiahCell, className: 'text-end' },
            { data: 'monthly_kpi', render: formatRupiahCell, className: 'text-end' },
            { data: 'overtime', render: formatRupiahCell, className: 'text-end' },
            { data: 'medical_reimbursement', render: formatRupiahCell, className: 'text-end' },
            { data: 'insentif_sholat', render: formatRupiahCell, className: 'text-end' },
            { data: 'monthly_bonus', render: formatRupiahCell, className: 'text-end' },
            { data: 'rapel', render: formatRupiahCell, className: 'text-end' },
            { data: 'tunjangan_pulsa', render: formatRupiahCell, className: 'text-end' },
            { data: 'tunjangan_kehadiran', render: formatRupiahCell, className: 'text-end' },
            { data: 'tunjangan_transport', render: formatRupiahCell, className: 'text-end' },
            { data: 'tunjangan_lainnya', render: formatRupiahCell, className: 'text-end' },
            { data: 'yearly_bonus', render: formatRupiahCell, className: 'text-end' },
            { data: 'thr', render: formatRupiahCell, className: 'text-end' },
            { data: 'other', render: formatRupiahCell, className: 'text-end' },
            { data: 'ca_corporate', render: formatRupiahCell, className: 'text-end' },
            { data: 'ca_personal', render: formatRupiahCell, className: 'text-end' },
            { data: 'ca_kehadiran', render: formatRupiahCell, className: 'text-end' },
            { data: 'bpjs_tenaga_kerja', render: formatRupiahCell, className: 'text-end' },
            { data: 'bpjs_kesehatan', render: formatRupiahCell, className: 'text-end' },
            { data: 'pph_21_deduction', render: formatRupiahCell, className: 'text-end' },
            { data: 'bpjs_tk_jht_3_7_percent', render: formatRupiahCell, className: 'text-end' },
            { data: 'bpjs_tk_jht_2_percent', render: formatRupiahCell, className: 'text-end' },
            { data: 'bpjs_tk_jkk_0_24_percent', render: formatRupiahCell, className: 'text-end' },
            { data: 'bpjs_tk_jkm_0_3_percent', render: formatRupiahCell, className: 'text-end' },
            { data: 'bpjs_tk_jp_2_percent', render: formatRupiahCell, className: 'text-end' },
            { data: 'bpjs_tk_jp_1_percent', render: formatRupiahCell, className: 'text-end' },
            { data: 'bpjs_kes_4_percent', render: formatRupiahCell, className: 'text-end' },
            { data: 'bpjs_kes_1_percent', render: formatRupiahCell, className: 'text-end' },
            {
                data: 'total_bruto',
                render: function(data, type, row) {
                    if (data === null || data === undefined) {
                        return '<span class="pl-badge-muted">Belum Dihitung</span>';
                    }
                    let html = '<span class="fw-bold">' + formatRupiah(data) + '</span>';
                    if (row.ter_percentage !== null && row.ter_percentage !== undefined) {
                        html += '<br><small class="text-muted">TER ' + row.ter_percentage + '%</small>';
                    }
                    return html;
                },
                className: 'text-end pl-col-highlight'
            },
            {
                data: 'pph_21',
                render: function(data) {
                    if (data === null || data === undefined) {
                        return '<span class="pl-badge-muted">Belum Dihitung</span>';
                    }
                    if (data === 0) {
                        return '<span class="pl-badge-ok">Rp 0</span>';
                    }
                    return formatRupiah(data);
                },
                className: 'text-end pl-col-highlight'
            },
            { data: 'glh', render: formatRupiahCell, className: 'text-end' },
            { data: 'lm', render: formatRupiahCell, className: 'text-end' },
            { data: 'lainnya', render: formatRupiahCell, className: 'text-end' },
            { data: 'tunjangan', render: formatRupiahCell, className: 'text-end' },
            { data: 'total_penerimaan', render: formatRupiahCell, className: 'text-end pl-col-highlight' },
            { data: 'total_potongan', render: formatRupiahCell, className: 'text-end pl-col-highlight' },
            { data: 'gaji_bersih', render: formatRupiahCell, className: 'text-end pl-col-net' },
        ],
        scrollX: true,
        scrollCollapse: true,
        fixedColumns: {
            leftColumns: 3
        },
        pageLength: 10,
        lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
        order: [[0, 'asc']],
        language: {
            processing: 'Memuat data...',
            lengthMenu: 'Tampilkan _MENU_ baris',
            info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ baris',
            infoEmpty: 'Tidak ada data',
            search: 'Cari:',
            paginate: {
                first: 'Awal',
                last: 'Akhir',
                next: 'Lanjut',
                previous: 'Sebelumnya'
            }
        }
    });
}

function renderFooterTotals(totals) {
    const fields = [
        ['gaji_pokok', totals.gaji_pokok],
        ['monthly_kpi', totals.monthly_kpi],
        ['overtime', totals.overtime],
        ['medical_reimbursement', totals.medical_reimbursement],
        ['insentif_sholat', totals.insentif_sholat],
        ['monthly_bonus', totals.monthly_bonus],
        ['rapel', totals.rapel],
        ['tunjangan_pulsa', totals.tunjangan_pulsa],
        ['tunjangan_kehadiran', totals.tunjangan_kehadiran],
        ['tunjangan_transport', totals.tunjangan_transport],
        ['tunjangan_lainnya', totals.tunjangan_lainnya],
        ['yearly_bonus', totals.yearly_bonus],
        ['thr', totals.thr],
        ['other', totals.other],
        ['ca_corporate', totals.ca_corporate],
        ['ca_personal', totals.ca_personal],
        ['ca_kehadiran', totals.ca_kehadiran],
        ['bpjs_tenaga_kerja', totals.bpjs_tenaga_kerja],
        ['bpjs_kesehatan', totals.bpjs_kesehatan],
        ['pph_21_deduction', totals.pph_21_deduction],
        ['bpjs_tk_jht_3_7', totals.bpjs_tk_jht_3_7_percent],
        ['bpjs_tk_jht_2', totals.bpjs_tk_jht_2_percent],
        ['bpjs_tk_jkk', totals.bpjs_tk_jkk_0_24_percent],
        ['bpjs_tk_jkm', totals.bpjs_tk_jkm_0_3_percent],
        ['bpjs_tk_jp_2', totals.bpjs_tk_jp_2_percent],
        ['bpjs_tk_jp_1', totals.bpjs_tk_jp_1_percent],
        ['bpjs_kes_4', totals.bpjs_kes_4_percent],
        ['bpjs_kes_1', totals.bpjs_kes_1_percent],
        ['total_bruto', totals.total_bruto],
        ['pph_21', totals.pph_21],
        ['glh', totals.glh],
        ['lm', totals.lm],
        ['lainnya', totals.lainnya],
        ['tunjangan', totals.tunjangan],
        ['total_penerimaan', totals.total_penerimaan],
        ['total_potongan', totals.total_potongan],
        ['gaji_bersih', totals.gaji_bersih],
    ];

    fields.forEach(([id, val]) => {
        $('#ft-' + id).text(formatRupiah(val));
    });

    $('#validTableFoot').show();
}

function showErrorData() {
    if (validationErrors.length === 0) {
        notifyToast('info', 'Tidak ada baris error pada file ini.');
        return;
    }

    $('#successSection').hide();
    $('#errorSection').show();
    $('#metricErrorTab').addClass('is-active');
    $('#metricValidTab').removeClass('is-active');

    if (errorTable) {
        errorTable.destroy();
    }

    errorTable = $('#errorTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route("payrolls.import.datatable.errors") }}',
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        },
        columns: [
            {
                data: 'row',
                className: 'text-center',
                render: function(rowNum) {
                    return `<span class="pl-row-pill">Baris ${escapeHtml(rowNum)}</span>`;
                }
            },
            {
                data: null,
                render: function(data) {
                    return escapeHtml(data.data?.periode || '-');
                },
                orderable: false
            },
            {
                data: null,
                render: function(data) {
                    return escapeHtml(data.data?.karyawan_id || '-');
                },
                orderable: false
            },
            {
                data: null,
                render: function(data) {
                    return escapeHtml(data.data?.company_id || '-');
                },
                orderable: false
            },
            {
                data: null,
                render: function(data) {
                    const errs = data.errors || [];
                    return `<ul class="pl-err-list">${errs.map(err => `<li class="pl-err-item"><i class="fas fa-exclamation-circle"></i><span>${escapeHtml(err)}</span></li>`).join('')}</ul>`;
                },
                orderable: false
            }
        ],
        pageLength: 10,
        lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
        order: [[0, 'asc']],
        language: {
            processing: 'Memuat data error...',
            lengthMenu: 'Tampilkan _MENU_ baris',
            info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ baris error',
            infoEmpty: 'Tidak ada data error',
            search: 'Cari error:',
            paginate: {
                first: 'Awal',
                last: 'Akhir',
                next: 'Lanjut',
                previous: 'Sebelumnya'
            }
        }
    });
}

function processImport() {
    Swal.fire({
        ...PL_SWAL_BASE,
        title: 'Import ke Database?',
        html: `
            <p class="mb-2">Simpan <strong>${$('#validCount').text()}</strong> baris data payroll ke database sebagai status <strong>Pending</strong>?</p>
            <div class="pl-swal-box is-info mb-0">
                Data masih berstatus Pending setelah diimport dan belum dirilis ke karyawan.
            </div>
        `,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, Import Sekarang',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#116329',
        width: '480px'
    }).then((result) => {
        if (result.isConfirmed) {
            executeImport();
        }
    });
}

function executeImport() {
    Swal.fire({
        ...PL_SWAL_BASE,
        title: 'Menyimpan Data Payroll',
        html: '<div class="text-center text-muted">Mohon tunggu, sedang menyimpan data ke database...</div>',
        allowOutsideClick: false,
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    $.ajax({
        url: '{{ route("payrolls.import.process") }}',
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        success: function(response) {
            Swal.fire({
                ...PL_SWAL_BASE,
                icon: 'success',
                title: 'Import Berhasil',
                html: `<div class="pl-swal-box is-success mb-0"><strong>${response.imported_count} data payroll</strong> berhasil disimpan ke database.</div>`,
                confirmButtonText: 'Lihat Daftar Payroll',
                confirmButtonColor: '#116329'
            }).then(() => {
                window.location.href = '{{ route("payrolls.index") }}';
            });
        },
        error: function(xhr) {
            Swal.close();
            showFriendlyErrorDialog('Import Gagal', xhr, 'Terjadi kesalahan saat menyimpan data payroll ke database.');
        }
    });
}

function downloadTemplate() {
    window.location.href = '{{ route("payrolls.import.template") }}';
}

function downloadErrors() {
    if (validationErrors.length === 0) {
        notifyToast('info', 'Tidak ada data error untuk didownload.');
        return;
    }

    $.ajax({
        url: '{{ route("payrolls.import.download-errors") }}',
        method: 'POST',
        data: {
            errors: validationErrors
        },
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        xhrFields: {
            responseType: 'blob'
        },
        success: function(blob) {
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'payroll_import_errors_' + new Date().getTime() + '.xlsx';
            document.body.appendChild(a);
            a.click();
            window.URL.revokeObjectURL(url);
            document.body.removeChild(a);
            notifyToast('success', 'Laporan error berhasil didownload.');
        },
        error: function(xhr) {
            showFriendlyErrorDialog('Gagal Download Laporan Error', xhr, 'File laporan error tidak dapat dibuat saat ini.');
        }
    });
}

function resetForm() {
    $('#uploadForm')[0].reset();
    $('#excelDropzone').removeClass('has-file');
    $('#dropzoneTitle').text('Klik untuk memilih file Excel atau tarik file ke sini');
    $('#dropzoneSub').text('Gunakan template resmi agar urutan kolom & ID karyawan sesuai');
    $('#selectedFileChip').hide().empty();

    $('#resultsCard').hide();
    $('#validTableFoot').hide();
    $('#btnCalculatePph21').hide();
    $('#btnImport').hide();
    $('#btnImportAnnual').hide();
    validationErrors = [];

    if (validTable) {
        validTable.destroy();
        validTable = null;
    }

    if (errorTable) {
        errorTable.destroy();
        errorTable = null;
    }

    $('html, body').animate({
        scrollTop: $('#uploadCard').offset().top - 90
    }, 350);
}

function formatRupiah(data) {
    if (data === 0 || data === null || data === undefined) return '-';
    return 'Rp ' + new Intl.NumberFormat('id-ID').format(data);
}

function formatRupiahCell(data) {
    const val = Number(data || 0);
    if (val === 0) return '<span class="pl-zero">-</span>';
    return 'Rp ' + new Intl.NumberFormat('id-ID').format(val);
}
</script>
@endpush
