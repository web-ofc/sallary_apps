<?php
// app/Imports/PayrollImport.php - UPDATED WITH REIMBURSEMENT AUTO-FILL

namespace App\Imports;

use App\Models\Payroll;
use App\Models\Karyawan;
use App\Models\Company;
use App\Models\ReimbursementChildSum; // ✅ TAMBAH INI
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsErrors;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

class PayrollImport implements WithMultipleSheets
{
    use Importable;
    
    protected $payrollSheet;
    
    public function sheets(): array
    {
        $this->payrollSheet = new PayrollDataSheet();
        
        return [
            0 => $this->payrollSheet,
        ];
    }
    
    public function getValidationErrors()
    {
        return $this->payrollSheet ? $this->payrollSheet->getValidationErrors() : [];
    }
    
    public function getValidRows()
    {
        return $this->payrollSheet ? $this->payrollSheet->getValidRows() : [];
    }
    
    public function getProcessedRows()
    {
        return $this->payrollSheet ? $this->payrollSheet->getProcessedRows() : 0;
    }
}

class PayrollDataSheet implements ToCollection, WithHeadingRow, SkipsOnError, SkipsOnFailure
{
    use SkipsErrors, SkipsFailures;
    
    protected $validationErrors = [];
    protected $validRows = [];
    protected $processedRows = 0;
    
    // Map untuk validasi existence
    protected $karyawanMap = [];
    protected $companyMap = [];
    protected $reimbursementMap = []; // ✅ BARU: Map reimbursement by karyawan_id + periode
    
    public function headingRow(): int
    {
        return 4;
    }
    
    public function collection(Collection $rows)
    {
        Log::info('Starting Payroll Import', ['total_rows' => $rows->count()]);
        
        // ✅ Collect unique combinations untuk preload
        $absenKaryawanIds = [];
        $absenCompanyIds = [];
        $reimbursementKeys = []; // Format: "karyawan_id|periode"
        
        foreach ($rows as $row) {
            if (!$this->isEmptyRow($row)) {
                if (!empty($row['karyawan_id']) && is_numeric($row['karyawan_id'])) {
                    $absenKaryawanIds[] = (int) $row['karyawan_id'];
                    
                    // ✅ Collect reimbursement key
                    if (!empty($row['periode'])) {
                        $key = (int)$row['karyawan_id'] . '|' . trim($row['periode']);
                        $reimbursementKeys[$key] = true;
                    }
                }
                if (!empty($row['company_id']) && is_numeric($row['company_id'])) {
                    $absenCompanyIds[] = (int) $row['company_id'];
                }
            }
        }
        
        $absenKaryawanIds = array_unique($absenKaryawanIds);
        $absenCompanyIds = array_unique($absenCompanyIds);
        $reimbursementKeys = array_keys($reimbursementKeys);
        
        Log::info('Preloading data for validation', [
            'absen_karyawan_ids_count' => count($absenKaryawanIds),
            'absen_company_ids_count' => count($absenCompanyIds),
            'reimbursement_keys_count' => count($reimbursementKeys)
        ]);
        
        // ✅ Preload semua data
        $this->preloadKaryawan($absenKaryawanIds);
        $this->preloadCompanies($absenCompanyIds);
        $this->preloadReimbursements($absenKaryawanIds, $rows); // ✅ BARU
        
        Log::info('Data preloaded', [
            'karyawan_loaded' => count($this->karyawanMap),
            'companies_loaded' => count($this->companyMap),
            'reimbursements_loaded' => count($this->reimbursementMap)
        ]);
        
        // Track duplikasi dalam Excel
        $excelCombinations = [];
        
        // Validate each row
        foreach ($rows as $index => $row) {
            $rowNumber = $index + 5;
            
            if ($this->isEmptyRow($row)) {
                continue;
            }
            
            $this->processedRows++;
            
            // Check duplikasi dalam Excel
            $periode = trim($row['periode'] ?? '');
            $karyawanId = $row['karyawan_id'] ?? null;
            
            if (!empty($periode) && !empty($karyawanId) && is_numeric($karyawanId)) {
                $combinationKey = $periode . '|' . (int)$karyawanId;
                
                if (isset($excelCombinations[$combinationKey])) {
                    $firstRowNumber = $excelCombinations[$combinationKey];
                    
                    $this->validationErrors[] = [
                        'row' => $rowNumber,
                        'data' => [
                            'periode' => $periode,
                            'karyawan_id' => $karyawanId,
                            'company_id' => $row['company_id'] ?? '',
                        ],
                        'errors' => [
                            "Duplikasi dalam Excel: Periode '{$periode}' untuk karyawan_id '{$karyawanId}' sudah ada di row {$firstRowNumber}"
                        ]
                    ];
                    
                    continue;
                }
                
                $excelCombinations[$combinationKey] = $rowNumber;
            }
            
            $validation = $this->validateRow($row, $rowNumber);
            
            if (!empty($validation['errors'])) {
                $this->validationErrors[] = [
                    'row' => $rowNumber,
                    'data' => [
                        'periode' => $row['periode'] ?? '',
                        'karyawan_id' => $row['karyawan_id'] ?? '',
                        'company_id' => $row['company_id'] ?? '',
                    ],
                    'errors' => $validation['errors']
                ];
            } else {
                $this->validRows[] = $validation['data'];
            }
        }
        
        Log::info('Payroll Import Completed', [
            'processed_rows' => $this->processedRows,
            'valid_rows' => count($this->validRows),
            'error_rows' => count($this->validationErrors)
        ]);
    }
    
