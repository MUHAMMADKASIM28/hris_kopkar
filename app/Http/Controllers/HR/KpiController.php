<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Models\Posisi;
use App\Models\KpiTemplate;
use App\Models\Karyawan;
use App\Models\KpiEvaluation;
use App\Models\KpiEvaluationDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Exports\KpiEvaluationExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class KpiController extends Controller
{
    public function index(Request $request)
    {
        $posisis = Posisi::withCount('kpiTemplates')->orderBy('nama_posisi')->get();
        $selectedPosisi = null;
        $kpiTemplates = [];

        if ($request->has('posisi_id')) {
            $selectedPosisi = Posisi::findOrFail($request->posisi_id);
            $kpiTemplates = KpiTemplate::where('posisi_id', $request->posisi_id)
                ->orderBy('id', 'asc')->get();
        }

        return view('hr.kpi.index', compact('posisis', 'selectedPosisi', 'kpiTemplates'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'posisi_id' => 'required|exists:posisis,id',
            'nama_kpi'  => 'required|string|max:255',
            'target'    => 'required|string|max:255',
            'bobot'     => 'required|integer|min:1|max:100',
        ]);

        KpiTemplate::create($request->only([
            'posisi_id', 'area_kinerja', 'nama_kpi', 'tujuan', 'target', 'rumus', 'bobot',
        ]) + ['is_active' => true]);

        return back()->with('success', 'Indikator KPI berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kpi'  => 'required|string|max:255',
            'target'    => 'required|string|max:255',
            'bobot'     => 'required|integer|min:1|max:100',
        ]);

        $kpi = KpiTemplate::findOrFail($id);
        $kpi->update($request->only([
            'area_kinerja', 'nama_kpi', 'tujuan', 'target', 'rumus', 'bobot',
        ]));

        return back()->with('success', 'Indikator KPI berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $kpi = KpiTemplate::findOrFail($id);
        $kpi->delete();
        return back()->with('success', 'Indikator KPI berhasil dihapus.');
    }

    // ==========================================
    // PENILAIAN KPI (EVALUASI)
    // ==========================================

    public function evaluasiIndex(Request $request)
    {
        $periode  = $request->get('periode', now()->format('Y-m'));
        $posisiId = $request->get('posisi_id');

        $query = Karyawan::with(['posisi', 'unitKerja'])
            ->where('is_active', true);

        if ($posisiId) {
            $query->where('posisi_id', $posisiId);
        }

        $karyawans = $query->orderBy('nama_lengkap', 'asc')->get();

        $evaluations = KpiEvaluation::where('periode', $periode)
            ->get()
            ->keyBy('karyawan_id');

        $posisis = Posisi::orderBy('nama_posisi')->get();

        return view('hr.kpi.evaluasi.index', compact('karyawans', 'evaluations', 'periode', 'posisis', 'posisiId'));
    }

    public function evaluasiForm($karyawan_id, Request $request)
    {
        $periode  = $request->get('periode', now()->format('Y-m'));
        $karyawan = Karyawan::with('posisi')->findOrFail($karyawan_id);

        if (!$karyawan->posisi_id) {
            return redirect()->route('hr.kpi.evaluasi.index', ['periode' => $periode])
                ->with('error', 'Karyawan ini belum memiliki Posisi / Jabatan.');
        }

        $kpiTemplates = KpiTemplate::where('posisi_id', $karyawan->posisi_id)
            ->where('is_active', true)
            ->orderBy('id', 'asc')
            ->get();

        if ($kpiTemplates->isEmpty()) {
            return redirect()->route('hr.kpi.evaluasi.index', ['periode' => $periode])
                ->with('error', 'Master KPI untuk posisi ini belum dibuat.');
        }

        $evaluation = KpiEvaluation::with('details')
            ->where('karyawan_id', $karyawan->id)
            ->where('periode', $periode)
            ->first();

        return view('hr.kpi.evaluasi.form', compact('karyawan', 'kpiTemplates', 'evaluation', 'periode'));
    }

    public function evaluasiStore(Request $request, $karyawan_id)
    {
        $request->validate([
            'periode'      => 'required',
            'realisasi'    => 'required|array',
            'realisasi.*'  => 'required|numeric|min:0|max:100',
            'status'       => 'required|in:draft,final',
        ]);

        $karyawan = Karyawan::findOrFail($karyawan_id);
        $periode  = $request->periode;

        // Cegah edit kalau sudah final (kecuali unfinalize dulu)
        $existing = KpiEvaluation::where('karyawan_id', $karyawan->id)
            ->where('periode', $periode)
            ->first();

        if ($existing && $existing->status === 'final') {
            return back()->with('error', 'Penilaian sudah difinalisasi. Buka kunci terlebih dahulu untuk mengedit.');
        }

        DB::transaction(function () use ($request, $karyawan, $periode) {

            $evaluation = KpiEvaluation::firstOrCreate(
                [
                    'karyawan_id' => $karyawan->id,
                    'periode'     => $periode,
                ],
                [
                    'status'       => 'draft',
                    'evaluated_by' => Auth::id(),
                ]
            );

            $evaluation->details()->delete();

            $totalScore = 0;

            foreach ($request->realisasi as $kpi_template_id => $nilaiRealisasi) {
                $template = KpiTemplate::findOrFail($kpi_template_id);

                $skorAkhir = ($nilaiRealisasi * $template->bobot) / 100;
                $totalScore += $skorAkhir;

                KpiEvaluationDetail::create([
                    'kpi_evaluation_id' => $evaluation->id,
                    'kpi_template_id'   => $kpi_template_id,
                    'realisasi'         => $nilaiRealisasi,
                    'skor_akhir'        => $skorAkhir,
                ]);
            }

            $evaluation->update([
                'total_score'  => $totalScore,
                'status'       => $request->status,
                'evaluated_by' => Auth::id(),
            ]);
        });

        return redirect()->route('hr.kpi.evaluasi.index', ['periode' => $periode])
            ->with('success', 'Penilaian KPI untuk ' . $karyawan->nama_lengkap . ' berhasil disimpan.');
    }

    public function unfinalize(Request $request, $karyawan_id)
    {
        $request->validate(['periode' => 'required']);

        $evaluation = KpiEvaluation::where('karyawan_id', $karyawan_id)
            ->where('periode', $request->periode)
            ->firstOrFail();

        if ($evaluation->status !== 'final') {
            return back()->with('error', 'Penilaian ini belum difinalisasi.');
        }

        $evaluation->update(['status' => 'draft']);

        return redirect()
            ->route('hr.kpi.evaluasi.form', [
                'karyawan_id' => $karyawan_id,
                'periode'     => $request->periode,
            ])
            ->with('success', 'Penilaian dibuka kembali. Silakan edit lalu simpan ulang.');
    }

        public function exportExcel(Request $request)
    {
        $periode  = $request->get('periode', now()->format('Y-m'));
        $posisiId = $request->get('posisi_id');

        $evaluations = $this->getEvaluationsForExport($periode, $posisiId);
        $filename    = 'Evaluasi_KPI_' . $periode . '.xlsx';

        return Excel::download(new \App\Exports\KpiEvaluationExport($evaluations, $periode), $filename);
    }

    public function exportPdf(Request $request)
    {
        $periode  = $request->get('periode', now()->format('Y-m'));
        $posisiId = $request->get('posisi_id');

        $evaluations = $this->getEvaluationsForExport($periode, $posisiId);

        $pdf = Pdf::loadView('hr.kpi.evaluasi.pdf', compact('evaluations', 'periode'))
                  ->setPaper('a4', 'landscape');
                  
        return $pdf->download('Evaluasi_KPI_' . $periode . '.pdf');
    }

    private function getEvaluationsForExport($periode, $posisiId = null)
    {
        $query = KpiEvaluation::with(['karyawan.posisi', 'karyawan.unitKerja', 'evaluator'])
            ->where('periode', $periode);

        if ($posisiId) {
            $query->whereHas('karyawan', fn($q) => $q->where('posisi_id', $posisiId));
        }

        return $query->orderBy('total_score', 'desc')->get();
    }
}