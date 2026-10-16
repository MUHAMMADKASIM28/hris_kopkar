<?php

namespace App\Http\Controllers\HR;   // ← namespace BERUBAH

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Karyawan;
use App\Models\UnitKerja;
use App\Models\Posisi;
use App\Models\Golongan;
use App\Models\Absensi;
use App\Models\Pengajuan;

class HRController extends Controller
{
    public function dashboard()
    {
        $hariIni = now()->toDateString();

        // MASTER DATA
        $totalUnit     = UnitKerja::count();
        $totalPosisi   = Posisi::count();
        $totalGolongan = Golongan::count();

        // KARYAWAN
        $totalKaryawan = Karyawan::where('is_active', true)->count();

        // KEHADIRAN HARI INI
        $sudahAbsenMasuk   = Absensi::where('tanggal', $hariIni)->whereNotNull('jam_masuk')->count();
        $sudahAbsenPulang  = Absensi::where('tanggal', $hariIni)->whereNotNull('jam_pulang')->count();
        $luarRadiusHariIni = Absensi::where('tanggal', $hariIni)
            ->where('status_lokasi_masuk', 'luar_radius')
            ->count();

        // IZIN/SAKIT/CUTI HARI INI (disetujui)
        $izinHariIni = Pengajuan::where('tanggal_mulai', '<=', $hariIni)
            ->where('tanggal_selesai', '>=', $hariIni)
            ->where('status', 'disetujui')
            ->count();

        // BELUM ABSEN
        $belumAbsen = max(0, $totalKaryawan - $sudahAbsenMasuk - $izinHariIni);

        // PENGAJUAN MENUNGGU
        $pengajuanMenunggu = Pengajuan::where('status', 'menunggu')->count();

        // 5 PENGAJUAN TERBARU
        $pengajuanTerbaru = Pengajuan::with('karyawan')
            ->where('status', 'menunggu')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // 5 ABSEN LUAR RADIUS HARI INI
        $absenLuarRadius = Absensi::with('karyawan')
            ->where('tanggal', $hariIni)
            ->where('status_lokasi_masuk', 'luar_radius')
            ->orderBy('jam_masuk', 'desc')
            ->limit(5)
            ->get();

        return view('hr.dashboard', compact(
            'totalUnit', 'totalPosisi', 'totalGolongan',
            'totalKaryawan',
            'sudahAbsenMasuk', 'sudahAbsenPulang', 'luarRadiusHariIni',
            'izinHariIni', 'belumAbsen',
            'pengajuanMenunggu', 'pengajuanTerbaru',
            'absenLuarRadius'
        ));
    }
}