@extends('layouts.hr')

@section('title', 'Edit Data Pegawai - HRIS')
@section('header_title', 'Data Pegawai')
@section('header_subtitle', 'Edit Karyawan')

@section('content')
<div class="w-full pb-10">
    <div class="flex items-center justify-between bg-white p-4 rounded-lg shadow-sm border border-slate-200 w-full mb-4">
        <h1 class="font-['Plus_Jakarta_Sans'] text-xl text-slate-900 font-bold">Edit Pegawai: <span class="text-[#0b5e35]">{{ $karyawan->nama_lengkap }}</span></h1>
        <a href="{{ route('hr.karyawan.index') }}" class="px-4 py-2 rounded-md bg-slate-100 text-slate-700 font-medium hover:bg-slate-200 transition-colors text-sm">Kembali</a>
    </div>

    

    @if ($errors->any())
    <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-lg text-sm w-full mb-4 flex items-start gap-3">
        <span class="material-symbols-outlined text-red-500">warning</span>
        <div class="w-full">
            <p class="font-bold mb-1">Mohon periksa kembali data berikut:</p>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
    @endif

    <form id="form-karyawan" action="{{ route('hr.karyawan.update', $karyawan->id) }}" method="POST" class="bg-white rounded-lg shadow-sm border border-slate-200 w-full">
        @csrf
        @method('PUT')

        {{-- TAB NAVIGASI STICKY --}}
        <div class="sticky top-16 z-30 flex border-b border-slate-200 bg-white/95 backdrop-blur-sm w-full overflow-x-auto shadow-sm rounded-t-lg">
            <button type="button" onclick="scrollToSection('sec-identitas', this)" class="tab-btn active px-6 py-4 text-sm font-bold text-[#0b5e35] border-b-2 border-[#0b5e35] whitespace-nowrap transition-colors flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]">person</span>
                Identitas & Kontak
            </button>
            <button type="button" onclick="scrollToSection('sec-legalitas', this)" class="tab-btn px-6 py-4 text-sm font-medium text-slate-500 hover:text-slate-800 border-b-2 border-transparent whitespace-nowrap transition-colors flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]">account_balance</span>
                Asuransi & Bank
            </button>
            <button type="button" onclick="scrollToSection('sec-kepegawaian', this)" class="tab-btn px-6 py-4 text-sm font-medium text-slate-500 hover:text-slate-800 border-b-2 border-transparent whitespace-nowrap transition-colors flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]">corporate_fare</span>
                Data Kepegawaian
            </button>
        </div>

        <div class="p-6 md:p-8 space-y-10">

            <!-- ============================================= -->
            <!-- SECTION 1: DATA PRIBADI & KONTAK -->
            <!-- ============================================= -->
            <div id="sec-identitas" class="w-full scroll-mt-32">
                <h2 class="text-lg font-bold text-slate-800 border-b border-slate-200 pb-2 mb-5 flex items-center gap-2">
                    <span class="material-symbols-outlined text-[#0b5e35]">person</span> 1. Identitas & Kontak
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-5">

                    {{-- Row 1: Nama (6) + NIK KTP (6) --}}
                    <div class="md:col-span-2 lg:col-span-6">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $karyawan->nama_lengkap) }}" required class="w-full h-10 px-3 rounded-md border @error('nama_lengkap') border-red-400 bg-red-50/30 @else border-slate-300 @enderror focus:ring-1 focus:ring-[#0b5e35] text-sm">
                        @error('nama_lengkap')<p class="text-red-500 text-xs mt-1 flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">error</span>{{ $message }}</p>@enderror
                    </div>
                    <div class="md:col-span-2 lg:col-span-6">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">NIK KTP <span class="text-red-500">*</span></label>
                        <input type="text" name="nik_ktp" value="{{ old('nik_ktp', $karyawan->nik_ktp) }}" required class="w-full h-10 px-3 rounded-md border @error('nik_ktp') border-red-400 bg-red-50/30 @else border-slate-300 @enderror focus:ring-1 focus:ring-[#0b5e35] text-sm">
                        @error('nik_ktp')<p class="text-red-500 text-xs mt-1 flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">error</span>{{ $message }}</p>@enderror
                    </div>

                    {{-- Row 2: Tempat (4) + Tanggal (4) + Umur (4) --}}
                    <div class="lg:col-span-4">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $karyawan->tempat_lahir) }}" class="w-full h-10 px-3 rounded-md border border-slate-300 focus:ring-1 focus:ring-[#0b5e35] text-sm">
                    </div>
                    <div class="lg:col-span-4">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" id="tgl_lahir" value="{{ old('tanggal_lahir', optional($karyawan->tanggal_lahir)->format('Y-m-d')) }}" onchange="hitungUmur()" class="w-full h-10 px-3 rounded-md border border-slate-300 focus:ring-1 focus:ring-[#0b5e35] text-sm">
                    </div>
                    <div class="lg:col-span-4">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">Umur (Otomatis)</label>
                        <input type="text" id="umur_display" readonly class="w-full h-10 px-3 rounded-md border border-slate-200 bg-slate-50 text-sm font-bold text-slate-600">
                    </div>

                    {{-- Row 3: JK (4) + Agama (4) + Status Pernikahan (4) --}}
                    <div class="lg:col-span-4">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">Jenis Kelamin <span class="text-red-500">*</span></label>
                        <select name="jenis_kelamin" required class="select-modern w-full h-10 px-3 rounded-lg border @error('jenis_kelamin') border-red-400 bg-red-50/30 @else border-slate-300 @enderror text-sm bg-white">
                            <option value="">-- Pilih Jenis Kelamin --</option>
                            <option value="L" {{ old('jenis_kelamin', $karyawan->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('jenis_kelamin', $karyawan->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('jenis_kelamin')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div class="lg:col-span-4">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">Agama</label>
                        <select name="agama" class="select-modern w-full h-10 px-3 rounded-lg border @error('agama') border-red-400 bg-red-50/30 @else border-slate-300 @enderror text-sm bg-white">
                            <option value="">-- Pilih Agama --</option>
                            <option value="Islam" {{ old('agama', $karyawan->agama) == 'Islam' ? 'selected' : '' }}>Islam</option>
                            <option value="Kristen" {{ old('agama', $karyawan->agama) == 'Kristen' ? 'selected' : '' }}>Kristen</option>
                            <option value="Katolik" {{ old('agama', $karyawan->agama) == 'Katolik' ? 'selected' : '' }}>Katolik</option>
                            <option value="Hindu" {{ old('agama', $karyawan->agama) == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                            <option value="Buddha" {{ old('agama', $karyawan->agama) == 'Buddha' ? 'selected' : '' }}>Buddha</option>
                            <option value="Konghucu" {{ old('agama', $karyawan->agama) == 'Konghucu' ? 'selected' : '' }}>Konghucu</option>
                        </select>
                        @error('agama')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div class="lg:col-span-4">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">Status Pernikahan</label>
                        <select name="status_pernikahan" class="select-modern w-full h-10 px-3 rounded-lg border border-slate-300 text-sm bg-white">
                            <option value="">-- Pilih Status --</option>
                            <option value="Belum Menikah" {{ old('status_pernikahan', $karyawan->status_pernikahan) == 'Belum Menikah' ? 'selected' : '' }}>Belum Menikah</option>
                            <option value="Menikah" {{ old('status_pernikahan', $karyawan->status_pernikahan) == 'Menikah' ? 'selected' : '' }}>Menikah</option>
                            <option value="Janda/Duda" {{ old('status_pernikahan', $karyawan->status_pernikahan) == 'Janda/Duda' ? 'selected' : '' }}>Janda/Duda</option>
                        </select>
                    </div>

                    {{-- Row 4: Nama Ibu (6) + Jenjang (3) + Jurusan (3) --}}
                    <div class="md:col-span-2 lg:col-span-6">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">Nama Ibu Kandung</label>
                        <input type="text" name="nama_ibu_kandung" value="{{ old('nama_ibu_kandung', $karyawan->nama_ibu_kandung) }}" class="w-full h-10 px-3 rounded-md border border-slate-300 focus:ring-1 focus:ring-[#0b5e35] text-sm">
                    </div>
                    <div class="lg:col-span-3">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">Jenjang Pendidikan</label>
                        <select name="jenjang_pendidikan" class="select-modern w-full h-10 px-3 rounded-lg border border-slate-300 text-sm bg-white">
                            <option value="">-- Pilih --</option>
                            <option value="SMA/SMK" {{ old('jenjang_pendidikan', $karyawan->jenjang_pendidikan) == 'SMA/SMK' ? 'selected' : '' }}>SMA/SMK</option>
                            <option value="D3" {{ old('jenjang_pendidikan', $karyawan->jenjang_pendidikan) == 'D3' ? 'selected' : '' }}>D3</option>
                            <option value="S1" {{ old('jenjang_pendidikan', $karyawan->jenjang_pendidikan) == 'S1' ? 'selected' : '' }}>S1</option>
                            <option value="S2" {{ old('jenjang_pendidikan', $karyawan->jenjang_pendidikan) == 'S2' ? 'selected' : '' }}>S2</option>
                        </select>
                    </div>
                    <div class="lg:col-span-3">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">Jurusan</label>
                        <input type="text" name="jurusan" value="{{ old('jurusan', $karyawan->jurusan) }}" class="w-full h-10 px-3 rounded-md border border-slate-300 focus:ring-1 focus:ring-[#0b5e35] text-sm">
                    </div>

                    {{-- Row 5: Email (6) + No Telp (6) --}}
                    <div class="md:col-span-2 lg:col-span-6">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">Email Karyawan <span class="text-red-500">*</span></label>
                        <input type="email" name="email" value="{{ old('email', $karyawan->email) }}" required class="w-full h-10 px-3 rounded-md border @error('email') border-red-400 bg-red-50/30 @else border-slate-300 @enderror focus:ring-1 focus:ring-[#0b5e35] text-sm">
                        @error('email')<p class="text-red-500 text-xs mt-1 flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">error</span>{{ $message }}</p>@enderror
                    </div>
                    <div class="md:col-span-2 lg:col-span-6">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">Nomor Handphone (WhatsApp)</label>
                        <input type="text" name="no_telp" value="{{ old('no_telp', $karyawan->no_telp) }}" class="w-full h-10 px-3 rounded-md border border-slate-300 focus:ring-1 focus:ring-[#0b5e35] text-sm">
                    </div>

                    {{-- Row 6: Alamat (12) --}}
                    <div class="md:col-span-2 lg:col-span-12">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">Alamat Lengkap</label>
                        <textarea name="alamat" rows="2" class="w-full p-3 rounded-md border border-slate-300 focus:ring-1 focus:ring-[#0b5e35] text-sm">{{ old('alamat', $karyawan->alamat) }}</textarea>
                    </div>

                </div>
            </div>

            <!-- ============================================= -->
            <!-- SECTION 2: LEGALITAS & REKENING -->
            <!-- ============================================= -->
            <div id="sec-legalitas" class="w-full scroll-mt-32">
                <h2 class="text-lg font-bold text-slate-800 border-b border-slate-200 pb-2 mb-5 flex items-center gap-2">
                    <span class="material-symbols-outlined text-blue-600">account_balance</span> 2. Asuransi & Rekening Bank
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-5">

                    {{-- Row 1: BPJS TK (6) + BPJS Kes (6) --}}
                    <div class="md:col-span-1 lg:col-span-6">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">No. BPJS Ketenagakerjaan</label>
                        <input type="text" name="no_bpjs_tk" value="{{ old('no_bpjs_tk', $karyawan->no_bpjs_tk) }}" class="w-full h-10 px-3 rounded-md border border-slate-300 focus:ring-1 focus:ring-[#0b5e35] text-sm">
                    </div>
                    <div class="md:col-span-1 lg:col-span-6">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">No. BPJS Kesehatan</label>
                        <input type="text" name="no_bpjs_kesehatan" value="{{ old('no_bpjs_kesehatan', $karyawan->no_bpjs_kesehatan) }}" class="w-full h-10 px-3 rounded-md border border-slate-300 focus:ring-1 focus:ring-[#0b5e35] text-sm">
                    </div>

                    {{-- Row 2: Bank (6) + No Rekening (6) --}}
                    <div class="md:col-span-1 lg:col-span-6">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">Nama Bank</label>
                        <select name="nama_bank" class="select-modern w-full h-10 px-3 rounded-lg border @error('nama_bank') border-red-400 bg-red-50/30 @else border-slate-300 @enderror text-sm bg-white">
                            <option value="">-- Pilih Bank --</option>
                            <option value="BCA" {{ old('nama_bank', $karyawan->nama_bank) == 'BCA' ? 'selected' : '' }}>BCA</option>
                            <option value="Mandiri" {{ old('nama_bank', $karyawan->nama_bank) == 'Mandiri' ? 'selected' : '' }}>Mandiri</option>
                            <option value="BNI" {{ old('nama_bank', $karyawan->nama_bank) == 'BNI' ? 'selected' : '' }}>BNI</option>
                            <option value="BRI" {{ old('nama_bank', $karyawan->nama_bank) == 'BRI' ? 'selected' : '' }}>BRI</option>
                            <option value="BSI" {{ old('nama_bank', $karyawan->nama_bank) == 'BSI' ? 'selected' : '' }}>BSI (Bank Syariah Indonesia)</option>
                            <option value="BTN" {{ old('nama_bank', $karyawan->nama_bank) == 'BTN' ? 'selected' : '' }}>BTN</option>
                            <option value="CIMB Niaga" {{ old('nama_bank', $karyawan->nama_bank) == 'CIMB Niaga' ? 'selected' : '' }}>CIMB Niaga</option>
                            <option value="Permata" {{ old('nama_bank', $karyawan->nama_bank) == 'Permata' ? 'selected' : '' }}>Permata</option>
                            <option value="Danamon" {{ old('nama_bank', $karyawan->nama_bank) == 'Danamon' ? 'selected' : '' }}>Danamon</option>
                            <option value="Panin" {{ old('nama_bank', $karyawan->nama_bank) == 'Panin' ? 'selected' : '' }}>Panin</option>
                            <option value="Maybank" {{ old('nama_bank', $karyawan->nama_bank) == 'Maybank' ? 'selected' : '' }}>Maybank</option>
                            <option value="Bank Sulselbar" {{ old('nama_bank', $karyawan->nama_bank) == 'Bank Sulselbar' ? 'selected' : '' }}>Bank Sulselbar</option>
                            <option value="Lainnya" {{ old('nama_bank', $karyawan->nama_bank) == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                    </div>
                    <div class="md:col-span-1 lg:col-span-6">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">Nomor Rekening</label>
                        <input type="text" name="nomor_rekening" value="{{ old('nomor_rekening', $karyawan->nomor_rekening) }}" class="w-full h-10 px-3 rounded-md border border-slate-300 focus:ring-1 focus:ring-[#0b5e35] text-sm">
                    </div>

                </div>
            </div>

            <!-- ============================================= -->
            <!-- SECTION 3: STATUS & JABATAN -->
            <!-- ============================================= -->
            <div id="sec-kepegawaian" class="w-full bg-slate-50 p-6 rounded-xl border border-slate-200 scroll-mt-32">
                <h2 class="text-lg font-bold text-slate-800 border-b border-slate-300 pb-2 mb-5 flex items-center gap-2">
                    <span class="material-symbols-outlined text-amber-600">corporate_fare</span> 3. Data Kepegawaian
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-6">
                    <!-- Kiri: Status Kerja -->
                    <div>
                        <label class="block text-[14px] font-bold text-slate-800 mb-2">Status Karyawan <span class="text-red-500">*</span></label>
                        <select name="status_karyawan" id="pilih_status" required onchange="toggleStatusDates()" class="select-modern w-full h-12 px-4 rounded-lg border @error('status_karyawan') border-red-400 @else border-amber-300 @enderror bg-amber-50 font-bold text-slate-800">
                            <option value="">-- Pilih Status --</option>
                            <option value="Organik" {{ old('status_karyawan', $karyawan->status_karyawan) == 'Organik' ? 'selected' : '' }}>Organik</option>
                            <option value="PKWT" {{ old('status_karyawan', $karyawan->status_karyawan) == 'PKWT' ? 'selected' : '' }}>PKWT</option>
                            <option value="OS" {{ old('status_karyawan', $karyawan->status_karyawan) == 'OS' ? 'selected' : '' }}>Outsourcing (OS)</option>
                        </select>
                        @error('status_karyawan')<p class="text-red-500 text-xs mt-1 flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">error</span>{{ $message }}</p>@enderror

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

                    <!-- Kanan: Penempatan -->
                    <div>
                        <label class="block text-[14px] font-bold text-slate-800 mb-2">Tipe Jabatan <span class="text-red-500">*</span></label>
                        <select name="tipe_jabatan" id="pilih_jabatan" required onchange="toggleStruktur()" class="select-modern w-full h-12 px-4 rounded-lg border @error('tipe_jabatan') border-red-400 @else border-blue-300 @enderror bg-blue-50 font-bold text-slate-800">
                            <option value="">-- Pilih Tipe --</option>
                            <option value="Karyawan" {{ old('tipe_jabatan', $karyawan->tipe_jabatan) == 'Karyawan' ? 'selected' : '' }}>Karyawan / Staf</option>
                            <option value="Pengurus" {{ old('tipe_jabatan', $karyawan->tipe_jabatan) == 'Pengurus' ? 'selected' : '' }}>Pengurus (Hanya Direktorat)</option>
                        </select>
                        @error('tipe_jabatan')<p class="text-red-500 text-xs mt-1 flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">error</span>{{ $message }}</p>@enderror

                        <div id="wrap_pengurus" class="hidden mt-4 space-y-3">
                            <label class="block text-[13px] font-bold text-slate-700 mb-1">Posisi Pengurus (Direktorat)</label>
                            <select name="direktorat" class="select-modern w-full h-10 px-3 rounded-lg border @error('direktorat') border-red-400 @else border-slate-300 @enderror text-sm bg-white">
                                <option value="">-- Pilih Direktorat --</option>
                                <option value="Ketua" {{ old('direktorat', $karyawan->direktorat) == 'Ketua' ? 'selected' : '' }}>Ketua</option>
                                <option value="Sekretaris" {{ old('direktorat', $karyawan->direktorat) == 'Sekretaris' ? 'selected' : '' }}>Sekretaris</option>
                                <option value="Bendahara" {{ old('direktorat', $karyawan->direktorat) == 'Bendahara' ? 'selected' : '' }}>Bendahara</option>
                            </select>
                            @error('direktorat')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div id="wrap_karyawan" class="hidden mt-4 p-4 border border-slate-200 bg-white rounded-lg space-y-4 shadow-sm">
                            <div>
                                <label class="block text-[12px] font-bold text-slate-700 mb-1">Divisi <span class="text-red-500">*</span></label>
                                <select id="select-divisi" name="divisi_id" onchange="loadUnitKerja()" class="select-modern w-full h-9 px-3 rounded-lg border border-slate-300 text-sm bg-white">
                                    <option value="">-- Pilih Divisi --</option>
                                    @foreach($divisis as $d)
                                        <option value="{{ $d->id }}" {{ old('divisi_id', optional($karyawan->unitKerja)->divisi_id) == $d->id ? 'selected' : '' }}>{{ $d->nama_divisi }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-[12px] font-bold text-slate-700 mb-1">Unit Kerja / Lokasi <span class="text-red-500">*</span></label>
                                <select id="select-unit-kerja" name="unit_kerja_id" onchange="loadPosisi()" disabled class="select-modern w-full h-9 px-3 rounded-lg border border-slate-300 text-sm bg-white disabled:bg-slate-100 disabled:cursor-not-allowed">
                                    <option value="">-- Pilih Divisi Dulu --</option>
                                </select>
                                @error('unit_kerja_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="block text-[12px] font-bold text-slate-700 mb-1">Posisi / Jabatan <span class="text-red-500">*</span></label>
                                <select id="select-posisi" name="posisi_id" disabled class="select-modern w-full h-9 px-3 rounded-lg border border-slate-300 text-sm bg-white disabled:bg-slate-100 disabled:cursor-not-allowed">
                                    <option value="">-- Pilih Unit Kerja Dulu --</option>
                                </select>
                                @error('posisi_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 pt-4 border-t border-slate-200">
                    <div>
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">NIK Karyawan (Internal) <span class="text-red-500">*</span></label>
                        <input type="text" name="nik" value="{{ old('nik', $karyawan->nik) }}" required class="w-full h-10 px-3 rounded-md border @error('nik') border-red-400 bg-red-50/30 @else border-slate-300 @enderror focus:ring-1 focus:ring-[#0b5e35] text-sm">
                        @error('nik')<p class="text-red-500 text-xs mt-1 flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">error</span>{{ $message }}</p>@enderror
                    </div>
                    
                    <div id="wrap_golongan" class="hidden">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">Golongan Karyawan <span class="text-red-500">*</span></label>
                        <select name="golongan_id" id="pilih_golongan" class="select-modern w-full h-10 px-3 rounded-lg border @error('golongan_id') border-red-400 @else border-slate-300 @enderror text-sm bg-white">
                            <option value="">-- Pilih Golongan --</option>
                            @foreach($golongans as $golongan)
                                <option value="{{ $golongan->id }}" {{ old('golongan_id', $karyawan->golongan_id) == $golongan->id ? 'selected' : '' }}>{{ $golongan->nama_golongan }}</option>
                            @endforeach
                        </select>
                        @error('golongan_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

        </div>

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
    // ==========================================
    // DATA DARI DATABASE
    // ==========================================
    const allUnitKerja = @json($unitKerjas);
    const allPosisi    = @json($posisis);

    // Prioritas restore: old() dulu (jika ada error), lalu nilai dari DB
    const oldUnitKerjaId = "{{ old('unit_kerja_id', $karyawan->unit_kerja_id) }}";
    const oldPosisiId    = "{{ old('posisi_id', $karyawan->posisi_id) }}";

    // ==========================================
    // SMOOTH SCROLL KE SECTION
    // ==========================================
    function scrollToSection(sectionId, element) {
        document.getElementById(sectionId).scrollIntoView({ behavior: 'smooth', block: 'start' });

        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.classList.remove('font-bold', 'text-[#0b5e35]', 'border-[#0b5e35]');
            btn.classList.add('font-medium', 'text-slate-500', 'border-transparent');
        });
        
        element.classList.remove('font-medium', 'text-slate-500', 'border-transparent');
        element.classList.add('font-bold', 'text-[#0b5e35]', 'border-[#0b5e35]');
    }

    // ==========================================
    // HITUNG UMUR OTOMATIS
    // ==========================================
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

    // ==========================================
    // TOGGLE STATUS & TMT
    // ==========================================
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

    // ==========================================
    // TOGGLE STRUKTUR (Pengurus / Karyawan)
    // ==========================================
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
    }

    // ==========================================
    // CASCADING: Divisi → Unit Kerja
    // ==========================================
    function loadUnitKerja() {
        const divisiId   = document.getElementById('select-divisi').value;
        const selectUnit = document.getElementById('select-unit-kerja');
        const selectPos  = document.getElementById('select-posisi');

        selectUnit.innerHTML = '<option value="">-- Pilih Unit Kerja --</option>';
        selectPos.innerHTML  = '<option value="">-- Pilih Unit Kerja Dulu --</option>';
        selectUnit.disabled  = true;
        selectPos.disabled   = true;

        if (!divisiId) {
            selectUnit.innerHTML = '<option value="">-- Pilih Divisi Dulu --</option>';
            return;
        }

        const filtered = allUnitKerja.filter(uk => String(uk.divisi_id) === String(divisiId));
        if (filtered.length === 0) {
            selectUnit.innerHTML = '<option value="">-- Tidak ada unit kerja --</option>';
            return;
        }

        filtered.forEach(uk => {
            const opt = document.createElement('option');
            opt.value = uk.id;
            opt.textContent = uk.nama_unit;
            selectUnit.appendChild(opt);
        });

        selectUnit.disabled = false;
    }

    // ==========================================
    // CASCADING: Unit Kerja → Posisi
    // ==========================================
    function loadPosisi() {
        const unitKerjaId = document.getElementById('select-unit-kerja').value;
        const selectPos   = document.getElementById('select-posisi');

        selectPos.innerHTML = '<option value="">-- Pilih Posisi --</option>';
        selectPos.disabled  = true;

        if (!unitKerjaId) {
            selectPos.innerHTML = '<option value="">-- Pilih Unit Kerja Dulu --</option>';
            return;
        }

        const filtered = allPosisi.filter(p => String(p.unit_kerja_id) === String(unitKerjaId));
        if (filtered.length === 0) {
            selectPos.innerHTML = '<option value="">-- Tidak ada posisi --</option>';
            return;
        }

        filtered.forEach(p => {
            const opt = document.createElement('option');
            opt.value = p.id;
            opt.textContent = p.nama_posisi;
            selectPos.appendChild(opt);
        });

        selectPos.disabled = false;
    }

    // ==========================================
    // ANTI DOUBLE-SUBMIT
    // ==========================================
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

    // ==========================================
    // RESTORE STATE SAAT HALAMAN DIMUAT
    // ==========================================
    document.addEventListener('DOMContentLoaded', function() {
        toggleStatusDates();
        toggleStruktur();
        hitungUmur();

        // Restore cascading dropdown dari nilai database / old()
        const selectedDivisi = document.getElementById('select-divisi').value;
        if (selectedDivisi) {
            const savedUnitKerjaId = oldUnitKerjaId;
            const savedPosisiId    = oldPosisiId;

            loadUnitKerja();

            if (savedUnitKerjaId) {
                document.getElementById('select-unit-kerja').value = savedUnitKerjaId;
                loadPosisi();

                if (savedPosisiId) {
                    document.getElementById('select-posisi').value = savedPosisiId;
                }
            }
        }
    });
</script>
@endpush