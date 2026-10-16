<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('posisis', function (Blueprint $table) {
            $table->uuid('unit_kerja_id')->nullable()->after('id');
            
            $table->foreign('unit_kerja_id')
                  ->references('id')->on('unit_kerjas')
                  ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('posisis', function (Blueprint $table) {
            $table->dropForeign(['unit_kerja_id']);
            $table->dropColumn('unit_kerja_id');
        });
    }
};