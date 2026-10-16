<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE absensis DROP CONSTRAINT IF EXISTS absensis_shift_check');
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE absensis ADD CONSTRAINT absensis_shift_check CHECK (shift IN ('Shift 1', 'Shift 2', 'Shift 3'))");
    }
};