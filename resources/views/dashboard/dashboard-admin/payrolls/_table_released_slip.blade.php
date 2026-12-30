{{-- resources/views/dashboard/dashboard-admin/payrolls/_table_released_slip.blade.php --}}

<div class="pl-toolbar">
    <div class="pl-filters">
        <div class="pl-search-wrap">
            <i class="fas fa-search"></i>
            <input type="text" id="searchReleasedSlip" class="pl-input" placeholder="Cari karyawan / NIK..." />
        </div>
        <input type="month" id="filterPeriodeReleasedSlip" class="pl-input" style="width: 145px;" />
        <button type="button" class="pl-btn-icon" id="btnResetFilterReleasedSlip" title="Reset filter">
            <i class="ki-outline ki-arrows-circle fs-6"></i>
        </button>

        <label class="pl-check-inline" for="toggleWithoutUser_releasedslip"
               title="Tampilkan hanya karyawan yang belum punya akun di apps absen">
            <input class="form-check-input form-check-input-sm" type="checkbox" id="toggleWithoutUser_releasedslip" />
            <span>Belum Punya Akun</span>
        </label>

        <label class="pl-check-inline" for="toggleWithoutslip_releasedslip"
               title="Tampilkan hanya karyawan yang belum download slip">
            <input type="checkbox" class="form-check-input form-check-input-sm" id="toggleWithoutslip_releasedslip" />
            <span>Belum Download Slip</span>
        </label>
    </div>
    <div class="pl-actions">
        <button type="button" class="pl-btn-ghost" id="btnExportReleasedSlip">
            <i class="ki-outline ki-file-down fs-5 text-muted"></i> Export
        </button>
        <button type="button" class="pl-btn-navy" id="btnDownloadZipReleasedSlip" style="display:none">
            <i class="ki-outline ki-file-down fs-5 text-white"></i>
            Download Slip ZIP (<span id="selectedReleasedSlipCount">0</span>/20)
        </button>
    </div>
</div>

<div class="table-responsive">
    <table id="payrollTableReleasedSlip" class="table align-middle mb-0">
        <thead>
            <tr>
                <th rowspan="2" class="text-center align-middle"></th>
                <th rowspan="2" class="text-center align-middle">#</th>
                <th rowspan="2" class="text-center align-middle min-w-90px">Periode</th>
                <th rowspan="2" class="text-center align-middle">NIK</th>
                <th rowspan="2" class="text-start align-middle min-w-175px">Nama Karyawan</th>
                <th rowspan="2" class="text-start align-middle min-w-150px">Company</th>
                <th rowspan="2" class="text-center align-middle">Tipe</th>
                <th rowspan="2" class="text-center align-middle">PTKP</th>
                <th rowspan="2" class="text-end align-middle">Gaji Pokok</th>
                <th colspan="6" class="text-center pl-th-insentif">Monthly Insentif</th>
                <th colspan="4" class="text-center pl-th-allowance">Monthly Allowance</th>
                <th colspan="3" class="text-center pl-th-yearly">Yearly Benefit</th>
                <th colspan="6" class="text-center pl-th-potongan">Potongan</th>
                <th colspan="6" class="text-center pl-th-bpjstk">BPJS TK</th>
                <th colspan="2" class="text-center pl-th-bpjskes">BPJS KES</th>
                <th colspan="5" class="text-center pl-th-lainnya">Lainnya</th>
                <th colspan="5" class="text-center pl-th-summary">Summary</th>
                <th rowspan="2" class="text-center align-middle min-w-90px">Aksi</th>
            </tr>
            <tr>
                <th class="text-end pl-th-insentif">Monthly KPI</th>
                <th class="text-end pl-th-insentif">Overtime</th>
                <th class="text-end pl-th-insentif">Medical</th>
                <th class="text-end pl-th-insentif">Insentif Sholat</th>
                <th class="text-end pl-th-insentif">Monthly Bonus</th>
                <th class="text-end pl-th-insentif">Rapel</th>
                <th class="text-end pl-th-allowance">Tunj. Pulsa</th>
                <th class="text-end pl-th-allowance">Tunj. Kehadiran</th>
                <th class="text-end pl-th-allowance">Tunj. Transport</th>
                <th class="text-end pl-th-allowance">Tunj. Lainnya</th>
                <th class="text-end pl-th-yearly">Yearly Bonus</th>
                <th class="text-end pl-th-yearly">THR</th>
                <th class="text-end pl-th-yearly">Other</th>
                <th class="text-end pl-th-potongan">CA Corporate</th>
                <th class="text-end pl-th-potongan">CA Personal</th>
                <th class="text-end pl-th-potongan">CA Kehadiran</th>
                <th class="text-end pl-th-potongan">BPJS TK</th>
                <th class="text-end pl-th-potongan">BPJS Kes</th>
                <th class="text-end pl-th-potongan">PPh 21 Ded</th>
                <th class="text-end pl-th-bpjstk">JHT 3.7%</th>
                <th class="text-end pl-th-bpjstk">JHT 2%</th>
                <th class="text-end pl-th-bpjstk">JKK 0.24%</th>
                <th class="text-end pl-th-bpjstk">JKM 0.3%</th>
                <th class="text-end pl-th-bpjstk">JP 2%</th>
                <th class="text-end pl-th-bpjstk">JP 1%</th>
                <th class="text-end pl-th-bpjskes">Kes 4%</th>
                <th class="text-end pl-th-bpjskes">Kes 1%</th>
                <th class="text-end pl-th-lainnya">PPh 21</th>
                <th class="text-end pl-th-lainnya">GLH</th>
                <th class="text-end pl-th-lainnya">LM</th>
                <th class="text-end pl-th-lainnya">Lainnya</th>
                <th class="text-end pl-th-lainnya">Tunjangan</th>
                <th class="text-end pl-th-summary">Total Bruto</th>
                <th class="text-end pl-th-summary">Salary</th>
                <th class="text-end pl-th-summary">Total Penerimaan</th>
                <th class="text-end pl-th-summary">Total Potongan</th>
                <th class="text-end pl-th-summary">Gaji Bersih</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>
