@extends('layouts.karyawan')

@section('title', 'Riwayat Pengajuan - Portal Karyawan')
@section('header_title', 'Pengajuan')
@section('header_subtitle', 'Riwayat Izin / Sakit / Cuti')

@section('content')
<div class="w-full flex flex-col gap-6 pb-10">

    {{-- Header + Filter --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="font-['Plus_Jakarta_Sans'] text-xl font-bold text-slate-800">Riwayat Pengajuan</h1>
                <p class="text-sm text-slate-500 mt-1">{{ $karyawan->nama_lengkap ?? Auth::user()->name }}</p>
            </div>
            <a href="{{ route('karyawan.pengajuan.create') }}"
                class="h-11 px-5 inline-flex items-center justify-center gap-2 rounded-lg bg-[#0b5e35] hover:bg-[#063826] text-white text-sm font-bold transition-colors">
                <span class="material-symbols-outlined text-[20px]">add</span>
                Ajukan Baru
            </a>
        </div>

        {{-- Filter --}}
        <form method="GET" class="flex flex-wrap items-center gap-2 mt-4">
            <select name="jenis" class="h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm font-medium text-slate-700 bg-white">
                <option value="">Semua Jenis</option>
                <option value="izin"  {{ $filterJenis == 'izin' ? 'selected' : '' }}>Izin</option>
                <option value="sakit" {{ $filterJenis == 'sakit' ? 'selected' : '' }}>Sakit</option>
                <option value="cuti"  {{ $filterJenis == 'cuti' ? 'selected' : '' }}>Cuti</option>
            </select>
            <select name="status" class="h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm font-medium text-slate-700 bg-white">
                <option value="">Semua Status</option>
                <option value="menunggu"  {{ $filterStatus == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                <option value="disetujui" {{ $filterStatus == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                <option value="ditolak"   {{ $filterStatus == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
            </select>
            <button type="submit" class="h-10 px-4 rounded-lg bg-slate-700 hover:bg-slate-800 text-white text-sm font-bold">Filter</button>
            @if($filterJenis || $filterStatus)
                <a href="{{ route('karyawan.pengajuan.index') }}" class="h-10 px-4 inline-flex items-center text-slate-500 text-sm hover:text-slate-800">Reset</a>
            @endif
        </form>

        {{-- Statistik --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-5">
            <div class="rounded-xl bg-slate-50 border border-slate-200 p-3">
                <div class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Total</div>
                <div class="text-xl font-bold text-slate-800 mt-1">{{ $statistik['total'] }}</div>
            </div>
            <div class="rounded-xl bg-amber-50 border border-amber-200 p-3">
                <div class="text-xs text-amber-600 font-semibold uppercase tracking-wider">Menunggu</div>
                <div class="text-xl font-bold text-amber-700 mt-1">{{ $statistik['menunggu'] }}</div>
            </div>
            <div class="rounded-xl bg-emerald-50 border border-emerald-200 p-3">
                <div class="text-xs text-emerald-600 font-semibold uppercase tracking-wider">Disetujui</div>
                <div class="text-xl font-bold text-emerald-700 mt-1">{{ $statistik['disetujui'] }}</div>
            </div>
            <div class="rounded-xl bg-red-50 border border-red-200 p-3">
                <div class="text-xs text-red-600 font-semibold uppercase tracking-wider">Ditolak</div>
                <div class="text-xl font-bold text-red-700 mt-1">{{ $statistik['ditolak'] }}</div>
            </div>
        </div>
    </div>

    {{-- List --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        @if($pengajuans->count() === 0)
            <div class="p-10 text-center">
                <span class="material-symbols-outlined text-5xl text-slate-300">inbox</span>
                <p class="mt-3 text-slate-500 font-medium">Belum ada pengajuan.</p>
                <a href="{{ route('karyawan.pengajuan.create') }}"
                    class="inline-block mt-4 px-5 py-2 bg-[#0b5e35] hover:bg-[#063826] text-white text-sm font-bold rounded-lg">
                    Ajukan Sekarang
                </a>
            </div>
        @else
            <div class="divide-y divide-slate-100">
                @foreach($pengajuans as $p)
                    @php
                        $badgeJenis  = $p->badge_jenis;
                        $badgeStatus = $p->badge_status;
                    @endphp
                    <a href="{{ route('karyawan.pengajuan.show', $p->id) }}" class="block p-5 hover:bg-slate-50 transition-colors">
                        <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                            <div class="flex-1 min-w-0">
                                <div class="flex flex-wrap items-center gap-2 mb-1">
                                    <span class="px-2 py-0.5 text-xs font-bold rounded {{ $badgeJenis['class'] }}">{{ $badgeJenis['label'] }}</span>
                                    <span class="px-2 py-0.5 text-xs font-bold rounded {{ $badgeStatus['class'] }}">{{ $badgeStatus['label'] }}</span>
                                    <span class="text-xs text-slate-400">·</span>
                                    <span class="text-xs text-slate-500 font-medium">{{ $p->durasi_hari }} hari</span>
                                </div>
                                <div class="font-bold text-slate-800">
                                    {{ $p->tanggal_mulai->translatedFormat('d M Y') }}
                                    @if(!$p->tanggal_mulai->equalTo($p->tanggal_selesai))
                                        — {{ $p->tanggal_selesai->translatedFormat('d M Y') }}
                                    @endif
                                </div>
                                <div class="text-sm text-slate-500 mt-1 line-clamp-1">{{ $p->alasan }}</div>
                            </div>
                            <div class="shrink-0 text-left sm:text-right">
                                <div class="text-xs text-slate-400">Diajukan</div>
                                <div class="text-xs text-slate-600 font-medium">{{ $p->created_at->translatedFormat('d M Y H:i') }}</div>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
            <div class="p-4 border-t border-slate-100">
                {{ $pengajuans->links() }}
            </div>
        @endif
    </div>
</div>
@endsection