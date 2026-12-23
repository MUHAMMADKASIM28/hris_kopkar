<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (app()->environment('production')) {
            throw new \\RuntimeException('DatabaseSeeder berisi data dummy dan tidak boleh dijalankan di production.');
        }

        $this->call([
            UserSeeder::class,
            DivisiSeeder::class,
            UnitKerjaSeeder::class,
            PosisiSeeder::class,
            GolonganSeeder::class,
            ShiftSeeder::class,
            KaryawanSeeder::class,
            KpiAkuntansiSeeder::class,
            // Tambahkan seeder lain di sini nanti, misalnya: DepartemenSeeder::class
        ]);
    }
}