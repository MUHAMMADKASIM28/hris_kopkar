@extends('layouts.karyawan')

@section('title', 'Detail KPI - Portal Karyawan')
@section('header_title', 'Kinerja')
@section('header_subtitle', 'Rincian KPI')

@section('content')
<div class="w-full max-w-6xl mx-auto flex flex-col gap-4 pb-10">

    {{-- Header & Tombol Kembali --}}
    <div class="flex items-center gap-3">
        <a href="{{ route('karyawan.kpi.index') }}" class="w-9 h-9 rounded-lg bg-white border border-slate-200 flex items-center justify-center text-slate-500 hover:text-[#0b5e35] hover:border-[#0b5e35] shadow-sm transition-all">
            <span class="material-symbols-outlined text-[20px]">arrow_back</span>
        </a>
        <div>
            <h1 class="font-['Plus_Jakarta_Sans'] text-xl font-bold text-slate-900">Rincian Penilaian KPI</h1>
            <p class="text-xs text-slate-500 mt-0.5">Periode: {{ \Carbon\Carbon::createFromFormat('Y-m', $evaluation->periode)->translatedFormat('F Y') }}</p>
        </div>
    </div>

    {{-- Kartu Ringkasan --}}
    <div class="bg-gradient-to-br from-[#063826] to-[#0b5e35] rounded-xl shadow-md p-6 text-white flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="text-emerald-100 text-sm font-semibold mb-1">Total Pencapaian KPI Anda</div>
            <div class="text-4xl font-bold font-['Plus_Jakarta_Sans']">{{ number_format($evaluation->total_score, 2) }}</div>
        </div>
        <div class="flex items-center gap-3 bg-white/10 px-4 py-3 rounded-lg border border-white/20">
            <span class="material-symbols-outlined text-emerald-300 text-2xl">verified_user</span>
            <div>
                <div class="text-xs text-emerald-100 uppercase tracking-wider font-bold">Status</div>
                <div class="font-bold">Sudah Difinalisasi HR</div>
            </div>
        </div>
    </div>

    {{-- Tabel Rincian Indikator --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="ui-table-scroll overflow-x-auto" data-scroll-hint role="region" aria-label="Tabel data. Geser secara horizontal untuk melihat semua kolom." tabindex="0">
            <table class="ui-data-table w-full text-sm text-left">
                <thead>
                    <tr class="bg-slate-50 text-slate-600 text-[11px] uppercase tracking-wider border-b border-slate-200">
                        <th class="py-3.5 px-4 font-bold w-1/2">Indikator KPI & Target</th>
                        <th class="py-3.5 px-4 font-bold text-center w-16">Bobot</th>
                        <th class="py-3.5 px-4 font-bold text-center w-24">Realisasi</th>
                        <th class="py-3.5 px-4 font-bold text-center w-24">Skor Akhir</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($evaluation->details as $detail)
                        <tr class="hover:bg-slate-50">
                            <td class="py-4 px-4">
                                <div class="font-bold text-slate-800">{{ $detail->template->nama_kpi }}</div>
                                <div class="text-[11px] text-slate-500 mt-1">Target: {{ $detail->template->target }}</div>
                                @if($detail->template->rumus)
                                    <div class="text-[10px] text-blue-600 bg-blue-50 px-1.5 py-0.5 rounded inline-block mt-1 font-mono">{{ $detail->template->rumus }}</div>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-center font-bold text-slate-700 bg-slate-50/50">
                                {{ $detail->template->bobot }}%
                            </td>
                            <td class="py-4 px-4 text-center font-bold text-slate-800 text-lg">
                                {{ $detail->realisasi }}
                            </td>
                            <td class="py-4 px-4 text-center font-bold text-blue-700 text-lg bg-blue-50/30">
                                {{ number_format($detail->skor_akhir, 2) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-slate-50 border-t-2 border-slate-300">
                    <tr>
                        <td colspan="3" class="py-4 px-4 text-right font-bold text-slate-800 uppercase tracking-wider">Total Skor KPI</td>
                        <td class="py-4 px-4 text-center font-bold text-2xl text-emerald-700 bg-emerald-50">
                            {{ number_format($evaluation->total_score, 2) }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

</div>
@endsection