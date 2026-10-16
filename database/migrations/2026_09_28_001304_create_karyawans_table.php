<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('karyawans', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('user_id')->nullable()->unique();
            $table->timestamps();
            $table->boolean('is_active')->default(true);

            // ==========================================
            // A. Kelompok Identitas & Kontak
            // ==========================================
            $table->string('nik')->unique(); // NIK Internal
            $table->string('nik_ktp')->unique()->nullable(); // NIK KTP
            $table->string('nama_lengkap');
            $table->string('tempat_lahir')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('jenis_kelamin')->nullable(); // L / P
            $table->string('agama')->nullable();
            $table->string('status_pernikahan')->nullable();
            $table->string('nama_ibu_kandung')->nullable();
            
            // Kontak & Alamat
            $table->text('alamat')->nullable();
            $table->string('no_telp')->nullable(); // No HP / WA
            $table->string('email')->nullable();

            // Pendidikan
            $table->string('jenjang_pendidikan')->nullable(); // SMA/D3/S1/S2
            $table->string('jurusan')->nullable();

            // ==========================================
            // B. Kelompok Legalitas & Keuangan (Non-Nominal)
            // ==========================================
            $table->string('no_bpjs_tk')->nullable(); // BPJS Ketenagakerjaan
            $table->string('no_bpjs_kesehatan')->nullable(); // BPJS Kesehatan
            $table->string('nama_bank')->nullable();
            $table->string('nomor_rekening')->nullable();

            // ==========================================
            // C. Kelompok Kepegawaian & Penempatan
            // ==========================================
            $table->string('status_karyawan')->nullable(); // Organik / PKWT / OS
            $table->string('tipe_jabatan')->nullable(); // Pengurus / Karyawan
            
            // Kondisi Organik
            $table->date('tmt_masuk')->nullable();
            $table->date('tmt_organik')->nullable();
            $table->date('tmt_pensiun')->nullable();

            // Kondisi PKWT / OS
            $table->date('tmt_kontrak')->nullable();
            $table->date('tmt_habis_kontrak')->nullable();

            // Kondisi Pengurus
            $table->string('direktorat')->nullable(); // Ketua, Sekretaris, Bendahara

            // Kondisi Karyawan Biasa (Relasi ke Master Data)
            // Catatan: Untuk sementara kita simpan sebagai string, nanti bisa diubah ke UUID jika Master Data sudah siap
            $table->string('divisi')->nullable();
            $table->string('seksi')->nullable();
            $table->string('unit_kerja')->nullable(); 

            // Relasi Master Data (Golongan, Posisi, Unit Kerja)
            $table->uuid('golongan_id')->nullable(); // Hanya untuk Organik
            $table->uuid('posisi_id')->nullable();
            $table->uuid('unit_kerja_id')->nullable();

            // ==========================================
            // FOREIGN KEYS
            // ==========================================
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('golongan_id')->references('id')->on('golongans')->nullOnDelete();
            $table->foreign('posisi_id')->references('id')->on('posisis')->nullOnDelete();
            $table->foreign('unit_kerja_id')->references('id')->on('unit_kerjas')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('karyawans');
    }
};