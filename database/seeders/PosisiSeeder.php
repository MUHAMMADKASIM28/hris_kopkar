<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\UnitKerja;
use App\Models\Posisi;
use Illuminate\Support\Str;

class PosisiSeeder extends Seeder
{
    public function run(): void
    {
        // Mapping: Nama Unit Kerja => [daftar posisi dengan level hierarki]
        $mapping = [
            // ==========================================
            // DIVISI BISNIS
            // ==========================================
            'Tonasa Mart' => [
                ['nama' => 'Koordinator Tonasa Mart', 'level' => 8],
                ['nama' => 'Pelaksana Kasir Tonasa Mart', 'level' => 3],
                ['nama' => 'Pelaksana Gudang Tonasa Mart', 'level' => 3],
            ],
            'Kopmart' => [
                ['nama' => 'Koordinator Kopmart', 'level' => 8],
                ['nama' => 'Pelaksana Kasir Kopmart', 'level' => 3],
                ['nama' => 'Pelaksana Gudang Kopmart', 'level' => 3],
            ],
            'Perdagangan Jasa II & Expeditur' => [
                ['nama' => 'Kaur Perdagangan Jasa II & Expeditur', 'level' => 7],
                ['nama' => 'Pelaksana Administrasi', 'level' => 3],
                ['nama' => 'Pelaksana Jasa OGS', 'level' => 3],
                ['nama' => 'Pelaksana Jasa Forklift', 'level' => 3],
                ['nama' => 'Pelaksana Expeditur', 'level' => 3],
                ['nama' => 'Pelaksana Bengkel', 'level' => 3],
            ],
            'Perdagangan Barang & Jasa I' => [
                ['nama' => 'Kaur Perdagangan Barang & Jasa I', 'level' => 7],
                ['nama' => 'Pelaksana Administrasi Barang', 'level' => 3],
                ['nama' => 'Pelaksana Lapangan Barang', 'level' => 3],
                ['nama' => 'Pelaksana Administrasi Jasa I', 'level' => 3],
                ['nama' => 'Pelaksana Lapangan Jasa I', 'level' => 3],
            ],
            'Simpan Pinjam' => [
                ['nama' => 'Kaur Simpan Pinjam', 'level' => 7],
                ['nama' => 'Pelaksana Simpan Pinjam', 'level' => 3],
            ],
            'Warkop Phoenam' => [
                ['nama' => 'Pelaksana Warkop Phoenam', 'level' => 3],
            ],
            'Kolam Renang Semen Tonasa' => [
                ['nama' => 'Pelaksana Jasa Kolam', 'level' => 3],
            ],

            // ==========================================
            // DIVISI NON BISNIS
            // ==========================================
            'SDM & TU' => [
                ['nama' => 'Kaur SDM & TU', 'level' => 7],
                ['nama' => 'Pelaksana Supir', 'level' => 3],
                ['nama' => 'Pelaksana Sekretaris', 'level' => 3],
                ['nama' => 'Administrasi Pembelian', 'level' => 3],
                ['nama' => 'Pelaksana Logistik Asuransi & Aset', 'level' => 3],
            ],
            'K3' => [
                ['nama' => 'Kaur K3', 'level' => 7],
                ['nama' => 'Pelaksana K3 Pabrik', 'level' => 3],
                ['nama' => 'Pelaksana K3 B. Kassi', 'level' => 3],
            ],
            'Audit Internal' => [
                ['nama' => 'Kaur Audit Internal', 'level' => 7],
                ['nama' => 'Pelaksana Auditur', 'level' => 3],
            ],
            'Akuntansi & Keuangan' => [
                ['nama' => 'Kaur Akuntansi & Keuangan', 'level' => 7],
                ['nama' => 'Pelaksana Pembukuan', 'level' => 3],
                ['nama' => 'Pelaksana Penagihan', 'level' => 3],
                ['nama' => 'Pelaksana Pajak', 'level' => 3],
                ['nama' => 'Pelaksana Verifikasi', 'level' => 3],
            ],
        ];

        foreach ($mapping as $namaUnit => $posisis) {
            $unit = UnitKerja::where('nama_unit', $namaUnit)->first();

            if (!$unit) {
                $this->command->warn("Unit Kerja '{$namaUnit}' tidak ditemukan, dilewati.");
                continue;
            }

            foreach ($posisis as $p) {
                Posisi::updateOrCreate(
                    [
                        'unit_kerja_id' => $unit->id,
                        'nama_posisi'   => $p['nama'],
                    ],
                    [
                        'id'             => Str::uuid(),
                        'level_hierarki' => $p['level'],
                        'is_active'      => true,
                    ]
                );
            }
        }
    }
}