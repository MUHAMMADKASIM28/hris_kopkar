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
        // Mapping: Nama Unit Kerja => [daftar posisi]
        $mapping = [
            // ==========================================
            // DIVISI BISNIS
            // ==========================================
            'Tonasa Mart' => [
                'Koordinator Tonasa Mart',
                'Pelaksana Kasir Tonasa Mart',
                'Pelaksana Gudang Tonasa Mart',
            ],
            'Kopmart' => [
                'Koordinator Kopmart',
                'Pelaksana Kasir Kopmart',
                'Pelaksana Gudang Kopmart',
            ],
            'Perdagangan Jasa II & Expeditur' => [
                'Kaur Perdagangan Jasa II & Expeditur',
                'Pelaksana Administrasi',
                'Pelaksana Jasa OGS',
                'Pelaksana Jasa Forklift',
                'Pelaksana Expeditur',
                'Pelaksana Bengkel',
            ],
            'Perdagangan Barang & Jasa I' => [
                'Kaur Perdagangan Barang & Jasa I',
                'Pelaksana Administrasi Barang',
                'Pelaksana Lapangan Barang',
                'Pelaksana Administrasi Jasa I',
                'Pelaksana Lapangan Jasa I',
            ],
            'Simpan Pinjam' => [
                'Kaur Simpan Pinjam',
                'Pelaksana Simpan Pinjam',
            ],
            'Warkop Phoenam' => [
                'Pelaksana Warkop Phoenam',
            ],
            'Kolam Renang Semen Tonasa' => [
                'Pelaksana Jasa Kolam',
            ],

            // ==========================================
            // DIVISI NON BISNIS
            // ==========================================
            'SDM & TU' => [
                'Kaur SDM & TU',
                'Pelaksana Supir',
                'Pelaksana Sekretaris',
                'Administrasi Pembelian',
                'Pelaksana Logistik Asuransi & Aset',
            ],
            'K3' => [
                'Kaur K3',
                'Pelaksana K3 Pabrik',
                'Pelaksana K3 B. Kassi',
            ],
            'Audit Internal' => [
                'Kaur Audit Internal',
                'Pelaksana Auditur',
            ],
            'Akuntansi & Keuangan' => [
                'Kaur Akuntansi & Keuangan',
                'Pelaksana Pembukuan',
                'Pelaksana Penagihan',
                'Pelaksana Pajak',
                'Pelaksana Verifikasi',
            ],
        ];

        foreach ($mapping as $namaUnit => $posisis) {
            $unit = UnitKerja::where('nama_unit', $namaUnit)->first();

            if (!$unit) {
                $this->command->warn("Unit Kerja '{$namaUnit}' tidak ditemukan, dilewati.");
                continue;
            }

            foreach ($posisis as $namaPosisi) {
                // Cek apakah posisi ini sudah ada di database
                $existing = Posisi::where('unit_kerja_id', $unit->id)
                                  ->where('nama_posisi', $namaPosisi)
                                  ->first();

                if ($existing) {
                    // Jika sudah ada, HANYA update status aktifnya. JANGAN ubah ID.
                    $existing->update([
                        'is_active' => true,
                    ]);
                } else {
                    // Jika belum ada, baru buat data baru dengan UUID baru
                    Posisi::create([
                        'id'            => Str::uuid(),
                        'unit_kerja_id' => $unit->id,
                        'nama_posisi'   => $namaPosisi,
                        'is_active'     => true,
                    ]);
                }
            }
        }
    }
}