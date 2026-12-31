<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use App\Models\Karyawan;
use Illuminate\Support\Facades\DB;
use App\Support\B2FilePurger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class PengajuanController extends Controller
{
    /**
     * Daftar pengajuan (riwayat) milik karyawan yang login.
     */
    public function index(Request $request)
    {
        $karyawan = Auth::user()->karyawan;

        if (!$karyawan) {
            return redirect()->route('karyawan.dashboard')
                ->with('error', 'Akun Anda belum ditautkan dengan Data Karyawan HRIS.');
        }

        $filterJenis  = $request->get('jenis');
        $filterStatus = $request->get('status');

        $query = Pengajuan::where('karyawan_id', $karyawan->id);

        if ($filterJenis && in_array($filterJenis, ['izin', 'sakit', 'cuti'])) {
            $query->where('jenis', $filterJenis);
        }

        if ($filterStatus && in_array($filterStatus, ['menunggu', 'disetujui', 'ditolak'])) {
            $query->where('status', $filterStatus);
        }

        $sortColumns = ['jenis' => 'jenis', 'durasi' => 'tanggal_mulai', 'tanggal_mulai' => 'tanggal_mulai', 'tanggal_selesai' => 'tanggal_selesai', 'status' => 'status'];
        $sort = $request->get('sort', 'tanggal_mulai');
        $direction = strtolower((string) $request->get('direction', 'desc')) === 'asc' ? 'asc' : 'desc';
        if (!array_key_exists($sort, $sortColumns)) $sort = 'tanggal_mulai';

        $pengajuans = $query->orderBy($sortColumns[$sort], $direction)
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        $statistik = [
            'total'     => Pengajuan::where('karyawan_id', $karyawan->id)->count(),
            'menunggu'  => Pengajuan::where('karyawan_id', $karyawan->id)->where('status', 'menunggu')->count(),
            'disetujui' => Pengajuan::where('karyawan_id', $karyawan->id)->where('status', 'disetujui')->count(),
            'ditolak'   => Pengajuan::where('karyawan_id', $karyawan->id)->where('status', 'ditolak')->count(),
        ];

        return view('karyawan.pengajuan.index', compact(
            'karyawan', 'pengajuans', 'statistik', 'filterJenis', 'filterStatus'
        ));
    }

    /**
     * Form pengajuan baru.
     */
    public function create()
    {
        $karyawan = Auth::user()->karyawan;

        if (!$karyawan) {
            return redirect()->route('karyawan.dashboard')
                ->with('error', 'Akun Anda belum ditautkan dengan Data Karyawan HRIS.');
        }

        return view('karyawan.pengajuan.create', compact('karyawan'));
    }

    /**
     * Simpan pengajuan baru.
     */
    public function store(Request $request)
    {
        // 1. Validasi
        $request->validate([
            'jenis'           => 'required|in:izin,sakit,cuti',
            'tanggal_mulai'   => 'required|date|after_or_equal:today',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'alasan'          => 'required|string|min:10|max:1000',
            'lampiran'        => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ], [
            'jenis.required'                 => 'Jenis pengajuan wajib dipilih.',
            'tanggal_mulai.required'         => 'Tanggal mulai wajib diisi.',
            'tanggal_mulai.after_or_equal'   => 'Tanggal mulai tidak boleh sebelum hari ini.',
            'tanggal_selesai.required'       => 'Tanggal selesai wajib diisi.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            'alasan.required'                => 'Alasan wajib diisi.',
            'alasan.min'                     => 'Alasan minimal 10 karakter.',
            'lampiran.mimes'                 => 'Lampiran harus berupa JPG, PNG, atau PDF.',
            'lampiran.max'                   => 'Ukuran lampiran maksimal 5MB.',
        ]);

        $karyawan = Auth::user()->karyawan;

        if (!$karyawan) {
            return back()->with('error', 'Data karyawan tidak ditemukan.');
        }

        // 2. Validasi khusus: sakit WAJIB melampirkan surat dokter
        if ($request->jenis === 'sakit' && !$request->hasFile('lampiran')) {
            return back()
                ->withInput()
                ->withErrors(['lampiran' => 'Pengajuan sakit wajib melampirkan surat dokter.']);
        }

        // 3. Cek bentrok dengan pengajuan lain yang masih aktif
        $bentrok = Pengajuan::where('karyawan_id', $karyawan->id)
            ->aktif()
            ->where(function ($q) use ($request) {
                $q->whereBetween('tanggal_mulai', [$request->tanggal_mulai, $request->tanggal_selesai])
                  ->orWhereBetween('tanggal_selesai', [$request->tanggal_mulai, $request->tanggal_selesai])
                  ->orWhere(function ($sub) use ($request) {
                      $sub->where('tanggal_mulai', '<=', $request->tanggal_mulai)
                          ->where('tanggal_selesai', '>=', $request->tanggal_selesai);
                  });
            })
            ->exists();

        if ($bentrok) {
            return back()
                ->withInput()
                ->with('error', 'Anda sudah memiliki pengajuan aktif yang mencakup tanggal tersebut.');
        }

        // 4. Upload lampiran (kalau ada)
        $namaLampiran = null;
        if ($request->hasFile('lampiran')) {
            $file = $request->file('lampiran');
            $ext = strtolower((string) $file->guessExtension());

            if (!in_array($ext, ['jpg', 'jpeg', 'png', 'pdf'], true)) {
                throw ValidationException::withMessages([
                    'lampiran' => 'Format lampiran tidak valid.',
                ]);
            }

            $namaLampiran = 'pengajuan_' . Str::uuid() . '.' . $ext;
        }

        // 5. Simpan; jika penulisan database gagal, hapus objek B2 yang baru diunggah.
        try {
            if ($namaLampiran) {
                $request->file('lampiran')->storeAs('pengajuan', $namaLampiran, 'b2');
            }

            $created = DB::transaction(function () use ($karyawan, $request, $namaLampiran) {
                Karyawan::whereKey($karyawan->id)->lockForUpdate()->firstOrFail();

                $bentrokTerbaru = Pengajuan::where('karyawan_id', $karyawan->id)
                    ->aktif()
                    ->where(function ($q) use ($request) {
                        $q->whereBetween('tanggal_mulai', [$request->tanggal_mulai, $request->tanggal_selesai])
                          ->orWhereBetween('tanggal_selesai', [$request->tanggal_mulai, $request->tanggal_selesai])
                          ->orWhere(function ($sub) use ($request) {
                              $sub->where('tanggal_mulai', '<=', $request->tanggal_mulai)
                                  ->where('tanggal_selesai', '>=', $request->tanggal_selesai);
                          });
                    })
                    ->exists();

                if ($bentrokTerbaru) {
                    return false;
                }

                Pengajuan::create([
                    'karyawan_id' => $karyawan->id,
                    'jenis' => $request->jenis,
                    'tanggal_mulai' => $request->tanggal_mulai,
                    'tanggal_selesai' => $request->tanggal_selesai,
                    'alasan' => $request->alasan,
                    'lampiran' => $namaLampiran,
                    'status' => 'menunggu',
                ]);

                return true;
            });

            if (!$created) {
                if ($namaLampiran) {
                    try { B2FilePurger::delete('pengajuan/' . $namaLampiran); } catch (Throwable $cleanupError) { report($cleanupError); }
                }

                return back()->withInput()
                    ->with('error', 'Pengajuan lain sudah mencakup tanggal tersebut. Permintaan ini tidak disimpan.');
            }
        } catch (Throwable $e) {
            if ($namaLampiran) {
                try { B2FilePurger::delete('pengajuan/' . $namaLampiran); } catch (Throwable $cleanupError) { report($cleanupError); }
            }
            throw $e;
        }

        return redirect()->route('karyawan.pengajuan.index')
            ->with('success', 'Pengajuan berhasil dikirim. Menunggu persetujuan HR.');
    }

    /**
     * Form edit pengajuan yang masih menunggu persetujuan.
     */
    public function edit($id)
    {
        $karyawan = Auth::user()->karyawan;
        $pengajuan = Pengajuan::where('karyawan_id', $karyawan->id)->findOrFail($id);

        abort_unless($pengajuan->status === 'menunggu', 403, 'Pengajuan yang sudah diproses tidak dapat diubah.');

        return view('karyawan.pengajuan.edit', compact('karyawan', 'pengajuan'));
    }

    /**
     * Perbarui pengajuan yang masih menunggu persetujuan.
     */
    public function update(Request $request, $id)
    {
        $karyawan = Auth::user()->karyawan;
        $pengajuan = Pengajuan::where('karyawan_id', $karyawan->id)->findOrFail($id);
        abort_unless($pengajuan->status === 'menunggu', 403, 'Pengajuan yang sudah diproses tidak dapat diubah.');

        $request->validate([
            'jenis' => 'required|in:izin,sakit,cuti',
            'tanggal_mulai' => 'required|date|after_or_equal:today',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'alasan' => 'required|string|min:10|max:1000',
            'lampiran' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        if ($request->jenis === 'sakit' && !$request->hasFile('lampiran') && !$pengajuan->lampiran) {
            return back()->withInput()->withErrors(['lampiran' => 'Pengajuan sakit wajib melampirkan surat dokter.']);
        }

        $bentrok = Pengajuan::where('karyawan_id', $karyawan->id)->where('id', '!=', $pengajuan->id)->aktif()
            ->whereDate('tanggal_mulai', '<=', $request->tanggal_selesai)
            ->whereDate('tanggal_selesai', '>=', $request->tanggal_mulai)->exists();
        if ($bentrok) {
            return back()->withInput()->with('error', 'Anda sudah memiliki pengajuan aktif yang mencakup tanggal tersebut.');
        }

        $namaLampiran = $pengajuan->lampiran;
        $lampiranLama = $pengajuan->lampiran;
        if ($request->hasFile('lampiran')) {
            $file = $request->file('lampiran');
            $ext = strtolower((string) $file->guessExtension());
            if (!in_array($ext, ['jpg', 'jpeg', 'png', 'pdf'], true)) {
                return back()->withInput()->withErrors(['lampiran' => 'Format lampiran tidak valid.']);
            }
            $namaLampiran = 'pengajuan_' . Str::uuid() . '.' . $ext;
            $file->storeAs('pengajuan', $namaLampiran, 'b2');
        }

        try {
            $pengajuan->update([
                'jenis' => $request->jenis,
                'tanggal_mulai' => $request->tanggal_mulai,
                'tanggal_selesai' => $request->tanggal_selesai,
                'alasan' => $request->alasan,
                'lampiran' => $namaLampiran,
            ]);
        } catch (Throwable $e) {
            if ($request->hasFile('lampiran')) {
                try { B2FilePurger::delete('pengajuan/' . $namaLampiran); } catch (Throwable $cleanupError) { report($cleanupError); }
            }
            throw $e;
        }

        if ($request->hasFile('lampiran') && $lampiranLama) {
            try { B2FilePurger::delete('pengajuan/' . basename($lampiranLama)); } catch (Throwable $e) { report($e); }
        }

        return redirect()->route('karyawan.pengajuan.index')->with('success', 'Pengajuan berhasil diperbarui.');
    }

    /**
     * Detail pengajuan.
     */
    public function show($id)
    {
        $karyawan = Auth::user()->karyawan;

        if (!$karyawan) {
            return redirect()->route('karyawan.dashboard')
                ->with('error', 'Akun Anda belum ditautkan dengan Data Karyawan HRIS.');
        }

        $pengajuan = Pengajuan::where('karyawan_id', $karyawan->id)
            ->findOrFail($id);

        return view('karyawan.pengajuan.show', compact('karyawan', 'pengajuan'));
    }

    /**
     * Batalkan pengajuan (hanya yang masih menunggu).
     */
    public function destroy($id)
    {
        $karyawan = Auth::user()->karyawan;

        if (!$karyawan) {
            return redirect()->route('karyawan.dashboard')
                ->with('error', 'Data karyawan tidak ditemukan.');
        }

        $result = DB::transaction(function () use ($karyawan, $id) {
            $pengajuan = Pengajuan::where('karyawan_id', $karyawan->id)
                ->whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($pengajuan->status !== 'menunggu') {
                return false;
            }

            $lampiranPath = $pengajuan->lampiran
                ? 'pengajuan/' . basename($pengajuan->lampiran)
                : null;

            $pengajuan->delete();

            return ['lampiran' => $lampiranPath];
        });

        if ($result === false) {
            return back()->with('error', 'Pengajuan yang sudah diproses HR tidak bisa dibatalkan.');
        }

        if ($result['lampiran']) {
            try {
                B2FilePurger::delete($result['lampiran']);
            } catch (Throwable $e) {
                report($e);
                return redirect()->route('karyawan.pengajuan.index')
                    ->with('warning', 'Pengajuan dibatalkan, tetapi lampiran gagal dibersihkan dari storage. Tim teknis akan memeriksanya.');
            }
        }

        return redirect()->route('karyawan.pengajuan.index')
            ->with('success', 'Pengajuan berhasil dibatalkan.');
    }

}