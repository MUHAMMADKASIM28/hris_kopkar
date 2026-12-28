@extends('layouts.karyawan')

@section('title', 'Uraian Tugas Jabatan - Portal Karyawan')
@section('header_title', 'Kepegawaian')
@section('header_subtitle', 'Uraian Tugas Jabatan')

@push('styles')
<style>
    /* Menghilangkan scrollbar halaman */
    body.utj-page { overflow-x: hidden; }
</style>
@endpush

@section('content')
<script>document.body.classList.add('utj-page');</script>

<div class="w-full max-w-7xl mx-auto min-w-0 min-h-[calc(100dvh-7rem)] lg:h-[calc(100dvh-7rem)] flex flex-col gap-3 pb-3">

    {{-- HEADER CARD (Perbaikan Posisi & Unit) --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 flex items-center gap-3 shrink-0">
        <div class="w-10 h-10 rounded-lg bg-emerald-50 flex items-center justify-center shrink-0 border border-emerald-100">
            <span class="material-symbols-outlined text-[#0b5e35] text-[22px]">description</span>
        </div>
        <div class="flex flex-col">
            <h1 class="font-['Plus_Jakarta_Sans'] text-lg font-bold text-slate-900">Uraian Tugas Jabatan (UTJ)</h1>
            
            {{-- Posisi & Unit Kerja (Lebih Rapi dengan Ikon) --}}
            <div class="flex flex-wrap items-center gap-2 mt-1">
                {{-- Posisi --}}
                <div class="inline-flex items-center gap-1 text-[11px] font-bold text-slate-700 bg-slate-100 px-2 py-0.5 rounded border border-slate-200">
                    <span class="material-symbols-outlined text-[14px] text-slate-500">work</span>
                    {{ $posisi->nama_posisi ?? '-' }}
                </div>

                {{-- Unit Kerja --}}
                @if($posisi && $posisi->unitKerja)
                    <div class="inline-flex items-center gap-1 text-[11px] font-bold text-[#0b5e35] bg-emerald-50 px-2 py-0.5 rounded border border-emerald-100">
                        <span class="material-symbols-outlined text-[14px]">corporate_fare</span>
                        {{ $posisi->unitKerja->nama_unit }}
                    </div>
                @endif
            </div>
            
        </div>
    </div>

    {{-- AREA KONTEN UTAMA --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 flex-1 flex flex-col min-h-[65dvh] lg:min-h-0 overflow-hidden">
        @if($utjTersedia)
            {{-- Top Bar PDF Viewer --}}
            <div class="px-3 sm:px-4 py-2.5 border-b border-slate-200 bg-slate-50 flex flex-col sm:flex-row sm:items-center justify-between gap-2 shrink-0">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-red-500 text-[20px]">picture_as_pdf</span>
                    <span class="font-bold text-slate-800 text-xs truncate min-w-0 max-w-[calc(100vw-7rem)] sm:max-w-md">{{ $posisi->utj_file_name }}</span>
                </div>
                <a href="{{ $posisi->utj_download_url }}"
                   class="self-start sm:self-auto inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-lg bg-[#0b5e35] hover:bg-[#004424] text-white text-xs font-bold transition-colors shadow-sm">
                    <span class="material-symbols-outlined text-[16px]">download</span>
                    Download
                </a>
            </div>
            
            {{-- PDF Viewer (Mengisi sisa layar) --}}
            <div class="flex-1 min-h-[65dvh] lg:min-h-0 bg-slate-100 relative">
                <iframe src="{{ $posisi->utj_url }}" title="Preview Uraian Tugas Jabatan" class="block w-full h-[65dvh] min-h-[520px] lg:h-full lg:min-h-0 border-none"></iframe>
            </div>
        @else
            {{-- Empty State --}}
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