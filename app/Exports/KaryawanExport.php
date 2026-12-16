<?php

namespace App\Exports;

use App\Models\Karyawan;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class KaryawanExport implements FromView, ShouldAutoSize, WithStyles
{
    public function view(): View
    {
        // Menarik SEMUA data karyawan dengan relasinya
        $karyawans = Karyawan::with(['unitKerja', 'posisi', 'golongan'])
            ->orderBy('nama_lengkap', 'asc')
            ->get();

        return view('hr.karyawan.excel', [
            'karyawans' => $karyawans
        ]);
    }

    public function styles(Worksheet $sheet): ?array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'FF0B5E35'] // Warna hijau KOPKAR
                ]
            ],
        ];
    }
}