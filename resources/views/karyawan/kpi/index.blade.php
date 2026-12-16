@extends('layouts.karyawan')

@section('title', 'Penilaian KPI - Portal Karyawan')
@section('header_title', 'Kinerja')
@section('header_subtitle', 'Penilaian KPI Saya')

@section('content')
<div class="w-full max-w-5xl mx-auto flex flex-col gap-4 pb-10">

    <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200">
        <h2 class="font-['Plus_Jakarta_Sans'] text-xl font-bold text-slate-900">Riwayat Penilaian Kinerja</h2>
        <p class="text-sm text-slate-500 mt-1">Berikut adalah daftar pencapaian KPI Anda yang telah difinalisasi oleh HR.</p>
    </div>

    @if($evaluations->count() === 0)
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-10 text-center">
            <span class="material-symbols-outlined text-5xl text-slate-300 mb-3">query_stats</span>
            <h3 class="font-bold text-slate-700 text-lg">Belum Ada Penilaian</h3>
            <p class="text-sm text-slate-500 mt-1">Belum ada penilaian KPI yang difinalisasi oleh HR untuk akun Anda.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($evaluations as $eval)
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5 flex flex-col justify-between hover:border-[#0b5e35] transition-colors group">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-2">
                                <div class="w-10 h-10 rounded-lg bg-emerald-50 text-[#0b5e35] flex items-center justify-center border border-emerald-100">
                                    <span class="material-symbols-outlined">calendar_month</span>
                                </div>
                                <div>
                                    <div class="font-bold text-slate-800 text-lg">
                                        {{ \Carbon\Carbon::createFromFormat('Y-m', $eval->periode)->translatedFormat('F Y') }}
                                    </div>
                                    <div class="text-[11px] text-slate-500 uppercase tracking-wider font-bold">Periode Penilaian</div>
                                </div>
                            </div>
                            <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-bold border border-emerald-200">FINAL</span>
                        </div>

                        <div class="bg-slate-50 rounded-lg p-4 border border-slate-100 flex items-center justify-between mb-4">
                            <span class="text-sm font-bold text-slate-600">Total Skor KPI</span>
                            <span class="text-2xl font-bold text-[#0b5e35]">{{ number_format($eval->total_score, 2) }}</span>
                        </div>
                    </div>

                    <a href="{{ route('karyawan.kpi.show', $eval->id) }}" class="flex items-center justify-center gap-2 w-full py-2.5 bg-white border border-slate-300 text-slate-700 font-bold text-sm rounded-lg group-hover:bg-[#0b5e35] group-hover:text-white group-hover:border-[#0b5e35] transition-colors">
                        Lihat Rincian
                        <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                    </a>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection