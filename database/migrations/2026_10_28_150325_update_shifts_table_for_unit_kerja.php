<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shifts', function (Blueprint $table) {
            // Tambah relasi ke unit kerja, boleh kosong (NULL = Global)
            $table->foreignUuid('unit_kerja_id')->nullable()->constrained('unit_kerjas')->nullOnDelete();
            
            // Hapus kolom grup_shift lama jika ada
            if (Schema::hasColumn('shifts', 'grup_shift')) {
                $table->dropColumn('grup_shift');
            }
        });
    }

    public function down(): void
    {
        Schema::table('shifts', function (Blueprint $table) {
            $table->dropForeign(['unit_kerja_id']);
            $table->dropColumn('unit_kerja_id');
            $table->string('grup_shift')->nullable();
        });
    }
};