<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Karyawan;
use App\Models\UnitKerja;
use App\Models\Posisi;
use App\Models\Golongan;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class KaryawanSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('production')) {
            throw new \\RuntimeException('KaryawanSeeder berisi akun demo dan tidak boleh dijalankan di production.');
        }

        // ==========================================
        // 1. KARYAWAN KASIR TONASA MART (SWALAYAN)
        // ==========================================
        $userKasim = User::where('email', 'kasim@hris.com')->first();
        $unitTonasaMart = UnitKerja::where('nama_unit', 'Tonasa Mart')->first();
        $posKasirTonasa = Posisi::where('nama_posisi', 'Pelaksana Kasir Tonasa Mart')->first();

        if ($userKasim && $unitTonasaMart && $posKasirTonasa) {
            Karyawan::updateOrCreate(
                ['user_id' => $userKasim->id],
                [
                    'id' => Str::uuid(),
                    'nik' => 'KRY-001',
                    'nik_ktp' => '7371000000000001',
                    'nama_lengkap' => $userKasim->name,
                    'email' => $userKasim->email,
                    'jenis_kelamin' => 'L',
                    'agama' => 'Islam',
                    'status_pernikahan' => 'Belum Menikah',
                    'tempat_lahir' => 'Makassar',
                    'tanggal_lahir' => '1995-01-01',
                    'alamat' => 'Jl. Contoh Alamat No. 123',
                    'no_telp' => '081234567890',
                    'status_karyawan' => 'PKWT',
                    'tipe_jabatan' => 'Karyawan',
                    'unit_kerja_id' => $unitTonasaMart->id,
                    'posisi_id' => $posKasirTonasa->id,
                    'is_active' => true,
                ]
            );
        }

        // ==========================================
        // 2. KARYAWAN KOLAM RENANG
        // ==========================================
        $userKolam = User::firstOrCreate(
            ['email' => 'kolam@hris.com'],
            [
                'name' => 'Andi Kolam Renang',
                'password' => Hash::make('password123'),
                'role' => 'karyawan',
                'must_change_password' => true,
            ]
        );

        $unitKolam = UnitKerja::where('nama_unit', 'Kolam Renang Semen Tonasa')->first();
        $posKolam = Posisi::where('nama_posisi', 'Pelaksana Jasa Kolam')->first();

        if ($userKolam && $unitKolam && $posKolam) {
            Karyawan::updateOrCreate(
                ['user_id' => $userKolam->id],
                [
                    'id' => Str::uuid(),
                    'nik' => 'KRY-002',
                    'nik_ktp' => '7371000000000002',
                    'nama_lengkap' => $userKolam->name,
                    'email' => $userKolam->email,
                    'jenis_kelamin' => 'L',
                    'agama' => 'Islam',
                    'status_pernikahan' => 'Menikah',
                    'tempat_lahir' => 'Pangkep',
                    'tanggal_lahir' => '1990-05-15',
                    'alamat' => 'Jl. Contoh Alamat No. 456',
                    'no_telp' => '081298765432',
                    'status_karyawan' => 'OS',
                    'tipe_jabatan' => 'Karyawan',
                    'unit_kerja_id' => $unitKolam->id,
                    'posisi_id' => $posKolam->id,
                    'is_active' => true,
                ]
            );
        }

        // ==========================================
        // 3. KARYAWAN STAF KANTOR (SDM & TU)
        // ==========================================
        $userStaf = User::firstOrCreate(
            ['email' => 'staf@hris.com'],
            [
                'name' => 'Siti Staf HRD',
                'password' => Hash::make('password123'),
                'role' => 'karyawan',
                'must_change_password' => true,
            ]
        );

        $unitSDM = UnitKerja::where('nama_unit', 'SDM & TU')->first();
        $posStaf = Posisi::where('nama_posisi', 'Pelaksana Sekretaris')->first();
        $golIA = Golongan::where('nama_golongan', 'I/A')->first();

        if ($userStaf && $unitSDM && $posStaf) {
            Karyawan::updateOrCreate(
                ['user_id' => $userStaf->id],
                [
                    'id' => Str::uuid(),
                    'nik' => 'KRY-003',
                    'nik_ktp' => '7371000000000003',
                    'nama_lengkap' => $userStaf->name,
                    'email' => $userStaf->email,
                    'jenis_kelamin' => 'P',
                    'agama' => 'Islam',
                    'status_pernikahan' => 'Belum Menikah',
                    'tempat_lahir' => 'Maros',
                    'tanggal_lahir' => '1998-10-10',
                    'alamat' => 'Jl. Contoh Alamat No. 789',
                    'no_telp' => '085312345678',
                    'status_karyawan' => 'Organik',
                    'tipe_jabatan' => 'Karyawan',
                    'unit_kerja_id' => $unitSDM->id,
                    'posisi_id' => $posStaf->id,
                    'golongan_id' => $golIA ? $golIA->id : null,
                    'tmt_masuk' => '2023-01-01',
                    'tmt_organik' => '2023-01-01',
                    'is_active' => true,
                ]
            );
        }
    }
}