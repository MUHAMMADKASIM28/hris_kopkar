<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('golongans', function (Blueprint $table) {
            // Menambahkan kolom poin_golongan, default 0
            $table->integer('poin_golongan')->default(0)->after('nama_golongan');
        });
    }

    public function down(): void
    {
        Schema::table('golongans', function (Blueprint $table) {
            $table->dropColumn('poin_golongan');
        });
    }
};