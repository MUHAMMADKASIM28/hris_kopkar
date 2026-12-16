<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('unit_kerjas', function (Blueprint $table) {
            if (Schema::hasColumn('unit_kerjas', 'grup_shift')) {
                $table->dropColumn('grup_shift');
            }
        });
    }

    public function down(): void
    {
        Schema::table('unit_kerjas', function (Blueprint $table) {
            $table->string('grup_shift')->default('kantor');
        });
    }
};