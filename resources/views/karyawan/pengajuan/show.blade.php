@extends('layouts.karyawan')

@section('title', 'Detail Pengajuan - Portal Karyawan')
@section('header_title', 'Pengajuan')
@section('header_subtitle', 'Detail Pengajuan')

@section('content')
<div class="w-full flex justify-center pb-10">
    <div class="w-full max-w-2xl bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden">

        @php
            $badgeJenis  = $pengajuan->badge_jenis;
            $badgeStatus = $pengajuan->badge_status;
        @endphp

        <div class="p-6 border-b border-slate-200">
            <div class="flex flex-wrap items-center gap-2 mb-2">
                <span class="px-2.5 py-1 text-xs font-bold rounded {{ $badgeJenis['class'] }}">{{ $badgeJenis['label'] }}</span>
                <span class="px-2.5 py-1 text-xs font-bold rounded {{ $badgeStatus['class'] }}">{{ $badgeStatus['label'] }}</span>
            </div>
            <h1 class="font-['Plus_Jakarta_Sans'] text-xl font-bold text-slate-800">
                {{ $pengajuan->tanggal_mulai->translatedFormat('l, d F Y') }}
                @if(!$pengajuan->tanggal_mulai->equalTo($pengajuan->tanggal_selesai))
                    — {{ $pengajuan->tanggal_selesai->translatedFormat('l, d F Y') }}
                @endif
            </h1>
            <p class="text-sm text-slate-500 mt-1">Durasi: {{ $pengajuan->durasi_hari }} hari</p>
        </div>

        <div class="p-6 flex flex-col gap-5">
            <div>
                <div class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Alasan</div>
                <p class="text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $pengajuan->alasan }}</p>
            </div>

            @if($pengajuan->lampiran_url)
                <div>
                    <div class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Lampiran</div>
                    @php
                        $ext = strtolower(pathinfo($pengajuan->lampiran, PATHINFO_EXTENSION));
                    @endphp
                    @if(in_array($ext, ['jpg', 'jpeg', 'png']))
                        <a href="{{ $pengajuan->lampiran_url }}" target="_blank">
                            <img src="{{ $pengajuan->lampiran_url }}" alt="Lampiran"
                                class="rounded-xl max-w-xs border-2 border-slate-200 hover:border-[#0b5e35] transition-colors">
                        </a>
                    @else
                        <a href="{{ $pengajuan->lampiran_url }}" target="_blank"
                            class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-bold transition-colors">
                            <span class="material-symbols-outlined text-[20px]">description</span>
                            Buka Lampiran ({{ strtoupper($ext) }})
                        </a>
                    @endif
                </div>
            @endif

            @if($pengajuan->catatan_hr)
                <div>
                    <div class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Catatan HR</div>
                    <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 text-sm text-slate-700">
                        {{ $pengajuan->catatan_hr }}
                    </div>
                </div>
            @endif

            <div class="grid grid-cols-2 gap-4 pt-2 border-t border-slate-100">
                <div>
                    <div class="text-xs text-slate-400">Diajukan</div>
                    <div class="text-sm font-medium text-slate-700">{{ $pengajuan->created_at->translatedFormat('d M Y H:i') }}</div>
                </div>
                @if($pengajuan->approved_at)
                    <div>
                        <div class="text-xs text-slate-400">Diproses</div>
                        <div class="text-sm font-medium text-slate-700">{{ $pengajuan->approved_at->translatedFormat('d M Y H:i') }}</div>
                    </div>
                @endif
            </div>

            <div class="flex flex-col sm:flex-row gap-3 pt-3">
                <a href="{{ route('karyawan.pengajuan.index') }}"
                    class="flex-1 h-12 flex items-center justify-center rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold transition-colors">
                    Kembali
                </a>
                @if($pengajuan->status === 'menunggu')
                    <form method="POST" action="{{ route('karyawan.pengajuan.destroy', $pengajuan->id) }}"
                        onsubmit="return confirm('Yakin ingin membatalkan pengajuan ini?');" class="flex-1">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="w-full h-12 flex items-center justify-center gap-2 rounded-xl bg-red-500 hover:bg-red-600 text-white font-bold transition-colors">
                            <span class="material-symbols-outlined text-[20px]">cancel</span>
                            Batalkan
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection