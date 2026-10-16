<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posisis', function (Blueprint $table) {
            $table->uuid('id')->primary();                              // ← UUID

            $table->string('nama_posisi');
            $table->integer('level_hierarki')->default(1);
            $table->text('keterangan')->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posisis');
    }
};