@extends('layouts.master')

@section('title', 'Hitung PPh 21 Tahunan')

@push('css')
<style>
    .annual-kpi-card {
        border: 1px solid #eef0f5;
        border-radius: 12px;
        background: #ffffff;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        transition: all 0.2s ease;
        cursor: pointer;
    }
    .annual-kpi-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(15, 23, 42, 0.08);
        border-color: #d8dee9;
    }
    .annual-kpi-card.is-active {
        border-color: #009ef7;
        box-shadow: 0 0 0 3px rgba(0, 158, 247, 0.12);
    }
    .annual-kpi-icon {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .annual-info-strip {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-left: 4px solid #009ef7;
        border-radius: 10px;
        padding: 12px 16px;
    }
    .status-pill-group {
        display: inline-flex;
        background: #f1f5f9;
        padding: 4px;
        border-radius: 10px;
        gap: 4px;
    }
    .status-pill-btn {
        border: 0;
        background: transparent;
        color: #64748b;
        font-size: 12.5px;
        font-weight: 600;
        padding: 6px 14px;
        border-radius: 7px;
        transition: all 0.15s ease;
    }
    .status-pill-btn:hover {
        color: #1e293b;
    }
    .status-pill-btn.active {
        background: #ffffff;
        color: #0f172a;
        box-shadow: 0 1px 4px rgba(15, 23, 42, 0.08);
    }
    #annualTable {
        font-variant-numeric: tabular-nums;
    }
    #annualTable thead th {
        font-size: 11px !important;
        letter-spacing: 0.02em;
        padding: 8px 10px !important;
        vertical-align: middle !important;
        white-space: nowrap;
        border-color: #e9edf2 !important;
    }
    #annualTable tbody td {
        font-size: 12px !important;
        padding: 9px 10px !important;
        vertical-align: middle !important;
        white-space: nowrap;
    }
    #annualTable tbody tr:hover {
        background-color: #f8fbff !important;
    }
    .th-formula {
        cursor: help;
        text-decoration: underline dotted rgba(100, 116, 139, 0.6);
        text-underline-offset: 3px;
    }
    .bracket-header {
        background-color: #f3f6f9;
        font-weight: 600;
        text-align: center;
        vertical-align: middle !important;
        border: 1px solid #e4e6ef;
    }
    .pkp-section {
        background-color: #fffbeb !important;
        color: #92400e !important;
    }
    .tax-section {
        background-color: #ecfdf5 !important;
        color: #065f46 !important;
    }
    .bruto-section {
        background-color: #f0f9ff !important;
        color: #075985 !important;
    }
    .section-label {
        font-weight: 700;
        font-size: 11px !important;
        text-align: center;
        vertical-align: middle !important;
    }
    .bracket-column {
        text-align: center;
        font-size: 11px !important;
        border: 1px solid #e4e6ef;
    }
    .bracket-date {
        font-size: 10px;
        color: #7e8299;
        font-weight: 500;
    }
    .total-column {
        text-align: right;
        background-color: #eff6ff !important;
        color: #1e40af !important;
        font-weight: 700;
    }
    .akhir-column {
        background-color: #f0fdf4 !important;
        color: #166534 !important;
        font-weight: 700;
    }
</style>
@endpush

