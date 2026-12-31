<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Exports\PengajuanExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class PengajuanController extends Controller
{
    public function index(Request $request)
    {
        $this->validateReportFilters($request);

        // Default: Awal bulan ini sampai hari ini
        $startDate    = $request->get('start_date', now()->startOfMonth()->toDateString());
        $endDate      = $request->get('end_date', now()->toDateString());
        $filterStatus = $request->get('status', 'menunggu');
        $filterJenis  = $request->get('jenis');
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

        $query = Pengajuan::with('karyawan')
            ->where('tanggal_mulai', '<=', $endDate)
            ->where('tanggal_selesai', '>=', $startDate);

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

        $sortColumns = [
            'jenis' => 'jenis',
            'tanggal_mulai' => 'tanggal_mulai',
            'tanggal_selesai' => 'tanggal_selesai',
            'status' => 'status',
            'diajukan' => 'created_at',
        ];
        $sort = (string) $request->get('sort', 'diajukan');
        $direction = strtolower((string) $request->get('direction', 'desc')) === 'asc' ? 'asc' : 'desc';
        if (!array_key_exists($sort, $sortColumns)) {
            $sort = 'diajukan';
        }

        $pengajuans = $query
            ->orderBy($sortColumns[$sort], $direction)
            ->orderBy('created_at', 'desc')
            ->paginate(15)
            ->withQueryString();

        // Statistik dihitung berdasarkan rentang tanggal yang difilter
        $baseQuery = Pengajuan::where('tanggal_mulai', '<=', $endDate)
            ->where('tanggal_selesai', '>=', $startDate);

        $statistik = [
            'menunggu'  => (clone $baseQuery)->where('status', 'menunggu')->count(),
            'disetujui' => (clone $baseQuery)->where('status', 'disetujui')->count(),
            'ditolak'   => (clone $baseQuery)->where('status', 'ditolak')->count(),
            'total'     => (clone $baseQuery)->count(),
        ];

        return view('hr.pengajuan.index', compact(
            'pengajuans', 'statistik', 'startDate', 'endDate', 'tanggalMulaiObj', 'tanggalAkhirObj',
            'filterStatus', 'filterJenis', 'search', 'sort', 'direction'
        ));
    }

    public function exportExcel(Request $request)
    {
        $query = $this->buildExportQuery($request);
        $filename = 'Pengajuan_' . $request->get('start_date', now()->startOfMonth()->toDateString()) . '_sd_' . $request->get('end_date', now()->toDateString()) . '.xlsx';
        return Excel::download(new PengajuanExport($query), $filename);
    }

    public function exportPdf(Request $request)
    {
        $query = $this->buildExportQuery($request);
        $pengajuans = $query->get();
        $startDate = $request->get('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->get('end_date', now()->toDateString());

        $pdf = Pdf::loadView('hr.pengajuan.pdf', compact('pengajuans', 'startDate', 'endDate'))->setPaper('a4', 'landscape');
        return $pdf->download('Pengajuan_' . $startDate . '_sd_' . $endDate . '.pdf');
    }

    private function validateReportFilters(Request $request): void
    {
        $request->validate([
            'start_date' => 'nullable|date_format:Y-m-d',
            'end_date' => 'nullable|date_format:Y-m-d|after_or_equal:start_date',
            'status' => 'nullable|in:menunggu,disetujui,ditolak,semua',
            'jenis' => 'nullable|in:izin,sakit,cuti',
            'q' => 'nullable|string|max:100',
        ]);
    }

    private function buildExportQuery(Request $request)
    {
        $this->validateReportFilters($request);

        $startDate    = $request->get('start_date', now()->startOfMonth()->toDateString());
        $endDate      = $request->get('end_date', now()->toDateString());
        $filterStatus = $request->get('status', 'semua');
        $filterJenis  = $request->get('jenis');
        $search       = $request->get('q');

        $query = Pengajuan::with('karyawan')
            ->where('tanggal_mulai', '<=', $endDate)
            ->where('tanggal_selesai', '>=', $startDate);

        if ($filterStatus && in_array($filterStatus, ['menunggu', 'disetujui', 'ditolak'])) {
            $query->where('status', $filterStatus);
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
        return $query->orderBy('created_at', 'desc');
    }

    public function show($id)
    {
        $pengajuan = Pengajuan::with(['karyawan.unitKerja', 'karyawan.posisi', 'approver'])
            ->findOrFail($id);

        return view('hr.pengajuan.show', compact('pengajuan'));
    }

    public function approve(Request $request, $id)
    {
        $request->validate(['catatan_hr' => 'nullable|string|max:500']);

        $processed = DB::transaction(function () use ($request, $id) {
            $pengajuan = Pengajuan::whereKey($id)->lockForUpdate()->firstOrFail();

            if ($pengajuan->status !== 'menunggu') {
                return false;
            }

            $pengajuan->update([
                'status' => 'disetujui',
                'catatan_hr' => $request->catatan_hr,
                'approved_by' => Auth::id(),
                'approved_at' => now(),
            ]);

            return true;
        });

        if (!$processed) {
            return back()->with('error', 'Pengajuan ini sudah diproses sebelumnya.');
        }

        $pengajuan = Pengajuan::with('karyawan')->findOrFail($id);

        return redirect()->route('hr.pengajuan.index')
            ->with('success', 'Pengajuan ' . $pengajuan->karyawan->nama_lengkap . ' berhasil disetujui.');
    }

    public function reject(Request $request, $id)
    {
        $request->validate([
            'catatan_hr' => 'required|string|min:5|max:500',
        ], [
            'catatan_hr.required' => 'Alasan penolakan wajib diisi.',
            'catatan_hr.min' => 'Alasan penolakan minimal 5 karakter.',
        ]);

        $processed = DB::transaction(function () use ($request, $id) {
            $pengajuan = Pengajuan::whereKey($id)->lockForUpdate()->firstOrFail();

            if ($pengajuan->status !== 'menunggu') {
                return false;
            }

            $pengajuan->update([
                'status' => 'ditolak',
                'catatan_hr' => $request->catatan_hr,
                'approved_by' => Auth::id(),
                'approved_at' => now(),
            ]);

            return true;
        });

        if (!$processed) {
            return back()->with('error', 'Pengajuan ini sudah diproses sebelumnya.');
        }

        $pengajuan = Pengajuan::with('karyawan')->findOrFail($id);

        return redirect()->route('hr.pengajuan.index')
            ->with('success', 'Pengajuan ' . $pengajuan->karyawan->nama_lengkap . ' ditolak.');
    }

}