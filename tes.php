<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use App\Models\Karyawan;
use App\Models\UnitKerja;
use App\Models\Posisi;
use App\Models\Golongan;

// ==========================================
// KONFIGURASI
// ==========================================
$emailTarget  = 'kasim@hris.com';
$nik          = 'KRY-001';
$namaKaryawan = 'Pegawai Kasim';
// ==========================================

echo "=== FIX LINK KARYAWAN ===\n\n";

// 1. CEK USER
$user = User::where('email', $emailTarget)->first();

if (!$user) {
    echo "❌ User {$emailTarget} tidak ditemukan.\n";
    exit;
}

echo "✅ User ditemukan: {$user->name} ({$user->email})\n";

if ($user->karyawan) {
    echo "ℹ️  User sudah punya record karyawan (NIK: {$user->karyawan->nik}).\n";
    exit;
}

// 2. CEK/BUAT MASTER DATA
echo "\n=== CEK MASTER DATA ===\n";

$unit = UnitKerja::first();
if (!$unit) {
    echo "→ Unit kerja belum ada, membuat...\n";
    $unit = UnitKerja::create([
        'nama_unit'         => 'Kantor Pusat',
        'kategori'          => 'internal',
        'keterangan'        => 'Kantor Pusat Koperasi',
        'is_active'         => true,
        'latitude'          => -6.2000000,
        'longitude'         => 106.8166667,
        'radius_toleransi'  => 100,
    ]);
    echo "  ✅ Unit Kerja dibuat: {$unit->nama_unit}\n";
} else {
    echo "  ℹ️  Unit Kerja sudah ada: {$unit->nama_unit}\n";
}

$posisi = Posisi::first();
if (!$posisi) {
    echo "→ Posisi belum ada, membuat...\n";
    $posisi = Posisi::create([
        'nama_posisi'    => 'Staf',
        'level_hierarki' => 1,
        'keterangan'     => 'Pelaksana',
        'is_active'      => true,
    ]);
    echo "  ✅ Posisi dibuat: {$posisi->nama_posisi}\n";
} else {
    echo "  ℹ️  Posisi sudah ada: {$posisi->nama_posisi}\n";
}

$golongan = Golongan::first();
if (!$golongan) {
    echo "→ Golongan belum ada, membuat...\n";
    $golongan = Golongan::create([
        'nama_golongan' => 'Golongan I',
        'keterangan'    => 'Staf',
        'is_active'     => true,
    ]);
    echo "  ✅ Golongan dibuat: {$golongan->nama_golongan}\n";
} else {
    echo "  ℹ️  Golongan sudah ada: {$golongan->nama_golongan}\n";
}

// 3. BUAT RECORD KARYAWAN
echo "\n=== BUAT RECORD KARYAWAN ===\n";

$karyawan = Karyawan::create([
    'user_id'           => $user->id,
    'nik'               => $nik,
    'nama_lengkap'      => $namaKaryawan,
    'email'             => $user->email,
    'is_active'         => true,
    'unit_kerja_id'     => $unit->id,
    'posisi_id'         => $posisi->id,
    'golongan_id'       => $golongan->id,
    'tanggal_masuk'     => now(),
    'jenis_kelamin'     => 'Laki-laki',
    'agama'             => 'Islam',
    'status_pernikahan' => 'Lajang',
    'no_telp'           => '-',
    'alamat'            => '-',
]);

echo "✅ Berhasil!\n";
echo "   Karyawan ID : {$karyawan->id}\n";
echo "   NIK         : {$karyawan->nik}\n";
echo "   Nama        : {$karyawan->nama_lengkap}\n";
echo "   User ID     : {$karyawan->user_id}\n";
echo "   Unit Kerja  : {$unit->nama_unit}\n";
echo "   Posisi      : {$posisi->nama_posisi}\n";

// 4. VERIFIKASI
echo "\n=== VERIFIKASI ===\n";
$user->refresh();
if ($user->karyawan) {
    echo "✅ User {$user->email} sekarang punya record karyawan (NIK: {$user->karyawan->nik})\n";
} else {
    echo "❌ Gagal link!\n";
}