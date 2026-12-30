@extends('layouts.master')

@section('title', 'Hitung PPh 21 Tahunan')

@push('css')
<style>
    :root {
        --pl-canvas: #f5f6f8;
        --pl-surface: #ffffff;
        --pl-border: #dde2e8;
        --pl-border-soft: #edf0f4;
        --pl-ink: #111827;
        --pl-muted: #5b667a;
        --pl-faint: #9aa3b2;
        --pl-navy: #1b3a5c;
        --pl-navy-hover: #142c47;
        --pl-navy-soft: #eef3f8;
        --pl-amber: #9a6700;
        --pl-green: #116329;
        --pl-red: #b42318;
    }

    .pl-page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        padding: 4px 0 14px;
    }
    .pl-page-title {
        font-size: 19px;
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
    .pl-btn-navy {
        background: var(--pl-navy);
        color: #ffffff;
        border: 1px solid var(--pl-navy);
        font-size: 12.5px;
        font-weight: 600;
        padding: 7px 14px;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: background 0.15s ease;
    }
    .pl-btn-navy:hover {
        background: var(--pl-navy-hover);
        color: #ffffff;
    }
    .pl-btn-ghost {
        background: var(--pl-surface);
        color: var(--pl-ink);
        border: 1px solid var(--pl-border);
        font-size: 12.5px;
        font-weight: 500;
        padding: 7px 12px;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
        transition: background 0.15s ease, border-color 0.15s ease;
    }
    .pl-btn-ghost:hover {
        background: #f8fafc;
        border-color: #c5ced9;
        color: var(--pl-ink);
    }

    /* Unified Ledger Shell */
    .pl-sheet {
        background: var(--pl-surface);
        border: 1px solid var(--pl-border);
        border-radius: 8px;
        overflow: hidden;
    }

    /* Strip 1: Compact Metric Bar */
    .pl-metric-bar {
        display: flex;
        align-items: stretch;
        flex-wrap: wrap;
        border-bottom: 1px solid var(--pl-border);
        background: #fafbfc;
    }
    .pl-metric-item {
        display: flex;
        align-items: baseline;
        gap: 8px;
        padding: 11px 20px;
        border-right: 1px solid var(--pl-border);
        cursor: pointer;
        user-select: none;
        transition: background 0.12s ease;
        position: relative;
    }
    .pl-metric-item:hover {
        background: #f1f5f9;
    }
    .pl-metric-item.is-active {
        background: var(--pl-surface);
    }
    .pl-metric-item.is-active::after {
        content: '';
        position: absolute;
        left: 0;
        right: 0;
        bottom: -1px;
        height: 2px;
        background: var(--pl-navy);
    }
    .pl-metric-item.is-static {
        cursor: default;
    }
    .pl-metric-item.is-static:hover {
        background: transparent;
    }
    .pl-metric-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        display: inline-block;
        flex-shrink: 0;
        align-self: center;
    }
    .pl-metric-label {
        font-size: 12px;
        font-weight: 500;
        color: var(--pl-muted);
    }
    .pl-metric-val {
        font-size: 16px;
        font-weight: 700;
        color: var(--pl-ink);
        font-variant-numeric: tabular-nums;
    }
    .pl-metric-note {
        margin-left: auto;
        padding: 11px 18px;
        font-size: 12px;
        color: var(--pl-muted);
        display: flex;
        align-items: center;
        gap: 6px;
    }

    /* Strip 2: Single-Row Filter Bar */
    .pl-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        padding: 10px 18px;
        border-bottom: 1px solid var(--pl-border);
        background: var(--pl-surface);
    }
    .pl-tabs {
        display: inline-flex;
        align-items: center;
        gap: 2px;
        background: #f1f3f6;
        padding: 3px;
        border-radius: 6px;
    }
    .pl-tab-btn {
        border: 0;
        background: transparent;
        color: var(--pl-muted);
        font-size: 12px;
        font-weight: 600;
        padding: 5px 12px;
        border-radius: 4px;
        transition: all 0.12s ease;
        white-space: nowrap;
    }
    .pl-tab-btn:hover {
        color: var(--pl-ink);
    }
    .pl-tab-btn.active {
        background: var(--pl-surface);
        color: var(--pl-ink);
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.08);
    }
    .pl-filters {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: nowrap;
    }
    @media (max-width: 1199px) {
        .pl-filters {
            flex-wrap: wrap;
        }
    }
    .pl-input,
    .pl-select {
        height: 32px;
        font-size: 12.5px;
        color: var(--pl-ink);
        background-color: var(--pl-surface);
        border: 1px solid var(--pl-border);
        border-radius: 6px;
        padding: 0 10px;
        outline: none;
        transition: border-color 0.15s ease;
    }
    .pl-input:focus,
    .pl-select:focus {
        border-color: var(--pl-navy);
    }
    .pl-search-wrap {
        position: relative;
        width: 190px;
    }
    .pl-search-wrap i {
        position: absolute;
        left: 10px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--pl-faint);
        font-size: 11.5px;
        pointer-events: none;
    }
    .pl-search-wrap .pl-input {
        width: 100%;
        padding-left: 28px;
    }
    .pl-select-company { width: 195px; }
    .pl-select-type { width: 110px; }
    .pl-select-year { width: 92px; }
    .pl-btn-icon {
        height: 32px;
        width: 32px;
        border: 1px solid var(--pl-border);
        background: var(--pl-surface);
        color: var(--pl-muted);
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }
    .pl-btn-icon:hover {
        background: #f8fafc;
        color: var(--pl-ink);
        border-color: #c5ced9;
    }

    /* Strip 3: Financial Ledger Table */
    .pl-table-wrap {
        padding: 0;
    }
    #annualTable {
        width: 100% !important;
        margin: 0 !important;
        border-collapse: separate !important;
        border-spacing: 0;
        font-variant-numeric: tabular-nums;
    }
    #annualTable thead th {
        font-size: 11.5px !important;
        font-weight: 600 !important;
        text-transform: none !important;
        letter-spacing: 0 !important;
        color: #334155 !important;
        background: #f8fafc;
        border-top: 0 !important;
        border-right: 1px solid var(--pl-border-soft) !important;
        border-bottom: 1px solid var(--pl-border) !important;
        border-left: 0 !important;
        padding: 7px 14px !important;
        vertical-align: middle !important;
        white-space: nowrap;
    }
    #annualTable thead tr.pl-group-row th {
        font-size: 11px !important;
        font-weight: 700 !important;
        color: #475569 !important;
        background: #f1f5f9 !important;
        padding: 6px 12px !important;
        text-align: center;
        border-bottom: 1px solid var(--pl-border) !important;
    }
    #annualTable thead th.pl-grp-bruto { background: #eff5fb !important; color: var(--pl-navy) !important; }
    #annualTable thead th.pl-grp-pkp { background: #faf6ee !important; color: #7c5200 !important; }
    #annualTable thead th.pl-grp-tax { background: #eef7f1 !important; color: #115e2d !important; }
    #annualTable thead th.pl-grp-final { background: #edf2f7 !important; color: var(--pl-navy) !important; }

    #annualTable tbody td {
        font-size: 12.5px !important;
        color: var(--pl-ink);
        padding: 9px 14px !important;
        border-top: 0 !important;
        border-right: 1px solid var(--pl-border-soft) !important;
        border-bottom: 1px solid var(--pl-border-soft) !important;
        border-left: 0 !important;
        vertical-align: middle !important;
        white-space: nowrap;
        background: var(--pl-surface);
    }
    #annualTable tbody tr:hover td {
        background-color: #f8fafc !important;
    }

    /* Sticky first column (Karyawan) */
    #annualTable thead th.pl-sticky-col,
    #annualTable tbody td:first-child {
        position: sticky;
        left: 0;
        z-index: 3;
        box-shadow: 2px 0 0 rgba(221, 226, 232, 0.9);
    }
    #annualTable thead th.pl-sticky-col {
        z-index: 5;
        background: #f1f5f9 !important;
    }

    .th-formula {
        cursor: help;
        text-decoration: underline dotted #94a3b8;
        text-underline-offset: 3px;
    }
    .pl-zero {
        color: var(--pl-faint);
        font-weight: 400;
    }
    .pl-type-tag {
        display: inline-block;
        font-size: 11px;
        font-weight: 600;
        padding: 2px 8px;
        border-radius: 4px;
        border: 1px solid #bfdbfe;
        color: #1d4ed8;
        background: #eff6ff;
    }
    .pl-type-tag.is-nett {
        border-color: #99f6e4;
        background: #f0fdfa;
        color: #0f766e;
    }
    .pl-status-inline {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        font-weight: 600;
    }
    .pl-status-inline.is-done { color: var(--pl-green); }
    .pl-status-inline.is-pending { color: var(--pl-amber); }
    .pl-col-bruto { background: #f7fafd !important; font-weight: 600; }
    .pl-col-total { background: #f3f7fc !important; color: var(--pl-navy) !important; font-weight: 700; }
    .pl-col-akhir { background: #f4faf6 !important; color: var(--pl-green) !important; font-weight: 700; }
    .bracket-column { text-align: center; font-size: 11px !important; }
    .bracket-date { font-size: 10px; color: #7e8299; font-weight: 400; }

    /* DataTables footer polish */
    .pl-dt-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        padding: 12px 18px;
        border-top: 1px solid var(--pl-border);
        background: #fafbfc;
        font-size: 12px;
        color: var(--pl-muted);
    }
    .pl-dt-footer .dataTables_length label {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin: 0;
    }
    .pl-dt-footer .dataTables_length select {
        height: 28px;
        font-size: 12px;
        padding: 0 8px;
        border: 1px solid var(--pl-border);
        border-radius: 5px;
    }
    .pl-dt-footer .dataTables_info {
        padding: 0 !important;
        margin: 0 !important;
    }
    .pl-dt-footer .pagination {
        margin: 0 !important;
    }

    /* Corporate Modal Styling */
    .pl-modal .modal-content {
        border: 1px solid var(--pl-border);
        border-radius: 10px;
        box-shadow: 0 20px 50px rgba(15, 23, 42, 0.16);
        overflow: hidden;
    }
    .pl-modal .modal-header {
        background: #fafbfc;
        border-bottom: 1px solid var(--pl-border);
        padding: 14px 22px;
    }
    .pl-modal .modal-title {
        font-size: 15.5px;
        font-weight: 700;
        color: var(--pl-ink);
        letter-spacing: -0.01em;
    }
    .pl-modal .modal-body {
        padding: 20px 22px;
        background: var(--pl-surface);
    }
    .pl-modal .modal-footer {
        background: #fafbfc;
        border-top: 1px solid var(--pl-border);
        padding: 10px 22px;
    }
    .pl-detail-identity {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        padding-bottom: 14px;
        margin-bottom: 14px;
        border-bottom: 1px solid var(--pl-border);
    }
    .pl-detail-name {
        font-size: 16px;
        font-weight: 700;
        color: var(--pl-ink);
    }
    .pl-detail-meta {
        font-size: 12px;
        color: var(--pl-muted);
        margin-top: 2px;
    }
    .pl-detail-kpis {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        border: 1px solid var(--pl-border);
        border-radius: 7px;
        overflow: hidden;
        margin-bottom: 18px;
        background: #fafbfc;
    }
    @media (max-width: 767px) {
        .pl-detail-kpis { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    .pl-detail-kpi {
        padding: 11px 14px;
        border-right: 1px solid var(--pl-border);
    }
    .pl-detail-kpi:last-child { border-right: 0; }
    .pl-detail-kpi-label {
        font-size: 11px;
        font-weight: 600;
        color: var(--pl-muted);
        margin-bottom: 3px;
    }
    .pl-detail-kpi-val {
        font-size: 14.5px;
        font-weight: 700;
        color: var(--pl-ink);
        font-variant-numeric: tabular-nums;
    }
    .pl-detail-kpi-sub {
        font-size: 11px;
        margin-top: 2px;
        font-variant-numeric: tabular-nums;
    }
    .pl-section-head {
        font-size: 11.5px;
        font-weight: 700;
        color: var(--pl-navy);
        padding-bottom: 6px;
        margin-bottom: 8px;
        border-bottom: 1px solid var(--pl-border);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .pl-kv-table {
        width: 100%;
        border-collapse: collapse;
        font-variant-numeric: tabular-nums;
        font-size: 12.5px;
    }
    .pl-kv-table td {
        padding: 6px 8px;
        border-bottom: 1px solid var(--pl-border-soft);
        vertical-align: middle;
    }
    .pl-kv-table td:first-child {
        color: var(--pl-muted);
    }
    .pl-kv-table td:last-child {
        text-align: right;
        color: var(--pl-ink);
        font-weight: 500;
        white-space: nowrap;
    }
    .pl-kv-table tr.is-total td {
        background: #f5f8fc;
        color: var(--pl-navy);
        font-weight: 700;
        border-top: 1px solid var(--pl-border);
        border-bottom: 1px solid var(--pl-border);
    }
    .pl-kv-table tr.is-final td {
        background: #f3faf5;
        color: var(--pl-green);
        font-weight: 700;
        border-top: 1px solid var(--pl-border);
        border-bottom: 1px solid var(--pl-border);
    }
    .pl-bracket-table {
        width: 100%;
        border-collapse: collapse;
        border: 1px solid var(--pl-border);
        font-size: 12px;
        font-variant-numeric: tabular-nums;
    }
    .pl-bracket-table th {
        background: #f8fafc;
        color: #334155;
        font-weight: 600;
        padding: 7px 12px;
        border-bottom: 1px solid var(--pl-border);
        border-right: 1px solid var(--pl-border-soft);
    }
    .pl-bracket-table td {
        padding: 7px 12px;
        border-bottom: 1px solid var(--pl-border-soft);
        border-right: 1px solid var(--pl-border-soft);
    }
    .pl-bracket-table tr.is-inactive td {
        color: var(--pl-faint);
    }
    .pl-bracket-table tr.is-total td {
        background: #f5f8fc;
        color: var(--pl-navy);
        font-weight: 700;
        border-top: 1px solid var(--pl-border);
    }
</style>
@endpush

@section('content')
<div class="d-flex flex-column flex-column-fluid">
    <!--begin::Toolbar-->
    <div id="kt_app_toolbar" class="app-toolbar py-3">
        <div id="kt_app_toolbar_container" class="app-container container-fluid">
            <div class="pl-page-header">
                <div>
                    <h1 class="pl-page-title">Perhitungan PPh 21 Tahunan</h1>
                    <div class="pl-page-sub">
                        <a href="{{ route('dashboard.admin') }}" class="text-muted text-hover-primary">Dashboard</a>
                        <span class="mx-1">/</span>
                        <a href="{{ route('payrolls.index') }}" class="text-muted text-hover-primary">Payroll</a>
                        <span class="mx-1">/</span>
                        <span>PPh 21 Tahunan</span>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="pl-btn-ghost" data-bs-toggle="modal" data-bs-target="#formulaGuideModal">
                        <i class="fas fa-book-open text-muted fs-7"></i> Panduan Rumus
                    </button>
                    <a href="{{ route('payrolls.index') }}" class="pl-btn-ghost">
                        <i class="fas fa-arrow-left text-muted fs-7"></i> Kembali
                    </a>
                    <button type="button" class="pl-btn-navy" id="btnCalculateAll" onclick="calculateAll()">
                        <i class="fas fa-calculator fs-7"></i> Hitung Semua
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!--end::Toolbar-->

    <!--begin::Content-->
    <div id="kt_app_content" class="app-content flex-column-fluid">
        <div id="kt_app_content_container" class="app-container container-fluid">

            <!--begin::Unified Ledger Sheet-->
            <div class="pl-sheet">
                <!--begin::Strip 1: Compact Metric Bar-->
                <div class="pl-metric-bar">
                    <div class="pl-metric-item" id="cardFilterPending" onclick="setStatusFilter('pending')" title="Filter data belum dihitung">
                        <span class="pl-metric-dot" style="background: var(--pl-amber);"></span>
                        <span class="pl-metric-label">Pending</span>
                        <span class="pl-metric-val" id="pendingCount">{{ $pendingCount }}</span>
                    </div>
                    <div class="pl-metric-item" id="cardFilterCalculated" onclick="setStatusFilter('calculated')" title="Filter data sudah dihitung">
                        <span class="pl-metric-dot" style="background: var(--pl-green);"></span>
                        <span class="pl-metric-label">Sudah Dihitung</span>
                        <span class="pl-metric-val" id="calculatedCount">{{ $calculatedCount }}</span>
                    </div>
                    <div class="pl-metric-item is-static">
                        <span class="pl-metric-dot" style="background: var(--pl-red);"></span>
                        <span class="pl-metric-label">Gagal</span>
                        <span class="pl-metric-val" id="failedCount">0</span>
                    </div>
                    <div class="pl-metric-note">
                        <i class="fas fa-info-circle fs-7"></i>
                        <span>Data periode akhir tahun (belum dirilis). Arahkan kursor ke judul kolom untuk melihat rumus.</span>
                    </div>
                </div>
                <!--end::Strip 1-->

                <!--begin::Strip 2: Single-Row Filter Bar-->
                <div class="pl-toolbar">
                    <div class="pl-tabs" role="tablist">
                        <button type="button" class="pl-tab-btn active" data-status="" onclick="setStatusFilter('')">Semua</button>
                        <button type="button" class="pl-tab-btn" data-status="pending" onclick="setStatusFilter('pending')">Pending</button>
                        <button type="button" class="pl-tab-btn" data-status="calculated" onclick="setStatusFilter('calculated')">Sudah Dihitung</button>
                    </div>
                    <input type="hidden" id="filter-status" value="">

                    <div class="pl-filters">
                        <div class="pl-search-wrap">
                            <i class="fas fa-search"></i>
                            <input type="text" id="search-annual" class="pl-input" placeholder="Cari karyawan / NIK..." />
                        </div>

                        <select id="filter-company" class="pl-select pl-select-company">
                            <option value="">Semua Perusahaan</option>
                            @foreach($companies as $company)
                                <option value="{{ $company->absen_company_id }}">{{ $company->company_name }}</option>
                            @endforeach
                        </select>

                        <select id="filter-salary-type" class="pl-select pl-select-type">
                            <option value="">Semua Tipe</option>
                            <option value="gross">Gross</option>
                            <option value="nett">Nett</option>
                        </select>

                        <select id="filter-year" class="pl-select pl-select-year">
                            <option value="">Semua Thn</option>
                            @for($y = date('Y'); $y >= date('Y') - 5; $y--)
                                <option value="{{ $y }}" {{ $y == date('Y') ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>

                        <button type="button" class="pl-btn-icon" id="btnResetAnnualFilter" onclick="resetAnnualFilters()" title="Reset filter">
                            <i class="fas fa-undo fs-7"></i>
                        </button>
                    </div>
                </div>
                <!--end::Strip 2-->

                <!--begin::Strip 3: Ledger Table-->
                <div class="pl-table-wrap">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0" id="annualTable">
                            <thead id="table-header">
                                <!-- Header akan di-generate dynamic -->
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
                <!--end::Strip 3-->
            </div>
            <!--end::Unified Ledger Sheet-->
        </div>
    </div>
    <!--end::Content-->
</div>

<!--begin::Modal Detail-->
<div class="modal fade pl-modal" id="modal-detail" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Rincian Perhitungan PPh 21 Tahunan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div id="detail-content"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="pl-btn-ghost" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
<!--end::Modal Detail-->

<!--begin::Modal Progress-->
<div class="modal fade pl-modal" id="progressModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Memproses Perhitungan PPh 21 Tahunan</h5>
            </div>
            <div class="modal-body text-center py-5">
                <div class="spinner-border mb-3" role="status" style="width: 2.5rem; height: 2.5rem; color: var(--pl-navy);">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <div class="fw-semibold fs-6 text-gray-900 mb-1" id="progressText">Memproses data...</div>
                <div class="text-muted fs-7" id="progressDetail">Mohon tunggu</div>

                <div class="progress mt-4" style="height: 10px; background: #edf0f4; border-radius: 99px;">
                    <div class="progress-bar progress-bar-striped progress-bar-animated"
                         id="progressBar"
                         role="progressbar"
                         style="width: 0%; background: var(--pl-navy);">
                        <span id="progressPercent" class="visually-hidden">0%</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--end::Modal Progress-->

<!--begin::Modal Panduan Rumus Kolom-->
<div class="modal fade pl-modal" id="formulaGuideModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Panduan Sumber Kolom &amp; Rumus PPh 21 Tahunan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="fs-7 text-muted mb-4 pb-3" style="border-bottom: 1px solid var(--pl-border);">
                    Semua angka di bawah berasal dari akumulasi 1 tahun (<code>periode_karyawan_masa_jabatans</code>) per kombinasi
                    <strong class="text-gray-800">Tahun + Karyawan + Perusahaan + Tipe Gaji</strong>. Arahkan kursor ke judul kolom di tabel untuk melihat rumusnya secara cepat.
                </div>

                <div class="pl-section-head">1. Komponen Penghasilan Bruto</div>
                <div class="table-responsive mb-5">
                    <table class="pl-bracket-table">
                        <thead>
                            <tr>
                                <th style="width: 22%;">Kolom</th>
                                <th>Sumber dari Tabel <code>payrolls</code> / Rumus</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td class="fw-semibold text-gray-800">Salary</td><td><code>SUM(gaji_pokok + monthly_kpi + rapel)</code></td></tr>
                            <tr><td class="fw-semibold text-gray-800">Overtime</td><td><code>SUM(overtime)</code></td></tr>
                            <tr><td class="fw-semibold text-gray-800">Tunjangan</td><td><code>SUM(insentif_sholat + monthly_bonus + tunjangan_pulsa + tunjangan_kehadiran + tunjangan_transport + tunjangan_lainnya)</code></td></tr>
                            <tr><td class="fw-semibold text-gray-800">Tunj. PPh21 Masa</td><td>Jika <code>Nett</code> &amp; <code>is_last_period = 0</code>: <code>SUM(pph_21)</code> <span class="text-muted">(Gross = 0)</span></td></tr>
                            <tr><td class="fw-semibold text-gray-800">Tunj. PPh21 Akhir</td><td>Jika <code>Nett</code> &amp; <code>is_last_period = 1</code>: <code>SUM(pph_21)</code> <span class="text-muted">(Gross = 0)</span></td></tr>
                            <tr><td class="fw-semibold text-gray-800">Tunj. Asuransi</td><td>Jika <code>Nett</code>: <code>SUM(bpjs_tk_jht_2_percent + bpjs_tk_jp_1_percent + bpjs_kes_1_percent)</code> <span class="text-muted">(Gross = 0)</span></td></tr>
                            <tr><td class="fw-semibold text-gray-800">Natura</td><td><code>SUM(medical_reimbursement)</code></td></tr>
                            <tr><td class="fw-semibold text-gray-800">BPJS Asuransi</td><td><code>SUM(bpjs_tk_jkk_0_24_percent + bpjs_tk_jkm_0_3_percent + bpjs_kes_4_percent)</code></td></tr>
                            <tr><td class="fw-semibold text-gray-800">THR &amp; Bonus</td><td><code>SUM(yearly_bonus + thr + other + glh + lm + lainnya)</code></td></tr>
                            <tr><td class="fw-semibold text-gray-800">CA Kehadiran (&ge; Nov)</td><td><code>SUM(ca_kehadiran)</code> khusus periode <code>&gt;= 2026-11</code> <span class="text-muted">(periode sebelum Nov tidak dihitung; nilai negatif mengurangi bruto)</span></td></tr>
                            <tr class="is-total">
                                <td>Total Bruto</td>
                                <td>
                                    <code>Salary + Overtime + Tunjangan + Natura + Tunj. PPh21 (Masa + Akhir) + Tunj. Asuransi + BPJS Asuransi + THR &amp; Bonus + CA Kehadiran (&ge; Nov)</code>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="pl-section-head">2. Pengurang &amp; Penghasilan Kena Pajak (PKP)</div>
                <div class="table-responsive mb-5">
                    <table class="pl-bracket-table">
                        <thead>
                            <tr>
                                <th style="width: 22%;">Kolom</th>
                                <th>Sumber / Rumus</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td class="fw-semibold text-gray-800">Masa Kerja</td><td><code>COUNT(id)</code> &mdash; jumlah bulan payroll karyawan pada tahun tersebut</td></tr>
                            <tr><td class="fw-semibold text-gray-800">Premi Asuransi</td><td><code>Gross</code>: <code>SUM(bpjs_tenaga_kerja)</code> &nbsp;|&nbsp; <code>Nett</code>: <code>SUM(bpjs_tenaga_kerja - bpjs_tk_jht_2_percent - bpjs_tk_jp_1_percent)</code> <span class="text-muted">(negatif, pengurang PKP)</span></td></tr>
                            <tr><td class="fw-semibold text-gray-800">Biaya Jabatan</td><td><code>ROUND(LEAST(Total Bruto / Masa Kerja, 10.000.000) * 5% * Masa Kerja)</code> <span class="text-muted">(maks Rp 500.000/bulan)</span></td></tr>
                            <tr><td class="fw-semibold text-gray-800">PTKP Status &amp; PTKP</td><td>Diambil dari <code>karyawan_ptkp_histories</code> (sesuai tahun) &rarr; <code>list_ptkps.besaran_ptkp</code></td></tr>
                            <tr class="is-total">
                                <td>PKP</td>
                                <td><code>MAX(0, FLOOR((Total Bruto - Biaya Jabatan + Premi Asuransi - PTKP) / 1000) * 1000)</code> <span class="fw-normal text-muted">(dibulatkan ke bawah ribuan)</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="pl-section-head">3. Perhitungan PPh 21</div>
                <div class="table-responsive">
                    <table class="pl-bracket-table">
                        <thead>
                            <tr>
                                <th style="width: 22%;">Kolom</th>
                                <th>Rumus</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td class="fw-semibold text-gray-800">PKP &amp; Pajak per Bracket</td><td>Pemecahan <strong>PKP</strong> ke lapisan tarif Pasal 17 (<code>pph21_tax_brackets</code>: 5%, 15%, 25%, 30%, 35%)</td></tr>
                            <tr><td class="fw-semibold text-gray-800">PPh 21 Tahunan</td><td>Total penjumlahan <strong>Pajak per Bracket</strong></td></tr>
                            <tr><td class="fw-semibold text-gray-800">PPh 21 Masa</td><td>Total PPh 21 yang sudah dipotong/dibayar pada bulan Jan&ndash;Nov (<code>is_last_period = 0</code>)</td></tr>
                            <tr>
                                <td class="fw-semibold text-gray-800">Selisih PPh 21</td>
                                <td><code>PPh 21 Tahunan - PPh 21 Masa</code> <span class="text-muted">(nilai asli tanpa di-0-kan; angka minus = Lebih Bayar)</span></td>
                            </tr>
                            <tr class="is-total">
                                <td>PPh 21 Akhir</td>
                                <td><code>MAX(0, PPh 21 Tahunan - PPh 21 Masa)</code> <span class="fw-normal text-muted">(di-0-kan jika lebih bayar, disimpan ke periode akhir)</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="pl-btn-ghost" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
<!--end::Modal Panduan Rumus Kolom-->
@endsection

@push('scripts')
<script>
"use strict";

let table;
let currentBrackets = @json($bracketHeaders);

// ✅ Generate header 2-lapis yang terkelompok rapi (tanpa ruang kosong tinggi)
function generateTableHeader(brackets) {
    let html = `
        <!-- Row 1: Group headers -->
        <tr class="pl-group-row">
            <th rowspan="2" class="pl-sticky-col text-start" style="min-width:190px;">Karyawan</th>
            <th colspan="3">Identitas</th>
            <th colspan="11" class="pl-grp-bruto">Komponen Penghasilan Bruto</th>
            <th colspan="6" class="pl-grp-pkp">Pengurang &amp; PKP</th>
            <th colspan="${brackets.length}" class="pl-grp-pkp">PKP per Bracket</th>
            <th colspan="${brackets.length}" class="pl-grp-tax">Pajak per Bracket</th>
            <th colspan="6" class="pl-grp-final">Hasil PPh 21</th>
        </tr>
        <!-- Row 2: Column labels -->
        <tr>
            <th style="min-width:170px;">Perusahaan</th>
            <th class="text-center" style="min-width:75px;">Tahun</th>
            <th class="text-center" style="min-width:75px;">Tipe</th>
            <th class="text-end th-formula" title="SUM(gaji_pokok + monthly_kpi + rapel)">Salary</th>
            <th class="text-end th-formula" title="SUM(overtime)">Overtime</th>
            <th class="text-end th-formula" title="SUM(insentif_sholat + monthly_bonus + tunjangan_pulsa + tunjangan_kehadiran + tunjangan_transport + tunjangan_lainnya)">Tunjangan</th>
            <th class="text-end th-formula" title="Khusus Nett &amp; is_last_period = 0: SUM(pph_21). Gross = 0">Tunj. PPh21 Masa</th>
            <th class="text-end th-formula" title="Khusus Nett &amp; is_last_period = 1: SUM(pph_21). Gross = 0">Tunj. PPh21 Akhir</th>
            <th class="text-end th-formula" title="Khusus Nett: SUM(bpjs_tk_jht_2_percent + bpjs_tk_jp_1_percent + bpjs_kes_1_percent). Gross = 0">Tunj. Asuransi</th>
            <th class="text-end th-formula" title="SUM(medical_reimbursement)">Natura</th>
            <th class="text-end th-formula" title="SUM(bpjs_tk_jkk_0_24_percent + bpjs_tk_jkm_0_3_percent + bpjs_kes_4_percent)">BPJS Asuransi</th>
            <th class="text-end th-formula" title="SUM(yearly_bonus + thr + other + glh + lm + lainnya)">THR &amp; Bonus</th>
            <th class="text-end th-formula" title="SUM(ca_kehadiran) khusus periode &gt;= 2026-11 (periode sebelum Nov tidak dihitung; nilai negatif mengurangi Total Bruto)">CA Kehadiran</th>
            <th class="text-end pl-grp-bruto th-formula" title="Salary + Overtime + Tunjangan + Natura + Tunj PPh21 (Masa+Akhir) + Tunj Asuransi + BPJS Asuransi + THR &amp; Bonus + CA Kehadiran (&gt;= 2026-11)">Total Bruto</th>
            <th class="text-center th-formula" title="COUNT(id) — jumlah bulan payroll dalam tahun berjalan">Masa Kerja</th>
            <th class="text-end th-formula" title="Gross: SUM(bpjs_tenaga_kerja) | Nett: SUM(bpjs_tenaga_kerja - bpjs_tk_jht_2_percent - bpjs_tk_jp_1_percent) — pengurang PKP">Premi Asuransi</th>
            <th class="text-end th-formula" title="ROUND(LEAST(Total Bruto / Masa Kerja, 10.000.000) * 5% * Masa Kerja) — maks Rp 500.000/bulan">Biaya Jabatan</th>
            <th class="text-center th-formula" title="Status PTKP karyawan pada tahun berjalan (karyawan_ptkp_histories)">PTKP Status</th>
            <th class="text-end th-formula" title="Besaran PTKP tahunan sesuai status PTKP (list_ptkps.besaran_ptkp)">PTKP</th>
            <th class="text-end pl-grp-pkp th-formula" title="MAX(0, FLOOR((Total Bruto - Biaya Jabatan + Premi Asuransi - PTKP) / 1000) * 1000)">PKP</th>
    `;

    // PKP Bracket Columns
    brackets.forEach(bracket => {
        html += `
            <th class="bracket-column pl-grp-pkp" title="Berlaku: ${bracket.effective_start_date} - ${bracket.effective_end_date}">
                ${bracket.rate_percent}%<br/>
                <span class="bracket-date">${bracket.max_label}</span>
            </th>
        `;
    });

    // Tax Bracket Columns
    brackets.forEach(bracket => {
        html += `
            <th class="bracket-column pl-grp-tax" title="Berlaku: ${bracket.effective_start_date} - ${bracket.effective_end_date}">
                ${bracket.rate_percent}%<br/>
                <span class="bracket-date">${bracket.max_label}</span>
            </th>
        `;
    });

    html += `
            <th class="text-end pl-grp-final th-formula" title="Total Pajak per Bracket (tarif progresif Pasal 17 dari PKP)">PPh 21 Tahunan</th>
            <th class="text-end th-formula" title="Total PPh 21 yang sudah dipotong/dibayar pada bulan Jan-Nov (is_last_period = 0)">PPh 21 Masa</th>
            <th class="text-end th-formula" title="PPh 21 Tahunan - PPh 21 Masa (nilai asli tanpa di-0-kan; minus = Lebih Bayar)">Selisih PPh 21</th>
            <th class="text-end pl-grp-tax th-formula" title="MAX(0, PPh 21 Tahunan - PPh 21 Masa) — disimpan ke periode akhir (is_last_period = 1)">PPh 21 Akhir</th>
            <th class="text-center">Status</th>
            <th class="text-center">Aksi</th>
        </tr>
    `;

    return html;
}

// ✅ Generate columns berdasarkan bracket
function generateColumns(brackets) {
    let columns = [
        // 1. Karyawan
        { 
            data: 'karyawan_nama',
            name: 'k.nama_lengkap',
            render: function(data, type, row) {
                return `
                    <div class="d-flex flex-column">
                        <span class="text-gray-800 mb-1">${data}</span>
                        <span class="text-muted fw-semibold text-muted d-block fs-7">
                            NIK: ${row.karyawan_nik || '-'}
                        </span>
                    </div>
                `;
            }
        },
        // 2. Company
        { data: 'company_name', name: 'c.company_name' },
        // 3. Periode
        { 
            data: 'periode',
            className: 'text-center'
        },
        // 4. Salary Type
        { 
            data: 'salary_type',
            className: 'text-center',
            render: function(data) {
                return data === 'gross' 
                    ? '<span class="pl-type-tag">Gross</span>'
                    : '<span class="pl-type-tag is-nett">Nett</span>';
            }
        },
        // 5. Salary
        { 
            data: 'salary',
            className: 'text-end',
            render: formatRupiahCell
        },
        // 6. Overtime
        { 
            data: 'overtime',
            className: 'text-end',
            render: formatRupiahCell
        },
        // 7. Tunjangan
        { 
            data: 'tunjangan',
            className: 'text-end',
            render: formatRupiahCell
        },
        // 8. Tunj PPh21 Masa
        { 
            data: 'tunj_pph_21',
            className: 'text-end',
            render: formatRupiahCell
        },
        // 9. Tunj PPh21 Akhir
        { 
            data: 'tunj_pph21_akhir',
            className: 'text-end',
            render: formatRupiahCell
        },
        // 10. Tunj Asuransi
        { 
            data: 'tunjangan_asuransi',
            className: 'text-end',
            render: formatRupiahCell
        },
        // 11. Natura
        { 
            data: 'natura',
            className: 'text-end',
            render: formatRupiahCell
        },
        // 12. BPJS Asuransi
        { 
            data: 'bpjs_asuransi',
            className: 'text-end',
            render: formatRupiahCell
        },
        // 13. THR & Bonus
        { 
            data: 'thr_bonus',
            className: 'text-end',
            render: formatRupiahCell
        },
        // 13b. CA Kehadiran (>= 2026-11)
        { 
            data: 'ca_kehadiran',
            className: 'text-end',
            render: function(data) {
                const val = Number(data || 0);
                if (val === 0) return '<span class="pl-zero">Rp 0</span>';
                if (val < 0) {
                    return `<span style="color:var(--pl-red); font-weight:600;">${formatRupiah(val)}</span>`;
                }
                return formatRupiah(val);
            }
        },
        // 14. Total Bruto
        { 
            data: 'total_bruto',
            className: 'text-end pl-col-bruto',
            render: formatRupiahCell
        },
        // 15. Masa Jabatan
        { 
            data: 'masa_jabatan',
            className: 'text-center',
            render: function(data) {
                return `${data} bln`;
            }
        },
        // 16. Premi Asuransi
        { 
            data: 'premi_asuransi',
            className: 'text-end',
            render: formatRupiahCell
        },
        // 17. Biaya Jabatan
        { 
            data: 'biaya_jabatan',
            className: 'text-end',
            render: formatRupiahCell
        },
        { 
            data: 'status',
            className: 'text-center',
            render: function(data, type, row) {
                return `${row.status || '-'}`;
            }
        },
        // 20. PTKP
        { 
            data: 'besaran_ptkp',
            className: 'text-end',
            render: formatRupiahCell
        },
        // 21. PKP
        { 
            data: 'pkp',
            className: 'text-end fw-semibold',
            render: formatRupiahCell
        }
    ];
    
    // 22-26. PKP Brackets (dinamis)
    brackets.forEach((bracket) => {
        columns.push({
            data: `bracket_${bracket.order_index}_pkp`,
            className: 'text-end',
            orderable: false,
            searchable: false,
            render: function(data) {
                return data > 0 ? formatRupiah(data) : '<span class="pl-zero">-</span>';
            },
            defaultContent: '<span class="pl-zero">-</span>'
        });
    });
    
    // 27-31. Tax Brackets (dinamis)
    brackets.forEach((bracket) => {
        columns.push({
            data: `bracket_${bracket.order_index}_pph21`,
            className: 'text-end',
            orderable: false,
            searchable: false,
            render: function(data) {
                return data > 0 ? formatRupiah(data) : '<span class="pl-zero">-</span>';
            },
            defaultContent: '<span class="pl-zero">-</span>'
        });
    });
    
    // 32. PPh21 Tahunan
    columns.push({
        data: 'pph21_tahunan',
        className: 'text-center total-column',
        orderable: false,
        searchable: false,
        render: function(data) {
            return `<strong>${formatRupiah(data)}</strong>`;
        }
    });
    
    // 33. PPh21 Masa
    columns.push({
        data: 'pph21_masa',
        className: 'text-end',
        render: formatRupiahCell
    });
    
    // 33b. Selisih PPh21 (Asli, tampilkan minus jika lebih bayar)
    columns.push({
        data: 'pph21_selisih',
        className: 'text-end fw-semibold',
        orderable: false,
        searchable: false,
        render: function(data) {
            const val = Number(data || 0);
            if (val === 0) return '<span class="pl-zero">Rp 0</span>';
            if (val < 0) {
                return `<span style="color:var(--pl-red); font-weight:600;">${formatRupiah(val)}</span>`;
            }
            return formatRupiah(val);
        }
    });

    // 34. PPh21 Akhir
    columns.push({
        data: 'pph21_akhir',
        className: 'text-end pl-col-akhir',
        orderable: false,
        searchable: false,
        render: function(data) {
            return formatRupiahCell(data);
        }
    });
    
    // 35. Status (Pending/Sudah Dihitung)
    columns.push({
        data: 'calc_status',
        className: 'text-center',
        orderable: false,
        searchable: false,
        render: function(data) {
            if (data === 'calculated') {
                return '<span class="pl-status-inline is-done"><span class="pl-metric-dot" style="background:var(--pl-green);"></span>Sudah Dihitung</span>';
            }
            return '<span class="pl-status-inline is-pending"><span class="pl-metric-dot" style="background:var(--pl-amber);"></span>Pending</span>';
        }
    });
    
    // 36. Aksi
    columns.push({
        data: 'action',
        className: 'text-center',
        orderable: false,
        searchable: false
    });
    
    return columns;
}

$(document).ready(function() {
    // Generate initial header
    $('#table-header').html(generateTableHeader(currentBrackets));
    
    // Initialize DataTable
    initializeDataTable();
    
    // ✅ Filter year handler - update header
    $('#filter-year').change(function() {
        const year = $(this).val() || new Date().getFullYear();
        
        Swal.fire({
            title: 'Memuat Bracket...',
            text: 'Mohon tunggu sebentar',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
        
        $.ajax({
            url: "{{ route('payrolls.calculate-annual.bracket-headers') }}",
            data: { year: year },
            success: function(brackets) {
                currentBrackets = brackets;
                
                if (table) {
                    table.destroy();
                    table = null;
                }
                
                $('#annualTable').empty().html(`
                    <thead id="table-header"></thead>
                    <tbody class="text-gray-600 fw-semibold"></tbody>
                `);
                
                $('#table-header').html(generateTableHeader(brackets));
                initializeDataTable();
                
                Swal.close();
            },
            error: function() {
                Swal.fire('Error', 'Gagal memuat data bracket', 'error');
                initializeDataTable();
            }
        });
    });
    
    // Filter perusahaan & tipe gaji
    $('#filter-company, #filter-salary-type').on('change', function() {
        if (table) {
            table.ajax.reload();
        }
    });

    // Quick search input
    let searchTimer;
    $('#search-annual').on('keyup', function() {
        clearTimeout(searchTimer);
        const val = this.value;
        searchTimer = setTimeout(function() {
            if (table) {
                table.search(val).draw();
            }
        }, 300);
    });

    // View detail handler
    $(document).on('click', '.view-detail', function(e) {
        e.preventDefault();
        const karyawanId = $(this).data('karyawan-id');
        const companyId = $(this).data('company-id');
        const salaryType = $(this).data('salary-type');
        const periode = $(this).data('periode');
        
        showDetail(karyawanId, companyId, salaryType, periode);
    });
});

function initializeDataTable() {
    const columns = generateColumns(currentBrackets);
    
    table = $('#annualTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('payrolls.calculate-annual.datatable') }}",
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            data: function(d) {
                d.year = $('#filter-year').val();
                d.company_id = $('#filter-company').val();
                d.salary_type = $('#filter-salary-type').val();
                d.status_filter = $('#filter-status').val();
            },
            dataSrc: function(json) {
                if (json.summary) {
                    $('#pendingCount').text(json.summary.pending);
                    $('#calculatedCount').text(json.summary.calculated);
                }
                return json.data;
            }
        },
        columns: columns,
        order: [[2, 'desc']],
        pageLength: 25,
        lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
        scrollX: true,
        dom: 'rt<"pl-dt-footer"<"d-flex align-items-center gap-4"li>p>',
        language: {
            processing: '<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>',
            emptyTable: "Tidak ada data pending perhitungan",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
            lengthMenu: "Tampilkan _MENU_ data",
            paginate: {
                first: "Pertama",
                last: "Terakhir",
                next: "Selanjutnya",
                previous: "Sebelumnya"
            }
        }
    });
}

function setStatusFilter(status) {
    $('#filter-status').val(status);

    // Sync active state pada tabs
    $('.pl-tab-btn').removeClass('active');
    $('.pl-tab-btn[data-status="' + status + '"]').addClass('active');

    // Sync highlight pada metric bar
    $('#cardFilterPending').toggleClass('is-active', status === 'pending');
    $('#cardFilterCalculated').toggleClass('is-active', status === 'calculated');

    if (table) {
        table.ajax.reload();
    }
}

function resetAnnualFilters() {
    $('#search-annual').val('');
    $('#filter-company').val('');
    $('#filter-salary-type').val('');
    $('#filter-status').val('');
    $('.pl-tab-btn').removeClass('active');
    $('.pl-tab-btn[data-status=""]').addClass('active');
    $('#cardFilterPending, #cardFilterCalculated').removeClass('is-active');

    if (table) {
        table.search('').ajax.reload();
    }
}

function calculateAll() {
    Swal.fire({
        title: 'Konfirmasi',
        html: 'Hitung PPh21 Tahunan untuk semua data pending?<br><small class="text-muted">Proses ini akan menghitung PPh21 akhir tahun berdasarkan PKP tahunan.</small>',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, Hitung Semua',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#009ef7',
        cancelButtonColor: '#f1416c'
    }).then((result) => {
        if (result.isConfirmed) {
            executeCalculation();
        }
    });
}

function executeCalculation() {
    $('#progressModal').modal('show');
    $('#progressText').text('Menghitung PPh21 Tahunan...');
    $('#progressDetail').text('Mohon tunggu');
    $('#progressBar').css('width', '0%');
    $('#progressPercent').text('0%');
    
    let progress = 0;
    const progressInterval = setInterval(function() {
        progress += Math.random() * 15;
        if (progress > 90) {
            progress = 90;
            clearInterval(progressInterval);
        }
        updateProgress(progress);
    }, 300);
    
    $.ajax({
        url: "{{ route('payrolls.calculate-annual.process') }}",
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        success: function(response) {
            clearInterval(progressInterval);
            updateProgress(100);
            
            setTimeout(function() {
                $('#progressModal').modal('hide');
                
                if (response.success) {
                    const results = response.results;
                    
                    let skipInfo = '';
                    if (results.skipped > 0) {
                        skipInfo = `
                            <tr class="table-warning">
                                <td>Di-skip (sudah dihitung)</td>
                                <td class="text-end"><strong>${results.skipped}</strong> data</td>
                            </tr>
                        `;
                    }
                    
                    Swal.fire({
                        icon: results.failed > 0 ? 'warning' : 'success',
                        title: 'Perhitungan Selesai',
                        html: `
                            <div class="text-start">
                                <table class="table table-sm">
                                    <tr class="table-success">
                                        <td>Berhasil Dihitung</td>
                                        <td class="text-end"><strong>${results.success}</strong> data</td>
                                    </tr>
                                    ${skipInfo}
                                    <tr class="table-danger">
                                        <td>Gagal</td>
                                        <td class="text-end"><strong>${results.failed}</strong> data</td>
                                    </tr>
                                    <tr class="fw-bold border-top">
                                        <td>Total Diproses</td>
                                        <td class="text-end">${results.total} data</td>
                                    </tr>
                                </table>
                                ${results.skipped > 0 ? '<small class="text-muted">*Data yang di-skip sudah dihitung oleh proses lain (race condition avoided)</small>' : ''}
                            </div>
                        `,
                        confirmButtonText: 'OK'
                    }).then(() => {
                        $('#calculatedCount').text(results.success);
                        $('#failedCount').text(results.failed);
                        
                        if (table) {
                            table.ajax.reload();
                        }
                        
                        if (results.success > 0) {
                            Swal.fire({
                                title: 'Perhitungan Selesai',
                                html: 'PPh21 Tahunan berhasil dihitung. Kembali ke halaman Payroll?',
                                icon: 'success',
                                showCancelButton: true,
                                confirmButtonText: 'Ya, Kembali ke Payroll',
                                cancelButtonText: 'Tetap di Sini'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    window.location.href = "{{ route('payrolls.index') }}";
                                }
                            });
                        }
                    });
                } else {
                    Swal.fire('Error', response.message, 'error');
                }
            }, 500);
        },
        error: function(xhr) {
            clearInterval(progressInterval);
            $('#progressModal').modal('hide');
            const error = xhr.responseJSON?.message || 'Error menghitung PPh21';
            Swal.fire('Error', error, 'error');
        }
    });
}

function updateProgress(percent) {
    percent = Math.min(100, Math.max(0, percent));
    $('#progressBar').css('width', percent + '%');
    $('#progressPercent').text(Math.round(percent) + '%');
    
    if (percent < 30) {
        $('#progressDetail').text('Mengambil data dari view tahunan');
    } else if (percent < 60) {
        $('#progressDetail').text('Menghitung PPh21 menggunakan bracket');
    } else if (percent < 90) {
        $('#progressDetail').text('Menghitung PPh21 akhir');
    } else {
        $('#progressDetail').text('Menyimpan hasil perhitungan');
    }
}
function showDetail(karyawanId, companyId, salaryType, periode) {
    $.ajax({
        url: "{{ route('payrolls.calculate-annual.detail') }}",
        data: { 
            karyawan_id: karyawanId,
            company_id: companyId,
            salary_type: salaryType,
            periode: periode
        },
        success: function(data) {
            const selisihVal = Number(data.pph21_selisih || 0);
            const periodLabel = data.period_date
                ? new Date(data.period_date).toLocaleDateString('id-ID', { year: 'numeric', month: 'long' })
                : '-';
            const typeTag = data.salary_type === 'nett'
                ? '<span class="pl-type-tag is-nett">Nett</span>'
                : '<span class="pl-type-tag">Gross</span>';

            let html = `
                <div class="pl-detail-identity">
                    <div>
                        <div class="pl-detail-name">${data.karyawan_nama}</div>
                        <div class="pl-detail-meta">
                            ${data.company_name || '-'} &bull; NIK: ${data.karyawan_nik || '-'} &bull; Tahun ${data.periode} (${data.masa_jabatan} bulan)
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        ${typeTag}
                        <span class="pl-type-tag">PTKP ${data.status || '-'}</span>
                    </div>
                </div>

                <div class="pl-detail-kpis">
                    <div class="pl-detail-kpi">
                        <div class="pl-detail-kpi-label">Total Bruto</div>
                        <div class="pl-detail-kpi-val">${formatRupiah(data.total_bruto)}</div>
                    </div>
                    <div class="pl-detail-kpi">
                        <div class="pl-detail-kpi-label">PKP Setahun</div>
                        <div class="pl-detail-kpi-val">${formatRupiah(data.pkp)}</div>
                    </div>
                    <div class="pl-detail-kpi">
                        <div class="pl-detail-kpi-label">PPh 21 Tahunan</div>
                        <div class="pl-detail-kpi-val" style="color: var(--pl-navy);">${formatRupiah(data.pph21_tahunan)}</div>
                        <div class="pl-detail-kpi-sub text-muted">Masa Jan&ndash;Nov: ${formatRupiah(data.pph21_masa)}</div>
                    </div>
                    <div class="pl-detail-kpi">
                        <div class="pl-detail-kpi-label">PPh 21 Akhir</div>
                        <div class="pl-detail-kpi-val" style="color: var(--pl-green);">${formatRupiah(data.pph21_akhir)}</div>
                        <div class="pl-detail-kpi-sub" style="color: ${selisihVal < 0 ? 'var(--pl-red)' : 'var(--pl-muted)'};">
                            Selisih: ${formatRupiah(selisihVal)}${selisihVal < 0 ? ' (Lebih Bayar)' : ''}
                        </div>
                    </div>
                </div>

                <div class="row g-4 mb-5">
                    <div class="col-md-6">
                        <div class="pl-section-head"><span>Komponen Penghasilan Bruto</span></div>
                        <table class="pl-kv-table">
                            <tr><td>Salary (Pokok + KPI + Rapel)</td><td>${formatRupiahCell(data.salary)}</td></tr>
                            <tr><td>Overtime</td><td>${formatRupiahCell(data.overtime)}</td></tr>
                            <tr><td>Tunjangan</td><td>${formatRupiahCell(data.tunjangan)}</td></tr>
                            <tr><td>Tunj. PPh 21 Masa</td><td>${formatRupiahCell(data.tunj_pph_21)}</td></tr>
                            <tr><td>Tunj. PPh 21 Akhir</td><td>${formatRupiahCell(data.tunj_pph21_akhir)}</td></tr>
                            <tr><td>Tunjangan Asuransi</td><td>${formatRupiahCell(data.tunjangan_asuransi)}</td></tr>
                            <tr><td>Natura (Medical)</td><td>${formatRupiahCell(data.natura)}</td></tr>
                            <tr><td>BPJS Asuransi</td><td>${formatRupiahCell(data.bpjs_asuransi)}</td></tr>
                            <tr><td>THR &amp; Bonus</td><td>${formatRupiahCell(data.thr_bonus)}</td></tr>
                            <tr>
                                <td>CA Kehadiran (&ge; Nov)</td>
                                <td style="${Number(data.ca_kehadiran || 0) < 0 ? 'color:var(--pl-red); font-weight:600;' : ''}">${formatRupiahCell(data.ca_kehadiran)}</td>
                            </tr>
                            <tr class="is-total"><td>Total Bruto</td><td>${formatRupiah(data.total_bruto)}</td></tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <div class="pl-section-head"><span>Pengurang, PKP &amp; Rekap Pajak</span></div>
                        <table class="pl-kv-table">
                            <tr><td>Masa Kerja</td><td>${data.masa_jabatan} bulan</td></tr>
                            <tr><td>Premi Asuransi</td><td>${formatRupiahCell(data.premi_asuransi)}</td></tr>
                            <tr><td>Biaya Jabatan (5%)</td><td>${formatRupiahCell(data.biaya_jabatan)}</td></tr>
                            <tr><td>PTKP (${data.status || '-'})</td><td>${formatRupiahCell(data.besaran_ptkp)}</td></tr>
                            <tr class="is-total"><td>Penghasilan Kena Pajak (PKP)</td><td>${formatRupiah(data.pkp)}</td></tr>
                            <tr><td>PPh 21 Tahunan (Pasal 17)</td><td class="fw-semibold">${formatRupiah(data.pph21_tahunan)}</td></tr>
                            <tr><td>PPh 21 Masa (Jan&ndash;Nov)</td><td>${formatRupiahCell(data.pph21_masa)}</td></tr>
                            <tr>
                                <td>Selisih (Lebih / Kurang Bayar)</td>
                                <td style="${selisihVal < 0 ? 'color:var(--pl-red); font-weight:700;' : 'font-weight:600;'}">${formatRupiah(selisihVal)}</td>
                            </tr>
                            <tr class="is-final"><td>PPh 21 Akhir (Disimpan)</td><td>${formatRupiah(data.pph21_akhir)}</td></tr>
                        </table>
                    </div>
                </div>

                <div class="pl-section-head">
                    <span>Breakdown Tarif Progresif Pasal 17</span>
                    <span class="fw-normal text-muted">Berlaku: ${periodLabel}</span>
                </div>
                <div class="table-responsive">
                    <table class="pl-bracket-table">
                        <thead>
                            <tr>
                                <th>Lapisan PKP</th>
                                <th class="text-end">PKP Terkena</th>
                                <th class="text-center">Tarif</th>
                                <th class="text-end">PPh 21</th>
                                <th class="text-center">Masa Berlaku</th>
                            </tr>
                        </thead>
                        <tbody>
            `;

            data.bracket_details.forEach((bracket) => {
                const startDate = bracket.effective_start_date ? new Date(bracket.effective_start_date).toLocaleDateString('id-ID', { year: 'numeric', month: 'short' }) : '-';
                const endDate = bracket.effective_end_date ? new Date(bracket.effective_end_date).toLocaleDateString('id-ID', { year: 'numeric', month: 'short' }) : 'Sekarang';
                const active = bracket.pkp_in_bracket > 0;

                html += `
                    <tr class="${active ? '' : 'is-inactive'}">
                        <td>${bracket.description || `Bracket ${bracket.order_index}`}</td>
                        <td class="text-end">${active ? formatRupiah(bracket.pkp_in_bracket) : '-'}</td>
                        <td class="text-center">${bracket.rate_percent}%</td>
                        <td class="text-end ${active ? 'fw-semibold' : ''}">${active ? formatRupiah(bracket.pph21_in_bracket) : '-'}</td>
                        <td class="text-center text-muted">${startDate} &ndash; ${endDate}</td>
                    </tr>
                `;
            });

            html += `
                            <tr class="is-total">
                                <td colspan="3">Total PPh 21 Tahunan</td>
                                <td class="text-end">${formatRupiah(data.pph21_tahunan)}</td>
                                <td></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            `;

            $('#detail-content').html(html);
            $('#modal-detail').modal('show');
        },
        error: function() {
            Swal.fire('Error', 'Gagal memuat detail', 'error');
        }
    });
}

function formatRupiah(amount) {
    if (amount === 0 || amount === null || amount === undefined) return 'Rp 0';
    return 'Rp ' + Number(amount).toLocaleString('id-ID');
}

function formatRupiahCell(amount) {
    const val = Number(amount || 0);
    if (val === 0) return '<span class="pl-zero">Rp 0</span>';
    return 'Rp ' + val.toLocaleString('id-ID');
}
</script>
@endpush