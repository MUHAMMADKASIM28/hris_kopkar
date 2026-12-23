<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RuntimeException;
use Throwable;

class AdoptPrismaSchema extends Command
{
    protected $signature = 'db:adopt-prisma-schema
        {--apply : Create missing Laravel support tables and adopt the verified legacy migration history}';

    protected $description = 'Safely adopt an existing Prisma-built HRIS PostgreSQL schema into Laravel migration history';

    /**
     * The 33 migrations whose effects are already present in the Prisma-aligned
     * database. The new active-record index migration is intentionally excluded.
     */
    private const LEGACY_MIGRATIONS = [
        '0001_01_01_000000_create_users_table',
        '0001_01_01_000001_create_cache_table',
        '0001_01_01_000002_create_jobs_table',
        '2026_09_25_032937_create_unit_kerjas_table',
        '2026_09_25_063256_create_posisis_table',
        '2026_09_25_065236_create_golongans_table',
        '2026_09_28_001304_create_karyawans_table',
        '2026_09_29_001953_create_absensis_table',
        '2026_09_30_084226_create_pengajuans_table',
        '2026_10_01_093503_create_divisis_table',
        '2026_10_01_093504_add_divisi_id_to_unit_kerjas_table',
        '2026_10_01_093505_add_unit_kerja_id_to_posisis_table',
        '2026_10_01_095459_remove_kategori_from_unit_kerjas_table',
        '2026_10_02_141249_create_shifts_table',
        '2026_10_02_141315_add_shift_id_to_absensis_table',
        '2026_10_05_110437_drop_check_constraint_from_absensis_shift',
        '2026_10_05_110938_rename_shift_to_shift_nama_in_absensis_table',
        '2026_10_05_141622_add_flag_keterlambatan_to_absensis_table',
        '2026_10_05_155821_create_legal_koperasis_table',
        '2026_10_05_155900_create_legal_perizinans_table',
        '2026_10_05_155914_create_legal_ketenagakerjaans_table',
        '2026_10_05_155929_create_legal_kontraks_table',
        '2026_10_05_155949_create_legal_surats_table',
        '2026_10_05_160011_create_legal_format_surats_table',
        '2026_10_08_080820_add_utj_to_posisis_table',
        '2026_10_27_090633_add_poin_golongan_to_golongans_table',
        '2026_10_27_091711_remove_level_hierarki_from_posisis_table',
        '2026_10_28_144829_add_grup_shift_to_unit_kerjas_table',
        '2026_10_28_150325_update_shifts_table_for_unit_kerja',
        '2026_10_28_151858_remove_grup_shift_from_unit_kerjas_table',
        '2026_10_29_084917_add_soft_deletes_to_main_tables',
        '2026_10_29_090206_add_soft_deletes_to_transaction_tables',
        '2026_10_29_141226_create_kpi_tables',
    ];

