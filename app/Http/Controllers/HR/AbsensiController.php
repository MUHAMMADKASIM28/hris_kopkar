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

class AbsensiController extends Controller
{
    /**
     * Daftar absensi dengan filter.
     */
    public function index(Request $request)
    {
        $tanggal      = $request->get('tanggal', now()->toDateString());
        $unitKerjaId  = $request->get('unit_kerja_id');
        $shiftId      = $request->get('shift_id');
        $statusLokasi = $request->get('status_lokasi');
        $statusMasuk  = $request->get('status_masuk');
        $search       = $request->get('q');

        try {
            $tanggalObj = Carbon::parse($tanggal);
        } catch (\Exception $e) {
            $tanggal    = now()->toDateString();
            $tanggalObj = now();
        }

        $query = Absensi::with(['karyawan.unitKerja', 'karyawan.posisi', 'shift'])
            ->where('tanggal', $tanggal);

        if ($unitKerjaId) {
            $query->whereHas('karyawan', function ($q) use ($unitKerjaId) {
                $q->where('unit_kerja_id', $unitKerjaId);
            });
        }

        if ($shiftId) {
            $query->where('shift_id', $shiftId);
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

        $absensis = $query->orderBy('jam_masuk', 'desc')
            ->paginate(20)
            ->withQueryString();

        // ==========================================
        // STATISTIK
        // ==========================================
        $totalKaryawan = Karyawan::where('is_active', true)->count();

        $sudahAbsenMasuk = Absensi::where('tanggal', $tanggal)
            ->whereNotNull('jam_masuk')
            ->count();

        $sudahAbsenPulang = Absensi::where('tanggal', $tanggal)
            ->whereNotNull('jam_pulang')
            ->count();

        $luarRadius = Absensi::where('tanggal', $tanggal)
            ->where('status_lokasi_masuk', 'luar_radius')
            ->count();

        $terlambat = Absensi::where('tanggal', $tanggal)
            ->where('status_masuk', 'telat')
            ->count();

        $lembur = Absensi::where('tanggal', $tanggal)
            ->where('status_pulang', 'lembur')
            ->count();

        $izinSakitCuti = Pengajuan::where('tanggal_mulai', '<=', $tanggal)
            ->where('tanggal_selesai', '>=', $tanggal)
            ->where('status', 'disetujui')
            ->count();

        $belumAbsen = max(0, $totalKaryawan - $sudahAbsenMasuk - $izinSakitCuti);

        $statistik = [
            'total_karyawan'  => $totalKaryawan,
            'sudah_absen'     => $sudahAbsenMasuk,
            'sudah_pulang'    => $sudahAbsenPulang,
            'terlambat'       => $terlambat,
            'lembur'          => $lembur,
            'luar_radius'     => $luarRadius,
            'izin_sakit_cuti' => $izinSakitCuti,
            'belum_absen'     => $belumAbsen,
        ];

        $unitKerjas = UnitKerja::orderBy('nama_unit')->get();
        $shifts = Shift::orderBy('grup_shift')->orderBy('jam_masuk')->get();

        return view('hr.absensi.index', compact(
            'absensis', 'statistik', 'unitKerjas', 'shifts',
            'tanggal', 'tanggalObj',
            'unitKerjaId', 'shiftId', 'statusLokasi', 'statusMasuk', 'search'
        ));
    }

    /**
     * Detail absensi.
     */
    public function show($id)
    {
        $absensi = Absensi::with(['karyawan.unitKerja', 'karyawan.posisi', 'karyawan.golongan', 'shift'])
            ->findOrFail($id);

        return view('hr.absensi.show', compact('absensi'));
    }
}