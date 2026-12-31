@extends('layouts.hr')

@section('title', 'Edit Data Pegawai - HRIS')
@section('header_title', 'Data Pegawai')
@section('header_subtitle', 'Edit Karyawan')

@section('content')
<div class="w-full pb-10">
    <div class="flex flex-col gap-3 rounded-lg border border-slate-200 bg-white p-3 sm:flex-row sm:items-center sm:justify-between w-full mb-4">
        <h1 class="font-['Plus_Jakarta_Sans'] text-xl text-slate-900 font-bold">Edit Pegawai: <span class="text-[#0b5e35]">{{ $karyawan->nama_lengkap }}</span></h1>
        <a href="{{ route('hr.karyawan.index') }}" class="inline-flex min-h-10 w-full items-center justify-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition-colors hover:bg-slate-50 sm:w-auto"><span class="material-symbols-outlined text-[18px]">arrow_back</span>Kembali</a>
    </div>

    <form id="form-karyawan" action="{{ route('hr.karyawan.update', $karyawan->id) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow-sm border border-slate-200 w-full">
        @csrf
        @method('PUT')

        <div class="sticky top-16 z-30 flex border-b border-slate-200 bg-white/95 backdrop-blur-sm w-full overflow-x-auto shadow-sm rounded-t-lg">
            <button type="button" onclick="scrollToSection('sec-identitas', this)" class="tab-btn active px-6 py-4 text-sm font-bold text-[#0b5e35] border-b-2 border-[#0b5e35] whitespace-nowrap transition-colors flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]">person</span> Identitas & Kontak
            </button>
            <button type="button" onclick="scrollToSection('sec-legalitas', this)" class="tab-btn px-6 py-4 text-sm font-medium text-slate-500 hover:text-slate-800 border-b-2 border-transparent whitespace-nowrap transition-colors flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]">account_balance</span> Asuransi & Bank
            </button>
            <button type="button" onclick="scrollToSection('sec-kepegawaian', this)" class="tab-btn px-6 py-4 text-sm font-medium text-slate-500 hover:text-slate-800 border-b-2 border-transparent whitespace-nowrap transition-colors flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]">corporate_fare</span> Data Kepegawaian
            </button>
            <button type="button" onclick="scrollToSection('sec-dokumen', this)" class="tab-btn px-6 py-4 text-sm font-medium text-slate-500 hover:text-slate-800 border-b-2 border-transparent whitespace-nowrap transition-colors flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]">folder</span> Dokumen
            </button>

        </div>

        <div class="p-6 md:p-8 space-y-10">
            <!-- SECTION 1 -->
            <div id="sec-identitas" class="w-full scroll-mt-32">
                <h2 class="text-lg font-bold text-slate-800 border-b border-slate-200 pb-2 mb-5 flex items-center gap-2">
                    <span class="material-symbols-outlined text-[#0b5e35]">person</span> 1. Identitas & Kontak
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-5">
                    <div class="md:col-span-2 lg:col-span-6">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $karyawan->nama_lengkap) }}" required class="w-full h-10 px-3 rounded-lg border @error('nama_lengkap') border-red-400 bg-red-50/30 @else border-slate-300 @enderror focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm">
                    </div>
                    <div class="md:col-span-2 lg:col-span-6">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">NIK KTP <span class="text-red-500">*</span></label>
                        <input type="text" name="nik_ktp" value="{{ old('nik_ktp', $karyawan->nik_ktp) }}" required class="w-full h-10 px-3 rounded-lg border @error('nik_ktp') border-red-400 bg-red-50/30 @else border-slate-300 @enderror focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm">
                    </div>

                    <div class="lg:col-span-4">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $karyawan->tempat_lahir) }}" class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm">
                    </div>
                    <div class="lg:col-span-4">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" id="tgl_lahir" value="{{ old('tanggal_lahir', optional($karyawan->tanggal_lahir)->format('Y-m-d')) }}" onchange="hitungUmur()" class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm">
                    </div>
                    <div class="lg:col-span-4">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">Umur (Otomatis)</label>
                        <input type="text" id="umur_display" readonly class="w-full h-10 px-3 rounded-lg border border-slate-200 bg-slate-50 text-sm font-bold text-slate-600 outline-none">
                    </div>

                    <div class="lg:col-span-4">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">Jenis Kelamin <span class="text-red-500">*</span></label>
                        <x-select name="jenis_kelamin" required placeholder="-- Pilih Jenis Kelamin --" :value="old('jenis_kelamin', $karyawan->jenis_kelamin)" :options="['L' => 'Laki-laki', 'P' => 'Perempuan']" />
                    </div>
                    <div class="lg:col-span-4">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">Agama</label>
                        <x-select name="agama" placeholder="-- Pilih Agama --" :value="old('agama', $karyawan->agama)" :options="['Islam' => 'Islam','Kristen' => 'Kristen','Katolik' => 'Katolik','Hindu' => 'Hindu','Buddha' => 'Buddha','Konghucu' => 'Konghucu']" />
                    </div>
                    <div class="lg:col-span-4">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">Status Pernikahan</label>
                        <x-select name="status_pernikahan" placeholder="-- Pilih Status --" :value="old('status_pernikahan', $karyawan->status_pernikahan)" :options="['Belum Menikah' => 'Belum Menikah','Menikah' => 'Menikah','Janda/Duda' => 'Janda/Duda']" />
                    </div>

                    <div class="md:col-span-2 lg:col-span-6">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">Nama Ibu Kandung</label>
                        <input type="text" name="nama_ibu_kandung" value="{{ old('nama_ibu_kandung', $karyawan->nama_ibu_kandung) }}" class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm">
                    </div>
                    <div class="lg:col-span-3">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">Jenjang Pendidikan</label>
                        <x-select 
                            name="jenjang_pendidikan" 
                            placeholder="-- Pilih --"
                            :value="old('jenjang_pendidikan', $karyawan->jenjang_pendidikan)"
                            :options="[
                                'SD' => 'SD',
                                'SMP' => 'SMP',
                                'SMA/SMK' => 'SMA/SMK',
                                'D1' => 'D1',
                                'D2' => 'D2',
                                'D3' => 'D3',
                                'D4' => 'D4',
                                'S1' => 'S1',
                                'S2' => 'S2',
                                'S3' => 'S3'
                            ]" 
                        />
                    </div>
                    <div class="lg:col-span-3">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">Jurusan</label>
                        <input type="text" name="jurusan" value="{{ old('jurusan', $karyawan->jurusan) }}" class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm">
                    </div>

                    <div class="md:col-span-2 lg:col-span-6">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">Email Karyawan <span class="text-red-500">*</span></label>
                        <input type="email" name="email" value="{{ old('email', $karyawan->email) }}" required class="w-full h-10 px-3 rounded-lg border @error('email') border-red-400 bg-red-50/30 @else border-slate-300 @enderror focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm">
                    </div>
                    <div class="md:col-span-2 lg:col-span-6">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">Nomor Handphone (WhatsApp)</label>
                        <input type="text" name="no_telp" value="{{ old('no_telp', $karyawan->no_telp) }}" class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm">
                    </div>

                    <div class="md:col-span-2 lg:col-span-12">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">Alamat Lengkap</label>
                        <textarea name="alamat" rows="2" class="w-full p-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm">{{ old('alamat', $karyawan->alamat) }}</textarea>
                    </div>
                </div>
            </div>

            <!-- SECTION 2 -->
            <div id="sec-legalitas" class="w-full scroll-mt-32">
                <h2 class="text-lg font-bold text-slate-800 border-b border-slate-200 pb-2 mb-5 flex items-center gap-2">
                    <span class="material-symbols-outlined text-blue-600">account_balance</span> 2. Asuransi & Rekening Bank
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-5">
                    <div class="md:col-span-1 lg:col-span-6">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">No. BPJS Ketenagakerjaan</label>
                        <input type="text" name="no_bpjs_tk" value="{{ old('no_bpjs_tk', $karyawan->no_bpjs_tk) }}" class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm">
                    </div>
                    <div class="md:col-span-1 lg:col-span-6">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">No. BPJS Kesehatan</label>
                        <input type="text" name="no_bpjs_kesehatan" value="{{ old('no_bpjs_kesehatan', $karyawan->no_bpjs_kesehatan) }}" class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm">
                    </div>
                    <div class="md:col-span-1 lg:col-span-6">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">Nama Bank</label>
                        <x-select name="nama_bank" placeholder="-- Pilih Bank --" :value="old('nama_bank', $karyawan->nama_bank)" :options="['BCA' => 'BCA', 'Mandiri' => 'Mandiri', 'BNI' => 'BNI', 'BRI' => 'BRI','BSI' => 'BSI (Bank Syariah Indonesia)', 'BTN' => 'BTN', 'CIMB Niaga' => 'CIMB Niaga','Permata' => 'Permata', 'Danamon' => 'Danamon', 'Panin' => 'Panin','Maybank' => 'Maybank', 'Bank Sulselbar' => 'Bank Sulselbar', 'Lainnya' => 'Lainnya']" />
                    </div>
                    <div class="md:col-span-1 lg:col-span-6">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">Nomor Rekening</label>
                        <input type="text" name="nomor_rekening" value="{{ old('nomor_rekening', $karyawan->nomor_rekening) }}" class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm">
                    </div>
                </div>
            </div>

            <!-- SECTION 3 -->
            <div id="sec-kepegawaian" class="w-full bg-slate-50 p-6 rounded-xl border border-slate-200 scroll-mt-32">
                <h2 class="text-lg font-bold text-slate-800 border-b border-slate-300 pb-2 mb-5 flex items-center gap-2">
                    <span class="material-symbols-outlined text-amber-600">corporate_fare</span> 3. Data Kepegawaian
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-6">
                    <div>
                        <label class="block text-[14px] font-bold text-slate-800 mb-2">Status Karyawan <span class="text-red-500">*</span></label>
                        <x-select name="status_karyawan" id="pilih_status" required onchange="toggleStatusDates()" placeholder="-- Pilih Status --" :value="old('status_karyawan', $karyawan->status_karyawan)" :options="['Organik' => 'Organik', 'PKWT' => 'PKWT', 'OS' => 'Outsourcing (OS)']" class="font-bold" />

                        <div id="wrap_organik" class="hidden mt-4 p-4 border border-emerald-200 bg-emerald-50 rounded-lg space-y-3">
                            <div><label class="block text-[12px] font-bold text-slate-700 mb-1">TMT Masuk Kerja</label><input type="date" name="tmt_masuk" value="{{ old('tmt_masuk', optional($karyawan->tmt_masuk)->format('Y-m-d')) }}" class="w-full h-9 px-2 border border-slate-300 rounded text-sm"></div>
                            <div><label class="block text-[12px] font-bold text-slate-700 mb-1">TMT Organik</label><input type="date" name="tmt_organik" value="{{ old('tmt_organik', optional($karyawan->tmt_organik)->format('Y-m-d')) }}" class="w-full h-9 px-2 border border-slate-300 rounded text-sm"></div>
                            <div><label class="block text-[12px] font-bold text-slate-700 mb-1">TMT Pensiun</label><input type="date" name="tmt_pensiun" value="{{ old('tmt_pensiun', optional($karyawan->tmt_pensiun)->format('Y-m-d')) }}" class="w-full h-9 px-2 border border-slate-300 rounded text-sm"></div>
                        </div>

                        <div id="wrap_kontrak" class="hidden mt-4 p-4 border border-blue-200 bg-blue-50 rounded-lg space-y-3">
                            <div><label class="block text-[12px] font-bold text-slate-700 mb-1">TMT Kontrak</label><input type="date" name="tmt_kontrak" value="{{ old('tmt_kontrak', optional($karyawan->tmt_kontrak)->format('Y-m-d')) }}" class="w-full h-9 px-2 border border-slate-300 rounded text-sm"></div>
                            <div><label class="block text-[12px] font-bold text-slate-700 mb-1">TMT Habis Kontrak</label><input type="date" name="tmt_habis_kontrak" value="{{ old('tmt_habis_kontrak', optional($karyawan->tmt_habis_kontrak)->format('Y-m-d')) }}" class="w-full h-9 px-2 border border-slate-300 rounded text-sm"></div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[14px] font-bold text-slate-800 mb-2">Tipe Jabatan <span class="text-red-500">*</span></label>
                        <x-select name="tipe_jabatan" id="pilih_jabatan" required onchange="toggleStruktur()" placeholder="-- Pilih Tipe --" :value="old('tipe_jabatan', $karyawan->tipe_jabatan)" :options="['Karyawan' => 'Karyawan / Staf', 'Pengurus' => 'Pengurus (Hanya Direktorat)']" class="font-bold" />

                        <div id="wrap_pengurus" class="hidden mt-4 space-y-3">
                            <label class="block text-[13px] font-bold text-slate-700 mb-1">Posisi Pengurus (Direktorat)</label>
                            <x-select name="direktorat" placeholder="-- Pilih Direktorat --" :value="old('direktorat', $karyawan->direktorat)" :options="['Ketua' => 'Ketua', 'Sekretaris' => 'Sekretaris', 'Bendahara' => 'Bendahara']" />
                        </div>

                        <div id="wrap_karyawan" class="hidden mt-4 p-4 border border-slate-200 bg-white rounded-lg space-y-4 shadow-sm">
                            <div>
                                <label class="block text-[12px] font-bold text-slate-700 mb-1">Divisi <span class="text-red-500">*</span></label>
                                <x-select name="divisi_id" id="select-divisi" onchange="loadUnitKerja()" placeholder="-- Pilih Divisi --" :value="old('divisi_id', optional($karyawan->unitKerja)->divisi_id)" :options="$divisis->pluck('nama_divisi', 'id')->toArray()" />
                            </div>
                            <div>
                                <label class="block text-[12px] font-bold text-slate-700 mb-1">Unit Kerja / Lokasi <span class="text-red-500">*</span></label>
                                <x-select name="unit_kerja_id" id="select-unit-kerja" onchange="loadPosisi()" disabled placeholder="-- Pilih Divisi Dulu --" :value="old('unit_kerja_id', $karyawan->unit_kerja_id)" :options="[]" />
                            </div>
                            <div>
                                <label class="block text-[12px] font-bold text-slate-700 mb-1">Posisi / Jabatan <span class="text-red-500">*</span></label>
                                <x-select name="posisi_id" id="select-posisi" disabled placeholder="-- Pilih Unit Kerja Dulu --" :value="old('posisi_id', $karyawan->posisi_id)" :options="[]" />
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 pt-4 border-t border-slate-200">
                    <div>
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">NIK Karyawan (Internal) <span class="text-red-500">*</span></label>
                        <input type="text" name="nik" value="{{ old('nik', $karyawan->nik) }}" required class="w-full h-10 px-3 rounded-lg border @error('nik') border-red-400 bg-red-50/30 @else border-slate-300 @enderror focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm">
                    </div>
                    <div id="wrap_golongan" class="hidden">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">Golongan Karyawan <span class="text-red-500">*</span></label>
                        <x-select name="golongan_id" id="pilih_golongan" placeholder="-- Pilih Golongan --" :value="old('golongan_id', $karyawan->golongan_id)" :options="$golongans->pluck('nama_golongan', 'id')->toArray()" />
                    </div>
                </div>
            </div>

            @php
                $jenisDokumenPribadi = [
                    'KTP' => ['label' => 'KTP', 'input' => 'ktp'],
                    'Kartu Keluarga' => ['label' => 'Kartu Keluarga', 'input' => 'kk'],
                    'BPJS Ketenagakerjaan' => ['label' => 'BPJS Ketenagakerjaan', 'input' => 'bpjs_tk'],
                    'BPJS Kesehatan' => ['label' => 'BPJS Kesehatan', 'input' => 'bpjs_kesehatan'],
                    'NPWP' => ['label' => 'NPWP', 'input' => 'npwp'],
                    'Ijazah' => ['label' => 'Ijazah', 'input' => 'ijazah'],
                    'Sertifikat' => ['label' => 'Sertifikat', 'input' => 'sertifikat'],
                    'Lainnya' => ['label' => 'Lainnya', 'input' => 'lainnya'],
                ];
                $dokumenPribadiAktif = $documents->where('kategori', 'Pribadi');
                $jenisDokumenTersedia = $dokumenPribadiAktif->pluck('jenis_dokumen')->all();
                $dokumenBelumAda = collect($jenisDokumenPribadi)
                    ->reject(fn ($item, $jenis) => in_array($jenis, $jenisDokumenTersedia, true))
                    ->mapWithKeys(fn ($item, $jenis) => [$item['input'] => $item['label']])
                    ->all();
            @endphp
            <div id="sec-dokumen" class="w-full scroll-mt-32">
                <h2 class="text-lg font-bold text-slate-800 border-b border-slate-200 pb-2 mb-3 flex items-center gap-2">
                    <span class="material-symbols-outlined text-[#0b5e35]">folder</span> 4. Dokumen Pribadi
                </h2>
                <p class="mb-4 text-xs text-slate-500">Dokumen tersimpan bisa dilihat atau diganti. Tambahkan jenis dokumen lain melalui dropdown.</p>

                @if ($dokumenPribadiAktif->isNotEmpty())
                    <div class="mb-3 grid grid-cols-1 gap-2 lg:grid-cols-2">
                        @foreach ($dokumenPribadiAktif as $dokumenSaatIni)
                            @php
                                $inputDokumen = $jenisDokumenPribadi[$dokumenSaatIni->jenis_dokumen]['input'] ?? null;
                                $labelDokumen = $jenisDokumenPribadi[$dokumenSaatIni->jenis_dokumen]['label'] ?? $dokumenSaatIni->jenis_dokumen;
                            @endphp
                            @if ($inputDokumen)
                                <div class="rounded-lg border border-slate-200 bg-white px-3 py-2">
                                    <div class="mb-1.5 flex items-center justify-between gap-2">
                                        <div class="min-w-0">
                                            <h3 class="text-xs font-bold text-slate-800">{{ $labelDokumen }}</h3>
                                            <span class="mt-0.5 inline-flex items-center gap-1 text-[11px] font-medium text-emerald-700">
                                                <span class="material-symbols-outlined text-sm">check_circle</span> Sudah tersimpan
                                            </span>
                                            <p class="truncate text-[10px] text-slate-500">{{ $dokumenSaatIni->file_name }}</p>
                                        </div>
                                        <a href="{{ route('files.legal', [$dokumenSaatIni->id, 'preview']) }}" target="_blank" rel="noopener" class="inline-flex shrink-0 items-center gap-1 rounded-md border border-emerald-200 px-2 py-1 text-[10px] font-semibold text-emerald-700 hover:bg-emerald-50">
                                            <span class="material-symbols-outlined text-sm">visibility</span> Lihat
                                        </a>
                                    </div>
                                    <label for="dokumen-tersimpan-{{ $dokumenSaatIni->id }}" class="mb-1 block text-[10px] font-semibold text-slate-700">Ganti file</label>
                                    <input id="dokumen-tersimpan-{{ $dokumenSaatIni->id }}" type="file" name="dokumen[{{ $inputDokumen }}]" accept=".pdf,.jpg,.jpeg,.png" class="block w-full text-xs text-slate-600 file:mr-2 file:rounded file:border-0 file:bg-emerald-50 file:px-2 file:py-1 file:text-[10px] file:font-semibold file:text-emerald-700 hover:file:bg-emerald-100">
                                    <p class="mt-0.5 text-[9px] text-slate-500">Biarkan kosong jika tidak diganti. PDF/JPG/PNG, maks. 5 MB.</p>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @else
                    <p class="mb-4 rounded-lg border border-dashed border-slate-300 bg-slate-50 p-3 text-xs text-slate-500">Belum ada dokumen pribadi yang tersimpan.</p>
                @endif

                @if (count($dokumenBelumAda))
                    <div class="max-w-2xl rounded-lg border border-slate-200 bg-slate-50 p-3">
                        <h3 class="mb-2 text-xs font-bold text-slate-800">Tambah Dokumen</h3>
                        <label for="pilih-dokumen-baru" class="mb-1 block text-[11px] font-semibold text-slate-700">Pilih jenis dokumen yang belum tersedia</label>
                        <x-select id="pilih-dokumen-baru" placeholder="-- Pilih Jenis Dokumen --" :options="$dokumenBelumAda" onchange="toggleDokumenBaru()" />
                        <div id="wrap-dokumen-baru" class="mt-3 hidden">
                            <label id="label-dokumen-baru" for="file-dokumen-baru" class="mb-1.5 block text-[11px] font-semibold text-slate-700">Pilih file</label>
                            <input id="file-dokumen-baru" type="file" accept=".pdf,.jpg,.jpeg,.png" class="block w-full text-xs text-slate-600 file:mr-3 file:rounded-md file:border-0 file:bg-emerald-50 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-emerald-700 hover:file:bg-emerald-100">
                            <p class="mt-1 text-[10px] text-slate-500">PDF/JPG/PNG, maksimal 5 MB.</p>
                        </div>
                    </div>
                @endif
            </div>        </div>

            
            @php
