<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tabel Template KPI (Master Indikator per Posisi)
        Schema::create('kpi_templates', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('posisi_id')->constrained('posisis')->cascadeOnDelete();
            $table->string('area_kinerja')->nullable();
            $table->string('nama_kpi');
            $table->string('tujuan')->nullable();
            $table->string('target');
            $table->string('rumus')->nullable();
            $table->integer('bobot');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        // 2. Tabel Evaluasi KPI (Rekapan Nilai Bulanan)
        Schema::create('kpi_evaluations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('karyawan_id')->constrained('karyawans')->cascadeOnDelete();
            $table->string('periode'); // Format: YYYY-MM (contoh: 2026-10)
            $table->decimal('total_score', 5, 2)->default(0);
            $table->enum('status', ['draft', 'final'])->default('draft');
            $table->foreignUuid('evaluated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        // 3. Tabel Detail Evaluasi (Nilai Per Indikator)
        Schema::create('kpi_evaluation_details', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('kpi_evaluation_id')->constrained('kpi_evaluations')->cascadeOnDelete();
            $table->foreignUuid('kpi_template_id')->constrained('kpi_templates')->cascadeOnDelete();
            $table->decimal('realisasi', 5, 2); // Nilai dari HR (0-100)
            $table->decimal('skor_akhir', 5, 2); // (Realisasi * Bobot) / 100
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kpi_evaluation_details');
        Schema::dropIfExists('kpi_evaluations');
        Schema::dropIfExists('kpi_templates');
    }
};