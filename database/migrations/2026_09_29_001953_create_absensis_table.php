<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('absensis', function (Blueprint $table) {
            $table->uuid('id')->primary();                              // ← UUID
            $table->uuid('karyawan_id');                                // ← UUID

            $table->date('tanggal');
            $table->enum('shift', ['Shift 1', 'Shift 2', 'Shift 3'])->nullable();
            $table->time('jam_masuk')->nullable();
            $table->time('jam_pulang')->nullable();

            $table->string('foto_masuk')->nullable();
            $table->string('foto_pulang')->nullable();

            // GPS — pakai decimal biar presisi
            $table->decimal('lat_masuk', 10, 7)->nullable();
            $table->decimal('lng_masuk', 10, 7)->nullable();
            $table->decimal('lat_pulang', 10, 7)->nullable();
            $table->decimal('lng_pulang', 10, 7)->nullable();

            // Jarak dari kantor (meter) — dari migration add_validasi_lokasi
            $table->integer('jarak_masuk')->nullable();
            $table->integer('jarak_pulang')->nullable();

            // Status lokasi: valid / luar_radius — dari migration add_validasi_lokasi
            $table->string('status_lokasi_masuk', 20)->nullable();
            $table->string('status_lokasi_pulang', 20)->nullable();

            // Status absen: Hadir / Terlambat / Izin / Sakit / Alpha
            $table->enum('status', ['Hadir', 'Terlambat', 'Izin', 'Sakit', 'Alpha'])->default('Hadir');

            $table->timestamps();

            // FK
            $table->foreign('karyawan_id')->references('id')->on('karyawans')->cascadeOnDelete();

            // Index untuk query cepat
            $table->index(['karyawan_id', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('absensis');
    }
};