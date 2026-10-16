<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('legal_perizinans', function (Blueprint $table) {
            $table->uuid('id')->primary();

            // Info Dokumen
            $table->string('kategori_perizinan');
            $table->string('jenis_dokumen');
            $table->string('nomor_dokumen')->nullable();
            $table->date('tanggal_terbit')->nullable();
            $table->string('masa_berlaku')->nullable();
            $table->string('instansi_penerbit')->nullable();
            $table->string('status')->default('Aktif');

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
        Schema::dropIfExists('legal_perizinans');
    }
};