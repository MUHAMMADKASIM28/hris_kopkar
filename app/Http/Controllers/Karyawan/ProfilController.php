<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LegalKetenagakerjaan;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ProfilController extends Controller
{
    public function show()
    {
        $karyawan = auth()->user()->karyawan()
            ->with(['unitKerja.divisi', 'posisi', 'golongan'])
            ->firstOrFail();

        $documents = LegalKetenagakerjaan::where('karyawan_id', $karyawan->id)->where('status', 'Aktif')->latest()->get();

        return view('karyawan.profil.show', compact('karyawan', 'documents'));
    }

    public function edit()
    {
        $karyawan = auth()->user()->karyawan()
            ->with(['unitKerja.divisi', 'posisi', 'golongan'])
            ->firstOrFail();

        $documents = LegalKetenagakerjaan::where('karyawan_id', $karyawan->id)->where('status', 'Aktif')->latest()->get();

        return view('karyawan.profil.edit', compact('karyawan', 'documents'));
    }

    public function update(Request $request)
    {
        $user = $request->user();
        $karyawan = $user->karyawan;
        abort_unless($karyawan, 404);

        $data = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'nik_ktp' => ['nullable', 'string', 'max:30', Rule::unique('karyawans', 'nik_ktp')->ignore($karyawan->id)],
            'tempat_lahir' => ['nullable', 'string', 'max:255'],
            'tanggal_lahir' => ['nullable', 'date', 'before:today'],
            'jenis_kelamin' => ['nullable', 'in:L,P'],
            'agama' => ['nullable', 'in:Islam,Kristen,Katolik,Hindu,Buddha,Konghucu'],
            'status_pernikahan' => ['nullable', 'in:Belum Menikah,Menikah,Janda/Duda'],
            'nama_ibu_kandung' => ['nullable', 'string', 'max:255'],
            'alamat' => ['nullable', 'string', 'max:5000'],
            'no_telp' => ['nullable', 'string', 'max:30'],
            'jenjang_pendidikan' => ['nullable', 'string', 'max:50'],
            'jurusan' => ['nullable', 'string', 'max:255'],
            'no_bpjs_tk' => ['nullable', 'string', 'max:50'],
            'no_bpjs_kesehatan' => ['nullable', 'string', 'max:50'],
            'nama_bank' => ['nullable', 'string', 'max:100'],
            'nomor_rekening' => ['nullable', 'string', 'max:50'],
        ]);

        DB::transaction(function () use ($karyawan, $user, $data) {
            $karyawan->update($data);
            $user->name = $data['nama_lengkap'];
            $user->save();
        });

        return redirect()->route('karyawan.profil.show')->with('success', 'Profil berhasil diperbarui.');
    }
}
