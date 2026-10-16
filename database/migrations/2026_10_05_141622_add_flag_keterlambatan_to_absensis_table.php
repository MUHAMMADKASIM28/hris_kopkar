<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('absensis', function (Blueprint $table) {
            // Menit selisih masuk (- = datang awal, + = telat)
            $table->integer('menit_terlambat')->nullable();
            // 'awal' / 'tepat' / 'telat'
            $table->string('status_masuk', 20)->nullable();

            // Menit selisih pulang (- = pulang awal, + = lembur)
            $table->integer('menit_pulang_selisih')->nullable();
            // 'pulang_awal' / 'tepat' / 'lembur'
            $table->string('status_pulang', 20)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('absensis', function (Blueprint $table) {
            $table->dropColumn([
                'menit_terlambat',
                'status_masuk',
                'menit_pulang_selisih',
                'status_pulang',
            ]);
        });
    }
};