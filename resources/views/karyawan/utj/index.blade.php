@extends('layouts.karyawan')

@section('title', 'Uraian Tugas Jabatan - Portal Karyawan')
@section('header_title', 'Uraian Tugas Jabatan')
@section('header_subtitle', 'Dokumen uraian tugas sesuai posisi dan unit kerja Anda.')

@push('styles')
<style>
    body.utj-page { overflow-x: hidden; }
</style>
@endpush

@section('content')
<script>document.body.classList.add('utj-page');</script>

<div class="w-full max-w-7xl mx-auto min-w-0 min-h-[calc(100dvh-7rem)] lg:h-[calc(100dvh-7rem)] flex flex-col gap-3 pb-3">
    <div class="flex shrink-0 flex-wrap items-center gap-2">
        <div class="inline-flex items-center gap-1 text-[11px] font-bold text-slate-700 bg-slate-100 px-2 py-0.5 rounded border border-slate-200">
            <span class="material-symbols-outlined text-[14px] text-slate-500">work</span>
            {{ $posisi->nama_posisi ?? '-' }}
        </div>
        @if($posisi && $posisi->unitKerja)
            <div class="inline-flex items-center gap-1 text-[11px] font-bold text-[#0b5e35] bg-emerald-50 px-2 py-0.5 rounded border border-emerald-100">
                <span class="material-symbols-outlined text-[14px]">corporate_fare</span>
                {{ $posisi->unitKerja->nama_unit }}
            </div>
        @endif
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 flex-1 flex flex-col min-h-[65dvh] lg:min-h-0 overflow-hidden">
        @if($utjTersedia)
            <div class="px-3 sm:px-4 py-2.5 border-b border-slate-200 bg-slate-50 flex flex-col sm:flex-row sm:items-center justify-between gap-2 shrink-0">
                <div class="flex items-center gap-2 min-w-0">
                    <span class="material-symbols-outlined text-red-500 text-[20px]">picture_as_pdf</span>
                    <span class="font-bold text-slate-800 text-xs truncate min-w-0 max-w-[calc(100vw-7rem)] sm:max-w-md">{{ $posisi->utj_file_name }}</span>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ $posisi->utj_url }}" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-lg border border-emerald-200 bg-white hover:bg-emerald-50 text-emerald-800 text-xs font-bold transition-colors">
                        <span class="material-symbols-outlined text-[16px]">open_in_new</span>
                        Buka di tab baru
                    </a>
                    <a href="{{ $posisi->utj_download_url }}"
                       class="inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-lg bg-[#0b5e35] hover:bg-[#004424] text-white text-xs font-bold transition-colors shadow-sm">
                        <span class="material-symbols-outlined text-[16px]">download</span>
                        Unduh
                    </a>
                </div>
            </div>

            <div class="flex-1 min-h-[65dvh] lg:min-h-0 bg-slate-100 relative">
                <iframe src="{{ $posisi->utj_url }}" title="Preview Uraian Tugas Jabatan" class="block w-full h-[65dvh] min-h-[520px] lg:h-full lg:min-h-0 border-none"></iframe>
            </div>
        @else
            <div class="flex-1 flex flex-col items-center justify-center p-8 text-center">
                <div class="w-20 h-20 rounded-full bg-slate-50 flex items-center justify-center mx-auto mb-4 border border-slate-200">
                    <span class="material-symbols-outlined text-4xl text-slate-300">description</span>
                </div>
                <h3 class="text-base font-bold text-slate-700">UTJ Belum Tersedia</h3>
                <p class="text-sm text-slate-500 mt-1 max-w-md mx-auto">
                    UTJ belum tersedia untuk posisi Anda. Silakan hubungi HR atau Admin untuk informasi lebih lanjut.
                </p>
            </div>
        @endif
    </div>
</div>
@endsection