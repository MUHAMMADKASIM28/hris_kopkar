<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class KpiEvaluationExport implements FromView, ShouldAutoSize, WithStyles
{
    protected $evaluations;
    protected $periode;

    public function __construct($evaluations, $periode)
    {
        $this->evaluations = $evaluations;
        $this->periode = $periode;
    }

    public function view(): View
    {
        return view('hr.kpi.evaluasi.excel', [
            'evaluations' => $this->evaluations,
            'periode' => $this->periode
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
}