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
            ['nama_golongan' => 'I/A',   'poin_golongan' => 10, 'keterangan' => 'Pelaksana Junior (masa kerja < 2 tahun)'],
            ['nama_golongan' => 'I/B',   'poin_golongan' => 20, 'keterangan' => 'Pelaksana (masa kerja 2-5 tahun)'],
            ['nama_golongan' => 'II/A',  'poin_golongan' => 30, 'keterangan' => 'Pelaksana Senior (masa kerja > 5 tahun)'],
            ['nama_golongan' => 'II/B',  'poin_golongan' => 40, 'keterangan' => 'Koordinator Unit Kerja'],
            ['nama_golongan' => 'III/A', 'poin_golongan' => 50, 'keterangan' => 'Kepala Urusan (Kaur)'],
            ['nama_golongan' => 'III/B', 'poin_golongan' => 60, 'keterangan' => 'Kepala Urusan Senior'],
            ['nama_golongan' => 'IV/A',  'poin_golongan' => 70, 'keterangan' => 'Manajer Divisi'],
            ['nama_golongan' => 'IV/B',  'poin_golongan' => 80, 'keterangan' => 'Direktur / Pengurus'],
        ];

        foreach ($golongans as $golongan) {
            // Cek apakah data sudah ada berdasarkan nama
            $existing = Golongan::where('nama_golongan', $golongan['nama_golongan'])->first();

            if ($existing) {
                // Jika sudah ada, HANYA update poin dan keterangan (JANGAN update ID)
                $existing->update([
                    'poin_golongan' => $golongan['poin_golongan'],
                    'keterangan'    => $golongan['keterangan'],
                    'is_active'     => true,
                ]);
            } else {
                // Jika belum ada, buat data baru beserta UUID-nya
                Golongan::create([
                    'id'            => Str::uuid(),
                    'nama_golongan' => $golongan['nama_golongan'],
                    'poin_golongan' => $golongan['poin_golongan'],
                    'keterangan'    => $golongan['keterangan'],
                    'is_active'     => true,
                ]);
            }
        }
    }
}