<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('posisis', function (Blueprint $table) {
            $table->string('utj_file')->nullable();         // nama file di storage
            $table->string('utj_file_name')->nullable();    // nama asli file saat upload
            $table->integer('utj_file_size')->nullable();   // ukuran (byte)
            $table->timestamp('utj_uploaded_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('posisis', function (Blueprint $table) {
            $table->dropColumn(['utj_file', 'utj_file_name', 'utj_file_size', 'utj_uploaded_at']);
        });
    }
};