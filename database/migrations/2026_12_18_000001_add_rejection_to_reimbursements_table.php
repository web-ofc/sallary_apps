<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Penolakan reimbursement. Kolom status tetap 0/1 (pending/approved) supaya perhitungan budget
     * dan payroll tidak berubah; ditolak = status 0 dengan rejected_at terisi.
     */
    public function up(): void
    {
        Schema::table('reimbursements', function (Blueprint $table) {
            $table->dateTime('rejected_at')->nullable()->after('approved_at');
            $table->unsignedBigInteger('rejected_id')->nullable()->after('rejected_at');
            $table->string('reject_reason')->nullable()->after('rejected_id');
        });

        // Rekap per periode: yang ditolak tidak lagi dihitung sebagai pending.
        DB::statement("
            CREATE OR REPLACE VIEW reimbursement_child_sum AS
            SELECT
                r.karyawan_id,
                r.periode_slip,
                r.status,
                COUNT(r.id) AS jumlah_reimbursement,
                COALESCE(SUM(
                    COALESCE(rc.tagihan_dokter, 0) + COALESCE(rc.tagihan_obat, 0) +
                    COALESCE(rc.tagihan_kacamata, 0) + COALESCE(rc.tagihan_gigi, 0)
                ), 0) AS total_harga
            FROM reimbursements r
            LEFT JOIN reimbursement_childs rc ON rc.reimbursement_id = r.id
            WHERE r.deleted_at IS NULL AND r.rejected_at IS NULL
            GROUP BY r.karyawan_id, r.periode_slip, r.status
        ");
    }

    public function down(): void
    {
        DB::statement("
            CREATE OR REPLACE VIEW reimbursement_child_sum AS
            SELECT
                r.karyawan_id,
                r.periode_slip,
                r.status,
                COUNT(r.id) AS jumlah_reimbursement,
                COALESCE(SUM(
                    COALESCE(rc.tagihan_dokter, 0) + COALESCE(rc.tagihan_obat, 0) +
                    COALESCE(rc.tagihan_kacamata, 0) + COALESCE(rc.tagihan_gigi, 0)
                ), 0) AS total_harga
            FROM reimbursements r
            LEFT JOIN reimbursement_childs rc ON rc.reimbursement_id = r.id
            WHERE r.deleted_at IS NULL
            GROUP BY r.karyawan_id, r.periode_slip, r.status
        ");

        Schema::table('reimbursements', function (Blueprint $table) {
            $table->dropColumn(['rejected_at', 'rejected_id', 'reject_reason']);
        });
    }
};
