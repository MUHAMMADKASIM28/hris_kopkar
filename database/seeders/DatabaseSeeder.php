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