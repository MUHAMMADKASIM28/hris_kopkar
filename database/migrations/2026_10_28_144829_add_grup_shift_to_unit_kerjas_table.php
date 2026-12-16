<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('unit_kerjas', function (Blueprint $table) {
            // Default 'kantor' agar data lama tidak error
            $table->string('grup_shift')->default('kantor')->after('nama_unit');
        });
    }

    public function down(): void
    {
        Schema::table('unit_kerjas', function (Blueprint $table) {
            $table->dropColumn('grup_shift');
        });
    }
};