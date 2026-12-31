@extends('layouts.karyawan')

@section('title', 'Detail Pengajuan - Portal Karyawan')
@section('header_title', 'Detail Pengajuan')
@section('header_subtitle', 'Informasi lengkap pengajuan izin, sakit, atau cuti Anda.')

@section('header_actions')
    <a href="{{ route('karyawan.pengajuan.index') }}" class="inline-flex min-h-10 items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-emerald-200 hover:bg-emerald-50 hover:text-emerald-800">
        <span class="material-symbols-outlined text-lg">arrow_back</span>Kembali ke pengajuan
    </a>
@endsection

@section('content')
@php
    $badgeJenis = $pengajuan->badge_jenis;
    $badgeStatus = $pengajuan->badge_status;
    $jenisIcon = $pengajuan->jenis === 'izin' ? 'event_available' : ($pengajuan->jenis === 'sakit' ? 'sick' : 'beach_access');
@endphp

<div class="w-full max-w-5xl mx-auto flex flex-col gap-4 pb-8">
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-4 sm:px-5 py-3 bg-slate-50/70 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <span class="material-symbols-outlined text-xl text-slate-500">{{ $jenisIcon }}</span>
                <h2 class="text-sm font-bold text-slate-800">Informasi Pengajuan</h2>
            </div>
            <span class="inline-flex px-2.5 py-1 text-[10px] uppercase tracking-wider font-bold rounded-full border {{ $badgeStatus['class'] }}">{{ $badgeStatus['label'] }}</span>
        </div>
        <div class="p-4 sm:p-5 grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="md:col-span-2 flex flex-wrap items-center gap-2">
                <span class="text-[10px] text-slate-500 font-bold uppercase tracking-wider">Jenis Pengajuan</span>
                <span class="inline-flex px-2.5 py-1 text-xs font-bold rounded-md border {{ $badgeJenis['class'] }}">{{ $badgeJenis['label'] }}</span>
                <span class="text-xs text-slate-500">{{ $pengajuan->durasi_hari }} hari</span>
            </div>
            <div class="rounded-lg border border-slate-200 p-3">
                <div class="text-[10px] uppercase tracking-wider text-slate-500 font-bold mb-1">Tanggal Mulai</div>
                <div class="text-sm font-bold text-slate-800">{{ $pengajuan->tanggal_mulai->translatedFormat('d M Y') }}</div>
            </div>
            <div class="rounded-lg border border-slate-200 p-3">
                <div class="text-[10px] uppercase tracking-wider text-slate-500 font-bold mb-1">Tanggal Selesai</div>
                <div class="text-sm font-bold text-slate-800">{{ $pengajuan->tanggal_selesai->translatedFormat('d M Y') }}</div>
            </div>
            <div class="md:col-span-2">
                <div class="text-[10px] uppercase tracking-wider text-slate-500 font-bold mb-2">Alasan Pengajuan</div>
                <div class="rounded-lg bg-slate-50 border border-slate-200 p-4 text-sm leading-relaxed text-slate-700 whitespace-pre-line">{{ $pengajuan->alasan }}</div>
            </div>
            @if($pengajuan->lampiran_url)
                <div class="md:col-span-2">
                    <div class="text-[10px] uppercase tracking-wider text-slate-500 font-bold mb-2">Bukti Lampiran</div>
                    <a href="{{ $pengajuan->lampiran_url }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm font-semibold text-slate-700 hover:border-emerald-300 hover:bg-emerald-50 hover:text-[#0b5e35] transition">
                        <span class="material-symbols-outlined text-lg">attach_file</span>Lihat lampiran<span class="material-symbols-outlined text-base">open_in_new</span>
                    </a>
                </div>
            @endif
            <div class="md:col-span-2 border-t border-slate-100 pt-4 grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                <div><span class="text-slate-500">Diajukan pada</span><div class="font-semibold text-slate-800 mt-1">{{ $pengajuan->created_at->translatedFormat('d M Y, H:i') }}</div></div>
                <div><span class="text-slate-500">Diproses pada</span><div class="font-semibold text-slate-800 mt-1">{{ $pengajuan->approved_at ? $pengajuan->approved_at->translatedFormat('d M Y, H:i') : 'Belum diproses' }}</div></div>
            </div>
        </div>
    </div>

    @if($pengajuan->catatan_hr)
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-4 py-3 border-b border-slate-100 bg-slate-50/70">
                <h3 class="text-sm font-bold text-slate-800">Catatan HR</h3>
            </div>
            <div class="p-4 text-sm text-slate-700 whitespace-pre-line">{{ $pengajuan->catatan_hr }}</div>
        </div>
    @endif

    @if($pengajuan->status === 'menunggu')
        <div class="rounded-xl border border-blue-200 bg-blue-50 px-4 py-3 flex items-start gap-2.5">
            <span class="material-symbols-outlined text-blue-600">info</span>
            <p class="text-sm text-blue-800">Pengajuan Anda sedang menunggu pemeriksaan dan keputusan Admin HR.</p>
        </div>
    @elseif($pengajuan->status === 'disetujui')
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 flex items-start gap-2.5">
            <span class="material-symbols-outlined text-emerald-600">check_circle</span>
            <p class="text-sm text-emerald-800">Pengajuan Anda telah disetujui.</p>
        </div>
    @else
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 flex items-start gap-2.5">
            <span class="material-symbols-outlined text-red-600">info</span>
            <p class="text-sm text-red-800">Pengajuan Anda ditolak. Silakan periksa catatan HR untuk mengetahui alasannya.</p>
        </div>
    @endif

    @if($pengajuan->status === 'menunggu')
        <div class="flex justify-end">
            <form method="POST" action="{{ route('karyawan.pengajuan.destroy', $pengajuan->id) }}"
                data-confirm="Batalkan pengajuan ini? Data pengajuan dan lampirannya akan dihapus."
                data-confirm-type="danger"
                data-confirm-title="Batalkan Pengajuan"
                data-confirm-text="Ya, Batalkan">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-red-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-red-700 transition">
                    <span class="material-symbols-outlined text-lg">delete</span>Batalkan Pengajuan
                </button>
            </form>
        </div>
    @endif
</div>
@endsection