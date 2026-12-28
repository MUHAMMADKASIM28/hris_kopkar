<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (app()->environment('production')) {
            throw new \RuntimeException('UserSeeder berisi akun demo dan tidak boleh dijalankan di production.');
        }

        // 1. Akun Admin Sistem
        User::create([
            'name' => 'Admin Sistem',
            'email' => 'admin@hris.com',
            'password' => Hash::make('password123'), // Hash::make wajib digunakan untuk keamanan
            'role' => 'admin',
            'must_change_password' => true, // Password demo wajib diganti saat login pertama
        ]);

        // 2. Akun HR / SDM
        User::create([
            'name' => 'HR Manager',
            'email' => 'hr@hris.com',
            'password' => Hash::make('password123'),
            'role' => 'hr',
            'must_change_password' => true,
        ]);

        // 3. Akun Pengurus (akses baca ringkasan dan laporan)
        User::create([
            'name' => 'Pengurus Koperasi',
            'email' => 'pengurus@hris.com',
            'password' => Hash::make('password123'),
            'role' => 'pengurus',
            'must_change_password' => true,
        ]);

        // 4. Akun Pegawai (Skenario password default)
        User::create([
            'name' => 'Pegawai Kasim',
            'email' => 'kasim@hris.com',
            'password' => Hash::make('password123'),
            'role' => 'karyawan',
            'must_change_password' => true, // Pegawai akan dipaksa ganti password saat login pertama kali
        ]);
    }
}