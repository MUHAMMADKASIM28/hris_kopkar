<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UnitKerja;
use App\Models\Divisi;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UnitKerjaController extends Controller
{
    public function index()
    {
        $units   = UnitKerja::with('divisi')->orderBy('nama_unit', 'asc')->get();
        $divisis = Divisi::orderBy('nama_divisi', 'asc')->get();

        return view('admin.unit-kerja', compact('units', 'divisis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'divisi_id'        => ['required', Rule::exists('divisis', 'id')->whereNull('deleted_at')],
            'nama_unit'        => 'required|string|max:255',
            'latitude'         => 'nullable|required_with:longitude|numeric|between:-90,90',
            'longitude'        => 'nullable|required_with:latitude|numeric|between:-180,180',
            'radius_toleransi' => 'required|integer|min:10',
        ]);

        UnitKerja::create([
            'divisi_id'        => $request->divisi_id,
            'nama_unit'        => $request->nama_unit,
            'keterangan'       => $request->keterangan,
            'latitude'         => $request->latitude,
            'longitude'        => $request->longitude,
            'radius_toleransi' => $request->radius_toleransi,
            'is_active'        => true,
        ]);

        return back()->with('success', 'Unit Kerja berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'divisi_id'        => ['required', Rule::exists('divisis', 'id')->whereNull('deleted_at')],
            'nama_unit'        => 'required|string|max:255',
            'latitude'         => 'nullable|required_with:longitude|numeric|between:-90,90',
            'longitude'        => 'nullable|required_with:latitude|numeric|between:-180,180',
            'radius_toleransi' => 'required|integer|min:10',
        ]);

        $unit = UnitKerja::findOrFail($id);
        $unit->update([
            'divisi_id'        => $request->divisi_id,
            'nama_unit'        => $request->nama_unit,
            'keterangan'       => $request->keterangan,
            'latitude'         => $request->latitude,
            'longitude'        => $request->longitude,
            'radius_toleransi' => $request->radius_toleransi,
            'is_active'        => $request->has('is_active'),
        ]);

        return back()->with('success', 'Data Unit Kerja berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $unit = UnitKerja::findOrFail($id);

        $jumlahPosisi = $unit->posisis()->withTrashed()->count();
        $jumlahKaryawan = $unit->karyawans()->withTrashed()->count();

        if ($jumlahPosisi > 0 || $jumlahKaryawan > 0) {
            return back()->with('error', 'Unit Kerja tidak bisa dihapus karena masih digunakan oleh ' .
                $jumlahPosisi . ' posisi dan ' . $jumlahKaryawan . ' karyawan (termasuk data di Tempat Sampah).');
        }

        $unit->delete();
        return back()->with('success', 'Unit Kerja berhasil dipindahkan ke Tempat Sampah.');
    }
}