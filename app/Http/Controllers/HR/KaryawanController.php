<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Karyawan;
use App\Models\LegalKetenagakerjaan;
use App\Support\B2FilePurger;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Divisi;
use App\Models\UnitKerja;
use App\Models\Posisi;
use App\Models\Golongan;
use App\Exceptions\DatabaseException;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Exports\KaryawanExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class KaryawanController extends Controller
{
    public function index()
    {
        $karyawans = Karyawan::with(['unitKerja.divisi', 'posisi', 'golongan', 'user'])->latest()->get();
        return view('hr.karyawan.index', compact('karyawans'));
    }

    public function create()
    {
        $divisis    = Divisi::orderBy('nama_divisi')->get();
        $unitKerjas = UnitKerja::with('divisi')->orderBy('nama_unit')->get();
        $posisis    = Posisi::with('unitKerja')->orderBy('nama_posisi', 'asc')->get(); 
        $golongans  = Golongan::orderBy('nama_golongan')->get();

        return view('hr.karyawan.create', compact('divisis', 'unitKerjas', 'posisis', 'golongans'));
    }

    public function store(Request $request)
    {
        // ==========================================
        // 1. VALIDASI
        // ==========================================
        $request->validate([
            'email' => 'required|email|unique:users,email|unique:karyawans,email',
            ...$this->employeeProfileRules(),
            'password' => 'required|string|min:8|confirmed',
            'dokumen' => ['sometimes', 'array'],
            'dokumen.*' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'dokumen_kepegawaian' => ['sometimes', 'array'],
            'dokumen_kepegawaian.*' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'nik' => 'required|string|unique:karyawans,nik',
            'nik_ktp' => 'required|string|unique:karyawans,nik_ktp',
            'nama_lengkap' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',

            'status_karyawan' => 'required|in:Organik,PKWT,OS',
            'tipe_jabatan' => 'required|in:Pengurus,Karyawan',

            'golongan_id' => ['nullable', 'required_if:status_karyawan,Organik', Rule::exists('golongans', 'id')->whereNull('deleted_at')],

            'tmt_masuk' => 'nullable|date',
            'tmt_organik' => 'nullable|date',
            'tmt_pensiun' => 'nullable|date',
            'tmt_kontrak' => 'nullable|date',
            'tmt_habis_kontrak' => 'nullable|date',

            'direktorat' => 'nullable|required_if:tipe_jabatan,Pengurus|in:Ketua,Sekretaris,Bendahara',
            'unit_kerja_id' => ['nullable', 'required_if:tipe_jabatan,Karyawan', Rule::exists('unit_kerjas', 'id')->whereNull('deleted_at')],
            'posisi_id' => ['nullable', 'required_if:tipe_jabatan,Karyawan', Rule::exists('posisis', 'id')->whereNull('deleted_at')],
        ]);

        if ($request->tipe_jabatan === 'Karyawan' && !Posisi::whereKey($request->posisi_id)
            ->where('unit_kerja_id', $request->unit_kerja_id)->exists()) {
            return back()->withInput()->withErrors([
                'posisi_id' => 'Posisi yang dipilih tidak termasuk dalam unit kerja tersebut.',
            ]);
        }

        // ==========================================
        // 2. CEK DEFENSIVE (sebelum transaksi)
        // ==========================================
        if (User::where('email', $request->email)->exists()) {
            return back()->withInput()->withErrors([
                'email' => 'Email sudah terdaftar sebagai akun pengguna.',
            ]);
        }

        // ==========================================
        // 3. TRANSAKSI DATABASE
        // ==========================================
        try {
            $karyawan = DB::transaction(function () use ($request) {
                // A. Buat Akun Login
                $user = User::create([
                    'name' => $request->nama_lengkap,
                    'email' => $request->email,
                    'password' => Hash::make($request->password),
                    'role' => 'karyawan',
                    'must_change_password' => true,
                ]);

                // B. Siapkan Data Karyawan
                $dataKaryawan = $request->only([
                    'nik', 'nik_ktp', 'nama_lengkap', 'tempat_lahir', 'tanggal_lahir',
                    'jenis_kelamin', 'agama', 'status_pernikahan', 'nama_ibu_kandung',
                    'alamat', 'no_telp', 'email', 'jenjang_pendidikan', 'jurusan',
                    'no_bpjs_tk', 'no_bpjs_kesehatan', 'nama_bank', 'nomor_rekening',
                    'status_karyawan', 'tipe_jabatan', 'tmt_masuk', 'tmt_organik',
                    'tmt_pensiun', 'tmt_kontrak', 'tmt_habis_kontrak',
                    'direktorat', 'golongan_id', 'posisi_id', 'unit_kerja_id',
                ]);

                // Field lama (string) tidak dipakai lagi
                $dataKaryawan['user_id'] = $user->id;
                $dataKaryawan['is_active'] = true;

                // Logika Kondisional: Status Karyawan
                if ($request->status_karyawan !== 'Organik') {
                    $dataKaryawan['golongan_id'] = null;
                    $dataKaryawan['tmt_masuk'] = null;
                    $dataKaryawan['tmt_organik'] = null;
                    $dataKaryawan['tmt_pensiun'] = null;
                } else {
                    $dataKaryawan['tmt_kontrak'] = null;
                    $dataKaryawan['tmt_habis_kontrak'] = null;
                }

                // Logika Kondisional: Tipe Jabatan
                if ($request->tipe_jabatan === 'Pengurus') {
                    $dataKaryawan['unit_kerja_id'] = null;
                    $dataKaryawan['posisi_id'] = null;
                } else {
                    $dataKaryawan['direktorat'] = null;
                }

                return Karyawan::create($dataKaryawan);
            });

            $this->savePersonalDocuments($request, $karyawan);
            $this->saveEmploymentDocuments($request, $karyawan);

            return redirect()->route('hr.karyawan.index')
                ->with('success', 'Data Karyawan dan Akun Login berhasil dibuat!');

        } catch (\Illuminate\Database\QueryException $e) {
            // ==========================================
            // TANGKAP ERROR DATABASE
            // ==========================================
            $dbException = DatabaseException::fromQueryException($e);
            return back()->withInput()->with('error', $dbException->getMessage());

        } catch (\Exception $e) {
            // ==========================================
            // TANGKAP ERROR UMUM (NON-DATABASE)
            // ==========================================
            Log::error('[KaryawanController@store] ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);
            
            return back()->withInput()
                ->with('error', 'Terjadi kesalahan tidak terduga. Silakan coba lagi atau hubungi Administrator.');
        }
    }

    public function show($id)
    {
        $karyawan = Karyawan::with(['unitKerja.divisi', 'posisi', 'golongan', 'user'])->findOrFail($id);
        $documents = LegalKetenagakerjaan::where('karyawan_id', $karyawan->id)
            ->where('status', 'Aktif')
            ->latest()
            ->get();

        return view('hr.karyawan.show', compact('karyawan', 'documents'));
    }

    public function edit($id)
    {
        $karyawan = Karyawan::findOrFail($id);
        $documents = LegalKetenagakerjaan::where('karyawan_id', $karyawan->id)
            ->where('status', 'Aktif')
            ->latest()
            ->get();

        $divisis    = Divisi::orderBy('nama_divisi')->get();
        $unitKerjas = UnitKerja::with('divisi')->orderBy('nama_unit')->get();
        $posisis    = Posisi::with('unitKerja')->orderBy('nama_posisi', 'asc')->get();
        $golongans  = Golongan::orderBy('nama_golongan')->get();

        return view('hr.karyawan.edit', compact('karyawan', 'documents', 'divisis', 'unitKerjas', 'posisis', 'golongans'));
    }

    public function update(Request $request, $id)
    {
        $karyawan = Karyawan::findOrFail($id);

        // ==========================================
        // 1. VALIDASI
        // ==========================================
        $request->validate([
            'nik' => 'required|string|unique:karyawans,nik,' . $karyawan->id,
            'nik_ktp' => 'required|string|unique:karyawans,nik_ktp,' . $karyawan->id,
            'email' => 'required|email|unique:users,email,' . $karyawan->user_id . '|unique:karyawans,email,' . $karyawan->id,
            ...$this->employeeProfileRules(),
            'password' => 'nullable|string|min:8|confirmed',
            'dokumen' => ['sometimes', 'array'],
            'dokumen.*' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'nama_lengkap' => 'required|string|max:255',
            'status_karyawan' => 'required|in:Organik,PKWT,OS',
            'tipe_jabatan' => 'required|in:Pengurus,Karyawan',
            'golongan_id' => ['nullable', 'required_if:status_karyawan,Organik', Rule::exists('golongans', 'id')->whereNull('deleted_at')],
            'direktorat' => 'nullable|required_if:tipe_jabatan,Pengurus|in:Ketua,Sekretaris,Bendahara',
            'unit_kerja_id' => ['nullable', 'required_if:tipe_jabatan,Karyawan', Rule::exists('unit_kerjas', 'id')->whereNull('deleted_at')],
            'posisi_id' => ['nullable', 'required_if:tipe_jabatan,Karyawan', Rule::exists('posisis', 'id')->whereNull('deleted_at')],
        ]);

        if ($request->tipe_jabatan === 'Karyawan' && !Posisi::whereKey($request->posisi_id)
            ->where('unit_kerja_id', $request->unit_kerja_id)->exists()) {
            return back()->withInput()->withErrors([
                'posisi_id' => 'Posisi yang dipilih tidak termasuk dalam unit kerja tersebut.',
            ]);
        }

        // ==========================================
        // 2. CEK DEFENSIVE
        // ==========================================
        if (User::where('email', $request->email)->where('id', '!=', $karyawan->user_id)->exists()) {
            return back()->withInput()->withErrors([
                'email' => 'Email sudah digunakan oleh akun pengguna lain.',
            ]);
        }

        // ==========================================
        // 3. TRANSAKSI DATABASE
        // ==========================================
        try {
            DB::transaction(function () use ($request, $karyawan) {
                // A. Update akun login bila karyawan memang sudah memilikinya.
                // Karyawan tanpa akun tetap dapat diperbarui melalui form ini.
                if ($karyawan->user_id) {
                    $user = User::find($karyawan->user_id);

                    if ($user) {
                        $user->name = $request->nama_lengkap;
                        $user->email = $request->email;

                        if ($request->filled('password')) {
                            $user->password = Hash::make($request->password);
                            $user->must_change_password = true;
                        }

                        $user->save();
                    }
                }

                // B. Update Data Karyawan
                $dataKaryawan = $request->only([
                    'nik', 'nik_ktp', 'nama_lengkap', 'tempat_lahir', 'tanggal_lahir',
                    'jenis_kelamin', 'agama', 'status_pernikahan', 'nama_ibu_kandung',
                    'alamat', 'no_telp', 'email', 'jenjang_pendidikan', 'jurusan',
                    'no_bpjs_tk', 'no_bpjs_kesehatan', 'nama_bank', 'nomor_rekening',
                    'status_karyawan', 'tipe_jabatan', 'tmt_masuk', 'tmt_organik',
                    'tmt_pensiun', 'tmt_kontrak', 'tmt_habis_kontrak',
                    'direktorat', 'golongan_id', 'posisi_id', 'unit_kerja_id',
                ]);

                // user_id dan is_active tidak boleh diubah melalui payload form HR.
                // Logika Kondisional
                if ($request->status_karyawan !== 'Organik') {
                    $dataKaryawan['golongan_id'] = null;
                    $dataKaryawan['tmt_masuk'] = null;
                    $dataKaryawan['tmt_organik'] = null;
                    $dataKaryawan['tmt_pensiun'] = null;
                } else {
                    $dataKaryawan['tmt_kontrak'] = null;
                    $dataKaryawan['tmt_habis_kontrak'] = null;
                }

                if ($request->tipe_jabatan === 'Pengurus') {
                    $dataKaryawan['unit_kerja_id'] = null;
                    $dataKaryawan['posisi_id'] = null;
                } else {
                    $dataKaryawan['direktorat'] = null;
                }

                $karyawan->update($dataKaryawan);
            });

            $this->savePersonalDocuments($request, $karyawan);

            return redirect()->route('hr.karyawan.index')
                ->with('success', 'Data Karyawan berhasil diperbarui!');

        } catch (\Illuminate\Database\QueryException $e) {
            $dbException = DatabaseException::fromQueryException($e);
            return back()->withInput()->with('error', $dbException->getMessage());

        } catch (\Exception $e) {
            Log::error('[KaryawanController@update] ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);
            
            return back()->withInput()
                ->with('error', 'Terjadi kesalahan tidak terduga. Silakan coba lagi atau hubungi Administrator.');
        }
    }

    public function destroy($id)
    {
        try {
            $karyawan = Karyawan::findOrFail($id);
            $userId = $karyawan->user_id;

            DB::transaction(function () use ($karyawan, $userId) {
                $karyawan->delete();
                if ($userId) {
                    User::destroy($userId);
                }
            });

            return redirect()->route('hr.karyawan.index')
                ->with('success', 'Data Karyawan dan Akun berhasil dipindahkan ke Tempat Sampah.');

        } catch (\Illuminate\Database\QueryException $e) {
            $dbException = DatabaseException::fromQueryException($e);
            return back()->with('error', $dbException->getMessage());

        } catch (\Exception $e) {
            Log::error('[KaryawanController@destroy] ' . $e->getMessage());
            return back()->with('error', 'Gagal menghapus data. Silakan coba lagi.');
        }
    }

        public function exportExcel()
    {
        // Langsung unduh semua data tanpa filter
        return Excel::download(new KaryawanExport(), 'Data_Semua_Karyawan_' . date('Ymd') . '.xlsx');
    }

    public function exportPdf()
    {
        // Ambil semua data lengkap
        $karyawans = Karyawan::with(['unitKerja', 'posisi', 'golongan'])
            ->orderBy('nama_lengkap', 'asc')
            ->get();
            
        $pdf = Pdf::loadView('hr.karyawan.pdf', compact('karyawans'))->setPaper('a4', 'landscape');
        return $pdf->download('Data_Semua_Karyawan_' . date('Ymd') . '.pdf');
    }

    private function savePersonalDocuments(Request $request, Karyawan $karyawan): void
    {
        $documentTypes = [
            'ktp' => 'KTP',
            'kk' => 'Kartu Keluarga',
            'bpjs_tk' => 'BPJS Ketenagakerjaan',
            'bpjs_kesehatan' => 'BPJS Kesehatan',
            'npwp' => 'NPWP',
            'ijazah' => 'Ijazah',
            'sertifikat' => 'Sertifikat',
            'lainnya' => 'Lainnya',
        ];

        foreach ($documentTypes as $key => $type) {
            if (!$request->hasFile("dokumen.{$key}")) {
                continue;
            }

            $file = $request->file("dokumen.{$key}");
            $directory = 'legal/' . $karyawan->id;
            $storedName = Str::uuid() . '.' . strtolower($file->getClientOriginalExtension());
            $path = $directory . '/' . $storedName;
            Storage::disk('b2')->putFileAs($directory, $file, $storedName, ['visibility' => 'private']);

            try {
                $oldDocuments = LegalKetenagakerjaan::where('karyawan_id', $karyawan->id)
                    ->where('kategori', 'Pribadi')
                    ->where('jenis_dokumen', $type)
                    ->where('status', 'Aktif')
                    ->get();

                DB::transaction(function () use ($oldDocuments, $karyawan, $type, $file, $path, $request) {
                    foreach ($oldDocuments as $oldDocument) {
                        $oldDocument->update(['status' => 'Digantikan']);
                    }

                    LegalKetenagakerjaan::create([
                        'kategori' => 'Pribadi',
                        'jenis_dokumen' => $type,
                        'karyawan_id' => $karyawan->id,
                        'jabatan' => $karyawan->posisi->nama_posisi ?? null,
                        'status' => 'Aktif',
                        'file_path' => $path,
                        'file_name' => $file->getClientOriginalName(),
                        'file_size' => $file->getSize(),
                        'file_mime' => $file->getMimeType(),
                        'uploaded_by' => $request->user()->id,
                    ]);
                });
            } catch (\Throwable $exception) {
                Storage::disk('b2')->delete($path);
                throw $exception;
            }

            foreach ($oldDocuments ?? [] as $oldDocument) {
                if ($oldDocument->file_path && str_starts_with($oldDocument->file_path, 'legal/' . $karyawan->id . '/')) {
                    try {
                        B2FilePurger::deleteIfPresent($oldDocument->file_path);
                    } catch (\Throwable $exception) {
                        report($exception);
                    }
                }
            }
        }
    }


    private function saveEmploymentDocuments(Request $request, Karyawan $karyawan): void
    {
        $documentTypes = [
            'kontrak_kerja' => 'Kontrak Kerja',
            'perjanjian_kerja' => 'Perjanjian Kerja',
            'sk_pengangkatan' => 'SK Pengangkatan',
            'surat_mutasi' => 'Surat Mutasi',
            'surat_peringatan' => 'Surat Peringatan',
            'lainnya' => 'Dokumen Kepegawaian Lainnya',
        ];

        foreach ($documentTypes as $key => $type) {
            if (!$request->hasFile("dokumen_kepegawaian.{$key}")) {
                continue;
            }

            $file = $request->file("dokumen_kepegawaian.{$key}");
            $directory = 'legal/' . $karyawan->id;
            $storedName = Str::uuid() . '.' . strtolower($file->getClientOriginalExtension());
            $path = $directory . '/' . $storedName;
            Storage::disk('b2')->putFileAs($directory, $file, $storedName, ['visibility' => 'private']);

            try {
                $oldDocuments = LegalKetenagakerjaan::where('karyawan_id', $karyawan->id)
                    ->where('kategori', 'Kepegawaian')
                    ->where('jenis_dokumen', $type)
                    ->where('status', 'Aktif')
                    ->get();

                DB::transaction(function () use ($oldDocuments, $karyawan, $type, $file, $path, $request) {
                    foreach ($oldDocuments as $oldDocument) {
                        $oldDocument->update(['status' => 'Digantikan']);
                    }

                    LegalKetenagakerjaan::create([
                        'kategori' => 'Kepegawaian',
                        'jenis_dokumen' => $type,
                        'karyawan_id' => $karyawan->id,
                        'jabatan' => $karyawan->posisi->nama_posisi ?? null,
                        'status' => 'Aktif',
                        'file_path' => $path,
                        'file_name' => $file->getClientOriginalName(),
                        'file_size' => $file->getSize(),
                        'file_mime' => $file->getMimeType(),
                        'uploaded_by' => $request->user()->id,
                    ]);
                });
            } catch (\\Throwable $exception) {
                Storage::disk('b2')->delete($path);
                throw $exception;
            }

            foreach ($oldDocuments as $oldDocument) {
                if ($oldDocument->file_path && str_starts_with($oldDocument->file_path, 'legal/' . $karyawan->id . '/')) {
                    try {
                        B2FilePurger::deleteIfPresent($oldDocument->file_path);
                    } catch (\\Throwable $exception) {
                        report($exception);
                    }
                }
            }
        }
    }

    private function employeeProfileRules(): array
    {
        return [
            'tempat_lahir' => 'nullable|string|max:255',
            'tanggal_lahir' => 'nullable|date|before:today',
            'jenis_kelamin' => 'required|in:L,P',
            'agama' => 'nullable|in:Islam,Kristen,Katolik,Hindu,Buddha,Konghucu',
            'status_pernikahan' => 'nullable|in:Belum Menikah,Menikah,Janda/Duda',
            'nama_ibu_kandung' => 'nullable|string|max:255',
            'alamat' => 'nullable|string|max:5000',
            'no_telp' => 'nullable|string|max:30',
            'jenjang_pendidikan' => 'nullable|in:SD,SMP,SMA/SMK,D1,D2,D3,D4,S1,S2,S3',
            'jurusan' => 'nullable|string|max:255',
            'no_bpjs_tk' => 'nullable|string|max:50',
            'no_bpjs_kesehatan' => 'nullable|string|max:50',
            'nama_bank' => 'nullable|in:BCA,Mandiri,BNI,BRI,BSI,BTN,CIMB Niaga,Permata,Danamon,Panin,Maybank,Bank Sulselbar,Lainnya',
            'nomor_rekening' => 'nullable|string|max:50',
        ];
    }

}