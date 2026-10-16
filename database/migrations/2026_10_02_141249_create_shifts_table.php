<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shifts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nama_shift');                          // "SHIFT 1 TOKO"
            $table->time('jam_masuk');                             // 07:30
            $table->time('jam_pulang');                            // 15:30
            $table->boolean('lintas_hari')->default(false);        // true untuk shift malam
            $table->string('grup_shift');                          // kantor, pabrik, swalayan, kolam, k3, phoenam
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shifts');
    }
};