$jenisDokumenPribadi = ['KTP' => ['label' => 'KTP', 'input' => 'ktp'], 'Kartu Keluarga' => ['label' => 'Kartu Keluarga', 'input' => 'kk'], 'BPJS Ketenagakerjaan' => ['label' => 'BPJS Ketenagakerjaan', 'input' => 'bpjs_tk'], 'BPJS Kesehatan' => ['label' => 'BPJS Kesehatan', 'input' => 'bpjs_kesehatan'], 'NPWP' => ['label' => 'NPWP', 'input' => 'npwp'], 'Ijazah' => ['label' => 'Ijazah', 'input' => 'ijazah'], 'Sertifikat' => ['label' => 'Sertifikat', 'input' => 'sertifikat'], 'Lainnya' => ['label' => 'Lainnya', 'input' => 'lainnya']];
$dokumenPribadiAktif = $documents->where('kategori', 'Pribadi');
$jenisDokumenTersedia = $dokumenPribadiAktif->pluck('jenis_dokumen')->all();
$dokumenBelumAda = collect($jenisDokumenPribadi)->reject(fn ($item, $jenis) => in_array($jenis, $jenisDokumenTersedia, true))->mapWithKeys(fn ($item, $jenis) => [$item['input'] => $item['label']])->all();
$jenisDokumenKepegawaian = ['kontrak_kerja' => 'Kontrak Kerja', 'perjanjian_kerja' => 'Perjanjian Kerja', 'sk_pengangkatan' => 'SK Pengangkatan', 'surat_mutasi' => 'Surat Mutasi', 'surat_peringatan' => 'Surat Peringatan', 'lainnya' => 'Dokumen Kepegawaian Lainnya'];
$dokumenKepegawaianAktif = $documents->where('kategori', 'Kepegawaian');
$jenisDokumenKepegawaianTersedia = $dokumenKepegawaianAktif->pluck('jenis_dokumen')->all();
$dokumenKepegawaianBelumAda = collect($jenisDokumenKepegawaian)->reject(fn ($jenis) => in_array($jenis, $jenisDokumenKepegawaianTersedia, true))->all();
@endphp
<div id="sec-dokumen" class="w-full scroll-mt-32">
<h2 class="mb-3 flex items-center gap-2 border-b border-slate-200 pb-3 text-lg font-bold text-slate-800"><span class="material-symbols-outlined text-[#0b5e35]">folder</span> 4. Dokumen Karyawan</h2>
<p class="mb-4 text-xs text-slate-500">Pilih jenis dokumen di atas. Daftar dokumen tersimpan berada di bawah dan memiliki scroll masing-masing.</p>
<div class="grid grid-cols-1 items-start gap-4 xl:grid-cols-2">
<section class="overflow-hidden rounded-xl border border-emerald-200 bg-white">
<div class="border-b border-emerald-100 bg-emerald-50 px-4 py-3"><h3 class="text-sm font-bold text-emerald-900">Dokumen Pribadi</h3></div>
<div class="space-y-3 p-4">
@if(count($dokumenBelumAda))<div><label class="mb-1 block text-[11px] font-semibold">Tambah dokumen pribadi</label><x-select id="pilih-dokumen-baru" placeholder="-- Pilih Jenis Dokumen --" :options="$dokumenBelumAda" onchange="toggleDokumenBaru()" /><div id="wrap-dokumen-baru" class="mt-2 hidden rounded-lg border border-emerald-200 bg-emerald-50/40 p-3"><label id="label-dokumen-baru" for="file-dokumen-baru" class="mb-2 block text-xs font-semibold">Pilih file</label><input id="file-dokumen-baru" type="file" accept=".pdf,.jpg,.jpeg,.png" class="block w-full text-xs"><p class="mt-1 text-[10px] text-slate-500">PDF/JPG/PNG, maks. 5 MB.</p></div></div>@endif
<div class="max-h-[28rem] space-y-2 overflow-y-auto overscroll-contain rounded-lg border border-slate-100 bg-slate-50/60 p-2">
@forelse($dokumenPribadiAktif as $dokumenSaatIni)
@php $inputDokumen=$jenisDokumenPribadi[$dokumenSaatIni->jenis_dokumen]['input']??null; $labelDokumen=$jenisDokumenPribadi[$dokumenSaatIni->jenis_dokumen]['label']??$dokumenSaatIni->jenis_dokumen; @endphp
@if($inputDokumen)<div class="rounded-lg border border-emerald-100 bg-white p-3"><div class="flex items-start justify-between gap-2"><div class="min-w-0"><h4 class="text-xs font-bold">{{ $labelDokumen }}</h4><p class="truncate text-[10px] text-slate-500">{{ $dokumenSaatIni->file_name }}</p></div><a href="{{ route('files.legal', [$dokumenSaatIni->id, 'preview']) }}" target="_blank" rel="noopener" class="shrink-0 rounded-md border border-emerald-200 px-2 py-1 text-[10px] font-semibold text-emerald-700">Lihat</a></div><label for="dokumen-tersimpan-{{ $dokumenSaatIni->id }}" class="mb-1 mt-2 block text-[10px] font-semibold">Ganti file</label><input id="dokumen-tersimpan-{{ $dokumenSaatIni->id }}" type="file" name="dokumen[{{ $inputDokumen }}]" accept=".pdf,.jpg,.jpeg,.png" class="block w-full text-xs"></div>@endif
@empty<p class="px-3 py-8 text-center text-xs text-slate-500">Belum ada dokumen pribadi.</p>@endforelse
</div></div></section>
<section class="overflow-hidden rounded-xl border border-violet-200 bg-white">
<div class="border-b border-violet-100 bg-violet-50 px-4 py-3"><h3 class="text-sm font-bold text-violet-900">Dokumen Administrasi</h3></div>
<div class="space-y-3 p-4">
@if(count($dokumenKepegawaianBelumAda))<div><label class="mb-1 block text-[11px] font-semibold">Tambah dokumen administrasi</label><x-select id="pilih-dokumen-kepegawaian-baru" placeholder="-- Pilih Jenis Dokumen --" :options="$dokumenKepegawaianBelumAda" onchange="toggleDokumenKepegawaianBaru()" /><div id="wrap-dokumen-kepegawaian-baru" class="mt-2 hidden rounded-lg border border-violet-200 bg-violet-50/40 p-3"><label id="label-dokumen-kepegawaian-baru" for="file-dokumen-kepegawaian-baru" class="mb-2 block text-xs font-semibold">Pilih file</label><input id="file-dokumen-kepegawaian-baru" type="file" accept=".pdf,.jpg,.jpeg,.png" class="block w-full text-xs"><p class="mt-1 text-[10px] text-slate-500">PDF/JPG/PNG, maks. 5 MB.</p></div></div>@endif
<div class="max-h-[28rem] space-y-2 overflow-y-auto overscroll-contain rounded-lg border border-slate-100 bg-slate-50/60 p-2">
@forelse($dokumenKepegawaianAktif as $dokumenSaatIni)
@php $inputDokumen=array_search($dokumenSaatIni->jenis_dokumen,$jenisDokumenKepegawaian,true); @endphp
@if($inputDokumen!==false)<div class="rounded-lg border border-violet-100 bg-white p-3"><div class="flex items-start justify-between gap-2"><div class="min-w-0"><h4 class="text-xs font-bold">{{ $dokumenSaatIni->jenis_dokumen }}</h4><p class="truncate text-[10px] text-slate-500">{{ $dokumenSaatIni->file_name }}</p></div><a href="{{ route('files.legal', [$dokumenSaatIni->id, 'preview']) }}" target="_blank" rel="noopener" class="shrink-0 rounded-md border border-violet-200 px-2 py-1 text-[10px] font-semibold text-violet-700">Lihat</a></div><label for="dokumen-kepegawaian-tersimpan-{{ $dokumenSaatIni->id }}" class="mb-1 mt-2 block text-[10px] font-semibold">Ganti file</label><input id="dokumen-kepegawaian-tersimpan-{{ $dokumenSaatIni->id }}" type="file" name="dokumen_kepegawaian[{{ $inputDokumen }}]" accept=".pdf,.jpg,.jpeg,.png" class="block w-full text-xs"></div>@endif
@empty<p class="px-3 py-8 text-center text-xs text-slate-500">Belum ada dokumen administrasi.</p>@endforelse
</div></div></section></div></div>

        <div class="px-6 py-5 bg-slate-50 border-t border-slate-200 flex items-center justify-end gap-3 w-full mt-4 rounded-b-lg">
            <a href="{{ route('hr.karyawan.index') }}" class="px-6 py-2.5 rounded-md bg-white border border-slate-300 text-slate-700 font-bold hover:bg-slate-100 text-sm">Batal</a>
            <button type="submit" id="btn-submit" class="px-8 py-2.5 rounded-md bg-[#0b5e35] hover:bg-[#063826] text-white font-bold text-sm flex items-center gap-2 disabled:opacity-70 disabled:cursor-not-allowed">
                <span class="material-symbols-outlined text-[18px]" id="btn-icon">save</span>
                <span id="btn-text">Simpan Perubahan</span>
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const allUnitKerja = @json($unitKerjas);
    const allPosisi    = @json($posisis);
    const oldUnitKerjaId = "{{ old('unit_kerja_id', $karyawan->unit_kerja_id) }}";
    const oldPosisiId    = "{{ old('posisi_id', $karyawan->posisi_id) }}";


    
