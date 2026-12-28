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

        // Data agregat grafik dashboard, mengikuti visualisasi pada dashboard HR.
        $semuaKaryawan = Karyawan::with('unitKerja.divisi')->where('is_active', true)->get();

        $komposisiDivisi = $semuaKaryawan->groupBy(function ($karyawan) {
            return $karyawan->unitKerja->divisi->nama_divisi ?? 'Lainnya';
        })->map->count();

        $komposisiUnit = $semuaKaryawan->groupBy(function ($karyawan) {
            return $karyawan->unitKerja->nama_unit ?? 'Tidak disebutkan';
        })->map->count()->sortDesc()->take(7);

        $komposisiGender = $semuaKaryawan->groupBy(function ($karyawan) {
            return $karyawan->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan';
        })->map->count();

        $komposisiPendidikan = $semuaKaryawan->groupBy(function ($karyawan) {
            return $karyawan->jenjang_pendidikan ?? 'Tidak Disebutkan';
        })->map->count();

        $komposisiUmur = [
            '< 25 Tahun' => 0,
            '25-34 Tahun' => 0,
            '35-44 Tahun' => 0,
            '45-54 Tahun' => 0,
            '≥ 55 Tahun' => 0,
        ];

        foreach ($semuaKaryawan as $karyawan) {
            if ($karyawan->tanggal_lahir) {
                $umur = \\Carbon\\Carbon::parse($karyawan->tanggal_lahir)->age;
                if ($umur < 25) $komposisiUmur['< 25 Tahun']++;
                elseif ($umur <= 34) $komposisiUmur['25-34 Tahun']++;
                elseif ($umur <= 44) $komposisiUmur['35-44 Tahun']++;
                elseif ($umur <= 54) $komposisiUmur['45-54 Tahun']++;
                else $komposisiUmur['≥ 55 Tahun']++;
            }
        }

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
            'komposisiDivisi' => $komposisiDivisi,
            'komposisiUnit' => $komposisiUnit,
            'komposisiGender' => $komposisiGender,
            'komposisiPendidikan' => $komposisiPendidikan,
            'komposisiUmur' => $komposisiUmur,
        ]);
    }
}
