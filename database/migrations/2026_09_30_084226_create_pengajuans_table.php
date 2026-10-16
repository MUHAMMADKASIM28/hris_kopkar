<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuans', function (Blueprint $table) {
            $table->uuid('id')->primary();                              // ← UUID
            $table->uuid('karyawan_id');                                // ← UUID

            $table->string('jenis', 20);                                // izin, sakit, cuti
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->text('alasan');

            $table->string('lampiran')->nullable();                     // surat dokter (wajib untuk sakit)
            $table->json('detail_tambahan')->nullable();                // untuk cuti nanti

            $table->string('status', 20)->default('menunggu');          // menunggu, disetujui, ditolak
            $table->text('catatan_hr')->nullable();

            $table->uuid('approved_by')->nullable();                    // ← UUID
            $table->timestamp('approved_at')->nullable();

            $table->timestamps();

            // ==========================================
            // FOREIGN KEYS
            // ==========================================
            $table->foreign('karyawan_id')->references('id')->on('karyawans')->cascadeOnDelete();
            $table->foreign('approved_by')->references('id')->on('users')->nullOnDelete();

            // ==========================================
            // INDEX
            // ==========================================
            $table->index(['karyawan_id', 'status']);
            $table->index(['tanggal_mulai', 'tanggal_selesai']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuans');
    }
};