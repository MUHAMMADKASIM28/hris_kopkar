<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Posisi;
use App\Models\UnitKerja;
use App\Support\B2FilePurger;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class PosisiController extends Controller
{
    public function index()
    {
        $posisis    = Posisi::with('unitKerja.divisi')->orderBy('nama_posisi', 'asc')->get();
        $unitKerjas = UnitKerja::with('divisi')->orderBy('nama_unit', 'asc')->get();

        return view('admin.posisi', compact('posisis', 'unitKerjas'));
    }

    public function store(Request $request)
    {
        // Allow enough PHP execution time for a slow B2 upload.
        if (function_exists('set_time_limit')) {
            @set_time_limit(120);
        }

        $request->validate([
            'unit_kerja_id'  => ['required', Rule::exists('unit_kerjas', 'id')->whereNull('deleted_at')],
            'nama_posisi'    => 'required|string|max:255',
            'utj_file'       => 'nullable|file|mimes:pdf|max:10240',
        ], [
            'utj_file.mimes' => 'File UTJ harus berformat PDF.',
            'utj_file.max'   => 'Ukuran file UTJ maksimal 10MB.',
        ]);

        $utjData = [
            'utj_file'        => null,
            'utj_file_name'   => null,
            'utj_file_size'   => null,
            'utj_uploaded_at' => null,
        ];

        $uploadedPath = null;
        try {
            if ($request->hasFile('utj_file')) {
                $file = $request->file('utj_file');
                $namaFile = 'utj_' . time() . '_' . Str::random(8) . '.pdf';
                $uploadedPath = 'utj/' . $namaFile;
                $file->storeAs('utj', $namaFile, 'b2');

                $utjData = [
                    'utj_file' => $namaFile,
                    'utj_file_name' => $file->getClientOriginalName(),
                    'utj_file_size' => $file->getSize(),
                    'utj_uploaded_at' => now(),
                ];
            }

            Posisi::create(array_merge([
            'unit_kerja_id'  => $request->unit_kerja_id,
            'nama_posisi'    => $request->nama_posisi,
            'keterangan'     => $request->keterangan,
            'is_active'      => true,
            ], $utjData));
        } catch (Throwable $e) {
            if ($uploadedPath) {
                try { B2FilePurger::delete($uploadedPath); } catch (Throwable $cleanupError) { report($cleanupError); }
            }
            throw $e;
        }

        return back()->with('success', 'Posisi / Jabatan berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        // Allow enough PHP execution time for a slow B2 upload.
        if (function_exists('set_time_limit')) {
            @set_time_limit(120);
        }

        $request->validate([
            'unit_kerja_id'  => ['required', Rule::exists('unit_kerjas', 'id')->whereNull('deleted_at')],
            'nama_posisi'    => 'required|string|max:255',
            'utj_file'       => 'nullable|file|mimes:pdf|max:10240',
        ], [
            'utj_file.mimes' => 'File UTJ harus berformat PDF.',
            'utj_file.max'   => 'Ukuran file UTJ maksimal 10MB.',
        ]);

        $posisi = Posisi::findOrFail($id);

        if ((string) $posisi->unit_kerja_id !== (string) $request->unit_kerja_id
            && $posisi->karyawans()->withTrashed()->exists()) {
            return back()->withInput()->withErrors([
                'unit_kerja_id' => 'Unit kerja posisi tidak dapat diubah selama masih digunakan oleh data karyawan, termasuk yang ada di Tempat Sampah.',
            ]);
        }

        $dataUpdate = [
            'unit_kerja_id'  => $request->unit_kerja_id,
            'nama_posisi'    => $request->nama_posisi,
            'keterangan'     => $request->keterangan,
            'is_active'      => $request->has('is_active'),
        ];

        $oldUtjFile = null;
        $newUtjPath = null;
        if ($request->hasFile('utj_file')) {
            $oldUtjFile = $posisi->utj_file;

            $file     = $request->file('utj_file');
            $namaFile = 'utj_' . time() . '_' . Str::random(8) . '.pdf';
            $newUtjPath = 'utj/' . $namaFile;
            $file->storeAs('utj', $namaFile, 'b2');

            $dataUpdate['utj_file']        = $namaFile;
            $dataUpdate['utj_file_name']   = $file->getClientOriginalName();
            $dataUpdate['utj_file_size']   = $file->getSize();
            $dataUpdate['utj_uploaded_at'] = now();
        }

        try {
            $posisi->update($dataUpdate);
        } catch (Throwable $e) {
            if ($newUtjPath) {
                try { B2FilePurger::delete($newUtjPath); } catch (Throwable $cleanupError) { report($cleanupError); }
            }
            throw $e;
        }

        if (!empty($oldUtjFile) && $oldUtjFile !== ($dataUpdate['utj_file'] ?? null)) {
            $oldPath = 'utj/' . basename($oldUtjFile);
            try {
                B2FilePurger::delete($oldPath);
            } catch (Throwable $cleanupError) {
                report($cleanupError);
                return back()->with('warning', 'Data posisi diperbarui, tetapi seluruh versi file UTJ lama gagal dihapus dari B2. Periksa log aplikasi.');
            }
        }

        return back()->with('success', 'Data Posisi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $posisi = Posisi::findOrFail($id);

        if ($posisi->karyawans()->withTrashed()->count() > 0) {
            return back()->with('error', 'Posisi tidak bisa dihapus karena masih digunakan oleh ' . $posisi->karyawans()->withTrashed()->count() . ' karyawan.');
        }

        $hasKpiHistory = $posisi->kpiTemplates()
            ->withTrashed()
            ->whereHas('evaluationDetails')
            ->exists();

        if ($hasKpiHistory) {
            return back()->with('error', 'Posisi tidak dapat dihapus karena masih digunakan dalam riwayat penilaian KPI. Nonaktifkan posisi atau pertahankan data historisnya.');
        }

        // Soft delete: file tetap disimpan agar data dapat dipulihkan dari Recycle Bin.
        $posisi->delete();

        return back()->with('success', 'Posisi berhasil dipindahkan ke Tempat Sampah.');
    }
}