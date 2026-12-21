<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Karyawan;
use App\Models\Divisi;
use App\Models\UnitKerja;
use App\Models\Posisi;
use App\Models\Golongan;
use App\Models\Shift;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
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
        $record->restore();

        return back()->with('success', 'Data berhasil dikembalikan.');
    }

    public function forceDelete($model, $id)
    {
        $modelClass = $this->getModelClass($model);
        if (!$modelClass) return back()->with('error', 'Model tidak valid.');

        $record = $modelClass::onlyTrashed()->findOrFail($id);
        $utjFile = $record instanceof Posisi ? $record->utj_file : null;
        $record->forceDelete();

        // Hapus lampiran UTJ hanya saat penghapusan permanen, bukan saat soft delete.
        if ($utjFile) {
            foreach (['b2', 'public'] as $diskName) {
                try {
                    Storage::disk($diskName)->delete('utj/' . basename($utjFile));
                } catch (Throwable $e) {
                    report($e);
                    return back()->with('warning', 'Data dihapus permanen, tetapi file UTJ gagal dibersihkan dari storage. Periksa log aplikasi.');
                }
            }
        }

        return back()->with('success', 'Data berhasil dihapus permanen.');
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