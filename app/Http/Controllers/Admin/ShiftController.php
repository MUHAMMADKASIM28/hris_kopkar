<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shift;
use App\Models\UnitKerja;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ShiftController extends Controller
{
    public function index()
    {
        // Urutkan: Global (NULL) di atas, lalu berdasarkan nama unit
        $shifts = Shift::with('unitKerja')
            ->orderByRaw('unit_kerja_id IS NULL DESC')
            ->orderBy('nama_shift')
            ->get();

        $units = UnitKerja::orderBy('nama_unit')->get();

        return view('admin.shift', compact('shifts', 'units'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_shift'    => 'required|string|max:255',
            'unit_kerja_id' => ['nullable', Rule::exists('unit_kerjas', 'id')->whereNull('deleted_at')],
            'jam_masuk'     => 'required|date_format:H:i',
            'jam_pulang'    => 'required|date_format:H:i',
        ]);

        $lintasHari = $request->jam_pulang < $request->jam_masuk;

        Shift::create([
            'nama_shift'    => $request->nama_shift,
            'unit_kerja_id' => $request->unit_kerja_id ?? null,
            'jam_masuk'     => $request->jam_masuk,
            'jam_pulang'    => $request->jam_pulang,
            'lintas_hari'   => $lintasHari,
            'is_active'     => true,
        ]);

        return back()->with('success', 'Shift berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_shift'    => 'required|string|max:255',
            'unit_kerja_id' => ['nullable', Rule::exists('unit_kerjas', 'id')->whereNull('deleted_at')],
            'jam_masuk'     => 'required|date_format:H:i',
            'jam_pulang'    => 'required|date_format:H:i',
        ]);

        $lintasHari = $request->jam_pulang < $request->jam_masuk;

        $shift = Shift::findOrFail($id);
        $shift->update([
            'nama_shift'    => $request->nama_shift,
            'unit_kerja_id' => $request->unit_kerja_id ?? null,
            'jam_masuk'     => $request->jam_masuk,
            'jam_pulang'    => $request->jam_pulang,
            'lintas_hari'   => $lintasHari,
            'is_active'     => $request->has('is_active'),
        ]);

        return back()->with('success', 'Data Shift berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $shift = Shift::findOrFail($id);

        if ($shift->absensis()->withTrashed()->count() > 0) {
            return back()->with('error', 'Shift tidak bisa dihapus karena masih digunakan oleh ' . $shift->absensis()->withTrashed()->count() . ' data absensi.');
        }

        $shift->delete();
        return back()->with('success', 'Shift berhasil dipindahkan ke Tempat Sampah.');
    }
}