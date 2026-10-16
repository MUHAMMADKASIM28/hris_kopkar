<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('legal_kontraks', function (Blueprint $table) {
            $table->uuid('id')->primary();

            // Info Dokumen
            $table->string('jenis_dokumen');
            $table->string('kategori');
            $table->string('nomor_dokumen')->nullable();

            // Para Pihak
            $table->string('pihak_1')->nullable();
            $table->string('pihak_2')->nullable();

            // Periode
            $table->date('tanggal_perjanjian')->nullable();
            $table->date('tanggal_mulai')->nullable();
            $table->date('tanggal_berakhir')->nullable();
            $table->string('jangka_waktu')->nullable();

            $table->string('status')->default('Aktif');

            // Unit Kerja (tanpa FK)
            $table->uuid('unit_kerja_id')->nullable();

            // File
            $table->string('file_path')->nullable();
            $table->string('file_name')->nullable();
            $table->integer('file_size')->nullable();
            $table->string('file_mime')->nullable();

            // Meta
            $table->text('keterangan')->nullable();
            $table->uuid('uploaded_by')->nullable();   // tanpa FK

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('legal_kontraks');
    }
};