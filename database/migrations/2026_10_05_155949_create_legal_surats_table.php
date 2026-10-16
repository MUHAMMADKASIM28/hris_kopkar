<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('legal_surats', function (Blueprint $table) {
            $table->uuid('id')->primary();

            // Info Surat
            $table->string('kategori');
            $table->string('jenis_surat');
            $table->string('nomor_surat')->nullable();
            $table->date('tanggal_surat')->nullable();
            $table->string('pihak_terkait')->nullable();
            $table->string('perihal')->nullable();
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
        Schema::dropIfExists('legal_surats');
    }
};