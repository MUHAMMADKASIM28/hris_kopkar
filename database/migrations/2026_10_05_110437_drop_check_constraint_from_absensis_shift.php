<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // PostgreSQL stores Laravel enum columns as VARCHAR + CHECK constraint.
        // SQLite does not need this constraint removed for the application tests,
        // while MySQL uses its native ENUM type rather than this CHECK constraint.
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        DB::statement('ALTER TABLE absensis DROP CONSTRAINT IF EXISTS absensis_shift_check');
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        DB::statement("ALTER TABLE absensis ADD CONSTRAINT absensis_shift_check CHECK (shift IN ('Shift 1', 'Shift 2', 'Shift 3'))");
    }
};
