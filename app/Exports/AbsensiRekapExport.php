<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AbsensiRekapExport implements FromView, ShouldAutoSize, WithStyles, WithTitle
{
    protected $rekapData;
    protected $startDate;
    protected $endDate;

    public function __construct($rekapData, $startDate, $endDate)
    {
        $this->rekapData = $rekapData;
        $this->startDate = $startDate;
        $this->endDate   = $endDate;
    }

    public function view(): View
    {
        return view('hr.absensi.excel-rekap', [
            'rekapData' => $this->rekapData,
            'startDate' => $this->startDate,
            'endDate'   => $this->endDate,
        ]);
    }

    public function styles(Worksheet $sheet): ?array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'FF0B5E35']
                ]
            ],
        ];
    }

    public function title(): string
    {
        return 'Rekapan';
    }
}