{{-- resources/views/dashboard/dashboard-admin/payrolls/_table_released.blade.php --}}

<div class="d-flex justify-content-between align-items-center mb-5">
    <div class="d-flex align-items-center gap-3">
        <div class="position-relative">
            <i class="ki-outline ki-magnifier fs-3 position-absolute ms-5" style="top:50%;transform:translateY(-50%)"></i>
            <input type="text" id="searchReleased" class="form-control form-control-solid w-250px ps-13" placeholder="Cari..." />
        </div>
        <input type="month" id="filterPeriodeReleased" class="form-control form-control-solid w-150px" />
        <button type="button" class="btn btn-sm btn-light-primary" id="btnResetFilterReleased">
            <i class="ki-outline ki-arrows-circle fs-5"></i>
        </button>
         {{-- ✅ Filter: Belum Punya Akun --}}
        <div class="form-check form-check-custom form-check-solid ms-2"
             title="Tampilkan hanya karyawan yang belum punya akun di apps absen">
            <input class="form-check-input" type="checkbox" id="toggleWithoutUser_released" />
            <label class="form-check-label fw-semibold fs-7 text-gray-700 ms-2" for="toggleWithoutUser_released">
                Belum Punya Akun
            </label>
        </div>
        {{-- belum download slip gaji --}}
        <div class="form-check form-check-custom form-check-solid ms-2"
                title="Tampilan untuk melihat karyawan yang sudah di download slip">
            <input type="checkbox" class="form-check-input" id="toggleWithoutslip_released"/>
            <label for="toggleWithoutslip_released" class="form-check-label fw-semibold fs-7 text-gray-700 ms-2">
                Belum download slip
            </label>
        </div>
    </div>
    <div class="d-flex align-items-center gap-2">
        <button type="button" class="btn btn-sm btn-light-success" id="btnDownloadPdfSelected" style="display:none">
            <i class="ki-outline ki-file-down fs-3"></i>
            Download Slip (<span id="selectedReleasedCountDownload">0</span>)
        </button>

        <button type="button" class="btn btn-sm btn-light-success" id="btnExportReleased">
            <i class="ki-outline ki-file-down fs-3"></i> Export Released
        </button>
         @auth
            @if(auth()->user()->id === 1)
            <button type="button" class="btn btn-primary" id="btnReleaseSlipSelected" style="display:none">
                <i class="ki-outline ki-double-check fs-2"></i>
                Release Slip (<span id="selectedReleasedCount">0</span>)
            </button>
            @endif
        @endauth
    </div>
</div>

