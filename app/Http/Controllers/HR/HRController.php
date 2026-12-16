<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Karyawan;
use App\Models\UnitKerja;
use App\Models\Posisi;
use App\Models\Golongan;
use App\Models\Absensi;
use App\Models\Pengajuan;
use App\Models\KpiEvaluation; // Tambahkan import model KPI
use Carbon\Carbon;

class HRController extends Controller
{
    public function dashboard()
    {
        $hariIni = now()->toDateString();

        // ==========================================
        // 1. MASTER DATA & KARYAWAN
        // ==========================================
        $totalKaryawan = Karyawan::where('is_active', true)->count();

        // ==========================================
        // 2. KEHADIRAN HARI INI
        // ==========================================
        $sudahAbsenMasuk   = Absensi::where('tanggal', $hariIni)->whereNotNull('jam_masuk')->count();
        $sudahAbsenPulang  = Absensi::where('tanggal', $hariIni)->whereNotNull('jam_pulang')->count();
        $luarRadiusHariIni = Absensi::where('tanggal', $hariIni)->where('status_lokasi_masuk', 'luar_radius')->count();

        // ==========================================
        // 3. IZIN/SAKIT/CUTI HARI INI (disetujui)
        // ==========================================
        $izinHariIni = Pengajuan::where('tanggal_mulai', '<=', $hariIni)
            ->where('tanggal_selesai', '>=', $hariIni)
            ->where('status', 'disetujui')
            ->count();

        $belumAbsen = max(0, $totalKaryawan - $sudahAbsenMasuk - $izinHariIni);

        // ==========================================
        // 4. PENGAJUAN
        // ==========================================
        $pengajuanMenunggu = Pengajuan::where('status', 'menunggu')->count();
        $pengajuanTerbaru = Pengajuan::with('karyawan')
            ->where('status', 'menunggu')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $absenLuarRadius = Absensi::with('karyawan')
            ->where('tanggal', $hariIni)
            ->where('status_lokasi_masuk', 'luar_radius')
            ->orderBy('jam_masuk', 'desc')
            ->limit(5)
            ->get();

        // ==========================================
        // 5. KONTRAK AKAN HABIS (≤ 30 HARI)
        // ==========================================
        $batas30Hari = now()->addDays(30)->toDateString();
        $kontrak30Hari = Karyawan::with(['unitKerja', 'posisi'])
            ->whereIn('status_karyawan', ['PKWT', 'OS'])
            ->where('is_active', true)
            ->where('tmt_habis_kontrak', '<=', $batas30Hari)
            ->orderBy('tmt_habis_kontrak', 'asc')
            ->get();

        // ==========================================
        // 6. DATA STATISTIK UNTUK GRAFIK (CHART JS)
        // ==========================================
        $semuaKaryawan = Karyawan::with('unitKerja.divisi')->where('is_active', true)->get();

        // A. Komposisi Divisi
        $komposisiDivisi = $semuaKaryawan->groupBy(function($k) {
            return $k->unitKerja->divisi->nama_divisi ?? 'Lainnya';
        })->map->count();

        // B. Komposisi Unit Kerja (Seksi)
        $komposisiUnit = $semuaKaryawan->groupBy('unitKerja.nama_unit')
            ->map->count()
            ->sortDesc()
            ->take(7);

        // C. Komposisi Jenis Kelamin
        $komposisiGender = $semuaKaryawan->groupBy(function($k) {
            return $k->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan';
        })->map->count();

        // D. Komposisi Status Karyawan
        $komposisiStatus = $semuaKaryawan->groupBy('status_karyawan')->map->count();

        // E. Komposisi Pendidikan
        $komposisiPendidikan = $semuaKaryawan->groupBy(function($k) {
            return $k->jenjang_pendidikan ?? 'Tidak Disebutkan';
        })->map->count();

        // F. Komposisi Umur
        $komposisiUmur = [
            '< 25 Tahun' => 0,
            '25-34 Tahun' => 0,
            '35-44 Tahun' => 0,
            '45-54 Tahun' => 0,
            '≥ 55 Tahun' => 0,
        ];
        
        foreach ($semuaKaryawan as $k) {
            if ($k->tanggal_lahir) {
                $umur = \Carbon\Carbon::parse($k->tanggal_lahir)->age;
                if ($umur < 25) $komposisiUmur['< 25 Tahun']++;
                elseif ($umur <= 34) $komposisiUmur['25-34 Tahun']++;
                elseif ($umur <= 44) $komposisiUmur['35-44 Tahun']++;
                elseif ($umur <= 54) $komposisiUmur['45-54 Tahun']++;
                else $komposisiUmur['≥ 55 Tahun']++;
            }
        } // <--- KURUNG KURAWAL INI SEBELUMNYA HILANG

        // ==========================================
        // 7. DATA KPI BULAN INI (WIDGET DASHBOARD)
        // ==========================================
        $periodeSekarang = now()->format('Y-m'); 
        
        // Menggunakan $totalKaryawan dari atas agar tidak query dua kali
        $totalKaryawanAktif = $totalKaryawan; 
        
        $evaluasiBulanIni = KpiEvaluation::where('periode', $periodeSekarang)->get();
        
        $sudahDinilai = $evaluasiBulanIni->count();
        $belumDinilai = max(0, $totalKaryawanAktif - $sudahDinilai);
        
        // Hitung persentase
        $persentaseKpi = $totalKaryawanAktif > 0 ? round(($sudahDinilai / $totalKaryawanAktif) * 100) : 0;


        // ==========================================
        // 8. PASSING SEMUA VARIABEL KE VIEW
        // ==========================================
        return view('hr.dashboard', compact(
            // Absensi & Karyawan
            'totalKaryawan',
            'sudahAbsenMasuk', 'sudahAbsenPulang', 'luarRadiusHariIni',
            'izinHariIni', 'belumAbsen',
            
            // Pengajuan & Kontrak
            'pengajuanMenunggu', 'pengajuanTerbaru', 'absenLuarRadius',
            'kontrak30Hari',
            
            // Grafik
            'komposisiDivisi', 'komposisiUnit', 'komposisiGender', 
            'komposisiStatus', 'komposisiPendidikan', 'komposisiUmur',
            
            // KPI
            'totalKaryawanAktif', 'sudahDinilai', 'belumDinilai', 'persentaseKpi', 'periodeSekarang'
        ));
    }
}