@extends('layouts.hr')

@section('title', 'Detail Karyawan - HRIS')
@section('header_title', 'Data Pegawai')
@section('header_subtitle', 'Detail Karyawan')

@section('content')
<div class="w-full pb-10">
    @php
        $documentKtp = $documents->firstWhere('jenis_dokumen', 'KTP');
        $documentIjazah = $documents->firstWhere('jenis_dokumen', 'Ijazah');
        $documentBpjsTk = $documents->firstWhere('jenis_dokumen', 'BPJS Ketenagakerjaan');
        $documentBpjsKesehatan = $documents->firstWhere('jenis_dokumen', 'BPJS Kesehatan');
    @endphp

    {{-- ========================================================= --}}
    {{-- HEADER + PROFIL (COMPACT)                                 --}}
    {{-- ========================================================= --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden mb-4">
        <div class="flex flex-col lg:flex-row lg:items-center gap-4 p-4">

            {{-- LEFT: Back + Avatar + Info --}}
            <div class="flex items-center gap-4 flex-1 min-w-0">
                <a href="{{ route('hr.karyawan.index') }}"
                   class="w-10 h-10 rounded-lg bg-slate-100 hover:bg-slate-200 transition-colors flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-slate-600">arrow_back</span>
                </a>

                <div class="w-14 h-14 rounded-full bg-gradient-to-br from-[#063826] to-[#0b5e35] text-white flex items-center justify-center font-bold text-xl shrink-0 border-2 border-emerald-100">
                    {{ strtoupper(substr($karyawan->nama_lengkap, 0, 1)) }}
                </div>

                <div class="flex-1 min-w-0">
                    <h1 class="font-bold text-slate-900 text-lg font-['Plus_Jakarta_Sans'] truncate leading-tight">
                        {{ $karyawan->nama_lengkap }}
                    </h1>
                    <div class="flex flex-wrap items-center gap-x-3 gap-y-1 mt-0.5 text-xs text-slate-500">
                        <span class="flex items-center gap-1">
                            <span class="material-symbols-outlined text-[14px]">badge</span>
                            {{ $karyawan->nik }}
                        </span>
                        <span class="text-slate-300">•</span>
                        <span class="flex items-center gap-1">
                            <span class="material-symbols-outlined text-[14px]">mail</span>
                            {{ $karyawan->email }}
                        </span>
                    </div>

                    {{-- BADGES --}}
                    <div class="flex flex-wrap items-center gap-1.5 mt-2">
                        {{-- Status Karyawan --}}
                        @if($karyawan->status_karyawan === 'Organik')
                            <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-bold border border-emerald-200">Organik</span>
                        @elseif($karyawan->status_karyawan === 'PKWT')
                            <span class="px-2 py-0.5 rounded-full bg-blue-50 text-blue-700 text-[10px] font-bold border border-blue-200">PKWT</span>
                        @elseif($karyawan->status_karyawan === 'OS')
                            <span class="px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 text-[10px] font-bold border border-amber-200">Outsourcing</span>
                        @endif

                        {{-- Pengurus --}}
                        @if($karyawan->tipe_jabatan === 'Pengurus')
                            <span class="px-2 py-0.5 rounded-full bg-purple-50 text-purple-700 text-[10px] font-bold border border-purple-200">
                                Pengurus: {{ $karyawan->direktorat }}
                            </span>
                        @endif

                        {{-- Golongan --}}
                        @if($karyawan->golongan)
                            <span class="px-2 py-0.5 rounded-full bg-yellow-50 text-yellow-700 text-[10px] font-bold border border-yellow-200">
                                Gol. {{ $karyawan->golongan->nama_golongan }}
                            </span>
                        @endif

                        {{-- Status Aktif --}}
                        @if($karyawan->is_active)
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-bold border border-emerald-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Aktif
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-red-50 text-red-700 text-[10px] font-bold border border-red-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Nonaktif
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- RIGHT: Actions --}}
            <div class="flex items-center gap-2 shrink-0 lg:self-center">
                <a href="{{ route('hr.karyawan.edit', $karyawan->id) }}"
                   class="px-4 py-2 rounded-md bg-amber-500 hover:bg-amber-600 text-white font-bold text-sm flex items-center gap-1.5 transition-colors shadow-sm">
                    <span class="material-symbols-outlined text-[18px]">edit</span>
                    Edit
                </a>
                <button type="button" onclick="toggleModal('modal-hapus')"
                        class="px-4 py-2 rounded-md bg-red-500 hover:bg-red-600 text-white font-bold text-sm flex items-center gap-1.5 transition-colors shadow-sm">
                    <span class="material-symbols-outlined text-[18px]">delete</span>
                    Hapus
                </button>
            </div>

        </div>
    </div>

    {{-- ========================================================= --}}
    {{-- TAB NAVIGASI                                              --}}
    {{-- ========================================================= --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden mb-4">
        <div class="flex border-b border-slate-200 overflow-x-auto">
            <button type="button" onclick="switchTab('biodata', this)"
                    class="tab-btn active px-6 py-4 text-sm font-bold text-[#0b5e35] border-b-2 border-[#0b5e35] whitespace-nowrap transition-colors flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]">person</span>
                Biodata & Kontak
            </button>
            <button type="button" onclick="switchTab('jabatan', this)"
                    class="tab-btn px-6 py-4 text-sm font-medium text-slate-500 hover:text-slate-800 border-b-2 border-transparent whitespace-nowrap transition-colors flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]">corporate_fare</span>
                Penempatan & Posisi
            </button>
            <button type="button" onclick="switchTab('legalitas', this)"
                    class="tab-btn px-6 py-4 text-sm font-medium text-slate-500 hover:text-slate-800 border-b-2 border-transparent whitespace-nowrap transition-colors flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]">description</span>
                Legalitas & Akun
            </button>
            <button type="button" onclick="switchTab('dokumen', this)"
                    class="tab-btn px-6 py-4 text-sm font-medium text-slate-500 hover:text-slate-800 border-b-2 border-transparent whitespace-nowrap transition-colors flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]">folder</span>
                Dokumen
            </button>
        </div>
    </div>

    {{-- ========================================================= --}}
    {{-- TAB 1: BIODATA                                            --}}
    {{-- ========================================================= --}}
    <div id="tab-biodata" class="tab-content grid grid-cols-1 lg:grid-cols-12 gap-4 items-stretch">

        {{-- IDENTITAS PRIBADI (7) --}}
        <div class="lg:col-span-7 bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden h-full flex flex-col">
            <div class="bg-emerald-50 border-b border-emerald-100 px-5 py-3 flex items-center gap-2">
                <span class="material-symbols-outlined text-emerald-700 text-[20px]">person</span>
                <h3 class="font-bold text-slate-800 font-['Plus_Jakarta_Sans'] text-sm">Identitas Pribadi</h3>
            </div>
            <div class="p-5 grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4 flex-1">
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">NOMOR INDUK KEPENDUDUKAN</p>
                    <p class="text-sm font-semibold font-mono">
                        @if($documentKtp && $karyawan->nik_ktp)
                            <a href="{{ route('files.legal', [$documentKtp->id, 'preview']) }}" target="_blank" rel="noopener" class="text-emerald-700 hover:text-emerald-900 hover:underline">{{ $karyawan->nik_ktp }} <span class="material-symbols-outlined align-middle text-sm">open_in_new</span></a>
                        @else
                            <span class="text-slate-800">{{ $karyawan->nik_ktp ?? '-' }}</span>
                        @endif
                    </p>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Jenis Kelamin</p>
                    <p class="text-sm font-semibold text-slate-800">{{ $karyawan->jenis_kelamin == 'L' ? 'Laki-laki' : ($karyawan->jenis_kelamin == 'P' ? 'Perempuan' : '-') }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Tempat Lahir</p>
                    <p class="text-sm font-semibold text-slate-800">{{ $karyawan->tempat_lahir ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Tanggal Lahir</p>
                    <p class="text-sm font-semibold text-slate-800">{{ optional($karyawan->tanggal_lahir)->format('d F Y') ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Agama</p>
                    <p class="text-sm font-semibold text-slate-800">{{ $karyawan->agama ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Status Pernikahan</p>
                    <p class="text-sm font-semibold text-slate-800">{{ $karyawan->status_pernikahan ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Nama Ibu Kandung</p>
                    <p class="text-sm font-semibold text-slate-800">{{ $karyawan->nama_ibu_kandung ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Pendidikan Terakhir</p>
                    <p class="text-sm font-semibold text-slate-800">
                        @if($documentIjazah && $karyawan->jenjang_pendidikan)
                            <a href="{{ route('files.legal', [$documentIjazah->id, 'preview']) }}" target="_blank" rel="noopener" class="text-emerald-700 hover:underline">{{ $karyawan->jenjang_pendidikan }} @if($karyawan->jurusan) - {{ $karyawan->jurusan }} @endif <span class="material-symbols-outlined align-middle text-sm">open_in_new</span></a>
                        @else
                            {{ $karyawan->jenjang_pendidikan ?? '-' }} @if($karyawan->jurusan) - {{ $karyawan->jurusan }} @endif
                        @endif
                    </p>
                </div>
            </div>
        </div>

        {{-- KONTAK & ALAMAT (5) --}}
        <div class="lg:col-span-5 bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden h-full flex flex-col">
            <div class="bg-blue-50 border-b border-blue-100 px-5 py-3 flex items-center gap-2">
                <span class="material-symbols-outlined text-blue-700 text-[20px]">contact_phone</span>
                <h3 class="font-bold text-slate-800 font-['Plus_Jakarta_Sans'] text-sm">Kontak & Alamat</h3>
            </div>
            <div class="p-5 space-y-4 flex-1">
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Email</p>
                    <p class="text-sm font-semibold text-slate-800 break-all">{{ $karyawan->email ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">No. Handphone</p>
                    <p class="text-sm font-semibold text-slate-800">{{ $karyawan->no_telp ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Alamat Lengkap</p>
                    <p class="text-sm text-slate-700 leading-relaxed break-words whitespace-pre-wrap">{{ $karyawan->alamat ?? '-' }}</p>
                </div>
            </div>
        </div>

    </div>

    {{-- ========================================================= --}}
    {{-- TAB 2: JABATAN & PENEMPATAN                               --}}
    {{-- ========================================================= --}}
    <div id="tab-jabatan" class="tab-content hidden grid grid-cols-1 lg:grid-cols-12 gap-4 items-stretch">

        {{-- PENEMPATAN & JABATAN (7) --}}
        <div class="lg:col-span-7 bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden h-full flex flex-col">
            <div class="bg-purple-50 border-b border-purple-100 px-5 py-3 flex items-center gap-2">
                <span class="material-symbols-outlined text-purple-700 text-[20px]">corporate_fare</span>
                <h3 class="font-bold text-slate-800 font-['Plus_Jakarta_Sans'] text-sm">Penempatan & Posisi</h3>
            </div>
            <div class="p-5">
                @if($karyawan->tipe_jabatan === 'Pengurus')
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4">
                        <div class="sm:col-span-2">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Posisi Pengurus</p>
                            <p class="text-sm font-semibold text-purple-700 bg-purple-50 inline-block px-2.5 py-1 rounded-md border border-purple-100">
                                {{ $karyawan->direktorat }}
                            </p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Golongan</p>
                            <p class="text-sm font-semibold text-slate-800">
                                @if($karyawan->golongan)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-amber-50 text-amber-700 border border-amber-100 text-xs font-bold">
                                        <span class="material-symbols-outlined text-[14px]">military_tech</span>
                                        {{ $karyawan->golongan->nama_golongan }}
                                    </span>
                                @else
                                    -
                                @endif
                            </p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Status</p>
                            <p class="text-sm font-semibold text-slate-800">
                                @if($karyawan->status_karyawan === 'Organik')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-100 text-xs font-bold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Organik
                                    </span>
                                @elseif($karyawan->status_karyawan === 'PKWT')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-blue-50 text-blue-700 border border-blue-100 text-xs font-bold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                        PKWT
                                    </span>
                                @elseif($karyawan->status_karyawan === 'OS')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-amber-50 text-amber-700 border border-amber-100 text-xs font-bold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                        Outsourcing
                                    </span>
                                @else
                                    -
                                @endif
                            </p>
                        </div>
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4">
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Divisi</p>
                            @if($karyawan->unitKerja && $karyawan->unitKerja->divisi)
                                <span @class([
                                    'text-xs font-bold px-2.5 py-1 rounded-md border inline-block',
                                    'text-purple-700 bg-purple-50 border-purple-100' => $karyawan->unitKerja->divisi->nama_divisi === 'Bisnis',
                                    'text-blue-700 bg-blue-50 border-blue-100'       => $karyawan->unitKerja->divisi->nama_divisi === 'Non Bisnis',
                                    'text-slate-700 bg-slate-50 border-slate-200'    => !in_array($karyawan->unitKerja->divisi->nama_divisi, ['Bisnis', 'Non Bisnis']),
                                ])>
                                    {{ $karyawan->unitKerja->divisi->nama_divisi }}
                                </span>
                            @else
                                <p class="text-sm font-semibold text-slate-800">-</p>
                            @endif
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Golongan</p>
                            <p class="text-sm font-semibold text-slate-800">
                                @if($karyawan->golongan)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-amber-50 text-amber-700 border border-amber-100 text-xs font-bold">
                                        <span class="material-symbols-outlined text-[14px]">military_tech</span>
                                        {{ $karyawan->golongan->nama_golongan }}
                                    </span>
                                @else
                                    -
                                @endif
                            </p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Unit Kerja</p>
                            <p class="text-sm font-semibold text-slate-800">{{ $karyawan->unitKerja->nama_unit ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Posisi / Seksi</p>
                            <p class="text-sm font-semibold text-slate-800">{{ $karyawan->posisi->nama_posisi ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Status</p>
                            <p class="text-sm font-semibold text-slate-800">
                                @if($karyawan->status_karyawan === 'Organik')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-100 text-xs font-bold">
                                        Organik
                                    </span>
                                @elseif($karyawan->status_karyawan === 'PKWT')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-blue-50 text-blue-700 border border-blue-100 text-xs font-bold">
                                        PKWT
                                    </span>
                                @elseif($karyawan->status_karyawan === 'OS')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-amber-50 text-amber-700 border border-amber-100 text-xs font-bold">
                                        Outsourcing
                                    </span>
                                @else
                                    -
                                @endif
                            </p>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        {{-- RIWAYAT KEPEGAWAIAN (5) --}}
        <div class="lg:col-span-5 bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden h-full flex flex-col">
            <div class="bg-indigo-50 border-b border-indigo-100 px-5 py-3 flex items-center gap-2">
                <span class="material-symbols-outlined text-indigo-700 text-[20px]">event_note</span>
                <h3 class="font-bold text-slate-800 font-['Plus_Jakarta_Sans'] text-sm">Riwayat Kepegawaian (TMT)</h3>
            </div>
            <div class="p-5">
                @if($karyawan->status_karyawan === 'Organik')
                    <div class="space-y-3">
                        <div class="p-3 rounded-lg bg-emerald-50/60 border border-emerald-100">
                            <p class="text-[10px] font-bold text-emerald-700 uppercase tracking-wider mb-1">TMT Masuk Kerja</p>
                            <p class="text-sm font-bold text-slate-800">{{ optional($karyawan->tmt_masuk)->format('d F Y') ?? '-' }}</p>
                        </div>
                        <div class="p-3 rounded-lg bg-emerald-50/60 border border-emerald-100">
                            <p class="text-[10px] font-bold text-emerald-700 uppercase tracking-wider mb-1">TMT Organik</p>
                            <p class="text-sm font-bold text-slate-800">{{ optional($karyawan->tmt_organik)->format('d F Y') ?? '-' }}</p>
                        </div>
                        <div class="p-3 rounded-lg bg-emerald-50/60 border border-emerald-100">
                            <p class="text-[10px] font-bold text-emerald-700 uppercase tracking-wider mb-1">TMT Pensiun</p>
                            <p class="text-sm font-bold text-slate-800">{{ optional($karyawan->tmt_pensiun)->format('d F Y') ?? '-' }}</p>
                        </div>
                    </div>
                @elseif($karyawan->status_karyawan === 'PKWT' || $karyawan->status_karyawan === 'OS')
                    <div class="space-y-3">
                        <div class="p-3 rounded-lg bg-blue-50/60 border border-blue-100">
                            <p class="text-[10px] font-bold text-blue-700 uppercase tracking-wider mb-1">TMT Kontrak</p>
                            <p class="text-sm font-bold text-slate-800">{{ optional($karyawan->tmt_kontrak)->format('d F Y') ?? '-' }}</p>
                        </div>
                        <div class="p-3 rounded-lg bg-blue-50/60 border border-blue-100">
                            <p class="text-[10px] font-bold text-blue-700 uppercase tracking-wider mb-1">TMT Habis Kontrak</p>
                            <p class="text-sm font-bold text-slate-800">{{ optional($karyawan->tmt_habis_kontrak)->format('d F Y') ?? '-' }}</p>
                        </div>
                    </div>
                @else
                    <p class="text-sm text-slate-500 text-center py-3">Data TMT belum diisi.</p>
                @endif
            </div>
        </div>

    </div>

    {{-- ========================================================= --}}
    {{-- TAB 3: LEGALITAS & AKUN                                   --}}
    {{-- ========================================================= --}}
    <div id="tab-legalitas" class="tab-content hidden grid grid-cols-1 lg:grid-cols-12 gap-4 items-stretch">

        {{-- ASURANSI & BANK (7) --}}
        <div class="lg:col-span-7 bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden h-full flex flex-col">
            <div class="bg-amber-50 border-b border-amber-100 px-5 py-3 flex items-center gap-2">
                <span class="material-symbols-outlined text-amber-700 text-[20px]">account_balance</span>
                <h3 class="font-bold text-slate-800 font-['Plus_Jakarta_Sans'] text-sm">Asuransi & Rekening Bank</h3>
            </div>
            <div class="p-5 grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4">
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">BPJS Ketenagakerjaan</p>
                    <p class="text-sm font-semibold font-mono">
                        @if($documentBpjsTk && $karyawan->no_bpjs_tk)
                            <a href="{{ route('files.legal', [$documentBpjsTk->id, 'preview']) }}" target="_blank" rel="noopener" class="text-emerald-700 hover:underline">{{ $karyawan->no_bpjs_tk }} <span class="material-symbols-outlined align-middle text-sm">open_in_new</span></a>
                        @else
                            <span class="text-slate-800">{{ $karyawan->no_bpjs_tk ?? '-' }}</span>
                        @endif
                    </p>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">BPJS Kesehatan</p>
                    <p class="text-sm font-semibold font-mono">
                        @if($documentBpjsKesehatan && $karyawan->no_bpjs_kesehatan)
                            <a href="{{ route('files.legal', [$documentBpjsKesehatan->id, 'preview']) }}" target="_blank" rel="noopener" class="text-emerald-700 hover:underline">{{ $karyawan->no_bpjs_kesehatan }} <span class="material-symbols-outlined align-middle text-sm">open_in_new</span></a>
                        @else
                            <span class="text-slate-800">{{ $karyawan->no_bpjs_kesehatan ?? '-' }}</span>
                        @endif
                    </p>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Nama Bank</p>
                    <p class="text-sm font-semibold text-slate-800">{{ $karyawan->nama_bank ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">No. Rekening</p>
                    <p class="text-sm font-semibold text-slate-800 font-mono">{{ $karyawan->nomor_rekening ?? '-' }}</p>
                </div>
            </div>
        </div>

        {{-- INFORMASI AKUN (5) --}}
        <div class="lg:col-span-5 bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden h-full flex flex-col">
            <div class="bg-slate-50 border-b border-slate-200 px-5 py-3 flex items-center gap-2">
                <span class="material-symbols-outlined text-slate-600 text-[20px]">manage_accounts</span>
                <h3 class="font-bold text-slate-800 font-['Plus_Jakarta_Sans'] text-sm">Informasi Akun</h3>
            </div>
            <div class="p-5">
                <div class="flex items-start gap-3 mb-4">
                    <div class="w-10 h-10 rounded-lg {{ $karyawan->user ? 'bg-emerald-100' : 'bg-amber-100' }} flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined {{ $karyawan->user ? 'text-emerald-700' : 'text-amber-700' }} text-[20px]">
                            {{ $karyawan->user ? 'check_circle' : 'pending' }}
                        </span>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Status Akun</p>
                        @if($karyawan->user)
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold border border-emerald-100 mt-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Sudah Dibuat
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 text-xs font-semibold border border-amber-100 mt-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Belum Dibuat
                            </span>
                        @endif
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-100">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Email Login</p>
                    <p class="text-sm font-semibold text-slate-800 break-all">{{ $karyawan->user->email ?? '-' }}</p>
                </div>
            </div>
        </div>

    </div>

    {{-- ========================================================= --}}
    {{-- TAB 4: DOKUMEN --}}
    <div id="tab-dokumen" class="tab-content hidden flex flex-col gap-4">
        @php
            $dokumenPribadi = $documents->where('kategori', 'Pribadi');
            $dokumenAdministrasi = $documents->reject(fn ($document) => $document->kategori === 'Pribadi');
        @endphp

        <div class="overflow-hidden rounded-xl border border-blue-200 bg-white shadow-sm">
            <div class="flex flex-col gap-3 border-b border-blue-100 bg-blue-50/60 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h3 class="font-bold text-slate-900">Dokumen Pribadi</h3>
                    <p class="mt-1 text-sm text-slate-500">Dokumen identitas dan kepemilikan pribadi karyawan, seperti KTP, KK, BPJS, NPWP, dan ijazah.</p>
                </div>
                <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-bold text-blue-700">{{ $dokumenPribadi->count() }} dokumen</span>
            </div>
            @if($dokumenPribadi->isEmpty())
                <p class="px-5 py-8 text-center text-sm text-slate-500">Belum ada dokumen pribadi yang diunggah.</p>
            @else
                <div class="divide-y divide-slate-100">
                    @foreach($dokumenPribadi as $document)
                        <div class="flex flex-col gap-2 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex min-w-0 items-center gap-3">
                                <span class="material-symbols-outlined text-xl text-blue-700">person</span>
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-slate-800">{{ $document->jenis_dokumen }}</p>
                                    <p class="mt-0.5 truncate text-xs text-slate-500">{{ $document->file_name ?? 'File dokumen' }}</p>
                                </div>
                            </div>
                            <a href="{{ route('files.legal', [$document->id, 'preview']) }}" target="_blank" rel="noopener" class="inline-flex min-h-9 items-center justify-center gap-1.5 self-start rounded-lg border border-blue-200 bg-blue-50 px-3 py-2 text-xs font-bold text-blue-700 hover:bg-blue-100 sm:self-auto">
                                <span class="material-symbols-outlined text-base">visibility</span> Preview
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="overflow-hidden rounded-xl border border-purple-200 bg-white shadow-sm">
            <div class="flex flex-col gap-3 border-b border-purple-100 bg-purple-50/60 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h3 class="font-bold text-slate-900">Dokumen Administrasi Kepegawaian</h3>
                    <p class="mt-1 text-sm text-slate-500">Dokumen resmi yang dikelola HR, seperti kontrak kerja, perjanjian, SK pengangkatan, dan surat kepegawaian lainnya.</p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="rounded-full bg-purple-100 px-3 py-1 text-xs font-bold text-purple-700">{{ $dokumenAdministrasi->count() }} dokumen</span>
                    <a href="{{ route('hr.karyawan.dokumen.index', $karyawan->id) }}" class="inline-flex items-center gap-1 rounded-lg bg-purple-700 px-3 py-2 text-xs font-bold text-white hover:bg-purple-800">
                        <span class="material-symbols-outlined text-sm">folder_managed</span> Kelola
                    </a>
                </div>
            </div>
            @if($dokumenAdministrasi->isEmpty())
                <p class="px-5 py-8 text-center text-sm text-slate-500">Belum ada dokumen administrasi kepegawaian.</p>
            @else
                <div class="divide-y divide-slate-100">
                    @foreach($dokumenAdministrasi as $document)
                        <div class="flex flex-col gap-2 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex min-w-0 items-center gap-3">
                                <span class="material-symbols-outlined text-xl text-purple-700">work</span>
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-slate-800">{{ $document->jenis_dokumen }}</p>
                                    <p class="mt-0.5 truncate text-xs text-slate-500">{{ $document->file_name ?? 'File dokumen' }}</p>
                                </div>
                            </div>
                            <a href="{{ route('files.legal', [$document->id, 'preview']) }}" target="_blank" rel="noopener" class="inline-flex min-h-9 items-center justify-center gap-1.5 self-start rounded-lg border border-purple-200 bg-purple-50 px-3 py-2 text-xs font-bold text-purple-700 hover:bg-purple-100 sm:self-auto">
                                <span class="material-symbols-outlined text-base">visibility</span> Preview
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>

{{-- ========================================================= --}}
{{-- MODAL PREVIEW UTJ                                         --}}
{{-- ========================================================= --}}
<div class="modal opacity-0 pointer-events-none fixed inset-0 z-[100] flex items-center justify-center bg-black/70 backdrop-blur-sm p-2 sm:p-4" id="modal-preview-utj">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-5xl max-h-[96dvh] overflow-hidden flex flex-col transform transition-all m-auto">
        <div class="bg-[#063826] px-3 sm:px-6 py-3 sm:py-4 border-b border-emerald-950 flex justify-between items-center gap-3 shrink-0">
            <div class="flex items-center gap-2 text-white">
                <span class="material-symbols-outlined">picture_as_pdf</span>
                <h3 class="font-['Plus_Jakarta_Sans'] font-bold text-lg" id="preview-utj-title">Preview UTJ</h3>
            </div>
            <button type="button" onclick="closePreviewUtj()" class="text-emerald-200 hover:text-white"><span class="material-symbols-outlined">close</span></button>
        </div>
        <iframe id="preview-utj-frame" class="block w-full flex-1 min-h-0" style="height: 78dvh; border: none;" src=""></iframe>
        <div class="px-3 sm:px-6 py-3 bg-slate-50 border-t border-slate-200 flex justify-end gap-2 shrink-0">
            <a id="preview-utj-download" href="" download class="px-4 py-2 rounded-lg bg-[#0b5e35] text-white font-medium hover:bg-[#004424] inline-flex items-center gap-1.5 text-sm">
                <span class="material-symbols-outlined text-[18px]">download</span>
                Download
            </a>
        </div>
    </div>
</div>

{{-- MODAL HAPUS --}}
<div class="modal opacity-0 pointer-events-none fixed inset-0 z-[100] flex items-center justify-center bg-black/50 backdrop-blur-sm" id="modal-hapus">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm overflow-hidden text-center">
        <div class="p-6">
            <div class="w-16 h-16 rounded-full bg-red-50 flex items-center justify-center mx-auto mb-4 border-[6px] border-red-100">
                <span class="material-symbols-outlined text-red-600 text-3xl">delete_forever</span>
            </div>
            <h3 class="font-['Plus_Jakarta_Sans'] font-bold text-xl text-slate-900 mb-2">Hapus Pegawai?</h3>
            <p class="text-sm text-slate-500 mb-6">Yakin ingin menghapus <b>{{ $karyawan->nama_lengkap }}</b> beserta akun login-nya?</p>
            <div class="flex items-center justify-center gap-3">
                <button type="button" onclick="toggleModal('modal-hapus')" class="px-4 py-2.5 w-full rounded-lg bg-slate-100 text-slate-700 font-bold hover:bg-slate-200">Batal</button>
                <form action="{{ route('hr.karyawan.destroy', $karyawan->id) }}" method="POST" class="w-full">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2.5 w-full rounded-lg bg-red-600 text-white font-bold hover:bg-red-700">Ya, Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function switchTab(tabName, element) {
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.classList.remove('text-[#0b5e35]', 'border-[#0b5e35]', 'font-bold');
            btn.classList.add('text-slate-500', 'border-transparent', 'font-medium');
        });

        element.classList.remove('text-slate-500', 'border-transparent', 'font-medium');
        element.classList.add('text-[#0b5e35]', 'border-[#0b5e35]', 'font-bold');

        document.querySelectorAll('.tab-content').forEach(content => {
            content.classList.add('hidden');
        });

        document.getElementById('tab-' + tabName).classList.remove('hidden');
    }

    // Preview UTJ
    function previewUtj(url, fileName) {
        document.getElementById('preview-utj-title').textContent = fileName || 'Preview UTJ';
        document.getElementById('preview-utj-frame').src = url;
        document.getElementById('preview-utj-download').href = url;
        document.getElementById('preview-utj-download').setAttribute('download', fileName || 'utj.pdf');
        toggleModal('modal-preview-utj');
    }

    function closePreviewUtj() {
        document.getElementById('preview-utj-frame').src = '';
        toggleModal('modal-preview-utj');
    }

</script>
@endpush