<div class="table-responsive">
    <table id="payrollTableReleased" class="table table-hover table-striped table-bordered table-sm align-middle gs-0 gy-4">
        <thead class="bg-light">
            <tr>
                <th rowspan="2" class="text-center align-middle">
                    <input class="form-check-input" type="checkbox" id="checkAllReleased" />
                </th>
                <th rowspan="2" class="text-center align-middle">#</th>
                <th rowspan="2" class="text-center align-middle min-w-100px">Periode</th>
                <th rowspan="2" class="text-center align-middle">NIK</th>
                <th rowspan="2" class="text-center align-middle min-w-200px">Nama Karyawan</th>
                <th rowspan="2" class="text-center align-middle min-w-150px">Company</th>
                <th rowspan="2" class="text-center align-middle">Salary Type</th>
                <th rowspan="2" class="text-center align-middle">PTKP Status</th>
                <th rowspan="2" class="text-center align-middle">Gaji Pokok</th>
                <th colspan="6" class="text-center bg-warning bg-opacity-10">Monthly Insentif</th>
                <th colspan="4" class="text-center bg-info bg-opacity-10">Monthly Allowance</th>
                <th colspan="3" class="text-center bg-success bg-opacity-10">Yearly Benefit</th>
                <th colspan="6" class="text-center bg-danger bg-opacity-10">Potongan</th>
                <th colspan="6" class="text-center bg-primary bg-opacity-10">BPJS TK</th>
                <th colspan="2" class="text-center bg-secondary bg-opacity-10">BPJS KES</th>
                <th colspan="5" class="text-center bg-secondary bg-opacity-10">Lainnya</th>
                <th colspan="5" class="text-center bg-dark bg-opacity-10">Summary</th>
                <th rowspan="2" class="text-center align-middle min-w-120px">Actions</th>
            </tr>
            <tr>
                <th class="text-center min-w-120px bg-warning bg-opacity-10">Monthly KPI</th>
                <th class="text-center min-w-120px bg-warning bg-opacity-10">Overtime</th>
                <th class="text-center min-w-120px bg-warning bg-opacity-10">Medical</th>
                <th class="text-center min-w-120px bg-warning bg-opacity-10">Insentif Sholat</th>
                <th class="text-center min-w-120px bg-warning bg-opacity-10">Monthly Bonus</th>
                <th class="text-center min-w-120px bg-warning bg-opacity-10">Rapel</th>
                <th class="text-center min-w-120px bg-info bg-opacity-10">Tunj. Pulsa</th>
                <th class="text-center min-w-120px bg-info bg-opacity-10">Tunj. Kehadiran</th>
                <th class="text-center min-w-120px bg-info bg-opacity-10">Tunj. Transport</th>
                <th class="text-center min-w-120px bg-info bg-opacity-10">Tunj. Lainnya</th>
                <th class="text-center min-w-120px bg-success bg-opacity-10">Yearly Bonus</th>
                <th class="text-center min-w-120px bg-success bg-opacity-10">THR</th>
                <th class="text-center min-w-120px bg-success bg-opacity-10">Other</th>
                <th class="text-center min-w-120px bg-danger bg-opacity-10">CA Corporate</th>
                <th class="text-center min-w-120px bg-danger bg-opacity-10">CA Personal</th>
                <th class="text-center min-w-120px bg-danger bg-opacity-10">CA Kehadiran</th>
                <th class="text-center min-w-120px bg-danger bg-opacity-10">BPJS TK</th>
                <th class="text-center min-w-120px bg-danger bg-opacity-10">BPJS Kes</th>
                <th class="text-center min-w-120px bg-danger bg-opacity-10">PPh 21 Deduction</th>
                <th class="text-center min-w-120px bg-primary bg-opacity-10">JHT 3.7%</th>
                <th class="text-center min-w-120px bg-primary bg-opacity-10">JHT 2%</th>
                <th class="text-center min-w-120px bg-primary bg-opacity-10">JKK 0.24%</th>
                <th class="text-center min-w-120px bg-primary bg-opacity-10">JKM 0.3%</th>
                <th class="text-center min-w-120px bg-primary bg-opacity-10">JP 2%</th>
                <th class="text-center min-w-120px bg-primary bg-opacity-10">JP 1%</th>
                <th class="text-center min-w-120px bg-secondary bg-opacity-10">Kes 4%</th>
                <th class="text-center min-w-120px bg-secondary bg-opacity-10">Kes 1%</th>
                <th class="text-center min-w-120px bg-secondary bg-opacity-10">PPh 21</th>
                <th class="text-center min-w-120px bg-secondary bg-opacity-10">GLH</th>
                <th class="text-center min-w-120px bg-secondary bg-opacity-10">LM</th>
                <th class="text-center min-w-120px bg-secondary bg-opacity-10">Lainnya</th>
                <th class="text-center min-w-120px bg-secondary bg-opacity-10">Tunjangan</th>
                <th class="text-center min-w-150px bg-dark bg-opacity-10 fw-bold">Total Bruto</th>
                <th class="text-center min-w-150px bg-dark bg-opacity-10 fw-bold">Salary</th>
                <th class="text-center min-w-150px bg-dark bg-opacity-10 fw-bold">Total Penerimaan</th>
                <th class="text-center min-w-150px bg-dark bg-opacity-10 fw-bold">Total Potongan</th>
                <th class="text-center min-w-150px bg-dark bg-opacity-10 fw-bold">Gaji Bersih</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>