function toggleDokumenKepegawaian() {
    const select = document.getElementById('pilih-dokumen-kepegawaian');
    const wrap = document.getElementById('wrap-dokumen-kepegawaian');
    const input = document.getElementById('file-dokumen-kepegawaian');
    const label = document.getElementById('label-dokumen-kepegawaian');
    const labels = {"kontrak_kerja":"Kontrak Kerja","perjanjian_kerja":"Perjanjian Kerja","sk_pengangkatan":"SK Pengangkatan","surat_mutasi":"Surat Mutasi","surat_peringatan":"Surat Peringatan","lainnya":"Dokumen Kepegawaian Lainnya"};
    if (!select || !wrap || !input || !label) return;
    const selected = select.value;
    if (!selected) { wrap.classList.add('hidden'); input.removeAttribute('name'); input.value = ''; return; }
    wrap.classList.remove('hidden');
    input.name = 'dokumen_kepegawaian[' + selected + ']';
    label.textContent = 'Unggah ' + labels[selected];
}
function toggleDokumenKepegawaianBaru() {
    const select = document.getElementById('pilih-dokumen-kepegawaian-baru');
    const wrap = document.getElementById('wrap-dokumen-kepegawaian-baru');
    const input = document.getElementById('file-dokumen-kepegawaian-baru');
    const label = document.getElementById('label-dokumen-kepegawaian-baru');
    const labels = {"kontrak_kerja":"Kontrak Kerja","perjanjian_kerja":"Perjanjian Kerja","sk_pengangkatan":"SK Pengangkatan","surat_mutasi":"Surat Mutasi","surat_peringatan":"Surat Peringatan","lainnya":"Dokumen Kepegawaian Lainnya"};
    if (!select || !wrap || !input || !label) return;
    const selected = select.value;
    if (!selected) { wrap.classList.add('hidden'); input.removeAttribute('name'); input.value = ''; return; }
    wrap.classList.remove('hidden');
    input.name = 'dokumen_kepegawaian[' + selected + ']';
    label.textContent = 'Unggah ' + labels[selected];
}

