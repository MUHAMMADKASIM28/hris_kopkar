<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Divisi;
use Illuminate\Support\Str;

class DivisiSeeder extends Seeder
{
    public function run(): void
    {
        $divisis = [
            [
                'id' => Str::uuid(),
                'nama_divisi' => 'Bisnis',
                'kode' => 'BS',
                'keterangan' => 'Divisi yang bergerak di bidang usaha komersial',
                'is_active' => true,
            ],
            [
                'id' => Str::uuid(),
                'nama_divisi' => 'Non Bisnis',
                'kode' => 'NB',
                'keterangan' => 'Divisi pendukung operasional',
                'is_active' => true,
            ],
        ];

        foreach ($divisis as $divisi) {
            Divisi::updateOrCreate(
                ['nama_divisi' => $divisi['nama_divisi']],
                $divisi
            );
        }
    }
}