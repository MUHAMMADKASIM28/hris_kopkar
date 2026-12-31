<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Karyawan;
use App\Models\UnitKerja;
use App\Models\Shift;
use App\Models\Pengajuan;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Exports\AbsensiMultiSheetExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class AbsensiController extends Controller
{
    public function index(Request $request)
    {
        $this->validateReportFilters($request);

        // Default: Awal bulan ini sampai hari ini
        $startDate    = $request->get('start_date', now()->startOfMonth()->toDateString());
        $endDate      = $request->get('end_date', now()->toDateString());
        $unitKerjaId  = $request->get('unit_kerja_id');
        $statusMasuk  = $request->get('status_masuk');
        $statusLokasi = $request->get('status_lokasi');
        $search       = $request->get('q');

        try {
            $tanggalMulaiObj = Carbon::parse($startDate);
            $tanggalAkhirObj = Carbon::parse($endDate);
        } catch (\Exception $e) {
            $startDate = now()->startOfMonth()->toDateString();
            $endDate   = now()->toDateString();
            $tanggalMulaiObj = Carbon::parse($startDate);
            $tanggalAkhirObj = Carbon::parse($endDate);
        }

        // Base Query untuk Tabel dan Statistik
        $query = Absensi::with(['karyawan.unitKerja', 'karyawan.posisi', 'shift'])
            ->whereBetween('tanggal', [$startDate, $endDate]);

        if ($unitKerjaId) {
            $query->whereHas('karyawan', fn($q) => $q->where('unit_kerja_id', $unitKerjaId));
        }
        if ($statusLokasi === 'valid') {
            $query->where('status_lokasi_masuk', 'valid');
        } elseif ($statusLokasi === 'luar_radius') {
            $query->where('status_lokasi_masuk', 'luar_radius');
        } elseif ($statusLokasi === 'tanpa_validasi') {
            $query->whereNull('status_lokasi_masuk');
        }
        if ($statusMasuk) {
            $query->where('status_masuk', $statusMasuk);
        }
        if ($search) {
            $query->whereHas('karyawan', function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%");
            });
        }

        $sortColumns = [
            'tanggal' => 'tanggal',
            'jam_masuk' => 'jam_masuk',
            'jam_pulang' => 'jam_pulang',
            'status_masuk' => 'status_masuk',
        ];
        $sort = (string) $request->get('sort', 'tanggal');
        $direction = strtolower((string) $request->get('direction', 'desc')) === 'asc' ? 'asc' : 'desc';
        if (!array_key_exists($sort, $sortColumns)) {
            $sort = 'tanggal';
        }

        $absensis = (clone $query)
            ->orderBy($sortColumns[$sort], $direction)
            ->orderBy('tanggal', 'desc')
            ->orderBy('jam_masuk', 'desc')
            ->paginate(10)
            ->withQueryString();

        // ==========================================
        // STATISTIK (Berdasarkan Rentang Tanggal)
        // ==========================================
        $totalKaryawan = Karyawan::where('is_active', true)->count();
        
        $sudahAbsenMasuk = (clone $query)->whereNotNull('jam_masuk')->distinct()->count('karyawan_id');
        $terlambat       = (clone $query)->where('status_masuk', 'telat')->count();
        $luarRadius      = (clone $query)->where('status_lokasi_masuk', 'luar_radius')->count();

        $pengajuanHariIni = Pengajuan::where('status', 'disetujui')
            ->where(function($q) use ($startDate, $endDate) {
                $q->whereBetween('tanggal_mulai', [$startDate, $endDate])
                  ->orWhereBetween('tanggal_selesai', [$startDate, $endDate])
                  ->orWhere(function($sub) use ($startDate, $endDate) {
                      $sub->where('tanggal_mulai', '<=', $startDate)
                          ->where('tanggal_selesai', '>=', $endDate);
                  });
            })
            ->get();

        $izinSakitCuti = $pengajuanHariIni->unique('karyawan_id')->count();
        
        $totalIzin     = $pengajuanHariIni->where('jenis', 'izin')->count();
        $totalSakit    = $pengajuanHariIni->where('jenis', 'sakit')->count();
        $totalCuti     = $pengajuanHariIni->where('jenis', 'cuti')->count();

        $belumAbsen = max(0, $totalKaryawan - $sudahAbsenMasuk - $izinSakitCuti);

        $statistik = [
            'total_karyawan'  => $totalKaryawan,
            'sudah_absen'     => $sudahAbsenMasuk,
            'terlambat'       => $terlambat,
            'luar_radius'     => $luarRadius,
            'izin_sakit_cuti' => $izinSakitCuti,
            'total_izin'      => $totalIzin,
            'total_sakit'     => $totalSakit,
            'total_cuti'      => $totalCuti,
            'belum_absen'     => $belumAbsen,
        ];

        $unitKerjas = UnitKerja::orderBy('nama_unit')->get();
        $shifts = Shift::orderBy('nama_shift')->get();

        return view('hr.absensi.index', compact(
            'absensis', 'statistik', 'unitKerjas', 'shifts',
            'startDate', 'endDate', 'tanggalMulaiObj', 'tanggalAkhirObj',
            'unitKerjaId', 'statusMasuk', 'statusLokasi', 'search', 'sort', 'direction'
        ));
    }

    public function exportExcel(Request $request)
    {
        // 1. Ambil query untuk Log Harian
        $queryAbsensi = $this->buildExportQuery($request);
        
        // 2. Ambil data untuk Rekapan
        $rekapData = $this->hitungRekap($request);
        
        $startDate = $request->get('start_date', now()->startOfMonth()->toDateString());
        $endDate   = $request->get('end_date', now()->toDateString());
        
        $filename = 'Absensi_' . $startDate . '_sd_' . $endDate . '.xlsx';

        // 3. Download menggunakan MultiSheetExport
        return Excel::download(
            new AbsensiMultiSheetExport($queryAbsensi, $rekapData, $startDate, $endDate), 
            $filename
        );
    }

    public function exportPdf(Request $request)
    {
        $query = $this->buildExportQuery($request);
        $absensis = $query->get();
        
        // PERBAIKAN: Tambahkan fallback (default) jika parameter tidak ada
        $startDate = $request->get('start_date', now()->startOfMonth()->toDateString());
        $endDate   = $request->get('end_date', now()->toDateString());

        $pdf = Pdf::loadView('hr.absensi.pdf', compact('absensis', 'startDate', 'endDate'))->setPaper('a4', 'landscape');
        
        return $pdf->download('Absensi_' . $startDate . '_sd_' . $endDate . '.pdf');
    }

    private function validateReportFilters(Request $request): void
    {
        $request->validate([
            'start_date' => 'nullable|date_format:Y-m-d',
            'end_date' => 'nullable|date_format:Y-m-d|after_or_equal:start_date',
            'unit_kerja_id' => 'nullable|uuid|exists:unit_kerjas,id',
            'status_masuk' => 'nullable|in:awal,tepat,telat',
            'status_lokasi' => 'nullable|in:valid,luar_radius,tanpa_validasi',
            'q' => 'nullable|string|max:100',
        ]);
    }

    private function buildExportQuery(Request $request)
    {
        $this->validateReportFilters($request);

        $startDate    = $request->get('start_date', now()->startOfMonth()->toDateString());
        $endDate      = $request->get('end_date', now()->toDateString());
        $unitKerjaId  = $request->get('unit_kerja_id');
        $statusMasuk  = $request->get('status_masuk');
        $statusLokasi = $request->get('status_lokasi');
        $search       = $request->get('q');

        $query = Absensi::with(['karyawan.unitKerja', 'shift'])
            ->whereBetween('tanggal', [$startDate, $endDate]);

        if ($unitKerjaId) {
            $query->whereHas('karyawan', fn($q) => $q->where('unit_kerja_id', $unitKerjaId));
        }
        if ($statusLokasi === 'valid') {
            $query->where('status_lokasi_masuk', 'valid');
        } elseif ($statusLokasi === 'luar_radius') {
            $query->where('status_lokasi_masuk', 'luar_radius');
        } elseif ($statusLokasi === 'tanpa_validasi') {
            $query->whereNull('status_lokasi_masuk');
        }
        if ($statusMasuk) {
            $query->where('status_masuk', $statusMasuk);
        }
        if ($search) {
            $query->whereHas('karyawan', function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%");
            });
        }
        return $query->orderBy('tanggal', 'desc')->orderBy('jam_masuk', 'desc');
    }

    private function hitungRekap(Request $request)
    {
        $startDate   = $request->get('start_date', now()->startOfMonth()->toDateString());
        $endDate     = $request->get('end_date', now()->toDateString());
        $unitKerjaId = $request->get('unit_kerja_id');
        $search      = $request->get('q');

        $karyawanQuery = Karyawan::where('is_active', true)->with('unitKerja');
        
        if ($unitKerjaId) {
            $karyawanQuery->where('unit_kerja_id', $unitKerjaId);
        }
        if ($search) {
            $karyawanQuery->where(function($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%");
            });
        }
        
        $karyawans = $karyawanQuery->orderBy('nama_lengkap', 'asc')->get();
        $rekapData = [];

        foreach ($karyawans as $k) {
            $absensis = Absensi::where('karyawan_id', $k->id)
                ->whereBetween('tanggal', [$startDate, $endDate])
                ->get();

            $hadir             = $absensis->whereNotNull('jam_masuk')->count();
            $masukTanpaPulang  = $absensis->filter(fn ($absensi) =>
                $absensi->jam_masuk && !$absensi->jam_pulang && $absensi->status_pulang_laporan === '-'
            )->count();
            $pulangTanpaMasuk  = $absensis->whereNull('jam_masuk')->whereNotNull('jam_pulang')->count();

            $pengajuans = Pengajuan::where('karyawan_id', $k->id)
                ->where('status', 'disetujui')
                ->where(function($q) use ($startDate, $endDate) {
                    $q->whereBetween('tanggal_mulai', [$startDate, $endDate])
                      ->orWhereBetween('tanggal_selesai', [$startDate, $endDate])
                      ->orWhere(function($sub) use ($startDate, $endDate) {
                          $sub->where('tanggal_mulai', '<=', $startDate)
                              ->where('tanggal_selesai', '>=', $endDate);
                      });
                })->get();

            $totalIzin  = 0;
            $totalSakit = 0;
            $totalCuti  = 0;
            $keterangan = [];

            foreach ($pengajuans as $p) {
                $mulai   = \Carbon\Carbon::parse($p->tanggal_mulai)->max($startDate);
                $selesai = \Carbon\Carbon::parse($p->tanggal_selesai)->min($endDate);
                $durasi  = $mulai->diffInDays($selesai) + 1;

                if ($p->jenis === 'izin')  $totalIzin += $durasi;
                if ($p->jenis === 'sakit') $totalSakit += $durasi;
                if ($p->jenis === 'cuti')  $totalCuti += $durasi;

                $tglStr = \Carbon\Carbon::parse($p->tanggal_mulai)->format('d/m') . '-' . \Carbon\Carbon::parse($p->tanggal_selesai)->format('d/m');
                $keterangan[] = strtoupper($p->jenis) . " ($tglStr): " . $p->alasan;
            }

            $rekapData[] = (object)[
                'karyawan'           => $k,
                'hadir'              => $hadir,
                'izin'               => $totalIzin,
                'sakit'              => $totalSakit,
                'cuti'               => $totalCuti,
                'masuk_tanpa_pulang' => $masukTanpaPulang,
                'pulang_tanpa_masuk' => $pulangTanpaMasuk,
                'keterangan'         => implode('; ', $keterangan)
            ];
        }

        return $rekapData;
    }

    public function show($id)
    {
        $absensi = Absensi::with(['karyawan.unitKerja', 'karyawan.posisi', 'karyawan.golongan', 'shift'])
            ->findOrFail($id);

        return view('hr.absensi.show', compact('absensi'));
    }
}