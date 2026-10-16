<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('legal_format_surats', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->string('nama');
            $table->string('kategori')->nullable();
            $table->text('keterangan')->nullable();

            // File
            $table->string('file_path')->nullable();
            $table->string('file_name')->nullable();
            $table->integer('file_size')->nullable();
            $table->string('file_mime')->nullable();

            $table->uuid('uploaded_by')->nullable();   // tanpa FK
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('legal_format_surats');
    }
};