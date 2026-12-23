@extends('layouts.hr')

@section('title', 'Tambah Karyawan Baru - HRIS')
@section('header_title', 'Data Pegawai')
@section('header_subtitle', 'Tambah Karyawan')

@section('content')
<div class="w-full pb-10">
    <div class="flex items-center justify-between bg-white p-4 rounded-lg shadow-sm border border-slate-200 w-full mb-4">
        <h1 class="font-['Plus_Jakarta_Sans'] text-xl text-slate-900 font-bold">Pendaftaran Pegawai Baru</h1>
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

    <form id="form-karyawan" action="{{ route('hr.karyawan.store') }}" method="POST" class="bg-white rounded-lg shadow-sm border border-slate-200 w-full">
        @csrf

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

            <!-- SECTION 1: DATA PRIBADI & KONTAK -->
            <div id="sec-identitas" class="w-full scroll-mt-32">
                <h2 class="text-lg font-bold text-slate-800 border-b border-slate-200 pb-2 mb-5 flex items-center gap-2">
                    <span class="material-symbols-outlined text-[#0b5e35]">person</span> 1. Identitas & Kontak
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-5">
                    <div class="md:col-span-2 lg:col-span-6">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required class="w-full h-10 px-3 rounded-lg border @error('nama_lengkap') border-red-400 bg-red-50/30 @else border-slate-300 @enderror focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm">
                        @error('nama_lengkap')<p class="text-red-500 text-xs mt-1 flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">error</span>{{ $message }}</p>@enderror
                    </div>
                    <div class="md:col-span-2 lg:col-span-6">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">NIK KTP <span class="text-red-500">*</span></label>
                        <input type="text" name="nik_ktp" value="{{ old('nik_ktp') }}" required class="w-full h-10 px-3 rounded-lg border @error('nik_ktp') border-red-400 bg-red-50/30 @else border-slate-300 @enderror focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm">
                        @error('nik_ktp')<p class="text-red-500 text-xs mt-1 flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">error</span>{{ $message }}</p>@enderror
                    </div>

                    <div class="lg:col-span-4">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir') }}" class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm">
                    </div>
                    <div class="lg:col-span-4">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" id="tgl_lahir" value="{{ old('tanggal_lahir') }}" onchange="hitungUmur()" class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm">
                    </div>
                    <div class="lg:col-span-4">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">Umur (Otomatis)</label>
                        <input type="text" id="umur_display" readonly class="w-full h-10 px-3 rounded-lg border border-slate-200 bg-slate-50 text-sm font-bold text-slate-600 outline-none">
                    </div>

                    <div class="lg:col-span-4">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">Jenis Kelamin <span class="text-red-500">*</span></label>
                        <x-select name="jenis_kelamin" required placeholder="-- Pilih Jenis Kelamin --" :value="old('jenis_kelamin')" :options="['L' => 'Laki-laki', 'P' => 'Perempuan']" />
                        @error('jenis_kelamin')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div class="lg:col-span-4">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">Agama</label>
                        <x-select name="agama" placeholder="-- Pilih Agama --" :value="old('agama')" :options="['Islam' => 'Islam','Kristen' => 'Kristen','Katolik' => 'Katolik','Hindu' => 'Hindu','Buddha' => 'Buddha','Konghucu' => 'Konghucu']" />
                        @error('agama')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div class="lg:col-span-4">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">Status Pernikahan</label>
                        <x-select name="status_pernikahan" placeholder="-- Pilih Status --" :value="old('status_pernikahan')" :options="['Belum Menikah' => 'Belum Menikah','Menikah' => 'Menikah','Janda/Duda' => 'Janda/Duda']" />
                    </div>

                    <div class="md:col-span-2 lg:col-span-6">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">Nama Ibu Kandung</label>
                        <input type="text" name="nama_ibu_kandung" value="{{ old('nama_ibu_kandung') }}" class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm">
                    </div>
                    <div class="lg:col-span-3">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">Jenjang Pendidikan</label>
                        <x-select 
                            name="jenjang_pendidikan" 
                            placeholder="-- Pilih --"
                            :value="old('jenjang_pendidikan')"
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
                        <input type="text" name="jurusan" value="{{ old('jurusan') }}" class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm">
                    </div>

                    <div class="md:col-span-2 lg:col-span-6">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">Email Karyawan <span class="text-red-500">*</span></label>
                        <input type="email" name="email" value="{{ old('email') }}" required class="w-full h-10 px-3 rounded-lg border @error('email') border-red-400 bg-red-50/30 @else border-slate-300 @enderror focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm">
                        @error('email')<p class="text-red-500 text-xs mt-1 flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">error</span>{{ $message }}</p>@enderror
                    </div>
                    <div class="md:col-span-2 lg:col-span-6">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">Nomor Handphone (WhatsApp)</label>
                        <input type="text" name="no_telp" value="{{ old('no_telp') }}" class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm">
                    </div>

                    <div class="md:col-span-2 lg:col-span-12">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">Alamat Lengkap</label>
                        <textarea name="alamat" rows="2" class="w-full p-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm">{{ old('alamat') }}</textarea>
                    </div>
                </div>
            </div>

            <!-- SECTION 2: LEGALITAS & REKENING -->
            <div id="sec-legalitas" class="w-full scroll-mt-32">
                <h2 class="text-lg font-bold text-slate-800 border-b border-slate-200 pb-2 mb-5 flex items-center gap-2">
                    <span class="material-symbols-outlined text-blue-600">account_balance</span> 2. Asuransi & Rekening Bank
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-5">
                    <div class="md:col-span-1 lg:col-span-6">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">No. BPJS Ketenagakerjaan</label>
                        <input type="text" name="no_bpjs_tk" value="{{ old('no_bpjs_tk') }}" class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm">
                    </div>
                    <div class="md:col-span-1 lg:col-span-6">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">No. BPJS Kesehatan</label>
                        <input type="text" name="no_bpjs_kesehatan" value="{{ old('no_bpjs_kesehatan') }}" class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm">
                    </div>
                    <div class="md:col-span-1 lg:col-span-6">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">Nama Bank</label>
                        <x-select name="nama_bank" placeholder="-- Pilih Bank --" :value="old('nama_bank')" :options="['BCA' => 'BCA', 'Mandiri' => 'Mandiri', 'BNI' => 'BNI', 'BRI' => 'BRI','BSI' => 'BSI (Bank Syariah Indonesia)', 'BTN' => 'BTN', 'CIMB Niaga' => 'CIMB Niaga','Permata' => 'Permata', 'Danamon' => 'Danamon', 'Panin' => 'Panin','Maybank' => 'Maybank', 'Bank Sulselbar' => 'Bank Sulselbar', 'Lainnya' => 'Lainnya']" />
                    </div>
                    <div class="md:col-span-1 lg:col-span-6">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">Nomor Rekening</label>
                        <input type="text" name="nomor_rekening" value="{{ old('nomor_rekening') }}" class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm">
                    </div>
                </div>
            </div>

            <!-- SECTION 3: STATUS & JABATAN -->
            <div id="sec-kepegawaian" class="w-full bg-slate-50 p-6 rounded-xl border border-slate-200 scroll-mt-32">
                <h2 class="text-lg font-bold text-slate-800 border-b border-slate-300 pb-2 mb-5 flex items-center gap-2">
                    <span class="material-symbols-outlined text-amber-600">corporate_fare</span> 3. Data Kepegawaian
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-6">
                    <div>
                        <label class="block text-[14px] font-bold text-slate-800 mb-2">Status Karyawan <span class="text-red-500">*</span></label>
                        <x-select name="status_karyawan" id="pilih_status" required onchange="toggleStatusDates()" placeholder="-- Pilih Status --" :value="old('status_karyawan')" :options="['Organik' => 'Organik', 'PKWT' => 'PKWT', 'OS' => 'Outsourcing (OS)']" class="font-bold" />
                        @error('status_karyawan')<p class="text-red-500 text-xs mt-1 flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">error</span>{{ $message }}</p>@enderror

                        <div id="wrap_organik" class="hidden mt-4 p-4 border border-emerald-200 bg-emerald-50 rounded-lg space-y-3">
                            <div><label class="block text-[12px] font-bold text-slate-700 mb-1">TMT Masuk Kerja</label><input type="date" name="tmt_masuk" value="{{ old('tmt_masuk') }}" class="w-full h-9 px-2 border border-slate-300 rounded text-sm"></div>
                            <div><label class="block text-[12px] font-bold text-slate-700 mb-1">TMT Organik</label><input type="date" name="tmt_organik" value="{{ old('tmt_organik') }}" class="w-full h-9 px-2 border border-slate-300 rounded text-sm"></div>
                            <div><label class="block text-[12px] font-bold text-slate-700 mb-1">TMT Pensiun</label><input type="date" name="tmt_pensiun" value="{{ old('tmt_pensiun') }}" class="w-full h-9 px-2 border border-slate-300 rounded text-sm"></div>
                        </div>

                        <div id="wrap_kontrak" class="hidden mt-4 p-4 border border-blue-200 bg-blue-50 rounded-lg space-y-3">
                            <div><label class="block text-[12px] font-bold text-slate-700 mb-1">TMT Kontrak</label><input type="date" name="tmt_kontrak" value="{{ old('tmt_kontrak') }}" class="w-full h-9 px-2 border border-slate-300 rounded text-sm"></div>
                            <div><label class="block text-[12px] font-bold text-slate-700 mb-1">TMT Habis Kontrak</label><input type="date" name="tmt_habis_kontrak" value="{{ old('tmt_habis_kontrak') }}" class="w-full h-9 px-2 border border-slate-300 rounded text-sm"></div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[14px] font-bold text-slate-800 mb-2">Tipe Jabatan <span class="text-red-500">*</span></label>
                        <x-select name="tipe_jabatan" id="pilih_jabatan" required onchange="toggleStruktur()" placeholder="-- Pilih Tipe --" :value="old('tipe_jabatan')" :options="['Karyawan' => 'Karyawan / Staf', 'Pengurus' => 'Pengurus (Hanya Direktorat)']" class="font-bold" />
                        @error('tipe_jabatan')<p class="text-red-500 text-xs mt-1 flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">error</span>{{ $message }}</p>@enderror

                        <div id="wrap_pengurus" class="hidden mt-4 space-y-3">
                            <label class="block text-[13px] font-bold text-slate-700 mb-1">Posisi Pengurus (Direktorat)</label>
                            <x-select name="direktorat" placeholder="-- Pilih Direktorat --" :value="old('direktorat')" :options="['Ketua' => 'Ketua', 'Sekretaris' => 'Sekretaris', 'Bendahara' => 'Bendahara']" />
                            @error('direktorat')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div id="wrap_karyawan" class="hidden mt-4 p-4 border border-slate-200 bg-white rounded-lg space-y-4 shadow-sm">
                            <div>
                                <label class="block text-[12px] font-bold text-slate-700 mb-1">Divisi <span class="text-red-500">*</span></label>
                                <x-select name="divisi_id" id="select-divisi" onchange="loadUnitKerja()" placeholder="-- Pilih Divisi --" :value="old('divisi_id')" :options="$divisis->pluck('nama_divisi', 'id')->toArray()" />
                            </div>
                            <div>
                                <label class="block text-[12px] font-bold text-slate-700 mb-1">Unit Kerja / Lokasi <span class="text-red-500">*</span></label>
                                <x-select name="unit_kerja_id" id="select-unit-kerja" onchange="loadPosisi()" disabled placeholder="-- Pilih Divisi Dulu --" :value="old('unit_kerja_id')" :options="[]" />
                                @error('unit_kerja_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="block text-[12px] font-bold text-slate-700 mb-1">Posisi / Jabatan <span class="text-red-500">*</span></label>
                                <x-select name="posisi_id" id="select-posisi" disabled placeholder="-- Pilih Unit Kerja Dulu --" :value="old('posisi_id')" :options="[]" />
                                @error('posisi_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 pt-4 border-t border-slate-200">
                    <div>
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">NIK Karyawan (Internal) <span class="text-red-500">*</span></label>
                        <input type="text" name="nik" value="{{ old('nik') }}" required class="w-full h-10 px-3 rounded-lg border @error('nik') border-red-400 bg-red-50/30 @else border-slate-300 @enderror focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm">
                        @error('nik')<p class="text-red-500 text-xs mt-1 flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">error</span>{{ $message }}</p>@enderror
                    </div>
                    <div id="wrap_golongan" class="hidden">
                        <label class="block text-[13px] font-bold text-slate-700 mb-1">Golongan Karyawan <span class="text-red-500">*</span></label>
                        <x-select name="golongan_id" id="pilih_golongan" placeholder="-- Pilih Golongan --" :value="old('golongan_id')" :options="$golongans->pluck('nama_golongan', 'id')->toArray()" />
                        @error('golongan_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="mx-6 mb-6 p-5 rounded-lg border border-amber-200 bg-amber-50">
            <h2 class="text-sm font-bold text-slate-800 mb-1">Kredensial Awal Akun Login</h2>
            <p class="text-xs text-slate-600 mb-4">Buat password awal yang unik untuk pegawai ini. Password wajib dikonfirmasi dan pegawai tetap diwajibkan menggantinya saat login pertama.</p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[13px] font-bold text-slate-700 mb-1">Password Awal <span class="text-red-500">*</span></label>
                    <input type="password" name="password" required minlength="8" autocomplete="new-password" class="w-full h-10 px-3 rounded-lg border border-slate-300 text-sm">
                    @error('password')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-[13px] font-bold text-slate-700 mb-1">Konfirmasi Password <span class="text-red-500">*</span></label>
                    <input type="password" name="password_confirmation" required minlength="8" autocomplete="new-password" class="w-full h-10 px-3 rounded-lg border border-slate-300 text-sm">
                </div>
            </div>
        </div>

        <div class="px-6 py-5 bg-slate-50 border-t border-slate-200 flex items-center justify-end gap-3 w-full mt-4 rounded-b-lg">
            <a href="{{ route('hr.karyawan.index') }}" class="px-6 py-2.5 rounded-md bg-white border border-slate-300 text-slate-700 font-bold hover:bg-slate-100 text-sm">Batal</a>
            <button type="submit" id="btn-submit" class="px-8 py-2.5 rounded-md bg-[#0b5e35] hover:bg-[#063826] text-white font-bold text-sm flex items-center gap-2 disabled:opacity-70 disabled:cursor-not-allowed">
                <span class="material-symbols-outlined text-[18px]" id="btn-icon">save</span>
                <span id="btn-text">Simpan Pegawai</span>
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const allUnitKerja = @json($unitKerjas);
    const allPosisi    = @json($posisis);
    const oldUnitKerjaId = "{{ old('unit_kerja_id') }}";
    const oldPosisiId    = "{{ old('posisi_id') }}";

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
    // SCROLL SPY (Tab otomatis pindah saat di-scroll)
    // ==========================================
    window.addEventListener('scroll', function() {
        const sections = document.querySelectorAll('[id^="sec-"]');
        const tabBtns = document.querySelectorAll('.tab-btn');
        let currentSectionId = '';

        // Deteksi posisi scroll saat ini
        sections.forEach(section => {
            const sectionTop = section.offsetTop;
            // Nilai 250 adalah offset (jarak) agar tab berubah saat judul section mulai mendekati atas
            if (window.scrollY >= (sectionTop - 250)) {
                currentSectionId = section.getAttribute('id');
            }
        });

        // Ubah class pada tombol tab
        if (currentSectionId) {
            tabBtns.forEach(btn => {
                // Reset ke mode tidak aktif
                btn.classList.remove('font-bold', 'text-[#0b5e35]', 'border-[#0b5e35]');
                btn.classList.add('font-medium', 'text-slate-500', 'border-transparent');

                // Cek jika tombol ini mengarah ke section yang sedang aktif
                const onclickAttr = btn.getAttribute('onclick');
                if (onclickAttr && onclickAttr.includes(currentSectionId)) {
                    // Set ke mode aktif
                    btn.classList.remove('font-medium', 'text-slate-500', 'border-transparent');
                    btn.classList.add('font-bold', 'text-[#0b5e35]', 'border-[#0b5e35]');
                }
            });
        }
    });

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

        const selectedDivisi = "{{ old('divisi_id') }}";
        if (selectedDivisi) {
            document.getElementById('select-divisi').value = selectedDivisi;
            loadUnitKerja();

            if (oldUnitKerjaId) {
                document.getElementById('select-unit-kerja').value = oldUnitKerjaId;
                loadPosisi();
                if (oldPosisiId) {
                    document.getElementById('select-posisi').value = oldPosisiId;
                }
            }
        }
    });
</script>
@endpush