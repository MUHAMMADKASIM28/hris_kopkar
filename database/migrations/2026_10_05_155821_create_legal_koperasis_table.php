<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('legal_koperasis', function (Blueprint $table) {
            $table->uuid('id')->primary();

            // Info Dokumen
            $table->string('jenis_dokumen');
            $table->string('nomor_dokumen')->nullable();
            $table->date('tanggal_dokumen')->nullable();
            $table->string('nama_koperasi')->nullable();
            $table->string('pejabat_penerbit')->nullable();
            $table->string('status')->default('Aktif');
            $table->string('masa_berlaku')->nullable();
            $table->integer('perubahan_ke')->nullable();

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
        Schema::dropIfExists('legal_koperasis');
    }
};