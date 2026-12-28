<?php

namespace App\Http\Controllers\Pengurus;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Karyawan;
use App\Models\KpiEvaluation;
use App\Models\Pengajuan;

class DashboardController extends Controller
{
    public function index()
    {
        $hariIni = now()->toDateString();
        $totalKaryawan = Karyawan::where('is_active', true)->count();

        $sudahAbsenMasuk = Absensi::where('tanggal', $hariIni)
            ->whereNotNull('jam_masuk')
            ->count();

        $sudahAbsenPulang = Absensi::where('tanggal', $hariIni)
            ->whereNotNull('jam_pulang')
            ->count();

        $izinHariIni = Pengajuan::where('tanggal_mulai', '<=', $hariIni)
            ->where('tanggal_selesai', '>=', $hariIni)
            ->where('status', 'disetujui')
            ->count();

        $belumAbsen = max(0, $totalKaryawan - $sudahAbsenMasuk - $izinHariIni);

        $pengajuanStatus = Pengajuan::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $batasKontrak = now()->addDays(30)->toDateString();
        $kontrakSegera = Karyawan::where('is_active', true)
            ->whereIn('status_karyawan', ['PKWT', 'OS'])
            ->whereNotNull('tmt_habis_kontrak')
            ->whereBetween('tmt_habis_kontrak', [$hariIni, $batasKontrak])
            ->count();

        $periode = now()->format('Y-m');
        $kpiSelesai = KpiEvaluation::where('periode', $periode)->count();
        $persentaseKpi = $totalKaryawan > 0
            ? min(100, (int) round(($kpiSelesai / $totalKaryawan) * 100))
            : 0;

        $komposisiStatus = Karyawan::where('is_active', true)
            ->selectRaw("COALESCE(status_karyawan, 'Tidak disebutkan') as label, COUNT(*) as total")
            ->groupBy('status_karyawan')
            ->orderBy('status_karyawan')
            ->get();

        return view('pengurus.dashboard', [
            'totalKaryawan' => $totalKaryawan,
            'sudahAbsenMasuk' => $sudahAbsenMasuk,
            'sudahAbsenPulang' => $sudahAbsenPulang,
            'belumAbsen' => $belumAbsen,
            'pengajuanMenunggu' => (int) $pengajuanStatus->get('menunggu', 0),
            'pengajuanDisetujui' => (int) $pengajuanStatus->get('disetujui', 0),
            'pengajuanDitolak' => (int) $pengajuanStatus->get('ditolak', 0),
            'kontrakSegera' => $kontrakSegera,
            'kpiSelesai' => $kpiSelesai,
            'persentaseKpi' => $persentaseKpi,
            'periode' => $periode,
            'komposisiStatus' => $komposisiStatus,
        ]);
    }
}