    /**
     * Required columns from the final Prisma-aligned application schema.
     * Extra Prisma-owned columns and tables are deliberately allowed.
     */
    private const REQUIRED_COLUMNS = [
        '_prisma_migrations' => ['id', 'checksum', 'finished_at', 'migration_name', 'logs', 'rolled_back_at', 'started_at', 'applied_steps_count'],
        'users' => ['id', 'name', 'email', 'email_verified_at', 'password', 'role', 'role_id', 'must_change_password', 'last_login_at', 'last_login_ip', 'remember_token', 'deleted_at', 'created_at', 'updated_at'],
        'divisis' => ['id', 'nama_divisi', 'kode', 'is_active', 'keterangan', 'deleted_at', 'created_at', 'updated_at'],
        'unit_kerjas' => ['id', 'nama_unit', 'divisi_id', 'is_active', 'keterangan', 'latitude', 'longitude', 'radius_toleransi', 'deleted_at', 'created_at', 'updated_at'],
        'posisis' => ['id', 'nama_posisi', 'keterangan', 'unit_kerja_id', 'is_active', 'utj_file', 'utj_file_name', 'utj_file_size', 'utj_uploaded_at', 'deleted_at', 'created_at', 'updated_at'],
        'golongans' => ['id', 'nama_golongan', 'keterangan', 'is_active', 'poin_golongan', 'deleted_at', 'created_at', 'updated_at'],
        'karyawans' => ['id', 'user_id', 'nik', 'nik_ktp', 'nama_lengkap', 'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin', 'agama', 'status_pernikahan', 'nama_ibu_kandung', 'alamat', 'no_telp', 'email', 'jenjang_pendidikan', 'jurusan', 'no_bpjs_tk', 'no_bpjs_kesehatan', 'nama_bank', 'nomor_rekening', 'status_karyawan', 'tipe_jabatan', 'tmt_masuk', 'tmt_organik', 'tmt_pensiun', 'tmt_kontrak', 'tmt_habis_kontrak', 'unit_kerja_id', 'posisi_id', 'golongan_id', 'direktorat', 'divisi', 'seksi', 'unit_kerja', 'is_active', 'deleted_at', 'created_at', 'updated_at'],
        'absensis' => ['id', 'karyawan_id', 'shift_id', 'shift_nama', 'tanggal', 'jam_masuk', 'jam_pulang', 'foto_masuk', 'foto_pulang', 'lat_masuk', 'lng_masuk', 'lat_pulang', 'lng_pulang', 'jarak_masuk', 'jarak_pulang', 'status_lokasi_masuk', 'status_lokasi_pulang', 'status', 'created_at', 'updated_at', 'menit_terlambat', 'status_masuk', 'menit_pulang_selisih', 'status_pulang', 'deleted_at'],
        'pengajuans' => ['id', 'karyawan_id', 'jenis', 'tanggal_mulai', 'tanggal_selesai', 'alasan', 'lampiran', 'detail_tambahan', 'status', 'catatan_hr', 'approved_by', 'approved_at', 'created_at', 'updated_at', 'deleted_at'],
        'shifts' => ['id', 'nama_shift', 'jam_masuk', 'jam_pulang', 'lintas_hari', 'unit_kerja_id', 'deleted_at', 'is_active', 'created_at', 'updated_at'],
        'legal_koperasis' => ['id', 'jenis_dokumen', 'nomor_dokumen', 'tanggal_dokumen', 'nama_koperasi', 'pejabat_penerbit', 'status', 'masa_berlaku', 'perubahan_ke', 'file_path', 'file_name', 'file_size', 'file_mime', 'keterangan', 'uploaded_by', 'created_at', 'updated_at'],
        'legal_perizinans' => ['id', 'kategori_perizinan', 'jenis_dokumen', 'nomor_dokumen', 'tanggal_terbit', 'masa_berlaku', 'instansi_penerbit', 'status', 'file_path', 'file_name', 'file_size', 'file_mime', 'keterangan', 'uploaded_by', 'created_at', 'updated_at'],
        'legal_ketenagakerjaans' => ['id', 'kategori', 'jenis_dokumen', 'nomor_dokumen', 'karyawan_id', 'nama_karyawan_manual', 'jabatan', 'tanggal_dokumen', 'status', 'file_path', 'file_name', 'file_size', 'file_mime', 'keterangan', 'uploaded_by', 'created_at', 'updated_at'],
        'legal_kontraks' => ['id', 'jenis_dokumen', 'kategori', 'nomor_dokumen', 'pihak_1', 'pihak_2', 'tanggal_perjanjian', 'tanggal_mulai', 'tanggal_berakhir', 'jangka_waktu', 'status', 'unit_kerja_id', 'file_path', 'file_name', 'file_size', 'file_mime', 'keterangan', 'uploaded_by', 'created_at', 'updated_at'],
        'legal_surats' => ['id', 'kategori', 'jenis_surat', 'nomor_surat', 'tanggal_surat', 'pihak_terkait', 'perihal', 'status', 'file_path', 'file_name', 'file_size', 'file_mime', 'keterangan', 'uploaded_by', 'created_at', 'updated_at'],
        'legal_format_surats' => ['id', 'nama', 'kategori', 'keterangan', 'file_path', 'file_name', 'file_size', 'file_mime', 'uploaded_by', 'created_at', 'updated_at'],
        'kpi_templates' => ['id', 'posisi_id', 'area_kinerja', 'nama_kpi', 'tujuan', 'target', 'rumus', 'bobot', 'is_active', 'deleted_at', 'created_at', 'updated_at'],
        'kpi_evaluations' => ['id', 'karyawan_id', 'periode', 'total_score', 'status', 'evaluated_by', 'created_at', 'updated_at', 'deleted_at'],
        'kpi_evaluation_details' => ['id', 'kpi_evaluation_id', 'kpi_template_id', 'realisasi', 'skor_akhir', 'created_at', 'updated_at'],
        'roles' => ['id', 'code', 'name', 'description', 'createdAt', 'updatedAt'],
        'permissions' => ['id', 'code', 'description'],
        'role_permissions' => ['roleId', 'permissionId'],
        'audit_logs' => ['id', 'actorId', 'action', 'entityType', 'entityId', 'beforeData', 'afterData', 'ipAddress', 'userAgent', 'createdAt'],
        'request_decisions' => ['id', 'requestId', 'actorId', 'decision', 'note', 'decidedAt'],
    ];

