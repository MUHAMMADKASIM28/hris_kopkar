<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Divisi;
use Illuminate\Http\Request;

class DivisiController extends Controller
{
    public function index()
    {
        $divisis = Divisi::withCount('unitKerjas')
            ->orderBy('nama_divisi', 'asc')
            ->get();

        return view('admin.divisi', compact('divisis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_divisi' => 'required|string|max:255|unique:divisis,nama_divisi',
            'kode'        => 'nullable|string|max:10',
        ]);

        Divisi::create([
            'nama_divisi' => $request->nama_divisi,
            'kode'        => $request->kode,
            'keterangan'  => $request->keterangan,
            'is_active'   => true,
        ]);

        return back()->with('success', 'Divisi berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_divisi' => 'required|string|max:255|unique:divisis,nama_divisi,' . $id,
            'kode'        => 'nullable|string|max:10',
        ]);

        $divisi = Divisi::findOrFail($id);
        $divisi->update([
            'nama_divisi' => $request->nama_divisi,
            'kode'        => $request->kode,
            'keterangan'  => $request->keterangan,
            'is_active'   => $request->has('is_active'),
        ]);

        return back()->with('success', 'Data Divisi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $divisi = Divisi::findOrFail($id);

        if ($divisi->unitKerjas()->withTrashed()->count() > 0) {
            return back()->with('error', 'Divisi tidak bisa dihapus karena masih digunakan oleh ' . $divisi->unitKerjas()->withTrashed()->count() . ' unit kerja.');
        }

        $divisi->delete();
        return back()->with('success', 'Divisi berhasil dipindahkan ke Tempat Sampah.');
    }

        public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:divisis,id'
        ]);

        // Opsional: Cek jika ada divisi yang terikat ke unit kerja
        // $hasUnit = Divisi::whereIn('id', $request->ids)->has('unitKerjas')->exists();
        // if($hasUnit) return response()->json(['success' => false, 'message' => 'Ada divisi yang masih terikat unit kerja.']);

        Divisi::whereIn('id', $request->ids)->delete();

        return response()->json(['success' => true]);
    }
}