<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Shift;
use App\Models\Pengajuan;
use App\Models\Karyawan;
use App\Support\B2FilePurger;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Throwable;
use Carbon\Carbon;

class AbsensiController extends Controller
{
    /**
     * Helper: Cek apakah karyawan sedang Izin/Sakit/Cuti hari ini.
     */
    private function cekSedangIzin($karyawan)
    {
        return Pengajuan::where('karyawan_id', $karyawan->id)
            ->where('status', 'disetujui')
            ->where('tanggal_mulai', '<=', now()->toDateString())
            ->where('tanggal_selesai', '>=', now()->toDateString())
            ->exists();
    }

    /**
     * Form absen masuk.
     */
    public function create()
    {
        $karyawan = Auth::user()->karyawan;

        if (!$karyawan) {
            return redirect()->route('karyawan.dashboard')
                ->with('error', 'Akun Anda belum ditautkan dengan Data Karyawan HRIS.');
        }

        if ($this->cekSedangIzin($karyawan)) {
            return redirect()->route('karyawan.dashboard')
                ->with('warning', 'Anda sedang Izin/Sakit/Cuti hari ini. Tidak perlu absensi.');
        }

        $sudahAbsen = Absensi::where('karyawan_id', $karyawan->id)
            ->whereDate('tanggal', now()->toDateString())
            ->whereNotNull('jam_masuk')
            ->exists();

        if ($sudahAbsen) {
            return redirect()->route('karyawan.dashboard')
                ->with('warning', 'Anda sudah absen masuk hari ini.');
        }

        $kantor = $karyawan->unitKerja;
        
        // ==========================================
        // LOGIKA BARU: Ambil shift khusus unit & global
        // ==========================================
        $unitKerjaId = $karyawan->unit_kerja_id;

        $shifts = Shift::where(function($q) use ($unitKerjaId) {
                $q->where('unit_kerja_id', $unitKerjaId) // Shift khusus unitnya
                  ->orWhereNull('unit_kerja_id');       // ATAU Shift global (Day Shift, Jumat, dll)
            })
            ->where('is_active', true)
            ->orderByRaw('unit_kerja_id IS NULL ASC') // Tampilkan shift khusus unit di atas, lalu global
            ->orderBy('jam_masuk')
            ->get();

        $mode = 'masuk';

        return view('karyawan.absensi.create', compact('karyawan', 'kantor', 'mode', 'shifts'));
    }

    /**
     * Form absen pulang.
     */
    public function createPulang()
    {
        $karyawan = Auth::user()->karyawan;

        if (!$karyawan) {
            return redirect()->route('karyawan.dashboard')
                ->with('error', 'Akun Anda belum ditautkan dengan Data Karyawan HRIS.');
        }

        if ($this->cekSedangIzin($karyawan)) {
            return redirect()->route('karyawan.dashboard')
                ->with('warning', 'Anda sedang Izin/Sakit/Cuti hari ini. Tidak perlu absensi.');
        }

        $absenHariIni = Absensi::with('shift')
            ->where('karyawan_id', $karyawan->id)
            ->whereNotNull('jam_masuk')
            ->whereNull('jam_pulang')
            ->where(function($query) {
                $query->whereDate('tanggal', now()->toDateString())
                    ->orWhere(function($sub) {
                        $sub->whereDate('tanggal', now()->subDay()->toDateString())
                            ->whereHas('shift', function($q) {
                                $q->where('lintas_hari', true);
                            });
                    });
            })
            ->latest('jam_masuk')
            ->first();

        if (!$absenHariIni) {
            return redirect()->route('karyawan.dashboard')
                ->with('error', 'Anda belum absen masuk hari ini.');
        }

        if ($absenHariIni->jam_pulang) {
            return redirect()->route('karyawan.dashboard')
                ->with('warning', 'Anda sudah absen pulang hari ini.');
        }

        $kantor = $karyawan->unitKerja;
        $mode = 'pulang';

        return view('karyawan.absensi.create', compact('karyawan', 'kantor', 'mode', 'absenHariIni'));
    }