    /**
     * ✅ Preload karyawan
     */
    private function preloadKaryawan(array $absenKaryawanIds)
    {
        if (empty($absenKaryawanIds)) return;
        
        try {
            Log::info('Loading karyawan from database', ['count' => count($absenKaryawanIds)]);
            
            $karyawans = Karyawan::whereIn('absen_karyawan_id', $absenKaryawanIds)
                ->select([
                    'absen_karyawan_id',
                    'nik',
                    'nama_lengkap',
                    'email_pribadi',
                    'status_resign'
                ])
                ->get();
            
            foreach ($karyawans as $karyawan) {
                $this->karyawanMap[$karyawan->absen_karyawan_id] = [
                    'nik' => $karyawan->nik,
                    'nama_lengkap' => $karyawan->nama_lengkap,
                    'email_pribadi' => $karyawan->email_pribadi,
                    'status_resign' => $karyawan->status_resign,
                ];
            }
            
            Log::info('Karyawan preloaded', [
                'loaded' => count($this->karyawanMap),
                'requested' => count($absenKaryawanIds)
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error preloading karyawan', [
                'error' => $e->getMessage()
            ]);
        }
    }
    
    /**
     * ✅ Preload companies
     */
    private function preloadCompanies(array $absenCompanyIds)
    {
        if (empty($absenCompanyIds)) return;
        
        try {
            Log::info('Loading companies from database', ['count' => count($absenCompanyIds)]);
            
            $companies = Company::whereIn('absen_company_id', $absenCompanyIds)
                ->select([
                    'absen_company_id',
                    'code',
                    'company_name'
                ])
                ->get();
            
            foreach ($companies as $company) {
                $this->companyMap[$company->absen_company_id] = [
                    'code' => $company->code,
                    'company_name' => $company->company_name,
                ];
            }
            
            Log::info('Companies preloaded', [
                'loaded' => count($this->companyMap),
                'requested' => count($absenCompanyIds)
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error preloading companies', [
                'error' => $e->getMessage()
            ]);
        }
    }
    
    /**
     * ✅ BARU: Preload reimbursements (OPTIMIZED dengan 1 query)
     */
    private function preloadReimbursements(array $absenKaryawanIds, Collection $rows)
    {
        if (empty($absenKaryawanIds)) return;
        
        try {
            // Extract unique periodes dari rows
            $periodes = [];
            foreach ($rows as $row) {
                if (!$this->isEmptyRow($row) && !empty($row['periode'])) {
                    $periodes[] = trim($row['periode']);
                }
            }
            $periodes = array_unique($periodes);
            
            if (empty($periodes)) return;
            
            Log::info('Loading reimbursements from database', [
                'karyawan_count' => count($absenKaryawanIds),
                'periode_count' => count($periodes)
            ]);
            
            // ✅ 1 QUERY ONLY - ambil semua kombinasi karyawan + periode yang approved
            $reimbursements = ReimbursementChildSum::whereIn('karyawan_id', $absenKaryawanIds)
                ->whereIn('periode_slip', $periodes)
                ->where('status', true) // only approved
                ->select([
                    'karyawan_id',
                    'periode_slip',
                    'total_harga'
                ])
                ->get();
            
            // Build map: "karyawan_id|periode" => total_harga
            foreach ($reimbursements as $reimb) {
                $key = $reimb->karyawan_id . '|' . $reimb->periode_slip;
                $this->reimbursementMap[$key] = (int) $reimb->total_harga;
            }
            
            Log::info('Reimbursements preloaded', [
                'loaded' => count($this->reimbursementMap),
                'query_count' => 1
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error preloading reimbursements', [
                'error' => $e->getMessage()
            ]);
        }
    }
    
