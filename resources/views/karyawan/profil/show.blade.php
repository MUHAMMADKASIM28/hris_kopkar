@extends('layouts.karyawan')
@section('title', 'Profil Saya')
@section('header_title', 'Profil Saya')
@section('header_subtitle', 'Ringkasan data pribadi dan kepegawaian')
@section('content')
<div class="mx-auto w-full max-w-6xl space-y-5">
    @if(session('success'))<div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>@endif
    <section class="overflow-hidden rounded-2xl border border-emerald-900/10 bg-gradient-to-br from-[#063826] via-[#0b5e35] to-[#128052] p-5 text-white shadow-sm sm:p-7">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
            <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl border border-white/20 bg-white/10 text-2xl font-bold">{{ strtoupper(substr($karyawan->nama_lengkap ?: 'K', 0, 1)) }}</div>
            <div class="min-w-0 flex-1"><p class="text-xs font-semibold uppercase tracking-[0.16em] text-emerald-100">Profil karyawan</p><h1 class="mt-1 break-words font-['Plus_Jakarta_Sans'] text-xl font-bold sm:text-2xl">{{ $karyawan->nama_lengkap }}</h1><p class="mt-1 text-sm text-emerald-100">NIK {{ $karyawan->nik ?: '—' }} · {{ $karyawan->status_karyawan ?: 'Status belum diatur' }}</p></div>
            <a href="{{ route('karyawan.profil.edit') }}" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-bold text-[#0b5e35]"><span class="material-symbols-outlined">edit</span>Edit profil</a>
        </div>
    </section>
    <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="mb-4 font-bold text-slate-900">Biodata & kontak</h2>
            <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                @foreach(['NIK KTP'=>$karyawan->nik_ktp,'Tempat lahir'=>$karyawan->tempat_lahir,'Tanggal lahir'=>$karyawan->tanggal_lahir?->format('d/m/Y'),'Jenis kelamin'=>$karyawan->jenis_kelamin === 'L' ? 'Laki-laki' : ($karyawan->jenis_kelamin === 'P' ? 'Perempuan' : null),'Agama'=>$karyawan->agama,'Status pernikahan'=>$karyawan->status_pernikahan,'Nama ibu kandung'=>$karyawan->nama_ibu_kandung,'Pendidikan'=>$karyawan->jenjang_pendidikan,'Jurusan'=>$karyawan->jurusan,'Nomor HP'=>$karyawan->no_telp,'Alamat'=>$karyawan->alamat] as $label=>$value)
                    @php
                        $documentType = match ($label) {
                            'NIK KTP' => 'KTP',
                            'Pendidikan' => 'Ijazah',
                            default => null,
                        };
                        $relatedDocument = $documentType ? $documents->firstWhere('jenis_dokumen', $documentType) : null;
                    @endphp
                    <div>
                        <dt class="text-xs text-slate-500">{{ $label }}</dt>
                        <dd class="mt-1 break-words text-sm font-semibold text-slate-800">
                            @if($value && $relatedDocument)
                                <a href="{{ route('files.legal', [$relatedDocument->id, 'preview']) }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1 text-emerald-700 underline decoration-emerald-300 underline-offset-2 transition hover:text-emerald-900" title="Buka file {{ $documentType }}">
                                    {{ $value }} <span class="material-symbols-outlined text-sm">open_in_new</span>
                                </a>
                            @else
                                {{ $value ?: '—' }}
                            @endif
                        </dd>
                    </div>
                @endforeach
            </dl>
        </section>
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="mb-4 font-bold text-slate-900">Penempatan & kepegawaian</h2>
            <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                @foreach(['Divisi'=>$karyawan->unitKerja->divisi->nama_divisi ?? null,'Unit kerja'=>$karyawan->unitKerja->nama_unit ?? null,'Posisi'=>$karyawan->posisi->nama_posisi ?? null,'Golongan'=>$karyawan->golongan->nama_golongan ?? null,'Tipe jabatan'=>$karyawan->tipe_jabatan,'Status karyawan'=>$karyawan->status_karyawan,'TMT masuk'=>$karyawan->tmt_masuk?->format('d/m/Y'),'TMT kontrak'=>$karyawan->tmt_kontrak?->format('d/m/Y'),'Akhir kontrak'=>$karyawan->tmt_habis_kontrak?->format('d/m/Y')] as $label=>$value)
                    <div><dt class="text-xs text-slate-500">{{ $label }}</dt><dd class="mt-1 break-words text-sm font-semibold text-slate-800">{{ $value ?: '—' }}</dd></div>
                @endforeach
            </dl>
        </section>
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="mb-4 font-bold text-slate-900">Data administrasi & rekening</h2>
            <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                @foreach(['BPJS Ketenagakerjaan'=>$karyawan->no_bpjs_tk,'BPJS Kesehatan'=>$karyawan->no_bpjs_kesehatan,'Nama bank'=>$karyawan->nama_bank,'Nomor rekening'=>$karyawan->nomor_rekening] as $label=>$value)
                    @php
                        $relatedDocument = in_array($label, ['BPJS Ketenagakerjaan', 'BPJS Kesehatan'], true)
                            ? $documents->firstWhere('jenis_dokumen', $label)
                            : null;
                    @endphp
                    <div>
                        <dt class="text-xs text-slate-500">{{ $label }}</dt>
                        <dd class="mt-1 break-words text-sm font-semibold text-slate-800">
                            @if($value && $relatedDocument)
                                <a href="{{ route('files.legal', [$relatedDocument->id, 'preview']) }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1 text-emerald-700 underline decoration-emerald-300 underline-offset-2 transition hover:text-emerald-900" title="Buka file {{ $label }}">
                                    {{ $value }} <span class="material-symbols-outlined text-sm">open_in_new</span>
                                </a>
                            @else
                                {{ $value ?: '—' }}
                            @endif
                        </dd>
                    </div>
                @endforeach
                <div class="sm:col-span-2"><dt class="text-xs text-slate-500">Email akun</dt><dd class="mt-1 break-all text-sm font-semibold text-slate-800">{{ auth()->user()->email }}</dd><a href="{{ route('akun.pengaturan') }}" class="mt-2 inline-flex text-xs font-semibold text-emerald-700">Pengaturan email & kata sandi</a></div>
            </dl>
        </section>
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <div><h2 class="font-bold text-slate-900">Dokumen Saya</h2><p class="mt-1 text-sm text-slate-500">Pilih dokumen untuk langsung membuka preview.</p></div>
            </div>
            <div class="mt-4 divide-y divide-slate-100">
                @forelse($documents as $document)
                    <a href="{{ route('files.legal', [$document->id, 'preview']) }}" target="_blank" rel="noopener" class="flex items-center justify-between gap-3 rounded-lg px-2 py-3 transition hover:bg-slate-50">
                        <span class="flex min-w-0 items-center gap-3"><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700"><span class="material-symbols-outlined">description</span></span><span class="min-w-0"><span class="block truncate text-sm font-semibold text-slate-800">{{ $document->jenis_dokumen }}</span><span class="mt-0.5 block truncate text-xs text-slate-500">{{ $document->file_name ?: 'File dokumen' }} · {{ $document->kategori }}</span></span></span>
                        <span class="material-symbols-outlined shrink-0 text-slate-400">open_in_new</span>
                    </a>
                @empty
                    <p class="py-5 text-center text-sm text-slate-500">Belum ada dokumen aktif.</p>
                @endforelse
            </div>
        </section>
    </div>
</div>
@endsection
