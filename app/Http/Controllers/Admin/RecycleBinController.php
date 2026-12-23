<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Karyawan;
use App\Models\Absensi;
use App\Models\Pengajuan;
use App\Models\KpiEvaluation;
use App\Models\KpiTemplate;
use App\Support\B2FilePurger;
use App\Models\Divisi;
use App\Models\UnitKerja;
use App\Models\Posisi;
use App\Models\Golongan;
use App\Models\Shift;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Throwable;

class RecycleBinController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->get('tab', 'karyawan');
        $data = [];

        switch ($tab) {
            case 'divisi':
                $data = Divisi::onlyTrashed()->orderBy('deleted_at', 'desc')->get();
                break;
            case 'unit-kerja':
                $data = UnitKerja::onlyTrashed()->with('divisi')->orderBy('deleted_at', 'desc')->get();
                break;
            case 'posisi':
                $data = Posisi::onlyTrashed()->with('unitKerja')->orderBy('deleted_at', 'desc')->get();
                break;
            case 'golongan':
                $data = Golongan::onlyTrashed()->orderBy('deleted_at', 'desc')->get();
                break;
            case 'shift':
                $data = Shift::onlyTrashed()->orderBy('deleted_at', 'desc')->get();
                break;
            case 'user':
                $data = User::onlyTrashed()->orderBy('deleted_at', 'desc')->get();
                break;
            default: // karyawan
                $data = Karyawan::onlyTrashed()->with(['unitKerja', 'posisi'])->orderBy('deleted_at', 'desc')->get();
                break;
        }

        return view('admin.recycle-bin', compact('data', 'tab'));
    }

    public function restore($model, $id)
    {
        $modelClass = $this->getModelClass($model);
        if (!$modelClass) return back()->with('error', 'Model tidak valid.');

        $record = $modelClass::onlyTrashed()->findOrFail($id);

        if ($record instanceof UnitKerja) {
            $parent = Divisi::withTrashed()->find($record->divisi_id);
            if ($parent && $parent->trashed()) {
                return back()->with('error', 'Pulihkan Divisi induk terlebih dahulu sebelum memulihkan Unit Kerja ini.');
            }
        }

        if ($record instanceof Posisi) {
            $parent = UnitKerja::withTrashed()->find($record->unit_kerja_id);
            if ($parent && $parent->trashed()) {
                return back()->with('error', 'Pulihkan Unit Kerja induk terlebih dahulu sebelum memulihkan Posisi ini.');
            }
        }

        if ($record instanceof Shift && $record->unit_kerja_id) {
            $parent = UnitKerja::withTrashed()->find($record->unit_kerja_id);
            if ($parent && $parent->trashed()) {
                return back()->with('error', 'Pulihkan Unit Kerja induk terlebih dahulu sebelum memulihkan Shift ini.');
            }
        }

        $employeeToRestore = $record instanceof Karyawan
            ? $record
            : ($record instanceof User ? Karyawan::withTrashed()->where('user_id', $record->id)->first() : null);

        if ($employeeToRestore && $this->hasTrashedEmployeeParent($employeeToRestore)) {
            return back()->with('error', 'Pulihkan Divisi, Unit Kerja, Posisi, atau Golongan induk terlebih dahulu sebelum memulihkan Karyawan.');
        }

        DB::transaction(function () use ($record) {
            $record->restore();

            // Karyawan dan akun login adalah satu pasangan lifecycle.
            if ($record instanceof Karyawan && $record->user_id) {
                $user = User::withTrashed()->find($record->user_id);
                if ($user && $user->trashed()) {
                    $user->restore();
                }
            }

            if ($record instanceof User) {
                $karyawan = Karyawan::withTrashed()->where('user_id', $record->id)->first();
                if ($karyawan && $karyawan->trashed()) {
                    $karyawan->restore();
                }
            }
        });

        return back()->with('success', 'Data berhasil dikembalikan.');
    }

    public function forceDelete($model, $id)
    {
        $modelClass = $this->getModelClass($model);
        if (!$modelClass) return back()->with('error', 'Model tidak valid.');

        $record = $modelClass::onlyTrashed()->findOrFail($id);

        if ($record instanceof Posisi && KpiTemplate::withTrashed()
            ->where('posisi_id', $record->id)
            ->whereHas('evaluationDetails')
            ->exists()) {
            return back()->with('error', 'Posisi tidak dapat dihapus permanen karena masih memiliki riwayat penilaian KPI. Data historis harus dipertahankan.');
        }

        if ($record instanceof User && Karyawan::withTrashed()->where('user_id', $record->id)->exists()) {
            return back()->with('error', 'Akun ini terhubung dengan data karyawan. Hapus permanen melalui tab Karyawan agar seluruh data terkait ikut dibersihkan.');
        }

        $filePaths = [];

        // Kumpulkan semua file terkait sebelum record induk dihapus permanen.
        if ($record instanceof Posisi && $record->utj_file) {
            $filePaths[] = 'utj/' . basename($record->utj_file);
        }

        if ($record instanceof Absensi) {
            foreach (['foto_masuk', 'foto_pulang'] as $column) {
                if ($record->{$column}) {
                    $filePaths[] = 'absensi/' . basename($record->{$column});
                }
            }
        }

        if ($record instanceof Pengajuan && $record->lampiran) {
            $filePaths[] = 'pengajuan/' . basename($record->lampiran);
        }

        if ($record instanceof Karyawan) {
            foreach ($record->absensis()->withTrashed()->get() as $absensi) {
                foreach (['foto_masuk', 'foto_pulang'] as $column) {
                    if ($absensi->{$column}) {
                        $filePaths[] = 'absensi/' . basename($absensi->{$column});
                    }
                }
            }

            foreach ($record->pengajuans()->withTrashed()->get() as $pengajuan) {
                if ($pengajuan->lampiran) {
                    $filePaths[] = 'pengajuan/' . basename($pengajuan->lampiran);
                }
            }
        }

        DB::transaction(function () use ($record) {
            if ($record instanceof Karyawan) {
                // Hapus seluruh riwayat dan akun dalam transaksi yang sama agar
                // tidak meninggalkan record yatim bila salah satu penghapusan gagal.
                $record->absensis()->withTrashed()->forceDelete();
                $record->pengajuans()->withTrashed()->forceDelete();

                $evaluations = KpiEvaluation::withTrashed()
                    ->where('karyawan_id', $record->id)
                    ->get();

                foreach ($evaluations as $evaluation) {
                    $evaluation->details()->delete();
                    $evaluation->forceDelete();
                }

                if ($record->user_id) {
                    User::withTrashed()->whereKey($record->user_id)->forceDelete();
                }
            }

            $record->forceDelete();
        });

        // File privat dihapus dari B2 setelah penghapusan permanen berhasil.
        // Tidak lagi mengandalkan public disk untuk dokumen HRIS.
        $filePaths = array_values(array_unique($filePaths));
        $failed = [];

        foreach ($filePaths as $path) {
            try {
                B2FilePurger::delete($path);
            } catch (Throwable $e) {
                report($e);
                $failed[] = $path;
            }
        }

        if ($failed) {
            return back()->with('warning',
                'Data dihapus permanen, tetapi ' . count($failed) .
                ' file gagal dibersihkan dari B2. Periksa log aplikasi: ' . implode(', ', $failed)
            );
        }

        return back()->with('success', 'Data dan file terkait berhasil dihapus permanen.');
    }

    private function hasTrashedEmployeeParent(Karyawan $karyawan): bool
    {
        foreach ([
            [UnitKerja::class, $karyawan->unit_kerja_id],
            [Posisi::class, $karyawan->posisi_id],
            [Golongan::class, $karyawan->golongan_id],
        ] as [$modelClass, $parentId]) {
            if (!$parentId) {
                continue;
            }

            $parent = $modelClass::withTrashed()->find($parentId);
            if ($parent && $parent->trashed()) {
                return true;
            }
        }

        return false;
    }

    private function getModelClass($model)
    {
        return match ($model) {
            'karyawan'    => Karyawan::class,
            'divisi'      => Divisi::class,
            'unit-kerja'  => UnitKerja::class,
            'posisi'      => Posisi::class,
            'golongan'    => Golongan::class,
            'shift'       => Shift::class,
            'user'        => User::class,
            default       => null,
        };
    }
}