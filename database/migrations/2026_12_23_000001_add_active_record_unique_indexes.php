<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use RuntimeException;

return new class extends Migration
{
    public function up(): void
    {
        DB::transaction(function (): void {
            $duplicateAbsensi = DB::table('absensis')
                ->select('karyawan_id', 'tanggal')
                ->whereNull('deleted_at')
                ->groupBy('karyawan_id', 'tanggal')
                ->havingRaw('COUNT(*) > 1')
                ->limit(10)
                ->get();

            $duplicateEvaluations = DB::table('kpi_evaluations')
                ->select('karyawan_id', 'periode')
                ->whereNull('deleted_at')
                ->groupBy('karyawan_id', 'periode')
                ->havingRaw('COUNT(*) > 1')
                ->limit(10)
                ->get();

            if ($duplicateAbsensi->isNotEmpty() || $duplicateEvaluations->isNotEmpty()) {
                $details = [];

                if ($duplicateAbsensi->isNotEmpty()) {
                    $details[] = 'Absensi aktif duplikat (karyawan_id, tanggal): '.$duplicateAbsensi->toJson();
                }

                if ($duplicateEvaluations->isNotEmpty()) {
                    $details[] = 'Evaluasi KPI aktif duplikat (karyawan_id, periode): '.$duplicateEvaluations->toJson();
                }

                throw new RuntimeException(
                    "Migrasi indeks unik dibatalkan karena ditemukan data aktif duplikat. Periksa dan rapikan data berikut secara manual sebelum menjalankan migrasi ulang:\n"
                    .implode("\n", $details)
                );
            }

            // Hapus unique index global warisan Prisma. Index ini juga membatasi
            // baris soft-delete, sehingga harus diganti, bukan dipertahankan.
            DB::statement('DROP INDEX IF EXISTS absensis_karyawan_id_tanggal_key');

            // Partial unique indexes: hanya baris aktif yang harus unik.
            DB::statement(
                'CREATE UNIQUE INDEX absensi_active_employee_date_unique '
                .'ON absensis (karyawan_id, tanggal) WHERE deleted_at IS NULL'
            );

            DB::statement(
                'CREATE UNIQUE INDEX kpi_active_employee_period_unique '
                .'ON kpi_evaluations (karyawan_id, periode) WHERE deleted_at IS NULL'
            );
        });
    }

    public function down(): void
    {
        DB::transaction(function (): void {
            DB::statement('DROP INDEX IF EXISTS absensi_active_employee_date_unique');
            DB::statement('DROP INDEX IF EXISTS kpi_active_employee_period_unique');

            $duplicates = DB::table('absensis')
                ->select('karyawan_id', 'tanggal')
                ->groupBy('karyawan_id', 'tanggal')
                ->havingRaw('COUNT(*) > 1')
                ->limit(1)
                ->exists();

            if ($duplicates) {
                throw new RuntimeException(
                    'Rollback tidak dapat mengembalikan unique index global absensi karena ada pasangan karyawan/tanggal yang berulang pada data soft-delete.'
                );
            }

            DB::statement(
                'CREATE UNIQUE INDEX absensis_karyawan_id_tanggal_key '
                .'ON absensis (karyawan_id, tanggal)'
            );
        });
    }
};
