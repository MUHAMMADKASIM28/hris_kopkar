<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('unit_kerjas', function (Blueprint $table) {
            $table->uuid('id')->primary();                              // ← UUID

            $table->string('nama_unit');
            $table->enum('kategori', ['internal', 'operasional'])->default('internal');
            $table->text('keterangan')->nullable();
            $table->boolean('is_active')->default(true);

            // ==========================================
            // KOLOM GPS untuk validasi absensi
            // ==========================================
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->integer('radius_toleransi')->default(50);           // meter

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('unit_kerjas');
    }
};