<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Shift;
use Illuminate\Support\Str;

class ShiftSeeder extends Seeder
{
    public function run(): void
    {
        $shifts = [
            // KANTOR
            ['nama_shift' => 'DAYSHIFT',      'jam_masuk' => '07:30', 'jam_pulang' => '16:30', 'grup_shift' => 'kantor'],
            ['nama_shift' => "JUM'AT",        'jam_masuk' => '07:30', 'jam_pulang' => '17:00', 'grup_shift' => 'kantor'],
            ['nama_shift' => 'DS RAMADHAN',   'jam_masuk' => '07:30', 'jam_pulang' => '16:00', 'grup_shift' => 'kantor'],
            ['nama_shift' => 'J RAMADHAN',    'jam_masuk' => '07:30', 'jam_pulang' => '16:30', 'grup_shift' => 'kantor'],

            // PABRIK
            ['nama_shift' => 'SHIFT 1',       'jam_masuk' => '07:30', 'jam_pulang' => '15:30', 'grup_shift' => 'pabrik'],
            ['nama_shift' => 'SHIFT 2',       'jam_masuk' => '15:30', 'jam_pulang' => '22:30', 'grup_shift' => 'pabrik'],
            ['nama_shift' => 'SHIFT 3',       'jam_masuk' => '22:30', 'jam_pulang' => '07:30', 'grup_shift' => 'pabrik'],

            // SWALAYAN
            ['nama_shift' => 'SHIFT 1 TOKO',   'jam_masuk' => '07:30', 'jam_pulang' => '15:30', 'grup_shift' => 'swalayan'],
            ['nama_shift' => 'SHIFT 2 TOKO',   'jam_masuk' => '14:00', 'jam_pulang' => '22:00', 'grup_shift' => 'swalayan'],
            ['nama_shift' => 'SHIFT 3 TOKO',   'jam_masuk' => '16:00', 'jam_pulang' => '22:00', 'grup_shift' => 'swalayan'],
            ['nama_shift' => 'SHIFT 1/2 TOKO', 'jam_masuk' => '07:30', 'jam_pulang' => '22:00', 'grup_shift' => 'swalayan'],

            // KOLAM
            ['nama_shift' => 'SHIFT 1 KR',     'jam_masuk' => '07:30', 'jam_pulang' => '13:30', 'grup_shift' => 'kolam'],
            ['nama_shift' => 'SHIFT 2 KR',     'jam_masuk' => '12:30', 'jam_pulang' => '18:30', 'grup_shift' => 'kolam'],
            ['nama_shift' => 'SHIFT 1/2 KR',   'jam_masuk' => '07:30', 'jam_pulang' => '18:30', 'grup_shift' => 'kolam'],

            // K3
            ['nama_shift' => 'SHIFT 1 K3',     'jam_masuk' => '07:30', 'jam_pulang' => '15:30', 'grup_shift' => 'k3'],
            ['nama_shift' => 'SHIFT 2 K3',     'jam_masuk' => '15:30', 'jam_pulang' => '23:00', 'grup_shift' => 'k3'],

            // PHOENAM
            ['nama_shift' => 'SHIFT 1 PHOENAM',   'jam_masuk' => '07:30', 'jam_pulang' => '14:30', 'grup_shift' => 'phoenam'],
            ['nama_shift' => 'SHIFT 2 PHOENAM',   'jam_masuk' => '14:30', 'jam_pulang' => '22:00', 'grup_shift' => 'phoenam'],
            ['nama_shift' => 'SHIFT 1/2 PHOENAM', 'jam_masuk' => '07:30', 'jam_pulang' => '22:00', 'grup_shift' => 'phoenam'],
        ];

        foreach ($shifts as $shift) {
            $lintasHari = $shift['jam_pulang'] < $shift['jam_masuk'];

            Shift::updateOrCreate(
                ['nama_shift' => $shift['nama_shift'], 'grup_shift' => $shift['grup_shift']],
                array_merge($shift, [
                    'id'          => Str::uuid(),
                    'lintas_hari' => $lintasHari,
                    'is_active'   => true,
                ])
            );
        }
    }
}