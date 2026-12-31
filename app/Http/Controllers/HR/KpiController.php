<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Models\Posisi;
use App\Models\KpiTemplate;
use App\Models\Karyawan;
use App\Models\KpiEvaluation;
use App\Models\KpiEvaluationDetail;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Exports\KpiEvaluationExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class KpiController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'posisi_id' => ['sometimes', 'required', 'uuid', Rule::exists('posisis', 'id')->whereNull('deleted_at')],
        ]);
        $posisis = Posisi::withCount('kpiTemplates')->orderBy('nama_posisi')->get();
        $selectedPosisi = null;
        $kpiTemplates = [];

        if (isset($filters['posisi_id'])) {
            $selectedPosisi = Posisi::findOrFail($filters['posisi_id']);
            $kpiTemplates = KpiTemplate::where('posisi_id', $filters['posisi_id'])
                ->orderBy('id', 'asc')->get();
        }

        return view('hr.kpi.index', compact('posisis', 'selectedPosisi', 'kpiTemplates'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'posisi_id' => ['required', 'uuid', Rule::exists('posisis', 'id')->whereNull('deleted_at')],
            'nama_kpi'  => 'required|string|max:255',
            'target'    => 'required|string|max:255',
            'bobot'     => 'required|integer|min:1|max:100',
            'area_kinerja' => 'nullable|string|max:255',
            'tujuan'       => 'nullable|string|max:255',
            'rumus'        => 'nullable|string|max:255',
        ]);

        KpiTemplate::create($request->only([
            'posisi_id', 'area_kinerja', 'nama_kpi', 'tujuan', 'target', 'rumus', 'bobot',
        ]) + ['is_active' => true]);

        return back()->with('success', 'Indikator KPI berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kpi'  => 'sometimes|required|string|max:255',
            'target'    => 'sometimes|required|string|max:255',
            'bobot'     => 'sometimes|required|integer|min:1|max:100',
            'area_kinerja' => 'nullable|string|max:255',
            'tujuan'       => 'nullable|string|max:255',
            'rumus'        => 'nullable|string|max:255',
            'is_active'    => 'sometimes|boolean',
        ]);

        $kpi = KpiTemplate::findOrFail($id);

        if ($kpi->evaluationDetails()->exists() && $request->hasAny(['area_kinerja', 'nama_kpi', 'tujuan', 'target', 'rumus', 'bobot'])) {
            return back()->withInput()->withErrors([
                'nama_kpi' => 'Indikator ini sudah dipakai dalam riwayat penilaian. Data indikator tidak dapat diubah; nonaktifkan indikator jika tidak digunakan lagi.',
            ]);
        }

        $kpi->update($request->only([
            'area_kinerja', 'nama_kpi', 'tujuan', 'target', 'rumus', 'bobot', 'is_active',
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
        $filters = $request->validate([
            'periode' => ['sometimes', 'required', 'date_format:Y-m'],
            'posisi_id' => ['sometimes', 'nullable', 'uuid', Rule::exists('posisis', 'id')->whereNull('deleted_at')],
            'q' => ['nullable', 'string', 'max:100'],
            'sort' => ['nullable', 'in:nama'],
            'direction' => ['nullable', 'in:asc,desc'],
        ]);
        $periode  = $filters['periode'] ?? now()->format('Y-m');
        $posisiId = $filters['posisi_id'] ?? null;
        $search = trim((string) ($filters['q'] ?? ''));
        $sort = $filters['sort'] ?? 'nama';
        $direction = $filters['direction'] ?? 'asc';

        $query = Karyawan::with(['posisi', 'unitKerja'])
            ->where('is_active', true);

        if ($posisiId) {
            $query->where('posisi_id', $posisiId);
        }
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                    ->orWhere('nik', 'like', "%{$search}%");
            });
        }

        $karyawans = $query->orderBy('nama_lengkap', $direction)
            ->paginate(10)
            ->withQueryString();

        $evaluations = KpiEvaluation::where('periode', $periode)
            ->get()
            ->keyBy('karyawan_id');

        $posisis = Posisi::orderBy('nama_posisi')->get();

        return view('hr.kpi.evaluasi.index', compact('karyawans', 'evaluations', 'periode', 'posisis', 'posisiId', 'search', 'sort', 'direction'));
    }

    public function evaluasiForm($karyawan_id, Request $request)
    {
        $validated = $request->validate([
            'periode' => ['sometimes', 'required', 'date_format:Y-m'],
        ]);
        $periode  = $validated['periode'] ?? now()->format('Y-m');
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
            'periode'      => ['required', 'date_format:Y-m'],
            'realisasi'    => 'required|array|min:1',
            'realisasi.*'  => 'required|numeric|min:0|max:100',
            'status'       => 'required|in:draft,final',
        ]);

        $karyawan = Karyawan::findOrFail($karyawan_id);
        if (!$karyawan->posisi_id) {
            return back()->with('error', 'Karyawan ini belum memiliki Posisi / Jabatan.');
        }

        $templates = KpiTemplate::where('posisi_id', $karyawan->posisi_id)
            ->where('is_active', true)
            ->get()
            ->keyBy(fn ($template) => (string) $template->id);

        $submittedIds = array_map('strval', array_keys($request->input('realisasi', [])));
        $allowedIds = $templates->keys()->all();

        if ($templates->isEmpty() || array_diff($submittedIds, $allowedIds) || array_diff($allowedIds, $submittedIds)) {
            return back()->withInput()->withErrors([
                'realisasi' => 'Daftar indikator KPI tidak valid atau sudah berubah. Muat ulang formulir sebelum menyimpan.',
            ]);
        }

        $saved = DB::transaction(function () use ($request, $karyawan, $templates) {
            Karyawan::whereKey($karyawan->id)->lockForUpdate()->firstOrFail();

            $evaluation = KpiEvaluation::where('karyawan_id', $karyawan->id)
                ->where('periode', $request->periode)
                ->lockForUpdate()
                ->first();

            if ($evaluation && $evaluation->status === 'final') {
                return false;
            }

            if (!$evaluation) {
                $evaluation = KpiEvaluation::create([
                    'karyawan_id' => $karyawan->id,
                    'periode' => $request->periode,
                    'status' => 'draft',
                    'evaluated_by' => Auth::id(),
                ]);
            }

            $evaluation->details()->delete();
            $totalScore = 0;

            foreach ($request->input('realisasi') as $templateId => $nilaiRealisasi) {
                $template = $templates->get((string) $templateId);
                if (!$template) {
                    throw new \RuntimeException('Indikator KPI tidak valid.');
                }

                $skorAkhir = ((float) $nilaiRealisasi * $template->bobot) / 100;
                $totalScore += $skorAkhir;

                KpiEvaluationDetail::create([
                    'kpi_evaluation_id' => $evaluation->id,
                    'kpi_template_id' => $template->id,
                    'realisasi' => $nilaiRealisasi,
                    'skor_akhir' => $skorAkhir,
                ]);
            }

            $evaluation->update([
                'total_score' => $totalScore,
                'status' => $request->status,
                'evaluated_by' => Auth::id(),
            ]);

            return true;
        });

        if (!$saved) {
            return back()->with('error', 'Penilaian sudah difinalisasi. Buka kunci terlebih dahulu untuk mengedit.');
        }

        return redirect()->route('hr.kpi.evaluasi.index', ['periode' => $request->periode])
            ->with('success', 'Penilaian KPI untuk ' . $karyawan->nama_lengkap . ' berhasil disimpan.');
    }

    public function unfinalize(Request $request, $karyawan_id)
    {
        $request->validate(['periode' => 'required|date_format:Y-m']);

        $unlocked = DB::transaction(function () use ($karyawan_id, $request) {
            Karyawan::whereKey($karyawan_id)->lockForUpdate()->firstOrFail();

            $evaluation = KpiEvaluation::where('karyawan_id', $karyawan_id)
                ->where('periode', $request->periode)
                ->lockForUpdate()
                ->firstOrFail();

            if ($evaluation->status !== 'final') {
                return false;
            }

            $evaluation->update(['status' => 'draft']);

            return true;
        });

        if (!$unlocked) {
            return back()->with('error', 'Penilaian ini belum difinalisasi.');
        }

        return redirect()
            ->route('hr.kpi.evaluasi.form', [
                'karyawan_id' => $karyawan_id,
                'periode' => $request->periode,
            ])
            ->with('success', 'Penilaian dibuka kembali. Silakan edit lalu simpan ulang.');
    }

        public function exportExcel(Request $request)
    {
        $filters = $request->validate([
            'periode' => ['sometimes', 'required', 'date_format:Y-m'],
            'posisi_id' => ['sometimes', 'nullable', 'uuid', Rule::exists('posisis', 'id')->whereNull('deleted_at')],
        ]);
        $periode  = $filters['periode'] ?? now()->format('Y-m');
        $posisiId = $filters['posisi_id'] ?? null;

        $evaluations = $this->getEvaluationsForExport($periode, $posisiId);
        $filename    = 'Evaluasi_KPI_' . $periode . '.xlsx';

        return Excel::download(new \App\Exports\KpiEvaluationExport($evaluations, $periode), $filename);
    }

    public function exportPdf(Request $request)
    {
        $filters = $request->validate([
            'periode' => ['sometimes', 'required', 'date_format:Y-m'],
            'posisi_id' => ['sometimes', 'nullable', 'uuid', Rule::exists('posisis', 'id')->whereNull('deleted_at')],
        ]);
        $periode  = $filters['periode'] ?? now()->format('Y-m');
        $posisiId = $filters['posisi_id'] ?? null;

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