@section('content')
<div class="d-flex flex-column flex-column-fluid">
    <!--begin::Toolbar-->
    <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
        <div id="kt_app_toolbar_container" class="app-container container-fluid d-flex flex-stack">
            <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">
                    Hitung PPh 21 Tahunan
                </h1>
                <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                    <li class="breadcrumb-item text-muted">
                        <a href="{{ route('dashboard.admin') }}" class="text-muted text-hover-primary">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item">
                        <span class="bullet bg-gray-400 w-5px h-2px"></span>
                    </li>
                    <li class="breadcrumb-item text-muted">
                        <a href="{{ route('payrolls.index') }}" class="text-muted text-hover-primary">Payroll</a>
                    </li>
                    <li class="breadcrumb-item">
                        <span class="bullet bg-gray-400 w-5px h-2px"></span>
                    </li>
                    <li class="breadcrumb-item text-muted">Hitung PPh 21 Tahunan</li>
                </ul>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn btn-sm btn-light-info" data-bs-toggle="modal" data-bs-target="#formulaGuideModal">
                    <i class="fas fa-book-open me-1"></i> Panduan Rumus Kolom
                </button>
                <a href="{{ route('payrolls.index') }}" class="btn btn-sm btn-light">
                    <i class="fas fa-arrow-left"></i> Kembali ke Payroll
                </a>
            </div>
        </div>
    </div>
    <!--end::Toolbar-->

    <!--begin::Content-->
    <div id="kt_app_content" class="app-content flex-column-fluid">
        <div id="kt_app_content_container" class="app-container container-fluid">
            
            <!--begin::Info Strip-->
            <div class="annual-info-strip d-flex align-items-center justify-content-between flex-wrap gap-3 mb-5">
                <div class="d-flex align-items-center gap-3">
                    <span class="badge badge-light-primary p-2 rounded-circle">
                        <i class="fas fa-info text-primary fs-6"></i>
                    </span>
                    <div class="fs-7 text-gray-700">
                        Menampilkan data payroll periode akhir tahun yang belum dirilis. Klik <strong>Hitung Semua</strong> untuk memproses PPh 21 tahunan secara otomatis, atau arahkan kursor ke judul kolom untuk melihat rumusnya.
                    </div>
                </div>
            </div>
            <!--end::Info Strip-->

            <!--begin::Summary Cards-->
            <div class="row g-4 mb-5">
                <div class="col-md-4">
                    <div class="annual-kpi-card p-5 d-flex align-items-center gap-4" id="cardFilterPending" onclick="setStatusFilter('pending')" title="Klik untuk filter data Pending">
                        <div class="annual-kpi-icon bg-light-warning">
                            <i class="fas fa-clock text-warning fs-2"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="text-gray-500 fw-semibold fs-7 mb-1">Pending (Belum Dihitung)</div>
                            <div class="d-flex align-items-baseline gap-2">
                                <span class="fs-2hx fw-bold text-gray-900 lh-1" id="pendingCount">{{ $pendingCount }}</span>
                                <span class="text-gray-500 fs-7">karyawan</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="annual-kpi-card p-5 d-flex align-items-center gap-4" id="cardFilterCalculated" onclick="setStatusFilter('calculated')" title="Klik untuk filter data Sudah Dihitung">
                        <div class="annual-kpi-icon bg-light-success">
                            <i class="fas fa-check-circle text-success fs-2"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="text-gray-500 fw-semibold fs-7 mb-1">Sudah Dihitung</div>
                            <div class="d-flex align-items-baseline gap-2">
                                <span class="fs-2hx fw-bold text-gray-900 lh-1" id="calculatedCount">{{ $calculatedCount }}</span>
                                <span class="text-gray-500 fs-7">karyawan</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="annual-kpi-card p-5 d-flex align-items-center gap-4" style="cursor:default;">
                        <div class="annual-kpi-icon bg-light-danger">
                            <i class="fas fa-exclamation-circle text-danger fs-2"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="text-gray-500 fw-semibold fs-7 mb-1">Gagal Dihitung</div>
                            <div class="d-flex align-items-baseline gap-2">
                                <span class="fs-2hx fw-bold text-gray-900 lh-1" id="failedCount">0</span>
                                <span class="text-gray-500 fs-7">karyawan</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--end::Summary Cards-->

            <!--begin::Card-->
            <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                <!--begin::Card header-->
                <div class="card-header border-0 pt-6 pb-4 d-flex align-items-center justify-content-between flex-wrap gap-3">
                    <div class="d-flex align-items-center flex-wrap gap-3">
                        <h3 class="card-title fw-bold text-gray-900 fs-4 m-0 me-2">Daftar Perhitungan PPh 21 Tahunan</h3>
                        <!--begin::Quick Status Pills-->
                        <div class="status-pill-group" role="tablist">
                            <button type="button" class="status-pill-btn active" data-status="" onclick="setStatusFilter('')">Semua</button>
                            <button type="button" class="status-pill-btn" data-status="pending" onclick="setStatusFilter('pending')">Pending</button>
                            <button type="button" class="status-pill-btn" data-status="calculated" onclick="setStatusFilter('calculated')">Sudah Dihitung</button>
                        </div>
                        <input type="hidden" id="filter-status" value="">
                        <!--end::Quick Status Pills-->
                    </div>
                    <div class="d-flex align-items-center flex-wrap gap-2">
                        <!--begin::Quick Search-->
                        <div class="position-relative">
                            <i class="fas fa-search text-gray-400 position-absolute top-50 translate-middle-y ms-3 fs-7"></i>
                            <input type="text" id="search-annual" class="form-control form-control-sm form-control-solid ps-9 w-175px" placeholder="Cari karyawan / PT..." />
                        </div>
                        <!--end::Quick Search-->

                        <!--begin::Filter Perusahaan-->
                        <select id="filter-company" class="form-select form-select-sm form-select-solid w-175px">
                            <option value="">Semua Perusahaan</option>
                            @foreach($companies as $company)
                                <option value="{{ $company->absen_company_id }}">{{ $company->company_name }}</option>
                            @endforeach
                        </select>
                        <!--end::Filter Perusahaan-->

                        <!--begin::Filter Tipe Gaji-->
                        <select id="filter-salary-type" class="form-select form-select-sm form-select-solid w-125px">
                            <option value="">Semua Tipe</option>
                            <option value="gross">GROSS</option>
                            <option value="nett">NETT</option>
                        </select>
                        <!--end::Filter Tipe Gaji-->

                        <!--begin::Filter Tahun-->
                        <select id="filter-year" class="form-select form-select-sm form-select-solid w-110px">
                            <option value="">Semua Tahun</option>
                            @for($y = date('Y'); $y >= date('Y') - 5; $y--)
                                <option value="{{ $y }}" {{ $y == date('Y') ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                        <!--end::Filter Tahun-->

                        <button type="button" class="btn btn-sm btn-light-secondary btn-icon" id="btnResetAnnualFilter" onclick="resetAnnualFilters()" title="Reset semua filter">
                            <i class="fas fa-undo fs-7"></i>
                        </button>

                        <button type="button" class="btn btn-sm btn-primary fw-semibold px-4" id="btnCalculateAll" onclick="calculateAll()">
                            <i class="fas fa-calculator me-1"></i> Hitung Semua
                        </button>
                    </div>
                </div>
                <!--end::Card header-->

                <!--begin::Card body-->
                <div class="card-body pt-0">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle gs-0 gy-3 mb-0" id="annualTable">
                            <thead id="table-header" class="table-light">
                                <!-- Header akan di-generate dynamic -->
                            </thead>
                            <tbody class="text-gray-700 fw-semibold"></tbody>
                        </table>
                    </div>
                </div>
                <!--end::Card body-->
            </div>
            <!--end::Card-->
        </div>
    </div>
    <!--end::Content-->
</div>

<!--begin::Modal Detail-->
<div class="modal fade" id="modal-detail" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered mw-900px">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="fw-bold">Detail Perhitungan PPh 21 Tahunan</h2>
                <div class="btn btn-icon btn-sm btn-active-icon-primary" data-bs-dismiss="modal">
                    <i class="ki-duotone ki-cross fs-1">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                </div>
            </div>
            <div class="modal-body scroll-y mx-5 mx-xl-15 my-7">
                <div id="detail-content"></div>
            </div>
        </div>
    </div>
</div>
<!--end::Modal Detail-->

<!--begin::Modal Progress-->
<div class="modal fade" id="progressModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Menghitung PPh21 Tahunan</h5>
            </div>
            <div class="modal-body text-center py-5">
                <div class="spinner-border text-primary mb-3" role="status" style="width: 3rem; height: 3rem;">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <div class="fs-5 mb-2" id="progressText">Memproses data...</div>
                <div class="text-muted" id="progressDetail">Mohon tunggu</div>
                
                <div class="progress mt-4" style="height: 20px;">
                    <div class="progress-bar progress-bar-striped progress-bar-animated" 
                         id="progressBar" 
                         role="progressbar" 
                         style="width: 0%">
                        <span id="progressPercent">0%</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--end::Modal Progress-->

<!--begin::Modal Panduan Rumus Kolom-->
<div class="modal fade" id="formulaGuideModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-book-open text-info me-2"></i>Panduan Sumber Kolom &amp; Rumus PPh 21 Tahunan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-light-info d-flex align-items-center mb-5 py-3">
                    <i class="fas fa-info-circle text-info fs-3 me-3"></i>
                    <div class="fs-7">
                        Semua angka di bawah berasal dari akumulasi 1 tahun (<code>periode_karyawan_masa_jabatans</code>) per kombinasi
                        <strong>Tahun + Karyawan + Company + Salary Type</strong>. Kamu juga bisa arahkan kursor (<em>hover</em>) ke judul kolom di tabel untuk melihat rumusnya secara cepat.
                    </div>
                </div>

                <h6 class="fw-bold text-primary mb-2">1. Komponen Penghasilan Bruto</h6>
                <div class="table-responsive mb-5">
                    <table class="table table-sm table-bordered table-row-dashed align-middle fs-7">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 22%;">Kolom</th>
                                <th>Sumber dari Tabel <code>payrolls</code> / Rumus</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td class="fw-bold">Salary</td><td><code>SUM(gaji_pokok + monthly_kpi + rapel)</code></td></tr>
                            <tr><td class="fw-bold">Overtime</td><td><code>SUM(overtime)</code></td></tr>
                            <tr><td class="fw-bold">Tunjangan</td><td><code>SUM(insentif_sholat + monthly_bonus + tunjangan_pulsa + tunjangan_kehadiran + tunjangan_transport + tunjangan_lainnya)</code></td></tr>
                            <tr><td class="fw-bold">Tunj PPh21 Masa</td><td>Jika <code>salary_type = nett</code> &amp; <code>is_last_period = 0</code>: <code>SUM(pph_21)</code> &nbsp;<span class="text-muted">(gross = 0)</span></td></tr>
                            <tr><td class="fw-bold">Tunj PPh21 Akhir</td><td>Jika <code>salary_type = nett</code> &amp; <code>is_last_period = 1</code>: <code>SUM(pph_21)</code> &nbsp;<span class="text-muted">(gross = 0)</span></td></tr>
                            <tr><td class="fw-bold">Tunj Asuransi</td><td>Jika <code>salary_type = nett</code>: <code>SUM(bpjs_tk_jht_2_percent + bpjs_tk_jp_1_percent + bpjs_kes_1_percent)</code> &nbsp;<span class="text-muted">(gross = 0)</span></td></tr>
                            <tr><td class="fw-bold">Natura</td><td><code>SUM(medical_reimbursement)</code></td></tr>
                            <tr><td class="fw-bold">BPJS Asuransi</td><td><code>SUM(bpjs_tk_jkk_0_24_percent + bpjs_tk_jkm_0_3_percent + bpjs_kes_4_percent)</code></td></tr>
                            <tr><td class="fw-bold">THR &amp; Bonus</td><td><code>SUM(yearly_bonus + thr + other + glh + lm + lainnya)</code></td></tr>
                            <tr class="table-primary">
                                <td class="fw-bold">Total Bruto</td>
                                <td>
                                    <code>Salary + Overtime + Tunjangan + Natura + Tunj PPh21 Masa + Tunj PPh21 Akhir + Tunj Asuransi + BPJS Asuransi + THR &amp; Bonus</code>
                                    <br><span class="text-danger fw-semibold">+ <code>SUM(ca_kehadiran)</code> khusus periode <code>&gt;= 2026-11</code></span>
                                    <span class="text-muted">(nilai <code>ca_kehadiran</code> negatif sehingga mengurangi bruto)</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <h6 class="fw-bold text-primary mb-2">2. Pengurang &amp; Penghasilan Kena Pajak (PKP)</h6>
                <div class="table-responsive mb-5">
                    <table class="table table-sm table-bordered table-row-dashed align-middle fs-7">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 22%;">Kolom</th>
                                <th>Sumber / Rumus</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td class="fw-bold">Masa Jabatan</td><td><code>COUNT(id)</code> — jumlah bulan payroll karyawan pada tahun tersebut</td></tr>
                            <tr><td class="fw-bold">Premi Asuransi</td><td><code>GROSS</code>: <code>SUM(bpjs_tenaga_kerja)</code> &nbsp;|&nbsp; <code>NETT</code>: <code>SUM(bpjs_tenaga_kerja - bpjs_tk_jht_2_percent - bpjs_tk_jp_1_percent)</code> &nbsp;<span class="text-muted">(bernilai negatif, menjadi pengurang PKP)</span></td></tr>
                            <tr><td class="fw-bold">Biaya Jabatan</td><td><code>ROUND(LEAST(Total Bruto / Masa Jabatan, 10.000.000) * 5% * Masa Jabatan)</code> &nbsp;<span class="text-muted">(maks Rp 500.000/bulan)</span></td></tr>
                            <tr><td class="fw-bold">Status PTKP &amp; PTKP</td><td>Diambil dari <code>karyawan_ptkp_histories</code> (sesuai tahun) &rarr; <code>list_ptkps.besaran_ptkp</code></td></tr>
                            <tr class="table-warning">
                                <td class="fw-bold">PKP</td>
                                <td><code>MAX(0, FLOOR((Total Bruto - Biaya Jabatan + Premi Asuransi - PTKP) / 1000) * 1000)</code> &nbsp;<span class="text-muted">(Premi Asuransi negatif sehingga mengurangi PKP; dibulatkan ke bawah ribuan)</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <h6 class="fw-bold text-primary mb-2">3. Perhitungan PPh 21</h6>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered table-row-dashed align-middle fs-7 mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 22%;">Kolom</th>
                                <th>Rumus</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td class="fw-bold">PKP &amp; Pajak per Bracket</td><td>Pemecahan <strong>PKP</strong> ke lapisan tarif Pasal 17 (<code>pph21_tax_brackets</code>: 5%, 15%, 25%, 30%, 35%)</td></tr>
                            <tr><td class="fw-bold">PPh 21 Tahunan</td><td>Total penjumlahan <strong>Pajak per Bracket</strong></td></tr>
                            <tr><td class="fw-bold">PPh 21 Masa</td><td>Total PPh 21 yang sudah dipotong/dibayar pada bulan Jan&ndash;Nov (<code>is_last_period = 0</code>)</td></tr>
                            <tr>
                                <td class="fw-bold">Selisih PPh 21 (Asli)</td>
                                <td><code>PPh 21 Tahunan - PPh 21 Masa</code> &nbsp;<span class="text-muted">(nilai asli tanpa di-0-kan; angka minus = Lebih Bayar)</span></td>
                            </tr>
                            <tr class="table-success">
                                <td class="fw-bold">PPh 21 Akhir</td>
                                <td><code>MAX(0, PPh 21 Tahunan - PPh 21 Masa)</code> &nbsp;<span class="text-muted">(di-0-kan jika lebih bayar, disimpan ke periode akhir <code>is_last_period = 1</code>)</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Tutup</button>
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

// ✅ Generate header berdasarkan bracket (sama seperti di laporan)
function generateTableHeader(brackets) {
    let html = `
        <!-- Row 1: Main grouping -->
        <tr class="text-start text-gray-400 fw-bold fs-7 text-uppercase gs-0">
            <th rowspan="3" class="min-w-125px">Karyawan</th>
            <th rowspan="3" class="min-w-100px">Company</th>
            <th rowspan="3" class="min-w-100px">Periode</th>
            <th rowspan="3" class="min-w-100px">Salary Type</th>
            <th rowspan="3" class="min-w-100px" style="cursor:help; text-decoration:underline dotted;" title="SUM(gaji_pokok + monthly_kpi + rapel)">Salary</th>
            <th rowspan="3" class="min-w-100px" style="cursor:help; text-decoration:underline dotted;" title="SUM(overtime)">Overtime</th>
            <th rowspan="3" class="min-w-100px" style="cursor:help; text-decoration:underline dotted;" title="SUM(insentif_sholat + monthly_bonus + tunjangan_pulsa + tunjangan_kehadiran + tunjangan_transport + tunjangan_lainnya)">Tunjangan</th>
            <th rowspan="3" class="min-w-100px" style="cursor:help; text-decoration:underline dotted;" title="Khusus NETT &amp; is_last_period = 0: SUM(pph_21). Gross = 0">Tunj PPh21 Masa</th>
            <th rowspan="3" class="min-w-100px" style="cursor:help; text-decoration:underline dotted;" title="Khusus NETT &amp; is_last_period = 1: SUM(pph_21). Gross = 0">Tunj PPh21 Akhir</th>
            <th rowspan="3" class="min-w-100px" style="cursor:help; text-decoration:underline dotted;" title="Khusus NETT: SUM(bpjs_tk_jht_2_percent + bpjs_tk_jp_1_percent + bpjs_kes_1_percent). Gross = 0">Tunj Asuransi</th>
            <th rowspan="3" class="min-w-100px" style="cursor:help; text-decoration:underline dotted;" title="SUM(medical_reimbursement)">Natura</th>
            <th rowspan="3" class="min-w-100px" style="cursor:help; text-decoration:underline dotted;" title="SUM(bpjs_tk_jkk_0_24_percent + bpjs_tk_jkm_0_3_percent + bpjs_kes_4_percent)">BPJS Asuransi</th>
            <th rowspan="3" class="min-w-100px" style="cursor:help; text-decoration:underline dotted;" title="SUM(yearly_bonus + thr + other + glh + lm + lainnya)">THR & Bonus</th>
            <th rowspan="3" class="min-w-125px bruto-section th-formula" title="Salary + Overtime + Tunjangan + Natura + Tunj PPh21 (Masa+Akhir) + Tunj Asuransi + BPJS Asuransi + THR &amp; Bonus + SUM(ca_kehadiran untuk periode &gt;= 2026-11)">Total Bruto</th>
            <th rowspan="3" class="min-w-100px" style="cursor:help; text-decoration:underline dotted;" title="COUNT(id) — jumlah bulan payroll dalam tahun berjalan">Masa Jabatan</th>
            <th rowspan="3" class="min-w-100px" style="cursor:help; text-decoration:underline dotted;" title="GROSS: SUM(bpjs_tenaga_kerja) | NETT: SUM(bpjs_tenaga_kerja - bpjs_tk_jht_2_percent - bpjs_tk_jp_1_percent) — pengurang PKP">Premi Asuransi</th>
            <th rowspan="3" class="min-w-100px" style="cursor:help; text-decoration:underline dotted;" title="ROUND(LEAST(Total Bruto / Masa Jabatan, 10.000.000) * 5% * Masa Jabatan) — maks Rp 500.000/bulan">Biaya Jabatan</th>
            <th rowspan="3" class="min-w-100px" style="cursor:help; text-decoration:underline dotted;" title="Status PTKP karyawan pada tahun berjalan (karyawan_ptkp_histories)">Status PTKP</th>
            <th rowspan="3" class="min-w-100px" style="cursor:help; text-decoration:underline dotted;" title="Besaran PTKP tahunan sesuai status PTKP (list_ptkps.besaran_ptkp)">PTKP</th>
            <th rowspan="3" class="min-w-100px" style="cursor:help; text-decoration:underline dotted;" title="MAX(0, FLOOR((Total Bruto - Biaya Jabatan + Premi Asuransi - PTKP) / 1000) * 1000)">PKP</th>
            <th colspan="${brackets.length}" class="section-label pkp-section">PKP per Bracket</th>
            <th colspan="${brackets.length}" class="section-label tax-section">Pajak per Bracket</th>
            <th rowspan="3" class="min-w-125px total-column" style="cursor:help; text-decoration:underline dotted;" title="Total Pajak per Bracket (tarif progresif Pasal 17 dari PKP)">PPh 21 Tahunan</th>
            <th rowspan="3" class="min-w-125px" style="cursor:help; text-decoration:underline dotted;" title="Total PPh 21 yang sudah dipotong/dibayar pada bulan Jan-Nov (is_last_period = 0)">PPh 21 Masa</th>
            <th rowspan="3" class="min-w-125px th-formula" title="PPh 21 Tahunan - PPh 21 Masa (nilai asli tanpa di-0-kan; minus = Lebih Bayar)">Selisih PPh 21</th>
            <th rowspan="3" class="min-w-125px akhir-column th-formula" title="MAX(0, PPh 21 Tahunan - PPh 21 Masa) — disimpan ke periode akhir (is_last_period = 1)">PPh 21 Akhir</th>
            <th rowspan="3" class="min-w-100px">Status</th>
            <th rowspan="3" class="min-w-100px">Aksi</th>
        </tr>
        
        <!-- Row 2: Bracket labels with dates -->
        <tr class="text-start text-gray-400 fw-bold fs-7 text-uppercase gs-0">
    `;
    
    // PKP Columns
    brackets.forEach(bracket => {
        html += `
            <th class="bracket-column pkp-section">
                ${bracket.rate_percent}%<br/>
                <small>${bracket.max_label}</small><br/>
                <span class="bracket-date">${bracket.effective_start_date} - ${bracket.effective_end_date}</span>
            </th>
        `;
    });
    
    // Tax Columns
    brackets.forEach(bracket => {
        html += `
            <th class="bracket-column tax-section">
                ${bracket.rate_percent}%<br/>
                <small>${bracket.max_label}</small><br/>
                <span class="bracket-date">${bracket.effective_start_date} - ${bracket.effective_end_date}</span>
            </th>
        `;
    });
    
    html += `
        </tr>
        
        <!-- Row 3: PKP & Pajak labels -->
        <tr class="text-start text-gray-400 fw-bold fs-7 text-uppercase gs-0">
    `;
    
    // PKP Labels
    for(let i = 0; i < brackets.length; i++) {
        html += `<th class="bracket-column pkp-section">PKP</th>`;
    }
    
    // Tax Labels
    for(let i = 0; i < brackets.length; i++) {
        html += `<th class="bracket-column tax-section">Pajak</th>`;
    }
    
    html += `</tr>`;
    
    return html;
}

// ✅ Generate columns berdasarkan bracket
function generateColumns(brackets) {
    let columns = [
        // 1. Karyawan
        { 
            data: 'karyawan_nama',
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
        { data: 'company_name' },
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
                    ? '<span class="badge badge-light-primary">GROSS</span>'
                    : '<span class="badge badge-light-success">NETT</span>';
            }
        },
        // 5. Salary
        { 
            data: 'salary',
            className: 'text-end',
            render: formatRupiah
        },
        // 6. Overtime
        { 
            data: 'overtime',
            className: 'text-end',
            render: formatRupiah
        },
        // 7. Tunjangan
        { 
            data: 'tunjangan',
            className: 'text-end',
            render: formatRupiah
        },
        // 8. Tunj PPh21 Masa
        { 
            data: 'tunj_pph_21',
            className: 'text-end',
            render: formatRupiah
        },
        // 9. Tunj PPh21 Akhir
        { 
            data: 'tunj_pph21_akhir',
            className: 'text-end',
            render: formatRupiah
        },
        // 10. Tunj Asuransi
        { 
            data: 'tunjangan_asuransi',
            className: 'text-end',
            render: formatRupiah
        },
        // 11. Natura
        { 
            data: 'natura',
            className: 'text-end',
            render: formatRupiah
        },
        // 12. BPJS Asuransi
        { 
            data: 'bpjs_asuransi',
            className: 'text-end',
            render: formatRupiah
        },
        // 13. THR & Bonus
        { 
            data: 'thr_bonus',
            className: 'text-end',
            render: formatRupiah
        },
        // 14. Total Bruto
        { 
            data: 'total_bruto',
            className: 'text-end',
            render: formatRupiah
        },
        // 15. Masa Jabatan
        { 
            data: 'masa_jabatan',
            className: 'text-center',
            render: function(data) {
                return `${data} bulan`;
            }
        },
        // 16. Premi Asuransi
        { 
            data: 'premi_asuransi',
            className: 'text-end',
            render: formatRupiah
        },
        // 17. Biaya Jabatan
        { 
            data: 'biaya_jabatan',
            className: 'text-end',
            render: formatRupiah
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
            render: formatRupiah
        },
        // 21. PKP
        { 
            data: 'pkp',
            className: 'text-end',
            render: formatRupiah
        }
    ];
    
    // 22-26. PKP Brackets (dinamis)
    brackets.forEach((bracket) => {
        columns.push({
            data: `bracket_${bracket.order_index}_pkp`,
            className: 'text-center pkp-section',
            render: function(data) {
                return data > 0 ? formatRupiah(data) : '-';
            },
            defaultContent: '-'
        });
    });
    
    // 27-31. Tax Brackets (dinamis)
    brackets.forEach((bracket) => {
        columns.push({
            data: `bracket_${bracket.order_index}_pph21`,
            className: 'text-center tax-section',
            render: function(data) {
                return data > 0 ? formatRupiah(data) : '-';
            },
            defaultContent: '-'
        });
    });
    
    // 32. PPh21 Tahunan
    columns.push({
        data: 'pph21_tahunan',
        className: 'text-center total-column',
        render: function(data) {
            return `<strong>${formatRupiah(data)}</strong>`;
        }
    });
    
    // 33. PPh21 Masa
    columns.push({
        data: 'pph21_masa',
        className: 'text-end',
        render: formatRupiah
    });
    
    // 33b. Selisih PPh21 (Asli, tampilkan minus jika lebih bayar)
    columns.push({
        data: 'pph21_selisih',
        className: 'text-end fw-semibold',
        render: function(data) {
            const val = Number(data || 0);
            if (val < 0) {
                return `<span class="text-danger">${formatRupiah(val)}</span>`;
            }
            return formatRupiah(val);
        }
    });

    // 34. PPh21 Akhir
    columns.push({
        data: 'pph21_akhir',
        className: 'text-end bg-light fw-bold',
        render: function(data) {
            return `<strong>${formatRupiah(data)}</strong>`;
        }
    });
    
    // 35. Status (Pending/Sudah Dihitung)
    columns.push({
        data: 'calc_status',
        className: 'text-center',
        render: function(data) {
            if (data === 'calculated') {
                return '<span class="badge badge-light-success">Sudah Dihitung</span>';
            }
            return '<span class="badge badge-light-warning">Pending</span>';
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

    // Sync active state pada pill tabs
    $('.status-pill-btn').removeClass('active');
    $('.status-pill-btn[data-status="' + status + '"]').addClass('active');

    // Sync highlight pada KPI cards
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
    $('.status-pill-btn').removeClass('active');
    $('.status-pill-btn[data-status=""]').addClass('active');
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
            let html = `
                <div class="table-responsive">
                    <table class="table table-row-bordered">
                        <tr>
                            <td class="fw-bold">Nama Karyawan</td>
                            <td>${data.karyawan_nama}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">NIK</td>
                            <td>${data.karyawan_nik || '-'}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Perusahaan</td>
                            <td>${data.company_name}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Periode</td>
                            <td>${data.periode}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Salary Type</td>
                            <td class=""><span class="badge badge-light-${data.salary_type === 'gross' ? 'primary' : 'success'}">${data.salary_type.toUpperCase()}</span></td>
                        </tr>
                        <tr>
                            <td class="fw-bold ">Salary</td>
                            <td class="">${formatRupiah(data.salary)}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold ">Overtime</td>
                            <td class="">${formatRupiah(data.overtime)}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold ">Tunjangan</td>
                            <td class="">${formatRupiah(data.tunjangan)}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold ">Tunj PPh21 Masa</td>
                            <td class="">${formatRupiah(data.tunj_pph_21)}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold ">Tunj PPh21 Akhir</td>
                            <td class="">${formatRupiah(data.tunj_pph21_akhir)}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold ">Tunjangan Asuransi</td>
                            <td class="">${formatRupiah(data.tunjangan_asuransi)}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold ">Natura</td>
                            <td class="">${formatRupiah(data.natura)}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold ">BPJS Asuransi</td>
                            <td class="">${formatRupiah(data.bpjs_asuransi)}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold ">THR & Bonus</td>
                            <td class="">${formatRupiah(data.thr_bonus)}</td>
                        </tr>
                        <tr class="table-light">
                            <td class="fw-bold">Total Bruto</td>
                            <td class=" fw-bold">${formatRupiah(data.total_bruto)}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Masa Jabatan</td>
                            <td class="">${data.masa_jabatan} bulan</td>
                        </tr>
                        <tr>
                            <td class="fw-bold ">Premi Asuransi</td>
                            <td class="">${formatRupiah(data.premi_asuransi)}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold ">Biaya Jabatan (5%)</td>
                            <td class="">${formatRupiah(data.biaya_jabatan)}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Status PTKP</td>
                            <td class="">${data.status || '-'}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">PTKP</td>
                            <td class="">${formatRupiah(data.besaran_ptkp)}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">PKP</td>
                            <td class="">${formatRupiah(data.pkp)}</td>
                        </tr>
                        <tr class="table-success">
                            <td class="fw-bold">PPh21 Tahunan</td>
                            <td class=" fw-bold">${formatRupiah(data.pph21_tahunan)}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">PPh21 Masa</td>
                            <td class="">${formatRupiah(data.pph21_masa)}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Selisih PPh21 (Lebih/Kurang Bayar)</td>
                            <td class="${Number(data.pph21_selisih || 0) < 0 ? 'text-danger fw-bold' : 'fw-semibold'}">${formatRupiah(data.pph21_selisih)}</td>
                        </tr>
                        <tr class="table-primary">
                            <td class="fw-bold">PPh21 Akhir</td>
                            <td class=" fw-bold">${formatRupiah(data.pph21_akhir)}</td>
                        </tr>
                    </table>

                    <h5 class="mt-8 mb-4">Breakdown PPh 21 per Bracket:</h5>
                    <div class="alert alert-info d-flex align-items-center mb-4">
                        <i class="ki-duotone ki-information-5 fs-2tx text-info me-4">
                            <span class="path1"></span>
                            <span class="path2"></span>
                            <span class="path3"></span>
                        </i>
                        <div class="d-flex flex-column">
                            <h5 class="mb-1">Periode Berlaku: ${data.period_date ? new Date(data.period_date).toLocaleDateString('id-ID', { year: 'numeric', month: 'long' }) : '-'}</h5>
                        </div>
                    </div>
                    <table class="table table-row-bordered">
                        <thead>
                            <tr class="fw-bold">
                                <th>Bracket</th>
                                <th class="text-center">PKP</th>
                                <th class="text-center">Rate</th>
                                <th class="text-center">PPh 21</th>
                                <th class="text-center">Periode Berlaku</th>
                            </tr>
                        </thead>
                        <tbody>
            `;
            
            data.bracket_details.forEach((bracket, index) => {
                const startDate = bracket.effective_start_date ? new Date(bracket.effective_start_date).toLocaleDateString('id-ID', { year: 'numeric', month: 'short' }) : '-';
                const endDate = bracket.effective_end_date ? new Date(bracket.effective_end_date).toLocaleDateString('id-ID', { year: 'numeric', month: 'short' }) : 'Sekarang';
                
                html += `
                    <tr ${bracket.pkp_in_bracket > 0 ? '' : 'class="text-muted"'}>
                        <td>${bracket.description || `Bracket ${bracket.order_index}`}</td>
                        <td class="text-center">${bracket.pkp_in_bracket > 0 ? formatRupiah(bracket.pkp_in_bracket) : '-'}</td>
                        <td class="text-center">${bracket.rate_percent}%</td>
                        <td class="text-center">${bracket.pkp_in_bracket > 0 ? formatRupiah(bracket.pph21_in_bracket) : '-'}</td>
                        <td class="text-center"><small>${startDate} - ${endDate}</small></td>
                    </tr>
                `;
            });
            
            html += `
                            <tr class="table-success">
                                <td colspan="3" class="fw-bold">Total PPh 21 Tahunan</td>
                                <td class="text-center fw-bold">${formatRupiah(data.pph21_tahunan)}</td>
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
</script>
@endpush