    private const REQUIRED_FOREIGN_KEYS = [
        'absensis_karyawan_id_fkey',
        'absensis_shift_id_fkey',
        'audit_logs_actorId_fkey',
        'karyawans_golongan_id_fkey',
        'karyawans_posisi_id_fkey',
        'karyawans_unit_kerja_id_fkey',
        'karyawans_user_id_fkey',
        'kpi_evaluation_details_kpi_evaluation_id_fkey',
        'kpi_evaluation_details_kpi_template_id_fkey',
        'kpi_evaluations_evaluated_by_fkey',
        'kpi_evaluations_karyawan_id_fkey',
        'kpi_templates_posisi_id_fkey',
        'pengajuans_approved_by_fkey',
        'pengajuans_karyawan_id_fkey',
        'posisis_unit_kerja_id_fkey',
        'request_decisions_requestId_fkey',
        'role_permissions_permissionId_fkey',
        'role_permissions_roleId_fkey',
        'shifts_unit_kerja_id_fkey',
        'unit_kerjas_divisi_id_fkey',
        'users_role_id_fkey',
    ];

    private const SUPPORT_TABLE_COLUMNS = [
        'password_reset_tokens' => ['email', 'token', 'created_at'],
        'sessions' => ['id', 'user_id', 'ip_address', 'user_agent', 'payload', 'last_activity'],
        'cache' => ['key', 'value', 'expiration'],
        'cache_locks' => ['key', 'owner', 'expiration'],
        'jobs' => ['id', 'queue', 'payload', 'attempts', 'reserved_at', 'available_at', 'created_at'],
        'job_batches' => ['id', 'name', 'total_jobs', 'pending_jobs', 'failed_jobs', 'failed_job_ids', 'options', 'cancelled_at', 'created_at', 'finished_at'],
        'failed_jobs' => ['id', 'uuid', 'connection', 'queue', 'payload', 'exception', 'failed_at'],
    ];

