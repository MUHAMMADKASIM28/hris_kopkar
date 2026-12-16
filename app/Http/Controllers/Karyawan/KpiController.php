<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\KpiEvaluation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KpiController extends Controller
{
    public function index()
    {
        $karyawan = Auth::user()->karyawan;

        if (!$karyawan) {
            return redirect()->route('karyawan.dashboard')
                ->with('error', 'Akun Anda belum ditautkan dengan Data Karyawan.');
        }

        // Hanya tampilkan yang statusnya 'final'
        $evaluations = KpiEvaluation::where('karyawan_id', $karyawan->id)
            ->where('status', 'final')
            ->orderBy('periode', 'desc')
            ->get();

        return view('karyawan.kpi.index', compact('karyawan', 'evaluations'));
    }

    public function show($id)
    {
        $karyawan = Auth::user()->karyawan;

        // Pastikan KPI ini milik karyawan yang sedang login DAN statusnya final
        $evaluation = KpiEvaluation::with(['details.template'])
            ->where('karyawan_id', $karyawan->id)
            ->where('status', 'final')
            ->findOrFail($id);

        return view('karyawan.kpi.show', compact('karyawan', 'evaluation'));
    }
}