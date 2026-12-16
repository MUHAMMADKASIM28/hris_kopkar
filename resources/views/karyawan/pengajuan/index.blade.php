@extends('layouts.karyawan')

@section('title', 'Riwayat Pengajuan - Portal Karyawan')
@section('header_title', 'Pengajuan')
@section('header_subtitle', 'Riwayat Izin / Sakit / Cuti')

@section('content')
<div class="w-full flex flex-col gap-4 pb-10">

    {{-- Header & Aksi --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
        <div>
            <h1 class="font-['Plus_Jakarta_Sans'] text-2xl font-bold text-slate-900">Riwayat Pengajuan</h1>
            <p class="text-sm text-slate-500 mt-1">Pantau status izin, sakit, dan cuti Anda.</p>
        </div>
        {{-- Satu-satunya Tombol Buat Pengajuan --}}
        <a href="{{ route('karyawan.pengajuan.create') }}" class="flex items-center justify-center gap-1.5 px-4 h-10 rounded-lg bg-[#0b5e35] hover:bg-[#004424] text-white font-bold text-sm transition-colors shadow-sm">
            <span class="material-symbols-outlined text-[18px]">add</span> Buat Pengajuan
        </a>
    </div>

    {{-- Filter & Statistik --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4">
        <form method="GET" class="flex flex-wrap items-end gap-3">
            
            <div class="flex-1 min-w-[200px]">
                <label class="block text-[11px] font-bold text-slate-600 mb-1 uppercase tracking-wider">Jenis</label>
                <x-select 
                    name="jenis" 
                    placeholder="Semua Jenis" 
                    :value="$filterJenis" 
                    :options="['izin' => 'Izin', 'sakit' => 'Sakit', 'cuti' => 'Cuti']" 
                />
            </div>

            <div class="flex-1 min-w-[200px]">
                <label class="block text-[11px] font-bold text-slate-600 mb-1 uppercase tracking-wider">Status</label>
                <x-select 
                    name="status" 
                    placeholder="Semua Status" 
                    :value="$filterStatus" 
                    :options="['menunggu' => 'Menunggu', 'disetujui' => 'Disetujui', 'ditolak' => 'Ditolak']" 
                />
            </div>

            <button type="submit" class="h-10 px-5 rounded-lg bg-[#0b5e35] hover:bg-[#063826] text-white text-sm font-bold transition-colors shadow-sm">
                Filter
            </button>

            @if($filterJenis || $filterStatus)
                <a href="{{ route('karyawan.pengajuan.index') }}" class="h-10 px-4 inline-flex items-center gap-1.5 rounded-lg text-sm font-bold text-white bg-red-500 hover:bg-red-600 shadow-sm transition-colors">
                    <span class="material-symbols-outlined text-[16px]">close</span> Reset
                </a>
            @endif
        </form>

        {{-- Statistik Ringkas --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-4 pt-4 border-t border-slate-100">
            <div class="rounded-lg bg-slate-50 border border-slate-200 p-2 text-center">
                <div class="text-[10px] text-slate-500 font-bold uppercase tracking-wider">Total</div>
                <div class="text-lg font-bold text-slate-800">{{ $statistik['total'] }}</div>
            </div>
            <div class="rounded-lg bg-amber-50 border border-amber-200 p-2 text-center">
                <div class="text-[10px] text-amber-600 font-bold uppercase tracking-wider">Menunggu</div>
                <div class="text-lg font-bold text-amber-700">{{ $statistik['menunggu'] }}</div>
            </div>
            <div class="rounded-lg bg-emerald-50 border border-emerald-200 p-2 text-center">
                <div class="text-[10px] text-emerald-600 font-bold uppercase tracking-wider">Disetujui</div>
                <div class="text-lg font-bold text-emerald-700">{{ $statistik['disetujui'] }}</div>
            </div>
            <div class="rounded-lg bg-red-50 border border-red-200 p-2 text-center">
                <div class="text-[10px] text-red-600 font-bold uppercase tracking-wider">Ditolak</div>
                <div class="text-lg font-bold text-red-700">{{ $statistik['ditolak'] }}</div>
            </div>
        </div>
    </div>

    {{-- Daftar Pengajuan --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        @if($pengajuans->count() === 0)
            {{-- Empty State (Tombol dihilangkan) --}}
            <div class="py-16 text-center">
                <div class="flex flex-col items-center justify-center text-slate-400">
                    <div class="w-16 h-16 rounded-full bg-slate-50 flex items-center justify-center mb-3 border border-slate-200">
                        <span class="material-symbols-outlined text-3xl text-slate-300">search_off</span>
                    </div>
                    <p class="text-sm font-bold text-slate-700">Tidak ada pengajuan</p>
                    <p class="text-xs mt-1 text-slate-500">Anda belum membuat pengajuan atau filter tidak cocok.</p>
                </div>
            </div>
        @else
            <div class="divide-y divide-slate-100">
                @foreach($pengajuans as $p)
                    @php
                        $badgeJenis  = $p->badge_jenis;
                        $badgeStatus = $p->badge_status;
                    @endphp
                    <a href="{{ route('karyawan.pengajuan.show', $p->id) }}" class="block p-4 sm:p-5 hover:bg-slate-50 transition-colors group">
                        <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                            
                            {{-- Ikon Jenis --}}
                            <div class="w-12 h-12 rounded-full flex items-center justify-center shrink-0 border {{ $badgeJenis['class'] }}">
                                @if($p->jenis === 'izin')
                                    <span class="material-symbols-outlined text-xl">event_available</span>
                                @elseif($p->jenis === 'sakit')
                                    <span class="material-symbols-outlined text-xl">sick</span>
                                @else
                                    <span class="material-symbols-outlined text-xl">beach_access</span>
                                @endif
                            </div>

                            {{-- Info Pengajuan --}}
                            <div class="flex-1 min-w-0">
                                <div class="flex flex-wrap items-center gap-2 mb-1">
                                    <span class="px-2 py-0.5 text-[10px] uppercase tracking-wider font-bold rounded border {{ $badgeJenis['class'] }}">{{ $badgeJenis['label'] }}</span>
                                    <span class="px-2 py-0.5 text-[10px] uppercase tracking-wider font-bold rounded border {{ $badgeStatus['class'] }}">{{ $badgeStatus['label'] }}</span>
                                    <span class="text-[11px] text-slate-500 bg-slate-100 px-1.5 py-0.5 rounded border border-slate-200">{{ $p->durasi_hari }} Hari</span>
                                </div>
                                <div class="font-bold text-slate-800 text-sm">
                                    {{ $p->tanggal_mulai->translatedFormat('d M Y') }}
                                    @if(!$p->tanggal_mulai->equalTo($p->tanggal_selesai))
                                        <span class="text-slate-400 mx-1">—</span> {{ $p->tanggal_selesai->translatedFormat('d M Y') }}
                                    @endif
                                </div>
                                <div class="text-xs text-slate-500 mt-1 line-clamp-1 italic">"{{ $p->alasan }}"</div>
                            </div>

                            {{-- Waktu Diajukan --}}
                            <div class="text-left sm:text-right shrink-0 sm:border-l sm:border-slate-100 sm:pl-4 mt-2 sm:mt-0">
                                <div class="text-[10px] uppercase tracking-wider text-slate-400 font-bold">Diajukan</div>
                                <div class="text-xs text-slate-600 font-medium mt-0.5">{{ $p->created_at->translatedFormat('d M Y, H:i') }}</div>
                            </div>

                            <div class="w-8 h-8 rounded-full bg-slate-50 flex items-center justify-center shrink-0 group-hover:bg-[#0b5e35] group-hover:text-white transition-colors text-slate-400 border border-slate-200 ml-auto sm:ml-0">
                                <span class="material-symbols-outlined text-[18px]">chevron_right</span>
                            </div>

                        </div>
                    </a>
                @endforeach
            </div>
            <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                {{ $pengajuans->links() }}
            </div>
        @endif
    </div>
</div>
@endsection