    /**
     * Hitung jarak antara 2 titik GPS (Haversine Formula).
     */
    private function hitungJarak($lat1, $lon1, $lat2, $lon2)
    {
        $earth_radius = 6371000;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) * sin($dLat / 2)
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2))
            * sin($dLon / 2) * sin($dLon / 2);
        $c = 2 * asin(sqrt($a));
        return $earth_radius * $c;
    }

    /**
     * Simpan absen masuk.
     */
    public function store(Request $request)
    {
        $karyawan = Auth::user()->karyawan;

        if (!$karyawan) {
            return back()->with('error', 'Data karyawan tidak ditemukan.');
        }

        if ($this->cekSedangIzin($karyawan)) {
            return redirect()->route('karyawan.dashboard')
                ->with('warning', 'Anda sedang Izin/Sakit/Cuti hari ini.');
        }

        $request->validate([
            'shift_id'  => 'required|exists:shifts,id',
            'foto'      => 'required|image|mimes:jpeg,jpg,png|max:5120',
            'latitude'  => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ], [
            'shift_id.required' => 'Shift wajib dipilih.',
            'shift_id.exists'   => 'Shift yang dipilih tidak valid.',
            'foto.required'     => 'Foto wajib diambil terlebih dahulu.',
            'foto.image'        => 'File yang dikirim bukan gambar.',
            'foto.max'          => 'Ukuran foto maksimal 5MB.',
        ]);

        $sudahAbsen = Absensi::where('karyawan_id', $karyawan->id)
            ->whereDate('tanggal', now()->toDateString())
            ->whereNotNull('jam_masuk')
            ->exists();

        if ($sudahAbsen) {
            return redirect()->route('karyawan.dashboard')
                ->with('warning', 'Anda sudah absen masuk hari ini.');
        }

        $shift = Shift::findOrFail($request->shift_id);

        if (!$shift->is_active) {
            return back()->withInput()->with('error', 'Shift yang dipilih sudah tidak aktif.');
        }

        // ==========================================
        // VALIDASI BARU: Shift harus milik unitnya atau global
        // ==========================================
        if ($shift->unit_kerja_id !== null && $shift->unit_kerja_id !== $karyawan->unit_kerja_id) {
            return back()->with('error', 'Shift yang Anda pilih tidak valid untuk unit kerja Anda.');
        }

        // ==========================================
        // HITUNG KETERLAMBATAN
        // ==========================================
        $jamMasukStr    = Carbon::parse($shift->jam_masuk)->format('H:i:s');
        $jamSekarangStr = Carbon::now()->format('H:i:s');

        $jamMasukShift = Carbon::createFromFormat('H:i:s', $jamMasukStr);
        $jamAbsenMasuk = Carbon::createFromFormat('H:i:s', $jamSekarangStr);

        $menitTerlambat = (int) round($jamMasukShift->diffInMinutes($jamAbsenMasuk, false));

        if ($menitTerlambat < 0) {
            $statusMasuk = 'awal';
        } elseif ($menitTerlambat === 0) {
            $statusMasuk = 'tepat';
        } else {
            $statusMasuk = 'telat';
        }

        // ==========================================
        // HITUNG JARAK GPS
        // ==========================================
        $kantor = $karyawan->unitKerja;
        $jarak           = null;
        $statusLokasi    = null;
        $radiusToleransi = null;

        if ($kantor && $kantor->latitude !== null && $kantor->longitude !== null) {
            $radiusToleransi = $kantor->radius_toleransi ?? 50;
            $jarak = round($this->hitungJarak(
                $request->latitude, $request->longitude,
                $kantor->latitude, $kantor->longitude
            ));
            $statusLokasi = $jarak <= $radiusToleransi ? 'valid' : 'luar_radius';
        }

        // ==========================================
        // SIMPAN FOTO
        // ==========================================
        $extension = strtolower((string) $request->file('foto')->guessExtension());
        if (!in_array($extension, ['jpg', 'jpeg', 'png'], true)) {
            return back()->withErrors(['foto' => 'Format foto tidak valid.'])->withInput();
        }
        $nama_foto = 'absen_' . Str::uuid() . '.' . $extension;
        // Upload dan simpan record sebagai satu alur: jika DB gagal, bersihkan objek B2.
        try {
            $request->file('foto')->storeAs('absensi', $nama_foto, 'b2');

            // ==========================================
            // SIMPAN ABSENSI
            // ==========================================
            $created = DB::transaction(function () use ($karyawan, $shift, $nama_foto, $request, $jarak, $statusLokasi, $menitTerlambat, $statusMasuk) {
                Karyawan::whereKey($karyawan->id)->lockForUpdate()->firstOrFail();

                $alreadyRecorded = Absensi::where('karyawan_id', $karyawan->id)
                    ->whereDate('tanggal', now()->toDateString())
                    ->whereNotNull('jam_masuk')
                    ->exists();

                if ($alreadyRecorded) {
                    return false;
                }

                Absensi::create([
                    'karyawan_id' => $karyawan->id,
                    'shift_id' => $shift->id,
                    'shift_nama' => $shift->nama_shift,
                    'tanggal' => now()->toDateString(),
                    'jam_masuk' => now()->toTimeString(),
                    'foto_masuk' => $nama_foto,
                    'lat_masuk' => $request->latitude,
                    'lng_masuk' => $request->longitude,
                    'jarak_masuk' => $jarak,
                    'status_lokasi_masuk' => $statusLokasi,
                    'status' => 'Hadir',
                    'menit_terlambat' => $menitTerlambat,
                    'status_masuk' => $statusMasuk,
                ]);

                return true;
            });

            if (!$created) {
                try {
                    B2FilePurger::delete('absensi/' . $nama_foto);
                } catch (Throwable $cleanupError) {
                    report($cleanupError);
                }

                return redirect()->route('karyawan.dashboard')
                    ->with('warning', 'Absensi masuk sudah tercatat. Permintaan duplikat dibatalkan.');
            }
        } catch (Throwable $e) {
            try { B2FilePurger::delete('absensi/' . $nama_foto); } catch (Throwable $cleanupError) { report($cleanupError); }
            throw $e;
        }

        // ==========================================
        // PESAN SUKSES
        // ==========================================
        $pesan = 'Absensi Masuk berhasil direkam.';

        if ($statusMasuk === 'telat') {
            $pesan = "Absensi Masuk direkam. Anda TELAT {$menitTerlambat} menit dari jadwal.";
        } elseif ($statusMasuk === 'awal') {
            $pesan = 'Absensi Masuk direkam. Anda datang ' . abs($menitTerlambat) . ' menit lebih awal.';
        }

        if ($statusLokasi === 'luar_radius') {
            return redirect()->route('karyawan.dashboard')
                ->with('warning', $pesan . ' Namun Anda berada di luar radius kantor. ' .
                    'Jarak: ' . number_format($jarak, 0, ',', '.') . ' meter ' .
                    '(maksimal ' . $radiusToleransi . ' meter).');
        }

        return redirect()->route('karyawan.dashboard')->with('success', $pesan);
    }

    /**
     * Simpan absen pulang.
     */
    public function storePulang(Request $request)
    {
        $karyawan = Auth::user()->karyawan;

        if (!$karyawan) {
            return back()->with('error', 'Data karyawan tidak ditemukan.');
        }

        if ($this->cekSedangIzin($karyawan)) {
            return redirect()->route('karyawan.dashboard')
                ->with('warning', 'Anda sedang Izin/Sakit/Cuti hari ini.');
        }

        $request->validate([
            'foto'      => 'required|image|mimes:jpeg,jpg,png|max:5120',
            'latitude'  => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ], [
            'foto.required' => 'Foto wajib diambil terlebih dahulu.',
            'foto.image'    => 'File yang dikirim bukan gambar.',
            'foto.max'      => 'Ukuran foto maksimal 5MB.',
        ]);

        $absenHariIni = Absensi::with('shift')
            ->where('karyawan_id', $karyawan->id)
            ->whereNotNull('jam_masuk')
            ->whereNull('jam_pulang')
            ->where(function($query) {
                $query->whereDate('tanggal', now()->toDateString())
                    ->orWhere(function($sub) {
                        $sub->whereDate('tanggal', now()->subDay()->toDateString())
                            ->whereHas('shift', function($q) {
                                $q->where('lintas_hari', true);
                            });
                    });
            })
            ->latest('jam_masuk')
            ->first();

        if (!$absenHariIni) {
            return redirect()->route('karyawan.dashboard')
                ->with('error', 'Anda belum absen masuk hari ini.');
        }

        if ($absenHariIni->jam_pulang) {
            return redirect()->route('karyawan.dashboard')
                ->with('warning', 'Anda sudah absen pulang hari ini.');
        }

        // ==========================================
        // HITUNG SELISIH PULANG
        // ==========================================
        $shift = $absenHariIni->shift;
        $menitPulangSelisih = 0;
        $statusPulang = 'tepat';

        if ($shift) {
            $jamPulangStr   = Carbon::parse($shift->jam_pulang)->format('H:i:s');
            $jamSekarangStr = Carbon::now()->format('H:i:s');

            $jamPulangShift = Carbon::createFromFormat('H:i:s', $jamPulangStr);
            $jamAbsenPulang = Carbon::createFromFormat('H:i:s', $jamSekarangStr);

            $menitPulangSelisih = (int) round($jamPulangShift->diffInMinutes($jamAbsenPulang, false));

            if ($menitPulangSelisih < 0) {
                $statusPulang = 'pulang_awal';
            } elseif ($menitPulangSelisih === 0) {
                $statusPulang = 'tepat';
            } else {
                $statusPulang = 'lembur';
            }
        }

        // ==========================================
        // HITUNG JARAK GPS
        // ==========================================
        $kantor             = $karyawan->unitKerja;
        $jarakPulang        = null;
        $statusLokasiPulang = null;
        $radiusToleransi    = null;

        if ($kantor && $kantor->latitude !== null && $kantor->longitude !== null) {
            $radiusToleransi = $kantor->radius_toleransi ?? 50;
            $jarakPulang = round($this->hitungJarak(
                $request->latitude, $request->longitude,
                $kantor->latitude, $kantor->longitude
            ));
            $statusLokasiPulang = $jarakPulang <= $radiusToleransi ? 'valid' : 'luar_radius';
        }

        // ==========================================
        // SIMPAN FOTO
        // ==========================================
        $extension = strtolower((string) $request->file('foto')->guessExtension());
        if (!in_array($extension, ['jpg', 'jpeg', 'png'], true)) {
            return back()->withErrors(['foto' => 'Format foto tidak valid.'])->withInput();
        }
        $nama_foto = 'pulang_' . Str::uuid() . '.' . $extension;
        // Upload dan update record; hapus objek baru jika update database gagal.
        try {
            $request->file('foto')->storeAs('absensi', $nama_foto, 'b2');

            // ==========================================
            // UPDATE ABSENSI
            // ==========================================
            $updated = Absensi::whereKey($absenHariIni->id)
                ->whereNull('jam_pulang')
                ->update([
                    'jam_pulang' => now()->toTimeString(),
                    'foto_pulang' => $nama_foto,
                    'lat_pulang' => $request->latitude,
                    'lng_pulang' => $request->longitude,
                    'jarak_pulang' => $jarakPulang,
                    'status_lokasi_pulang' => $statusLokasiPulang,
                    'menit_pulang_selisih' => $menitPulangSelisih,
                    'status_pulang' => $statusPulang,
                ]);

            if (!$updated) {
                try {
                    B2FilePurger::delete('absensi/' . $nama_foto);
                } catch (Throwable $cleanupError) {
                    report($cleanupError);
                }

                return redirect()->route('karyawan.dashboard')
                    ->with('warning', 'Absensi pulang sudah tercatat. Permintaan duplikat dibatalkan.');
            }
        } catch (Throwable $e) {
            try { B2FilePurger::delete('absensi/' . $nama_foto); } catch (Throwable $cleanupError) { report($cleanupError); }
            throw $e;
        }

        // ==========================================
        // PESAN SUKSES
        // ==========================================
        $pesan = 'Absen Pulang berhasil direkam.';

        if ($statusPulang === 'lembur') {
            $pesan = "Absen Pulang direkam. Anda LEMBUR {$menitPulangSelisih} menit dari jadwal.";
        } elseif ($statusPulang === 'pulang_awal') {
            $pesan = 'Absen Pulang direkam. Anda pulang ' . abs($menitPulangSelisih) . ' menit lebih awal.';
        }

        if ($statusLokasiPulang === 'luar_radius') {
            return redirect()->route('karyawan.dashboard')
                ->with('warning', $pesan . ' Namun Anda berada di luar radius kantor.');
        }

        return redirect()->route('karyawan.dashboard')->with('success', $pesan);
    }

    /**
     * Halaman riwayat absensi.
     */
    public function riwayat(Request $request)
    {
        $karyawan = Auth::user()->karyawan;

        if (!$karyawan) {
            return redirect()->route('karyawan.dashboard')
                ->with('error', 'Akun Anda belum ditautkan dengan Data Karyawan HRIS.');
        }

        $bulan = $request->get('bulan', now()->format('Y-m'));

        try {
            $tanggalMulai = Carbon::createFromFormat('Y-m', $bulan)->startOfMonth();
            $tanggalAkhir = $tanggalMulai->copy()->endOfMonth();
        } catch (\Exception $e) {
            $bulan        = now()->format('Y-m');
            $tanggalMulai = now()->startOfMonth();
            $tanggalAkhir = now()->endOfMonth();
        }

        $sortColumns = [
            'tanggal' => 'tanggal',
            'shift' => 'shift_nama',
            'jam_masuk' => 'jam_masuk',
            'jam_pulang' => 'jam_pulang',
        ];
        $sort = (string) $request->get('sort', 'tanggal');
        $direction = strtolower((string) $request->get('direction', 'desc')) === 'asc' ? 'asc' : 'desc';
        if (!array_key_exists($sort, $sortColumns)) {
            $sort = 'tanggal';
        }

        $riwayat = Absensi::with('shift')
            ->where('karyawan_id', $karyawan->id)
            ->whereBetween('tanggal', [$tanggalMulai->toDateString(), $tanggalAkhir->toDateString()])
            ->orderBy($sortColumns[$sort], $direction)
            ->orderBy('tanggal', 'desc')
            ->orderBy('jam_masuk', 'desc')
            ->paginate(10)
            ->withQueryString();

        $baseQuery = Absensi::where('karyawan_id', $karyawan->id)
            ->whereBetween('tanggal', [$tanggalMulai->toDateString(), $tanggalAkhir->toDateString()]);

        $statistik = [
            'total'       => (clone $baseQuery)->count(),
            'valid'       => (clone $baseQuery)->where('status_lokasi_masuk', 'valid')->count(),
            'luar_radius' => (clone $baseQuery)->where('status_lokasi_masuk', 'luar_radius')->count(),
            'telat'       => (clone $baseQuery)->where('status_masuk', 'telat')->count(),
            'lembur'      => (clone $baseQuery)->where('status_pulang', 'lembur')->count(),
        ];

        return view('karyawan.absensi.riwayat', compact(
            'karyawan', 'riwayat', 'bulan', 'statistik'
        ));
    }

    /**
     * Detail absensi (karyawan).
     */
    public function show($id)
    {
        $karyawan = Auth::user()->karyawan;

        if (!$karyawan) {
            return redirect()->route('karyawan.dashboard')
                ->with('error', 'Akun Anda belum ditautkan dengan Data Karyawan HRIS.');
        }

        $absensi = Absensi::with(['shift'])
            ->where('karyawan_id', $karyawan->id)
            ->findOrFail($id);

        $pengajuanHariIni = null;
        if ($absensi->jam_masuk) {
            $pengajuanHariIni = Pengajuan::query()
                ->where('karyawan_id', $karyawan->id)
                ->whereIn('jenis', ['izin', 'sakit'])
                ->disetujuiPada($absensi->tanggal->toDateString())
                ->orderByDesc('approved_at')
                ->first();
        }

        return view('karyawan.absensi.show', compact('absensi', 'pengajuanHariIni'));
    }
}