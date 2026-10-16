<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengajuanController extends Controller
{
    public function index(Request $request)
    {
        $filterStatus = $request->get('status', 'menunggu');
        $filterJenis  = $request->get('jenis');
        $search       = $request->get('q');

        $query = Pengajuan::with('karyawan');

        if ($filterStatus && in_array($filterStatus, ['menunggu', 'disetujui', 'ditolak', 'semua'])) {
            if ($filterStatus !== 'semua') {
                $query->where('status', $filterStatus);
            }
        }

        if ($filterJenis && in_array($filterJenis, ['izin', 'sakit', 'cuti'])) {
            $query->where('jenis', $filterJenis);
        }

        if ($search) {
            $query->whereHas('karyawan', function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%");
            });
        }

        $pengajuans = $query->orderBy('created_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        $statistik = [
            'menunggu'  => Pengajuan::where('status', 'menunggu')->count(),
            'disetujui' => Pengajuan::where('status', 'disetujui')->count(),
            'ditolak'   => Pengajuan::where('status', 'ditolak')->count(),
            'total'     => Pengajuan::count(),
        ];

        return view('hr.pengajuan.index', compact(
            'pengajuans', 'statistik', 'filterStatus', 'filterJenis', 'search'
        ));
    }

    public function show($id)
    {
        $pengajuan = Pengajuan::with(['karyawan.unitKerja', 'karyawan.posisi', 'approver'])
            ->findOrFail($id);

        return view('hr.pengajuan.show', compact('pengajuan'));
    }

    public function approve(Request $request, $id)
    {
        $request->validate([
            'catatan_hr' => 'nullable|string|max:500',
        ]);

        $pengajuan = Pengajuan::findOrFail($id);

        if ($pengajuan->status !== 'menunggu') {
            return back()->with('error', 'Pengajuan ini sudah diproses sebelumnya.');
        }

        $pengajuan->update([
            'status'      => 'disetujui',
            'catatan_hr'  => $request->catatan_hr,
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        return redirect()->route('hr.pengajuan.index')
            ->with('success', 'Pengajuan ' . $pengajuan->karyawan->nama_lengkap . ' berhasil disetujui.');
    }

    public function reject(Request $request, $id)
    {
        $request->validate([
            'catatan_hr' => 'required|string|min:5|max:500',
        ], [
            'catatan_hr.required' => 'Alasan penolakan wajib diisi.',
            'catatan_hr.min'      => 'Alasan penolakan minimal 5 karakter.',
        ]);

        $pengajuan = Pengajuan::findOrFail($id);

        if ($pengajuan->status !== 'menunggu') {
            return back()->with('error', 'Pengajuan ini sudah diproses sebelumnya.');
        }

        $pengajuan->update([
            'status'      => 'ditolak',
            'catatan_hr'  => $request->catatan_hr,
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        return redirect()->route('hr.pengajuan.index')
            ->with('success', 'Pengajuan ' . $pengajuan->karyawan->nama_lengkap . ' ditolak.');
    }
}