@extends('layouts.master')

@section('title', 'Payroll Management')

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
        text-decoration: none;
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
    .pl-btn-danger-soft {
        background: #fef2f2;
        color: var(--pl-red);
        border: 1px solid #fecaca;
        font-size: 12.5px;
        font-weight: 600;
        padding: 6px 12px;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: background 0.15s ease;
    }
    .pl-btn-danger-soft:hover {
        background: #fee2e2;
        color: #991b1b;
    }
    .pl-btn-success-solid {
        background: var(--pl-green);
        color: #ffffff;
        border: 1px solid var(--pl-green);
        font-size: 12.5px;
        font-weight: 600;
        padding: 6px 12px;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .pl-btn-success-solid:hover {
        background: #0d4f20;
        color: #ffffff;
    }

    /* Unified Ledger Sheet */
    .pl-sheet {
        background: var(--pl-surface);
        border: 1px solid var(--pl-border);
        border-radius: 8px;
        overflow: hidden;
    }

    /* Strip 1: Metric & Stats Filter Bar */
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
        padding: 11px 18px;
        border-right: 1px solid var(--pl-border);
        user-select: none;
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
    .pl-stats-filter {
        margin-left: auto;
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 7px 16px;
        flex-wrap: wrap;
    }
    .pl-stats-filter-label {
        font-size: 11.5px;
        font-weight: 600;
        color: var(--pl-muted);
    }

    /* Strip 2: Clean Underline Tab Bar */
    .pl-tab-bar {
        display: flex;
        align-items: center;
        gap: 4px;
        padding: 0 18px;
        border-bottom: 1px solid var(--pl-border);
        background: var(--pl-surface);
        margin: 0;
        list-style: none;
    }
    .pl-tab-bar .nav-link {
        border: 0 !important;
        border-bottom: 2px solid transparent !important;
        border-radius: 0 !important;
        background: transparent !important;
        color: var(--pl-muted) !important;
        font-size: 13px;
        font-weight: 600;
        padding: 11px 14px;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-bottom: -1px;
        transition: color 0.15s ease, border-color 0.15s ease;
    }
    .pl-tab-bar .nav-link:hover {
        color: var(--pl-ink) !important;
    }
    .pl-tab-bar .nav-link.active {
        color: var(--pl-navy) !important;
        border-bottom-color: var(--pl-navy) !important;
    }
    .pl-tab-count {
        font-size: 11px;
        font-weight: 600;
        padding: 1px 7px;
        border-radius: 99px;
        background: #eef1f5;
        color: var(--pl-muted);
        font-variant-numeric: tabular-nums;
    }
    .pl-tab-bar .nav-link.active .pl-tab-count {
        background: #e3ecf5;
        color: var(--pl-navy);
    }

    /* Toolbar inside each tab */
    .pl-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
        padding: 10px 18px;
        border-bottom: 1px solid var(--pl-border);
        background: var(--pl-surface);
    }
    .pl-filters {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .pl-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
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
        width: 210px;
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
    .pl-check-inline {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        font-weight: 500;
        color: var(--pl-muted);
        padding: 0 4px;
        margin: 0;
        cursor: pointer;
    }
    .pl-check-inline input {
        cursor: pointer;
    }

    /* Ledger Table & Subtle Grouped Thead Tints */
    .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    #payrollTablePending,
    #payrollTableReleased,
    #payrollTableReleasedSlip {
        width: 100% !important;
        margin: 0 !important;
        border-collapse: separate !important;
        border-spacing: 0;
        font-variant-numeric: tabular-nums;
    }
    #payrollTablePending thead th,
    #payrollTableReleased thead th,
    #payrollTableReleasedSlip thead th {
        font-size: 11px !important;
        font-weight: 600 !important;
        color: #334155 !important;
        background: #f8fafc;
        border-top: 0 !important;
        border-right: 1px solid var(--pl-border-soft) !important;
        border-bottom: 1px solid var(--pl-border) !important;
        border-left: 0 !important;
        padding: 7px 10px !important;
        line-height: 1.25 !important;
        vertical-align: middle !important;
        white-space: nowrap;
    }
    #payrollTablePending thead tr:first-child th,
    #payrollTableReleased thead tr:first-child th,
    #payrollTableReleasedSlip thead tr:first-child th {
        background: #f1f5f9;
        font-weight: 700 !important;
    }

    /* Restrained corporate group tints for thead */
    th.pl-th-insentif  { background: #faf6ee !important; color: #7c5200 !important; }
    th.pl-th-allowance { background: #eff6fb !important; color: #1b4965 !important; }
    th.pl-th-yearly    { background: #eff7f2 !important; color: #165b33 !important; }
    th.pl-th-potongan  { background: #fdf2f2 !important; color: #991b1b !important; }
    th.pl-th-bpjstk    { background: #f1f3fa !important; color: #334173 !important; }
    th.pl-th-bpjskes   { background: #eff8f7 !important; color: #115e59 !important; }
    th.pl-th-lainnya   { background: #f4f4f5 !important; color: #3f3f46 !important; }
    th.pl-th-summary   { background: #edf2f7 !important; color: var(--pl-navy) !important; }

    #payrollTablePending tbody td,
    #payrollTableReleased tbody td,
    #payrollTableReleasedSlip tbody td {
        font-size: 12px !important;
        color: var(--pl-ink);
        padding: 8px 10px !important;
        line-height: 1.25 !important;
        border-top: 0 !important;
        border-right: 1px solid var(--pl-border-soft) !important;
        border-bottom: 1px solid var(--pl-border-soft) !important;
        border-left: 0 !important;
        vertical-align: middle !important;
        white-space: nowrap;
        background: var(--pl-surface);
    }
    #payrollTablePending tbody tr:hover td,
    #payrollTableReleased tbody tr:hover td,
    #payrollTableReleasedSlip tbody tr:hover td {
        background-color: #f8fafc !important;
    }
    #payrollTablePending tbody tr.table-success td,
    #payrollTableReleased tbody tr.table-success td,
    #payrollTableReleasedSlip tbody tr.table-success td {
        background-color: #f3faf5 !important;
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

    /* DataTables footer polish */
    .pl-dt-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        padding: 10px 18px;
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
    .pl-dt-footer .dataTables_info { padding: 0 !important; margin: 0 !important; }
    .pl-dt-footer .pagination { margin: 0 !important; }

    /* Corporate Modals */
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
    .pl-modal .modal-body {
        padding: 18px 20px;
        background: var(--pl-surface);
        font-size: 13px;
        color: var(--pl-ink);
    }
    .pl-modal .modal-footer {
        background: #fafbfc;
        border-top: 1px solid var(--pl-border);
        padding: 10px 20px;
    }
    .pl-modal-notice {
        border-radius: 6px;
        padding: 10px 12px;
        font-size: 12.5px;
        margin-bottom: 14px;
        border: 1px solid var(--pl-border);
        background: #f8fafc;
        color: #334155;
    }
    .pl-modal-notice.is-warn {
        background: #fffbeb;
        border-color: #fde68a;
        color: #92400e;
    }
    .pl-modal-notice.is-danger {
        background: #fef2f2;
        border-color: #fecaca;
        color: #991b1b;
    }
</style>
@endpush

@section('content')
<div class="d-flex flex-column flex-root">
    <div class="page d-flex flex-row flex-column-fluid">
        <div class="wrapper d-flex flex-column flex-row-fluid" id="kt_wrapper">
            <div class="content d-flex flex-column flex-column-fluid" id="kt_content">

                <!-- Page Header -->
                <div class="toolbar py-3" id="kt_toolbar">
                    <div id="kt_toolbar_container" class="container-fluid">
                        <div class="pl-page-header">
                            <div>
                                <h1 class="pl-page-title">Payroll Management</h1>
                                <div class="pl-page-sub">Kelola data payroll, rilis slip gaji, dan ekspor laporan bulanan</div>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <a href="{{ route('payrolls.import') }}" class="pl-btn-ghost">
                                    <i class="ki-outline ki-file-up fs-5 text-muted"></i> Import Excel
                                </a>
                                <a href="{{ route('payrolls.create') }}" class="pl-btn-navy">
                                    <i class="ki-outline ki-plus fs-5 text-white"></i> Tambah Payroll
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Content -->
                <div class="post d-flex flex-column-fluid" id="kt_post">
                    <div id="kt_content_container" class="container-fluid">

                        <!-- Unified Ledger Sheet -->
                        <div class="pl-sheet">
                            <!-- Strip 1: Metric & Stats Filter Bar -->
                            <div class="pl-metric-bar">
                                <div class="pl-metric-item">
                                    <span class="pl-metric-dot" style="background: var(--pl-amber);"></span>
                                    <span class="pl-metric-label">Pending</span>
                                    <span class="pl-metric-val" id="statPendingCount">{{ $pendingCount }}</span>
                                </div>
                                <div class="pl-metric-item">
                                    <span class="pl-metric-dot" style="background: var(--pl-navy);"></span>
                                    <span class="pl-metric-label">Released</span>
                                    <span class="pl-metric-val" id="statReleasedCount">{{ $releasedCount }}</span>
                                </div>
                                <div class="pl-metric-item">
                                    <span class="pl-metric-dot" style="background: var(--pl-green);"></span>
                                    <span class="pl-metric-label">Released + Slip</span>
                                    <span class="pl-metric-val" id="statReleasedSlipCount">{{ $releasedSlipCount }}</span>
                                </div>
                                <div class="pl-stats-filter">
                                    <span class="pl-stats-filter-label">Filter Statistik:</span>
                                    <input type="month" id="filterStatisticsPeriode" class="pl-input" style="width: 145px;" />
                                    <select id="filterStatisticsYear" class="pl-select" style="width: 108px;">
                                        <option value="">Semua Thn</option>
                                        @for ($year = date('Y'); $year >= 2020; $year--)
                                            <option value="{{ $year }}">{{ $year }}</option>
                                        @endfor
                                    </select>
                                    <button type="button" class="pl-btn-icon" id="btnResetStatistics" title="Reset filter statistik">
                                        <i class="ki-outline ki-arrows-circle fs-6"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Strip 2: Clean Underline Tabs -->
                            <ul class="nav pl-tab-bar" role="tablist">
                                @if($pendingCount > 0)
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link active" data-bs-toggle="tab" href="#tab_pending" role="tab">
                                        Pending <span class="pl-tab-count" id="tabPendingCount">{{ $pendingCount }}</span>
                                    </a>
                                </li>
                                @endif

                                @if($releasedCount > 0)
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link {{ $pendingCount == 0 ? 'active' : '' }}" data-bs-toggle="tab" href="#tab_released" role="tab">
                                        Released <span class="pl-tab-count" id="tabReleasedCount">{{ $releasedCount }}</span>
                                    </a>
                                </li>
                                @endif

                                @if($releasedSlipCount > 0)
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link {{ $pendingCount == 0 && $releasedCount == 0 ? 'active' : '' }}" data-bs-toggle="tab" href="#tab_released_slip" role="tab">
                                        Released Slip <span class="pl-tab-count" id="tabReleasedSlipCount">{{ $releasedSlipCount }}</span>
                                    </a>
                                </li>
                                @endif
                            </ul>

                            <!-- Strip 3: Tab Panels -->
                            <div class="tab-content" id="payrollTabContent">
                                @if($pendingCount > 0)
                                <div class="tab-pane fade show active" id="tab_pending" role="tabpanel">
                                    @include('dashboard.dashboard-admin.payrolls._table_pending')
                                </div>
                                @endif

                                @if($releasedCount > 0)
                                <div class="tab-pane fade {{ $pendingCount == 0 ? 'show active' : '' }}" id="tab_released" role="tabpanel">
                                    @include('dashboard.dashboard-admin.payrolls._table_released')
                                </div>
                                @endif

                                @if($releasedSlipCount > 0)
                                <div class="tab-pane fade {{ $pendingCount == 0 && $releasedCount == 0 ? 'show active' : '' }}" id="tab_released_slip" role="tabpanel">
                                    @include('dashboard.dashboard-admin.payrolls._table_released_slip')
                                </div>
                                @endif
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Release Confirm -->
<div class="modal fade pl-modal" id="modalReleaseConfirm" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Release Payroll</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="pl-modal-notice is-warn">
                    <strong>Perhatian:</strong> Payroll yang sudah dirilis tidak dapat diedit lagi.
                </div>
                <p class="mb-3">Anda akan merilis <strong><span id="releaseCountText">0</span> payroll</strong>.</p>
                <div class="form-check form-check-custom form-check-solid">
                    <input class="form-check-input" type="checkbox" id="releaseSlipCheck" />
                    <label class="form-check-label fw-semibold" for="releaseSlipCheck">
                        Langsung release slip gaji
                        <span class="text-muted fs-7 d-block fw-normal">Jika tidak dicentang, hanya merilis data payroll tanpa mengirim slip ke karyawan.</span>
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="pl-btn-ghost" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="pl-btn-navy" id="btnConfirmRelease">
                    Ya, Release Sekarang
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Release Slip Confirm -->
<div class="modal fade pl-modal" id="modalReleaseSlipConfirm" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Release Slip Gaji</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="pl-modal-notice">
                    Slip gaji akan langsung tersedia untuk karyawan di aplikasi setelah dirilis.
                </div>
                <p class="mb-0">Anda akan merilis slip untuk <strong><span id="releaseSlipCountText">0</span> payroll</strong>.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="pl-btn-ghost" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="pl-btn-navy" id="btnConfirmReleaseSlip">
                    Ya, Release Slip Sekarang
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Delete Confirm -->
<div class="modal fade pl-modal" id="modalDeleteConfirm" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Hapus Payroll</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="pl-modal-notice is-danger">
                    <strong>Peringatan:</strong> Data yang dihapus tidak dapat dikembalikan.
                </div>
                <p class="mb-0">Anda yakin ingin menghapus payroll periode <strong id="deletePeriodeText">-</strong>?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="pl-btn-ghost" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-sm btn-danger" id="btnConfirmDelete">
                    Ya, Hapus Sekarang
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Bulk Delete Pending Confirm -->
<div class="modal fade pl-modal" id="modalBulkDeleteConfirm" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Hapus Payroll Terpilih</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="pl-modal-notice is-danger">
                    <strong>Peringatan:</strong> Hanya payroll <strong>Pending</strong> yang dicentang yang akan dihapus. Data yang tidak dicentang dan data yang sudah Released tetap aman.
                </div>
                <p class="mb-0">Anda yakin ingin menghapus <strong><span id="bulkDeleteCountText">0</span> payroll pending</strong> yang dipilih?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="pl-btn-ghost" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-sm btn-danger" id="btnConfirmBulkDelete">
                    Ya, Hapus Terpilih
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/js/payrolls.js') }}?v={{ filemtime(public_path('assets/js/payrolls.js')) }}"></script>
<script>
// Pass Laravel routes ke JS (minimal, cukup di sini)
window.PAYROLL_CONFIG = {
    routes: {
        pending:      '{{ route("payrollsdatatablepending") }}',
        released:     '{{ route("payrollsdatatablereleased") }}',
        releasedSlip: '{{ route("payrollsdatatablereleasedslip") }}',
        release:      '{{ route("payrolls.release") }}',
        bulkDelete:   '{{ route("payrolls.bulk-delete") }}',
        destroy:      '{{ route("payrolls.destroy", ":id") }}',
        statistics:   '{{ route("payrolls.statistics") }}',
        export:       '{{ route("payrolls.export") }}',
        downloadZip: '{{ route("payrolls.download-pdf-zip") }}',

    },
    csrf: '{{ csrf_token() }}'
};
</script>
@endpush