function toggleDokumenBaru() {
        const select = document.getElementById('pilih-dokumen-baru');
        const wrap = document.getElementById('wrap-dokumen-baru');
        const input = document.getElementById('file-dokumen-baru');
        const label = document.getElementById('label-dokumen-baru');

        if (!select || !wrap || !input) return;

        const selected = select.value;
        input.removeAttribute('name');
        input.value = '';
        wrap.classList.toggle('hidden', !selected);

        if (selected) {
            input.name = 'dokumen[' + selected + ']';
            label.textContent = 'Unggah ' + select.options[select.selectedIndex].text;
        }
    }

    function setActiveSection(sectionId) {
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.classList.remove('font-bold', 'text-[#0b5e35]', 'border-[#0b5e35]');
            btn.classList.add('font-medium', 'text-slate-500', 'border-transparent');
        });

        const activeButton = document.querySelector('.tab-btn[onclick*="' + sectionId + '"]');
        if (activeButton) {
            activeButton.classList.remove('font-medium', 'text-slate-500', 'border-transparent');
            activeButton.classList.add('font-bold', 'text-[#0b5e35]', 'border-[#0b5e35]');
            activeButton.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'nearest' });
        }
    }

    function scrollToSection(sectionId) {
        const section = document.getElementById(sectionId);
        if (!section) return;

        setActiveSection(sectionId);
        section.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    function initSectionTracking() {
        const sections = [
            'sec-identitas',
            'sec-legalitas',
            'sec-kepegawaian',
            'sec-dokumen'
        ].map(id => document.getElementById(id)).filter(Boolean);

        if (!sections.length) return;

        let ticking = false;
        const updateActiveSection = () => {
            const marker = window.scrollY + 190;
            let current = sections[0];

            sections.forEach(section => {
                if (section.getBoundingClientRect().top + window.scrollY <= marker) {
                    current = section;
                }
            });

            if (window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 2) {
                current = sections[sections.length - 1];
            }

            setActiveSection(current.id);
            ticking = false;
        };

        window.addEventListener('scroll', () => {
            if (ticking) return;
            ticking = true;
            window.requestAnimationFrame(updateActiveSection);
        }, { passive: true });

        updateActiveSection();
    }

    function hitungUmur() {
        const tglLahir = document.getElementById('tgl_lahir').value;
        if(tglLahir) {
            const today = new Date();
            const birthDate = new Date(tglLahir);
            let age = today.getFullYear() - birthDate.getFullYear();
            const m = today.getMonth() - birthDate.getMonth();
            if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) age--;
            document.getElementById('umur_display').value = age + " Tahun";
        } else {
            document.getElementById('umur_display').value = "";
        }
    }

    function toggleStatusDates() {
        const status = document.getElementById('pilih_status').value;
        const divOrganik = document.getElementById('wrap_organik');
        const divKontrak = document.getElementById('wrap_kontrak');
        const divGolongan = document.getElementById('wrap_golongan');
        const selectGolongan = document.getElementById('pilih_golongan');

        divOrganik.classList.add('hidden');
        divKontrak.classList.add('hidden');
        divGolongan.classList.add('hidden');
        
        if(selectGolongan) selectGolongan.removeAttribute('required');

        if (status === 'Organik') {
            divOrganik.classList.remove('hidden');
            divGolongan.classList.remove('hidden');
            if(selectGolongan) selectGolongan.setAttribute('required', 'required');
        } else if (status === 'PKWT' || status === 'OS') {
            divKontrak.classList.remove('hidden');
        }
    }

    function toggleStruktur() {
        const jabatan = document.getElementById('pilih_jabatan').value;
        const divPengurus = document.getElementById('wrap_pengurus');
        const divKaryawan = document.getElementById('wrap_karyawan');

        divPengurus.classList.add('hidden');
        divKaryawan.classList.add('hidden');
        const karyawanInputs = divKaryawan.querySelectorAll('select, input');
        
        if (jabatan === 'Pengurus') {
            divPengurus.classList.remove('hidden');
            karyawanInputs.forEach(el => el.disabled = true);
        } else if (jabatan === 'Karyawan') {
            divKaryawan.classList.remove('hidden');
            document.getElementById('select-divisi').disabled = false;
            const unitKerjaSel = document.getElementById('select-unit-kerja');
            const posisiSel    = document.getElementById('select-posisi');
            if (unitKerjaSel.value) unitKerjaSel.disabled = false;
            if (posisiSel.value)    posisiSel.disabled = false;
        }
        if (window.initCustomSelects) window.initCustomSelects();
    }

    function loadUnitKerja() {
        const divisiId   = document.getElementById('select-divisi').value;
        const selectUnit = document.getElementById('select-unit-kerja');
        const selectPos  = document.getElementById('select-posisi');

        selectUnit.innerHTML = '<option value="">-- Pilih Unit Kerja --</option>';
        selectPos.innerHTML  = '<option value="">-- Pilih Unit Kerja Dulu --</option>';
        selectUnit.disabled  = true;
        selectPos.disabled   = true;

        if (divisiId) {
            const filtered = allUnitKerja.filter(uk => String(uk.divisi_id) === String(divisiId));
            if (filtered.length > 0) {
                filtered.forEach(uk => {
                    const opt = document.createElement('option');
                    opt.value = uk.id;
                    opt.textContent = uk.nama_unit;
                    selectUnit.appendChild(opt);
                });
                selectUnit.disabled = false;
            } else {
                selectUnit.innerHTML = '<option value="">-- Tidak ada unit kerja --</option>';
            }
        } else {
            selectUnit.innerHTML = '<option value="">-- Pilih Divisi Dulu --</option>';
        }
        if (window.initCustomSelects) window.initCustomSelects();
    }

    function loadPosisi() {
        const unitKerjaId = document.getElementById('select-unit-kerja').value;
        const selectPos   = document.getElementById('select-posisi');

        selectPos.innerHTML = '<option value="">-- Pilih Posisi --</option>';
        selectPos.disabled  = true;

        if (unitKerjaId) {
            const filtered = allPosisi.filter(p => String(p.unit_kerja_id) === String(unitKerjaId));
            if (filtered.length > 0) {
                filtered.forEach(p => {
                    const opt = document.createElement('option');
                    opt.value = p.id;
                    opt.textContent = p.nama_posisi;
                    selectPos.appendChild(opt);
                });
                selectPos.disabled = false;
            } else {
                selectPos.innerHTML = '<option value="">-- Tidak ada posisi --</option>';
            }
        } else {
            selectPos.innerHTML = '<option value="">-- Pilih Unit Kerja Dulu --</option>';
        }
        if (window.initCustomSelects) window.initCustomSelects();
    }

    document.getElementById('form-karyawan').addEventListener('submit', function(e) {
        const btn = document.getElementById('btn-submit');
        const icon = document.getElementById('btn-icon');
        const text = document.getElementById('btn-text');
        setTimeout(function() {
            btn.disabled = true;
            btn.classList.add('cursor-not-allowed');
            icon.textContent = 'progress_activity';
            icon.classList.add('animate-spin');
            text.textContent = 'Menyimpan...';
        }, 50);
    });

    document.addEventListener('DOMContentLoaded', function() {
        toggleStatusDates();
        toggleStruktur();
        hitungUmur();
        initSectionTracking();

        // Restore cascading dropdown dari nilai database / old()
        const selectedDivisi = document.getElementById('select-divisi').value;
        if (selectedDivisi) {
            // 1. Isi Unit Kerja berdasarkan Divisi
            loadUnitKerja();

            // 2. Set Nilai Unit Kerja
            if (oldUnitKerjaId) {
                document.getElementById('select-unit-kerja').value = oldUnitKerjaId;
                
                // 3. Isi Posisi berdasarkan Unit Kerja
                loadPosisi();

                // 4. Set Nilai Posisi
                if (oldPosisiId) {
                    document.getElementById('select-posisi').value = oldPosisiId;
                }
            }
        }
    });
</script>
@endpush