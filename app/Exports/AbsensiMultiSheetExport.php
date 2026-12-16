<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\FromArray;

class AbsensiMultiSheetExport implements WithMultipleSheets, FromArray
{
    protected $queryAbsensi;
    protected $rekapData;
    protected $startDate;
    protected $endDate;

    public function __construct($queryAbsensi, $rekapData, $startDate, $endDate)
    {
        $this->queryAbsensi = $queryAbsensi;
        $this->rekapData    = $rekapData;
        $this->startDate    = $startDate;
        $this->endDate      = $endDate;
    }

    public function sheets(): array
    {
        return [
            new AbsensiExport($this->queryAbsensi),
            new AbsensiRekapExport($this->rekapData, $this->startDate, $this->endDate),
        ];
    }

    // Method ini wajib ada jika menggunakan FromArray, 
    // meskipun kita tidak menggunakannya karena kita pakai sheets().
    public function array(): array
    {
        return [];
    }
}