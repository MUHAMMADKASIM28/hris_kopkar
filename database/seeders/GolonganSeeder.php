<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Golongan;
use Illuminate\Support\Str;

class GolonganSeeder extends Seeder
{
    public function run(): void
    {
        $golongans = [
            [
                'nama_golongan' => 'I/A',
                'keterangan'    => 'Pelaksana Junior (masa kerja < 2 tahun)',
            ],
            [
                'nama_golongan' => 'I/B',
                'keterangan'    => 'Pelaksana (masa kerja 2-5 tahun)',
            ],
            [
                'nama_golongan' => 'II/A',
                'keterangan'    => 'Pelaksana Senior (masa kerja > 5 tahun)',
            ],
            [
                'nama_golongan' => 'II/B',
                'keterangan'    => 'Koordinator Unit Kerja',
            ],
            [
                'nama_golongan' => 'III/A',
                'keterangan'    => 'Kepala Urusan (Kaur)',
            ],
            [
                'nama_golongan' => 'III/B',
                'keterangan'    => 'Kepala Urusan Senior',
            ],
            [
                'nama_golongan' => 'IV/A',
                'keterangan'    => 'Manajer Divisi',
            ],
            [
                'nama_golongan' => 'IV/B',
                'keterangan'    => 'Direktur / Pengurus',
            ],
        ];

        foreach ($golongans as $golongan) {
            Golongan::updateOrCreate(
                ['nama_golongan' => $golongan['nama_golongan']],
                array_merge($golongan, [
                    'id'        => Str::uuid(),
                    'is_active' => true,
                ])
            );
        }
    }
}