    /**
     * ✅ Validate row - AUTO FILL medical_reimbursement
     */
    private function validateRow($row, $rowNumber)
    {
        $errors = [];
        $data = [];
        
        // 1. Periode
        $periode = trim($row['periode'] ?? '');
        if (empty($periode)) {
            $errors[] = 'Periode wajib diisi';
        } elseif (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $periode)) {
            $errors[] = 'Format periode harus YYYY-MM (contoh: 2025-01)';
        }
        $data['periode'] = $periode;
        
        // 2. Karyawan ID
        $absenKaryawanId = $row['karyawan_id'] ?? null;
        
        if (empty($absenKaryawanId) || !is_numeric($absenKaryawanId)) {
            $errors[] = 'karyawan_id wajib diisi dan harus berupa angka';
        } else {
            $absenKaryawanId = (int) $absenKaryawanId;
            
            if (!isset($this->karyawanMap[$absenKaryawanId])) {
                $errors[] = "karyawan_id '{$absenKaryawanId}' tidak ditemukan di database (belum disinkronisasi?)";
            } else {
                $karyawan = $this->karyawanMap[$absenKaryawanId];
                
                if ($karyawan['status_resign'] == true || $karyawan['status_resign'] == 1) {
                    $errors[] = "Karyawan '{$karyawan['nama_lengkap']}' (ID: {$absenKaryawanId}) sudah resign";
                } else {
                    $data['karyawan_id'] = $absenKaryawanId;
                    $data['karyawan_nama'] = $karyawan['nama_lengkap'];
                    $data['karyawan_nik'] = $karyawan['nik'] ?? '-';
                    $data['absen_karyawan_id'] = $absenKaryawanId;
                }
            }
        }
        
        // 3. Company ID
        $absenCompanyId = $row['company_id'] ?? null;
        
        if (!empty($absenCompanyId)) {
            if (!is_numeric($absenCompanyId)) {
                $errors[] = 'company_id harus berupa angka';
            } else {
                $absenCompanyId = (int) $absenCompanyId;
                
                if (!isset($this->companyMap[$absenCompanyId])) {
                    $errors[] = "company_id '{$absenCompanyId}' tidak ditemukan di database (belum disinkronisasi?)";
                } else {
                    $company = $this->companyMap[$absenCompanyId];
                    
                    $data['company_id'] = $absenCompanyId;
                    $data['company_name'] = $company['company_name'];
                    $data['company_code'] = $company['code'] ?? '-';
                    $data['absen_company_id'] = $absenCompanyId;
                }
            }
        } else {
            $data['company_id'] = null;
            $data['company_name'] = null;
            $data['company_code'] = null;
            $data['absen_company_id'] = null;
        }
        
        // 4. Duplicate check
        if (empty($errors) && !empty($data['periode']) && !empty($data['karyawan_id'])) {
            $exists = Payroll::where('periode', $data['periode'])
                            ->where('karyawan_id', $data['karyawan_id'])
                            ->exists();
            if ($exists) {
                $errors[] = "Payroll untuk periode {$data['periode']} dan karyawan ini sudah ada";
            }
        }
        
        // 5. ✅ AUTO-FILL MEDICAL REIMBURSEMENT dari preloaded map
        if (!empty($data['karyawan_id']) && !empty($data['periode'])) {
            $reimbKey = $data['karyawan_id'] . '|' . $data['periode'];
            
            if (isset($this->reimbursementMap[$reimbKey])) {
                $data['medical_reimbursement'] = $this->reimbursementMap[$reimbKey];
                
                Log::debug('Medical reimbursement auto-filled', [
                    'karyawan_id' => $data['karyawan_id'],
                    'periode' => $data['periode'],
                    'amount' => $data['medical_reimbursement']
                ]);
            } else {
                // ✅ Tidak ada reimbursement = set 0 (atau null jika lu mau)
                $data['medical_reimbursement'] = 0;
            }
        } else {
            $data['medical_reimbursement'] = 0;
        }
        
