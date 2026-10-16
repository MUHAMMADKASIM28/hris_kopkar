<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Traits\HasIndexFilter;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Divisi;
use App\Models\UnitKerja;
use App\Models\Posisi;
use App\Models\Golongan;
use App\Models\Shift;
use App\Models\Karyawan; 
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    use HasIndexFilter;

    public function dashboard()
    {
        $totalPengguna = User::count();
        $totalUnit = UnitKerja::count();
        $belumGantiSandi = User::where('must_change_password', true)->count();
        
        $logKeamanan = User::whereNotNull('last_login_at')
                            ->orderBy('last_login_at', 'desc')
                            ->limit(5)
                            ->get();

        return view('admin.dashboard', compact(
            'totalPengguna', 
            'totalUnit', 
            'belumGantiSandi', 
            'logKeamanan'
        ));
    }

    // ==========================================
    // KUMPULAN FUNGSI MASTER DIVISI
    // ==========================================
    public function divisi(Request $request)
{
    $query = Divisi::withCount('unitKerjas');

    $this->applySearch($query, $request, ['nama_divisi', 'kode', 'keterangan']);
    $this->applyFilters($query, $request, ['is_active' => 'is_active']);
    $query->orderBy('nama_divisi', 'asc');

    $divisis = $this->paginateQuery($query, 20);

    // AJAX → return fragment saja
    if ($request->header('X-Partial') === 'true') {
        return view('admin.divisi', compact('divisis'))->fragment('data-table-section');
    }

    return view('admin.divisi', compact('divisis'));
}

    public function storeDivisi(Request $request)
    {
        $request->validate([
            'nama_divisi' => 'required|string|max:255|unique:divisis,nama_divisi',
            'kode' => 'nullable|string|max:10',
        ]);

        Divisi::create([
            'nama_divisi' => $request->nama_divisi,
            'kode' => $request->kode,
            'keterangan' => $request->keterangan,
            'is_active' => true,
        ]);

        return back()->with('success', 'Divisi berhasil ditambahkan.');
    }

    public function updateDivisi(Request $request, $id)
    {
        $request->validate([
            'nama_divisi' => 'required|string|max:255|unique:divisis,nama_divisi,' . $id,
            'kode' => 'nullable|string|max:10',
        ]);

        $divisi = Divisi::findOrFail($id);
        $divisi->update([
            'nama_divisi' => $request->nama_divisi,
            'kode' => $request->kode,
            'keterangan' => $request->keterangan,
            'is_active' => $request->has('is_active'),
        ]);

        return back()->with('success', 'Data Divisi berhasil diperbarui.');
    }

    public function deleteDivisi($id)
    {
        $divisi = Divisi::findOrFail($id);
        
        if ($divisi->unitKerjas()->count() > 0) {
            return back()->with('error', 'Divisi tidak bisa dihapus karena masih digunakan oleh ' . $divisi->unitKerjas()->count() . ' unit kerja.');
        }
        
        $divisi->delete();
        return back()->with('success', 'Divisi berhasil dihapus.');
    }

    // ==========================================
    // KUMPULAN FUNGSI MASTER UNIT KERJA
    // ==========================================
    public function unitKerja()
    {
        $units = UnitKerja::with('divisi')->orderBy('created_at', 'desc')->get();
        $divisis = Divisi::orderBy('nama_divisi', 'asc')->get();
        return view('admin.unit-kerja', compact('units', 'divisis'));
    }

    public function storeUnitKerja(Request $request)
    {
        $request->validate([
            'divisi_id' => 'required|exists:divisis,id',
            'nama_unit' => 'required|string|max:255',
            'latitude' => 'nullable|string',
            'longitude' => 'nullable|string',
            'radius_toleransi' => 'required|integer|min:10',
        ]);

        UnitKerja::create([
            'divisi_id' => $request->divisi_id,
            'nama_unit' => $request->nama_unit,
            'keterangan' => $request->keterangan,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'radius_toleransi' => $request->radius_toleransi,
        ]);

        return back()->with('success', 'Unit Kerja berhasil ditambahkan.');
    }

    public function updateUnitKerja(Request $request, $id)
    {
        $request->validate([
            'divisi_id' => 'required|exists:divisis,id',
            'nama_unit' => 'required|string|max:255',
            'latitude' => 'nullable|string',
            'longitude' => 'nullable|string',
            'radius_toleransi' => 'required|integer|min:10',
        ]);

        $unit = UnitKerja::findOrFail($id);
        $unit->update([
            'divisi_id' => $request->divisi_id,
            'nama_unit' => $request->nama_unit,
            'keterangan' => $request->keterangan,
            'is_active' => $request->has('is_active'),
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'radius_toleransi' => $request->radius_toleransi,
        ]);

        return back()->with('success', 'Data Unit Kerja berhasil diperbarui.');
    }

    public function deleteUnitKerja($id)
    {
        $unit = UnitKerja::findOrFail($id);
        
        if ($unit->posisis()->count() > 0) {
            return back()->with('error', 'Unit Kerja tidak bisa dihapus karena masih memiliki ' . $unit->posisis()->count() . ' posisi.');
        }
        
        $unit->delete();
        return back()->with('success', 'Unit Kerja berhasil dihapus.');
    }

    // ==========================================
    // KUMPULAN FUNGSI MASTER POSISI
    // ==========================================
    public function posisi()
    {
        $posisis = Posisi::with('unitKerja.divisi')->orderBy('level_hierarki', 'desc')->get();
        $unitKerjas = UnitKerja::with('divisi')->orderBy('nama_unit', 'asc')->get();
        return view('admin.posisi', compact('posisis', 'unitKerjas'));
    }

    public function storePosisi(Request $request)
    {
        $request->validate([
            'unit_kerja_id' => 'required|exists:unit_kerjas,id',
            'nama_posisi' => 'required|string|max:255',
            'level_hierarki' => 'required|integer|min:1|max:20',
            'utj_file' => 'nullable|file|mimes:pdf|max:10240',
        ], [
            'utj_file.mimes' => 'File UTJ harus berformat PDF.',
            'utj_file.max'   => 'Ukuran file UTJ maksimal 10MB.',
        ]);

        // Handle upload UTJ (opsional saat create)
        $utjData = [
            'utj_file'         => null,
            'utj_file_name'    => null,
            'utj_file_size'    => null,
            'utj_uploaded_at'  => null,
        ];

        if ($request->hasFile('utj_file')) {
            $file = $request->file('utj_file');
            $namaFile = 'utj_' . time() . '_' . \Str::random(8) . '.pdf';
            $file->storeAs('utj', $namaFile, 'public');

            $utjData = [
                'utj_file'         => $namaFile,
                'utj_file_name'    => $file->getClientOriginalName(),
                'utj_file_size'    => $file->getSize(),
                'utj_uploaded_at'  => now(),
            ];
        }

        Posisi::create(array_merge([
            'unit_kerja_id'  => $request->unit_kerja_id,
            'nama_posisi'    => $request->nama_posisi,
            'level_hierarki' => $request->level_hierarki,
        ], $utjData));

        return back()->with('success', 'Posisi / Jabatan berhasil ditambahkan.');
    }

    public function updatePosisi(Request $request, $id)
    {
        $request->validate([
            'unit_kerja_id' => 'required|exists:unit_kerjas,id',
            'nama_posisi' => 'required|string|max:255',
            'level_hierarki' => 'required|integer|min:1|max:20',
            'utj_file' => 'nullable|file|mimes:pdf|max:10240',
        ], [
            'utj_file.mimes' => 'File UTJ harus berformat PDF.',
            'utj_file.max'   => 'Ukuran file UTJ maksimal 10MB.',
        ]);

        $posisi = Posisi::findOrFail($id);

        $dataUpdate = [
            'unit_kerja_id'  => $request->unit_kerja_id,
            'nama_posisi'    => $request->nama_posisi,
            'level_hierarki' => $request->level_hierarki,
            'is_active'      => $request->has('is_active'),
        ];

        // Kalau ada file UTJ baru
        if ($request->hasFile('utj_file')) {
            // Hapus file lama
            if ($posisi->utj_file && \Storage::disk('public')->exists('utj/' . $posisi->utj_file)) {
                \Storage::disk('public')->delete('utj/' . $posisi->utj_file);
            }

            $file = $request->file('utj_file');
            $namaFile = 'utj_' . time() . '_' . \Str::random(8) . '.pdf';
            $file->storeAs('utj', $namaFile, 'public');

            $dataUpdate['utj_file']        = $namaFile;
            $dataUpdate['utj_file_name']   = $file->getClientOriginalName();
            $dataUpdate['utj_file_size']   = $file->getSize();
            $dataUpdate['utj_uploaded_at'] = now();
        }

        $posisi->update($dataUpdate);

        return back()->with('success', 'Data Posisi berhasil diperbarui.');
    }

    public function deletePosisi($id)
    {
        $posisi = Posisi::findOrFail($id);

        if ($posisi->karyawans()->count() > 0) {
            return back()->with('error', 'Posisi tidak bisa dihapus karena masih digunakan oleh ' . $posisi->karyawans()->count() . ' karyawan.');
        }

        // Hapus file UTJ kalau ada
        if ($posisi->utj_file && \Storage::disk('public')->exists('utj/' . $posisi->utj_file)) {
            \Storage::disk('public')->delete('utj/' . $posisi->utj_file);
        }

        $posisi->delete();
        return back()->with('success', 'Posisi berhasil dihapus.');
    }


    // ==========================================
    // KUMPULAN FUNGSI MASTER GOLONGAN
    // ==========================================
    public function golongan()
    {
        $golongans = Golongan::orderBy('nama_golongan', 'asc')->get();
        return view('admin.golongan', compact('golongans'));
    }

    public function storeGolongan(Request $request)
    {
        $request->validate(['nama_golongan' => 'required|string|max:255']);

        Golongan::create([
            'nama_golongan' => $request->nama_golongan,
            'keterangan' => $request->keterangan,
        ]);

        return back()->with('success', 'Golongan berhasil ditambahkan.');
    }

    public function updateGolongan(Request $request, $id)
    {
        $request->validate(['nama_golongan' => 'required|string|max:255']);

        $golongan = Golongan::findOrFail($id);
        $golongan->update([
            'nama_golongan' => $request->nama_golongan,
            'keterangan' => $request->keterangan,
            'is_active' => $request->has('is_active'),
        ]);

        return back()->with('success', 'Data Golongan berhasil diperbarui.');
    }

    public function deleteGolongan($id)
    {
        $golongan = Golongan::findOrFail($id);
        $golongan->delete();

        return back()->with('success', 'Golongan berhasil dihapus.');
    }

    // ==========================================
    // KUMPULAN FUNGSI MASTER SHIFT
    // ==========================================
    public function shift(Request $request)
    {
        $grupFilter = $request->get('grup', '');
        
        $query = Shift::query();
        
        if ($grupFilter) {
            $query->where('grup_shift', $grupFilter);
        }
        
        $shifts = $query->orderByRaw("
            CASE grup_shift
                WHEN 'kantor' THEN 1
                WHEN 'pabrik' THEN 2
                WHEN 'swalayan' THEN 3
                WHEN 'kolam' THEN 4
                WHEN 'k3' THEN 5
                WHEN 'phoenam' THEN 6
                ELSE 7
            END
        ")->orderBy('jam_masuk')->get();

        $grupList = [
            'kantor'   => 'Kantor / Non Bisnis',
            'pabrik'   => 'Pabrik',
            'swalayan' => 'Swalayan (Tonasa Mart & Kopmart)',
            'kolam'    => 'Kolam Renang',
            'k3'       => 'K3',
            'phoenam'  => 'Warkop Phoenam',
        ];

        return view('admin.shift', compact('shifts', 'grupList', 'grupFilter'));
    }

    public function storeShift(Request $request)
    {
        $request->validate([
            'nama_shift'   => 'required|string|max:255',
            'grup_shift'   => 'required|in:kantor,pabrik,swalayan,kolam,k3,phoenam',
            'jam_masuk'    => 'required|date_format:H:i',
            'jam_pulang'   => 'required|date_format:H:i',
        ]);

        // AUTO-DETECT: Lintas hari kalau jam pulang < jam masuk
        $lintasHari = $request->jam_pulang < $request->jam_masuk;

        Shift::create([
            'nama_shift'  => $request->nama_shift,
            'grup_shift'  => $request->grup_shift,
            'jam_masuk'   => $request->jam_masuk,
            'jam_pulang'  => $request->jam_pulang,
            'lintas_hari' => $lintasHari,
            'is_active'   => true,
        ]);

        return back()->with('success', 'Shift berhasil ditambahkan.');
    }

    public function updateShift(Request $request, $id)
    {
        $request->validate([
            'nama_shift'   => 'required|string|max:255',
            'grup_shift'   => 'required|in:kantor,pabrik,swalayan,kolam,k3,phoenam',
            'jam_masuk'    => 'required|date_format:H:i',
            'jam_pulang'   => 'required|date_format:H:i',
        ]);

        // AUTO-DETECT: Lintas hari kalau jam pulang < jam masuk
        $lintasHari = $request->jam_pulang < $request->jam_masuk;

        $shift = Shift::findOrFail($id);
        $shift->update([
            'nama_shift'  => $request->nama_shift,
            'grup_shift'  => $request->grup_shift,
            'jam_masuk'   => $request->jam_masuk,
            'jam_pulang'  => $request->jam_pulang,
            'lintas_hari' => $lintasHari,
            'is_active'   => $request->has('is_active'),
        ]);

        return back()->with('success', 'Data Shift berhasil diperbarui.');
    }

    public function deleteShift($id)
    {
        $shift = Shift::findOrFail($id);
        
        // Cek apakah masih dipakai di absensi
        if ($shift->absensis()->count() > 0) {
            return back()->with('error', 'Shift tidak bisa dihapus karena masih digunakan oleh ' . $shift->absensis()->count() . ' data absensi.');
        }
        
        $shift->delete();
        return back()->with('success', 'Shift berhasil dihapus.');
    }

    // ==========================================
    // MANAJEMEN USER / AKUN
    // ==========================================
    public function usersIndex()
    {
        $karyawans = Karyawan::with('user')->orderBy('nama_lengkap', 'asc')->get();
        return view('admin.user', compact('karyawans'));
    }

    public function usersStore(Request $request)
    {
        $request->validate([
            'karyawan_id' => 'required|exists:karyawans,id',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        try {
            DB::transaction(function () use ($request) {
                $karyawan = Karyawan::findOrFail($request->karyawan_id);

                $user = User::create([
                    'name' => $karyawan->nama_lengkap,
                    'email' => $request->email,
                    'password' => Hash::make($request->password),
                    'role' => 'karyawan',
                    'must_change_password' => true, 
                ]);

                $karyawan->update([
                    'user_id' => $user->id
                ]);
            });

            return redirect()->route('admin.users.index')->with('success', 'Akun berhasil dibuat dan ditautkan ke Karyawan!');

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal membuat akun: ' . $e->getMessage());
        }
    }

    public function usersResetPassword(Request $request, $id)
    {
        $request->validate([
            'password' => 'required|min:6',
        ]);

        $user = User::findOrFail($id);
        $user->update([
            'password' => Hash::make($request->password),
            'must_change_password' => true,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'Password untuk akun '.$user->email.' berhasil direset.');
    }
}