    public function handle(): int
    {
        if (DB::connection()->getDriverName() !== 'pgsql') {
            $this->error('Perintah ini hanya boleh dijalankan pada koneksi PostgreSQL.');
            return self::FAILURE;
        }

        try {
            $this->validateExistingSchema();
        } catch (Throwable $exception) {
            $this->error('Adopsi dibatalkan: '.$exception->getMessage());
            return self::FAILURE;
        }

        $this->info('Pemeriksaan skema berhasil.');
        $this->line('- 33 migrasi Laravel lama ditemukan di source code.');
        $this->line('- Skema aplikasi dan relasi Prisma wajib tersedia.');
        $this->line('- Riwayat Prisma cocok dan tabel migrations Laravel masih kosong.');
        $this->line('- Tujuh tabel pendukung Laravel akan dibuat jika belum ada.');

        if (! $this->option('apply')) {
            $this->warn('Mode pemeriksaan saja. Tidak ada perubahan database.');
            $this->comment('Jika hasil ini sesuai, jalankan ulang dengan --apply untuk menerapkan adopsi.');
            return self::SUCCESS;
        }

        try {
            DB::transaction(function (): void {
                $this->createMissingSupportTables();

                $rows = array_map(
                    fn (string $migration): array => [
                        'migration' => $migration,
                        'batch' => 1,
                    ],
                    self::LEGACY_MIGRATIONS
                );

                DB::table('migrations')->insert($rows);
            });
        } catch (Throwable $exception) {
            $this->error('Adopsi gagal dan transaksi dibatalkan: '.$exception->getMessage());
            return self::FAILURE;
        }

        $this->info('Adopsi skema selesai. Sebanyak 33 migrasi lama dicatat sebagai selesai.');
        $this->comment('Migrasi baru 2026_12_23_000001_add_active_record_unique_indexes tetap pending dan harus dijalankan dengan php artisan migrate.');
        return self::SUCCESS;
    }

    private function validateExistingSchema(): void
    {
        if (! Schema::hasTable('migrations') || ! Schema::hasColumns('migrations', ['id', 'migration', 'batch'])) {
            throw new RuntimeException('Tabel migrations Laravel tidak ditemukan atau strukturnya tidak sesuai.');
        }

        if (DB::table('migrations')->count() !== 0) {
            throw new RuntimeException('Tabel migrations tidak kosong. Perintah ini hanya untuk adopsi awal yang belum memiliki riwayat Laravel.');
        }

        foreach (self::REQUIRED_COLUMNS as $table => $columns) {
            if (! Schema::hasTable($table) || ! Schema::hasColumns($table, $columns)) {
                throw new RuntimeException("Tabel atau kolom wajib tidak lengkap: {$table}.");
            }
        }

        foreach (self::SUPPORT_TABLE_COLUMNS as $table => $columns) {
            if (Schema::hasTable($table) && ! Schema::hasColumns($table, $columns)) {
                throw new RuntimeException("Tabel pendukung {$table} sudah ada tetapi kolomnya tidak sesuai; tidak akan ditimpa.");
            }
        }

        $prismaMigrations = DB::table('_prisma_migrations')
            ->whereIn('migration_name', [
                '20261217073614_init_hris',
                '20261217075036_align_legacy_schema',
                '20261217082442_align_legacy_foreign_keys',
            ])
            ->whereNotNull('finished_at')
            ->whereNull('rolled_back_at')
            ->count();

        if ($prismaMigrations !== 3 || DB::table('_prisma_migrations')->count() !== 3) {
            throw new RuntimeException('Riwayat _prisma_migrations tidak cocok dengan tiga migrasi Prisma yang diharapkan.');
        }

        $foreignKeys = DB::table('pg_constraint')
            ->where('contype', 'f')
            ->pluck('conname')
            ->all();

        $missingForeignKeys = array_values(array_diff(self::REQUIRED_FOREIGN_KEYS, $foreignKeys));

        if ($missingForeignKeys !== []) {
            throw new RuntimeException('Foreign key wajib tidak lengkap: '.implode(', ', $missingForeignKeys));
        }

        $invalidRoles = DB::table('users')
            ->whereNotIn('role', ['admin', 'hr', 'karyawan'])
            ->distinct()
            ->pluck('role')
            ->all();

        if ($invalidRoles !== []) {
            throw new RuntimeException('Ditemukan nilai users.role di luar admin/hr/karyawan: '.implode(', ', $invalidRoles));
        }

        $legacyAbsensiIndex = DB::table('pg_indexes')
            ->where('schemaname', 'public')
            ->where('tablename', 'absensis')
            ->where('indexname', 'absensis_karyawan_id_tanggal_key')
            ->exists();

        if (! $legacyAbsensiIndex) {
            throw new RuntimeException('Index unik absensis_karyawan_id_tanggal_key tidak ditemukan; kondisi database berbeda dari hasil audit.');
        }

        $duplicateAbsensi = DB::table('absensis')
            ->select('karyawan_id', 'tanggal')
            ->whereNull('deleted_at')
            ->groupBy('karyawan_id', 'tanggal')
            ->havingRaw('COUNT(*) > 1')
            ->exists();

        $duplicateKpi = DB::table('kpi_evaluations')
            ->select('karyawan_id', 'periode')
            ->whereNull('deleted_at')
            ->groupBy('karyawan_id', 'periode')
            ->havingRaw('COUNT(*) > 1')
            ->exists();

        if ($duplicateAbsensi || $duplicateKpi) {
            throw new RuntimeException('Ditemukan duplikasi data aktif absensi atau KPI; rapikan data sebelum adopsi.');
        }

        foreach (self::LEGACY_MIGRATIONS as $migration) {
            if (! is_file(database_path('migrations/'.$migration.'.php'))) {
                throw new RuntimeException("File migrasi lama tidak ditemukan: {$migration}.php");
            }
        }

        if (count(self::LEGACY_MIGRATIONS) !== 33) {
            throw new RuntimeException('Daftar migrasi legacy internal tidak berjumlah 33.');
        }
    }