        // 6. Numeric fields (SKIP medical_reimbursement karena udah di-handle)
        $numericFields = [
            'gaji_pokok', 'monthly_kpi', 'overtime', // medical_reimbursement REMOVED
            'insentif_sholat', 'monthly_bonus', 'rapel',
            'tunjangan_pulsa', 'tunjangan_kehadiran', 'tunjangan_transport', 'tunjangan_lainnya',
            'yearly_bonus', 'thr', 'other',
            'ca_corporate', 'ca_personal', 'ca_kehadiran', 'pph_21',
            'bpjs_tenaga_kerja', 'bpjs_kesehatan', 'pph_21_deduction',
            'bpjs_tk_jht_3_7_percent', 'bpjs_tk_jht_2_percent',
            'bpjs_tk_jkk_0_24_percent', 'bpjs_tk_jkm_0_3_percent',
            'bpjs_tk_jp_2_percent', 'bpjs_tk_jp_1_percent',
            'bpjs_kes_4_percent', 'bpjs_kes_1_percent', 'glh', 'lm', 'lainnya'
        ];

        // Kolom BPJS persentase: wajib >= 0 karena sistem/view sudah otomatis mengonversi ke potongan (minus)
        $bpjsPositiveFields = [
            'bpjs_tk_jht_3_7_percent', 'bpjs_tk_jht_2_percent',
            'bpjs_tk_jkk_0_24_percent', 'bpjs_tk_jkm_0_3_percent',
            'bpjs_tk_jp_2_percent', 'bpjs_tk_jp_1_percent',
            'bpjs_kes_4_percent', 'bpjs_kes_1_percent',
        ];

        // Kolom penghasilan / pajak: wajib >= 0
        $mustBePositiveFields = [
            'gaji_pokok', 'monthly_kpi', 'overtime',
            'insentif_sholat', 'monthly_bonus', 'rapel',
            'tunjangan_pulsa', 'tunjangan_kehadiran', 'tunjangan_transport', 'tunjangan_lainnya',
            'yearly_bonus', 'thr', 'glh', 'lm', 'pph_21', 'pph_21_deduction',
        ];

        // Kolom potongan langsung (tidak di-negasi di codingan/view): wajib <= 0 (minus atau 0)
        $mustBeNegativeOrZeroFields = [
            'ca_corporate', 'ca_personal', 'ca_kehadiran',
            'bpjs_tenaga_kerja', 'bpjs_kesehatan',
        ];
        
        foreach ($numericFields as $field) {
            $value = $row[$field] ?? null;
            
            if ($value === null || $value === '') {
                $data[$field] = null;
                continue;
            }
            
            $label = ucwords(str_replace('_', ' ', $field));

            if (!is_numeric($value)) {
                $errors[] = "{$label} harus berupa angka";
                continue;
            }

            $intVal = (int) $value;

            if (in_array($field, $bpjsPositiveFields, true) && $intVal < 0) {
                $errors[] = "{$label} tidak boleh minus ({$intVal}) — isi angka positif saja, sistem sudah otomatis menghitung sebagai potongan";
            } elseif (in_array($field, $mustBePositiveFields, true) && $intVal < 0) {
                $errors[] = "{$label} tidak boleh minus ({$intVal}) — harus diisi angka positif atau 0";
            } elseif (in_array($field, $mustBeNegativeOrZeroFields, true) && $intVal > 0) {
                $errors[] = "{$label} tidak boleh positif ({$intVal}) — harus diisi minus atau 0 (contoh: -{$intVal})";
            } else {
                $data[$field] = $intVal;
            }
        }
        
        // 7. Salary type
        $salaryType = strtolower(trim($row['salary_type'] ?? ''));
        if (!empty($salaryType)) {
            if (!in_array($salaryType, ['gross', 'nett'])) {
                $errors[] = "Salary type harus 'gross' atau 'nett'";
            } else {
                $data['salary_type'] = $salaryType;
            }
        } else {
            $data['salary_type'] = null;
        }
        
        $data['is_released'] = false;
        
        return [
            'errors' => $errors,
            'data' => $data
        ];
    }
    
    private function isEmptyRow($row)
    {
        $filtered = array_filter($row->toArray(), function($value) {
            return !is_null($value) && $value !== '';
        });
        
        return empty($filtered);
    }
    
    public function getValidationErrors()
    {
        return $this->validationErrors;
    }
    
    public function getValidRows()
    {
        return $this->validRows;
    }
    
    public function getProcessedRows()
    {
        return $this->processedRows;
    }
}