<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Golongan;
use Illuminate\Http\Request;

class GolonganController extends Controller
{
    public function index()
    {
        $golongans = Golongan::orderBy('nama_golongan', 'asc')->get();
        return view('admin.golongan', compact('golongans'));
    }

        public function store(Request $request)
    {
        $request->validate([
            'nama_golongan' => 'required|string|max:255',
            'poin_golongan' => 'required|integer|min:0', // Tambahkan validasi
        ]);
        
        Golongan::create([
            'nama_golongan' => $request->nama_golongan,
            'poin_golongan' => $request->poin_golongan, // Simpan poin
            'keterangan'    => $request->keterangan,
            'is_active'     => true,
        ]);
        return back()->with('success', 'Golongan berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_golongan' => 'required|string|max:255',
            'poin_golongan' => 'required|integer|min:0', // Tambahkan validasi
        ]);
        
        $golongan = Golongan::findOrFail($id);
        $golongan->update([
            'nama_golongan' => $request->nama_golongan,
            'poin_golongan' => $request->poin_golongan, // Update poin
            'keterangan'    => $request->keterangan,
            'is_active'     => $request->has('is_active'),
        ]);
        return back()->with('success', 'Data Golongan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $golongan = Golongan::findOrFail($id);

        $jumlahKaryawan = $golongan->karyawans()->withTrashed()->count();
        if ($jumlahKaryawan > 0) {
            return back()->with('error', 'Golongan tidak bisa dihapus karena masih digunakan oleh ' .
                $jumlahKaryawan . ' karyawan (termasuk data di Tempat Sampah).');
        }

        $golongan->delete();
        return back()->with('success', 'Golongan berhasil dipindahkan ke Tempat Sampah.');
    }
}