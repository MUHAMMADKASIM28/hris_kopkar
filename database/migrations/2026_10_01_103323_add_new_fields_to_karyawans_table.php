<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('karyawans', function (Blueprint $table) {
            // ==========================================
            // Kelompok Identitas Tambahan
            // ==========================================
            $table->string('nik_ktp')->nullable()->unique();
            $table->string('nama_ibu_kandung')->nullable();
            $table->string('jenjang_pendidikan')->nullable();
            $table->string('jurusan')->nullable();

            // ==========================================
            // Legalitas & Bank
            // ==========================================
            $table->string('no_bpjs_tk')->nullable();
            $table->string('no_bpjs_kesehatan')->nullable();
            $table->string('nama_bank')->nullable();

            // ==========================================
            // TMT (Tanggal Mulai Tugas)
            // ==========================================
            $table->date('tmt_masuk')->nullable();
            $table->date('tmt_organik')->nullable();
            $table->date('tmt_pensiun')->nullable();
            $table->date('tmt_kontrak')->nullable();
            $table->date('tmt_habis_kontrak')->nullable();

            // ==========================================
            // Tipe Jabatan & Direktorat
            // ==========================================
            $table->string('tipe_jabatan')->nullable();
            $table->string('direktorat')->nullable();

            // ==========================================
            // Legacy fields (untuk kompatibilitas, tetap nullable)
            // ==========================================
            $table->string('divisi')->nullable();
            $table->string('seksi')->nullable();
            $table->string('unit_kerja')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('karyawans', function (Blueprint $table) {
            $table->dropColumn([
                'nik_ktp',
                'nama_ibu_kandung',
                'jenjang_pendidikan',
                'jurusan',
                'no_bpjs_tk',
                'no_bpjs_kesehatan',
                'nama_bank',
                'tmt_masuk',
                'tmt_organik',
                'tmt_pensiun',
                'tmt_kontrak',
                'tmt_habis_kontrak',
                'tipe_jabatan',
                'direktorat',
                'divisi',
                'seksi',
                'unit_kerja',
            ]);
        });
    }
};