@extends('layouts.karyawan')

@section('title', 'Uraian Tugas Jabatan - Portal Karyawan')
@section('header_title', 'Kepegawaian')
@section('header_subtitle', 'Uraian Tugas Jabatan')

@section('content')
<div class="w-full flex flex-col gap-5 pb-10">

    {{-- Header --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-lg bg-emerald-100 flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[#0b5e35] text-2xl">description</span>
            </div>
            <div>
                <h1 class="font-['Plus_Jakarta_Sans'] text-xl font-bold text-slate-900">
                    Uraian Tugas Jabatan (UTJ)
                </h1>
                <p class="text-sm text-slate-500 mt-0.5">
                    Posisi: <span class="font-bold text-slate-700">{{ $posisi->nama_posisi ?? '-' }}</span>
                    @if($posisi && $posisi->unitKerja)
                        · <span class="text-slate-600">{{ $posisi->unitKerja->nama_unit }}</span>
                    @endif
                </p>
            </div>
        </div>
    </div>

    @if($utjTersedia)
        {{-- PDF Viewer --}}
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="px-5 py-3 border-b border-slate-200 bg-slate-50 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-red-500 text-[20px]">picture_as_pdf</span>
                    <span class="font-bold text-slate-800 text-sm">{{ $posisi->utj_file_name }}</span>
                </div>
                <a href="{{ $posisi->utj_url }}" download="{{ $posisi->utj_file_name }}"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#0b5e35] hover:bg-[#004424] text-white text-xs font-bold transition-colors">
                    <span class="material-symbols-outlined text-[16px]">download</span>
                    Download
                </a>
            </div>
            <iframe src="{{ $posisi->utj_url }}" class="w-full" style="height: 80vh; border: none;"></iframe>
        </div>
    @else
        {{-- Empty State --}}
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-16 text-center">
            <div class="w-20 h-20 rounded-full bg-slate-100 flex items-center justify-center mx-auto mb-5">
                <span class="material-symbols-outlined text-slate-300 text-5xl">description</span>
            </div>
            <h3 class="text-lg font-bold text-slate-700">UTJ Belum Tersedia</h3>
            <p class="text-sm text-slate-500 mt-2 max-w-md mx-auto">
                UTJ belum tersedia untuk posisi Anda. Silakan hubungi HR atau Admin untuk informasi lebih lanjut.
            </p>
        </div>
    @endif

</div>
@endsection