    private function createMissingSupportTables(): void
    {
        if (! Schema::hasTable('password_reset_tokens')) {
            Schema::create('password_reset_tokens', function (Blueprint $table): void {
                $table->string('email')->primary();
                $table->string('token');
                $table->timestamp('created_at')->nullable();
            });
        }

        if (! Schema::hasTable('sessions')) {
            Schema::create('sessions', function (Blueprint $table): void {
                $table->string('id')->primary();
                $table->uuid('user_id')->nullable()->index();
                $table->string('ip_address', 45)->nullable();
                $table->text('user_agent')->nullable();
                $table->longText('payload');
                $table->integer('last_activity')->index();
            });
        }

        if (! Schema::hasTable('cache')) {
            Schema::create('cache', function (Blueprint $table): void {
                $table->string('key')->primary();
                $table->mediumText('value');
                $table->bigInteger('expiration')->index();
            });
        }

        if (! Schema::hasTable('cache_locks')) {
            Schema::create('cache_locks', function (Blueprint $table): void {
                $table->string('key')->primary();
                $table->string('owner');
                $table->bigInteger('expiration')->index();
            });
        }

        if (! Schema::hasTable('jobs')) {
            Schema::create('jobs', function (Blueprint $table): void {
                $table->id();
                $table->string('queue')->index();
                $table->longText('payload');
                $table->unsignedSmallInteger('attempts');
                $table->unsignedInteger('reserved_at')->nullable();
                $table->unsignedInteger('available_at');
                $table->unsignedInteger('created_at');
            });
        }

        if (! Schema::hasTable('job_batches')) {
            Schema::create('job_batches', function (Blueprint $table): void {
                $table->string('id')->primary();
                $table->string('name');
                $table->integer('total_jobs');
                $table->integer('pending_jobs');
                $table->integer('failed_jobs');
                $table->longText('failed_job_ids');
                $table->mediumText('options')->nullable();
                $table->integer('cancelled_at')->nullable();
                $table->integer('created_at');
                $table->integer('finished_at')->nullable();
            });
        }

        if (! Schema::hasTable('failed_jobs')) {
            Schema::create('failed_jobs', function (Blueprint $table): void {
                $table->id();
                $table->string('uuid')->unique();
                $table->string('connection');
                $table->string('queue');
                $table->longText('payload');
                $table->longText('exception');
                $table->timestamp('failed_at')->useCurrent();
                $table->index(['connection', 'queue', 'failed_at']);
            });
        }
    }
}
