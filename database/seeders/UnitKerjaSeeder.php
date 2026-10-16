<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Divisi;
use App\Models\UnitKerja;
use Illuminate\Support\Str;

class UnitKerjaSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil ID Divisi
        $bisnis    = Divisi::where('nama_divisi', 'Bisnis')->first();
        $nonBisnis = Divisi::where('nama_divisi', 'Non Bisnis')->first();

        if (!$bisnis || !$nonBisnis) {
            $this->command->error('Divisi belum ada. Jalankan DivisiSeeder dulu!');
            return;
        }

        $unitKerjas = [
            // ==========================================
            // DIVISI BISNIS
            // ==========================================
            [
                'divisi_id' => $bisnis->id,
                'nama_unit' => 'Tonasa Mart',
                'keterangan' => 'Unit swalayan Tonasa Mart',
            ],
            [
                'divisi_id' => $bisnis->id,
                'nama_unit' => 'Kopmart',
                'keterangan' => 'Unit swalayan Kopmart',
            ],
            [
                'divisi_id' => $bisnis->id,
                'nama_unit' => 'Perdagangan Jasa II & Expeditur',
                'keterangan' => 'Unit perdagangan jasa dan expeditur',
            ],
            [
                'divisi_id' => $bisnis->id,
                'nama_unit' => 'Perdagangan Barang & Jasa I',
                'keterangan' => 'Unit perdagangan barang dan jasa',
            ],
            [
                'divisi_id' => $bisnis->id,
                'nama_unit' => 'Simpan Pinjam',
                'keterangan' => 'Unit simpan pinjam koperasi',
            ],
            [
                'divisi_id' => $bisnis->id,
                'nama_unit' => 'Warkop Phoenam',
                'keterangan' => 'Unit warkop Phoenam',
            ],
            [
                'divisi_id' => $bisnis->id,
                'nama_unit' => 'Kolam Renang Semen Tonasa',
                'keterangan' => 'Unit jasa kolam',
            ],

            // ==========================================
            // DIVISI NON BISNIS
            // ==========================================
            [
                'divisi_id' => $nonBisnis->id,
                'nama_unit' => 'SDM & TU',
                'keterangan' => 'Sumber Daya Manusia dan Tata Usaha',
            ],
            [
                'divisi_id' => $nonBisnis->id,
                'nama_unit' => 'K3',
                'keterangan' => 'Keselamatan dan Kesehatan Kerja',
            ],
            [
                'divisi_id' => $nonBisnis->id,
                'nama_unit' => 'Audit Internal',
                'keterangan' => 'Audit Internal',
            ],
            [
                'divisi_id' => $nonBisnis->id,
                'nama_unit' => 'Akuntansi & Keuangan',
                'keterangan' => 'Akuntansi dan Keuangan',
            ],
        ];

        foreach ($unitKerjas as $uk) {
            UnitKerja::updateOrCreate(
                ['nama_unit' => $uk['nama_unit']],
                array_merge($uk, [
                    'id' => Str::uuid(),
                    'is_active' => true,
                    'radius_toleransi' => 50,
                ])
            );
        }
    }
}