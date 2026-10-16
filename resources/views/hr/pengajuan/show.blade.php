@extends('layouts.hr')

@section('title', 'Detail Pengajuan - HRIS')
@section('header_title', 'Pengajuan')
@section('header_subtitle', 'Detail & Approval')

@section('content')

@php
    $badgeJenis  = $pengajuan->badge_jenis;
    $badgeStatus = $pengajuan->badge_status;
@endphp

<div class="w-full max-w-4xl mx-auto flex flex-col gap-5">

    {{-- Header --}}
    <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200 flex items-center justify-between">
        <a href="{{ route('hr.pengajuan.index') }}" class="inline-flex items-center gap-1 text-sm font-bold text-slate-600 hover:text-[#0b5e35]">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span>
            Kembali
        </a>
        <div class="flex gap-2">
            <span class="px-3 py-1 text-xs font-bold rounded {{ $badgeJenis['class'] }}">{{ $badgeJenis['label'] }}</span>
            <span class="px-3 py-1 text-xs font-bold rounded {{ $badgeStatus['class'] }}">{{ $badgeStatus['label'] }}</span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

        {{-- KIRI: Info Pengajuan --}}
        <div class="lg:col-span-2 flex flex-col gap-5">

            {{-- Data Pengajuan --}}
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <h3 class="font-bold text-slate-800 text-lg mb-4 border-b border-slate-100 pb-3">Data Pengajuan</h3>

                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <div class="text-xs text-slate-500 font-bold uppercase tracking-wider mb-1">Tanggal Mulai</div>
                        <div class="text-sm font-bold text-slate-800">{{ $pengajuan->tanggal_mulai->translatedFormat('l, d F Y') }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-slate-500 font-bold uppercase tracking-wider mb-1">Tanggal Selesai</div>
                        <div class="text-sm font-bold text-slate-800">{{ $pengajuan->tanggal_selesai->translatedFormat('l, d F Y') }}</div>
                    </div>
                </div>

                <div class="mb-4">
                    <div class="text-xs text-slate-500 font-bold uppercase tracking-wider mb-1">Durasi</div>
                    <div class="text-sm font-bold text-slate-800">{{ $pengajuan->durasi_hari }} hari</div>
                </div>

                <div>
                    <div class="text-xs text-slate-500 font-bold uppercase tracking-wider mb-1">Alasan Karyawan</div>
                    <div class="p-4 rounded-lg bg-slate-50 border border-slate-200 text-sm text-slate-700 leading-relaxed whitespace-pre-line mt-1">
                        {{ $pengajuan->alasan }}
                    </div>
                </div>
            </div>

            {{-- Lampiran --}}
            @if($pengajuan->lampiran_url)
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                    <h3 class="font-bold text-slate-800 text-lg mb-4 border-b border-slate-100 pb-3">Lampiran</h3>

                    @php
                        $ext = strtolower(pathinfo($pengajuan->lampiran, PATHINFO_EXTENSION));
                    @endphp

                    @if(in_array($ext, ['jpg', 'jpeg', 'png']))
                        <a href="{{ $pengajuan->lampiran_url }}" target="_blank">
                            <img src="{{ $pengajuan->lampiran_url }}" alt="Lampiran"
                                class="rounded-xl max-w-md border-2 border-slate-200 hover:border-[#0b5e35] transition-colors cursor-pointer">
                        </a>
                        <p class="text-xs text-slate-500 mt-2">Klik gambar untuk memperbesar.</p>
                    @else
                        <a href="{{ $pengajuan->lampiran_url }}" target="_blank"
                            class="inline-flex items-center gap-2 px-4 py-3 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold transition-colors">
                            <span class="material-symbols-outlined">description</span>
                            Buka Lampiran ({{ strtoupper($ext) }})
                        </a>
                    @endif
                </div>
            @endif

            {{-- Catatan HR --}}
            @if($pengajuan->catatan_hr)
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                    <h3 class="font-bold text-slate-800 text-lg mb-3 border-b border-slate-100 pb-3">Catatan HR</h3>
                    <div class="p-4 rounded-lg bg-slate-50 border border-slate-200 text-sm text-slate-700 whitespace-pre-line">
                        {{ $pengajuan->catatan_hr }}
                    </div>
                    @if($pengajuan->approver)
                        <div class="text-xs text-slate-500 mt-2">
                            Diproses oleh <span class="font-bold">{{ $pengajuan->approver->name }}</span>
                            pada {{ $pengajuan->approved_at->translatedFormat('d M Y H:i') }}
                        </div>
                    @endif
                </div>
            @endif

        </div>

        {{-- KANAN: Data Karyawan + Aksi --}}
        <div class="lg:col-span-1 flex flex-col gap-5">

            {{-- Data Karyawan --}}
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <h3 class="font-bold text-slate-800 text-base mb-4">Karyawan</h3>
                <div class="flex flex-col items-center text-center gap-3">
                    <div class="w-16 h-16 rounded-full bg-emerald-100 flex items-center justify-center text-[#0b5e35] font-bold text-2xl border-2 border-emerald-200">
                        {{ strtoupper(substr($pengajuan->karyawan->nama_lengkap ?? '?', 0, 1)) }}
                    </div>
                    <div>
                        <div class="font-bold text-slate-800">{{ $pengajuan->karyawan->nama_lengkap ?? '-' }}</div>
                        <div class="text-xs font-mono text-slate-500">{{ $pengajuan->karyawan->nik ?? '-' }}</div>
                    </div>
                </div>

                <div class="border-t border-slate-100 mt-4 pt-4 flex flex-col gap-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-slate-500">Unit Kerja</span>
                        <span class="font-bold text-slate-800 text-right">{{ $pengajuan->karyawan->unitKerja->nama_unit ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Posisi</span>
                        <span class="font-bold text-slate-800 text-right">{{ $pengajuan->karyawan->posisi->nama_posisi ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Email</span>
                        <span class="font-bold text-slate-800 text-right break-all">{{ $pengajuan->karyawan->email ?? '-' }}</span>
                    </div>
                </div>
            </div>

            {{-- Aksi Approval --}}
            @if($pengajuan->status === 'menunggu')
                <div class="bg-white rounded-xl shadow-sm border-2 border-[#0b5e35] p-6">
                    <h3 class="font-bold text-slate-800 text-base mb-4">Keputusan HR</h3>

                    {{-- Setujui --}}
                    <form method="POST" action="{{ route('hr.pengajuan.approve', $pengajuan->id) }}" class="mb-4">
                        @csrf
                        <label class="block text-xs font-bold text-slate-600 mb-1">Catatan (opsional)</label>
                        <textarea name="catatan_hr" rows="2" maxlength="500"
                            class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:ring-2 focus:ring-emerald-500 outline-none text-sm resize-none mb-2"
                            placeholder="Contoh: Disetujui, semoga lekas sembuh."></textarea>
                        <button type="submit"
                            onclick="return confirm('Setujui pengajuan ini?');"
                            class="w-full h-11 flex items-center justify-center gap-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold shadow-sm transition-colors">
                            <span class="material-symbols-outlined text-[20px]">check_circle</span>
                            Setujui
                        </button>
                    </form>

                    <hr class="border-slate-100 my-4">

                    {{-- Tolak --}}
                    <form method="POST" action="{{ route('hr.pengajuan.reject', $pengajuan->id) }}">
                        @csrf
                        <label class="block text-xs font-bold text-red-600 mb-1">Alasan Penolakan <span class="text-red-500">*</span></label>
                        <textarea name="catatan_hr" rows="2" maxlength="500" required
                            class="w-full px-3 py-2 rounded-lg border border-red-300 focus:ring-2 focus:ring-red-500 outline-none text-sm resize-none mb-2"
                            placeholder="Contoh: Tanggal bentrok dengan jadwal shift."></textarea>
                        <button type="submit"
                            onclick="return confirm('Tolak pengajuan ini?');"
                            class="w-full h-11 flex items-center justify-center gap-2 rounded-lg bg-red-500 hover:bg-red-600 text-white font-bold shadow-sm transition-colors">
                            <span class="material-symbols-outlined text-[20px]">cancel</span>
                            Tolak
                        </button>
                    </form>
                </div>
            @else
                <div class="bg-slate-50 rounded-xl border border-slate-200 p-6 text-center">
                    <span class="material-symbols-outlined text-4xl text-slate-400">info</span>
                    <p class="text-sm text-slate-600 mt-2 font-medium">
                        Pengajuan ini sudah <span class="font-bold">{{ $pengajuan->status }}</span>.
                    </p>
                </div>
            @endif

        </div>
    </div>

</div>

@endsection