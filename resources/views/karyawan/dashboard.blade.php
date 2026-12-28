@extends('layouts.karyawan')

@section('title', 'Dashboard - Portal Karyawan')
@section('header_title', 'Dashboard Saya')
@section('header_subtitle', 'Tinjauan Kehadiran')

@push('styles')
<style>
    /* Konten dashboard mengikuti tinggi perangkat dan tetap bisa discroll di layar kecil. */
    body.dashboard-page { overflow-x: hidden; }
</style>
@endpush

@section('content')
<script>document.body.classList.add('dashboard-page');</script>

{{-- Container Utama: Memaksa tinggi pas layar (dikurangi header) --}}
<div class="w-full max-w-7xl mx-auto min-h-[calc(100dvh-4rem)] flex flex-col gap-3 pb-4">

    {{-- CARD ATAS: SAMBUTAN, TANGGAL, JAM & STATUS (Shrink-0 agar tidak mengecil) --}}
    <div class="bg-white rounded-xl px-4 py-3 shadow-sm border border-slate-200 flex flex-col md:flex-row md:items-center justify-between gap-3 shrink-0">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg bg-emerald-50 text-[#0b5e35] flex items-center justify-center shrink-0 border border-emerald-100">
                <span class="material-symbols-outlined text-[20px]">calendar_today</span>
            </div>
            <div>
                <h2 class="font-['Plus_Jakarta_Sans'] text-base lg:text-lg font-bold text-slate-800 leading-tight">
                    Halo, {{ Auth::user()->name }}!
                </h2>
                <div class="flex items-center gap-1.5 mt-0.5 text-[11px] text-slate-500 font-medium">
                    <span>Hari Ini</span>
                    <span class="text-slate-300">•</span>
                    <span class="text-slate-700">{{ now()->translatedFormat('l, d F Y') }}</span>
                </div>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <div class="inline-flex items-center gap-2 bg-slate-50 px-3 py-1.5 rounded-lg border border-slate-200 shadow-sm">
                <span class="material-symbols-outlined text-slate-400 text-[16px]">schedule</span>
                <div class="flex items-baseline gap-1">
                    <span id="live-clock" class="font-mono text-sm font-bold text-slate-800 tracking-wider">--.--.--</span>
                    <span class="text-[11px] font-bold text-slate-500">WITA</span>
                </div>
            </div>

            @if(isset($pengajuanHariIni) && $pengajuanHariIni)
                <div class="inline-flex items-center gap-1.5 bg-purple-50 px-2.5 py-1 rounded-md border border-purple-200 w-fit">
                    <span class="w-1.5 h-1.5 rounded-full bg-purple-500 animate-pulse"></span>
                    <span class="text-[11px] uppercase tracking-wider font-bold text-purple-700">Sedang {{ $pengajuanHariIni->jenis }}</span>
                </div>
            @else
            @endif
        </div>
    </div>

    {{-- Ringkasan utama kehadiran --}}
    <section class="flex flex-wrap items-center justify-between gap-3 px-1 pt-1">
        <div>
            <h2 class="font-['Plus_Jakarta_Sans'] text-lg font-bold tracking-tight text-slate-900">Kehadiran Hari Ini</h2>
            <p class="mt-0.5 text-xs text-slate-500">Pantau status masuk dan pulang kerja Anda.</p>
        </div>
        @if(isset($pengajuanHariIni) && $pengajuanHariIni)
            <span class="inline-flex items-center gap-1.5 rounded-full border border-purple-200 bg-purple-50 px-3 py-1.5 text-xs font-semibold text-purple-700"><span class="h-1.5 w-1.5 rounded-full bg-purple-500"></span>{{ ucfirst($pengajuanHariIni->jenis) }} hari ini</span>
        @elseif($absenHariIni && $absenHariIni->jam_pulang)
            <span class="inline-flex items-center gap-1.5 rounded-full border border-blue-200 bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-700"><span class="h-1.5 w-1.5 rounded-full bg-blue-500"></span>Absensi selesai</span>
        @elseif($absenHariIni && $absenHariIni->jam_masuk)
            <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700"><span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>Sudah absen masuk</span>
        @else
            <span class="inline-flex items-center gap-1.5 rounded-full border border-amber-200 bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-700"><span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>Menunggu absen masuk</span>
        @endif
    </section>

    {{-- AREA KARTU ABSEN (Flex-1 agar mengisi sisa ruang kosong) --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
        
        {{-- 1. KARTU ABSEN MASUK --}}
        @if($absenHariIni && $absenHariIni->jam_masuk)
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200 flex flex-col items-center justify-center text-center gap-2 min-h-[210px] h-full">
                <div class="w-12 h-12 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center mb-1">
                    <span class="material-symbols-outlined text-2xl">check_circle</span>
                </div>
                <h3 class="font-bold text-slate-800 text-sm mb-0.5">Absensi Masuk Tercatat</h3>
                <p class="text-[11px] text-slate-500">Pukul <strong>{{ $absenHariIni->jam_masuk }}</strong> ({{ $absenHariIni->shift_label }})</p>
                
                <div class="flex flex-wrap items-center justify-center gap-2 mt-1">
                    @if($absenHariIni->status_masuk === 'telat')
                        <span class="inline-flex items-center gap-1 text-[11px] font-bold text-orange-700 bg-orange-50 px-1.5 py-0.5 rounded border border-orange-200">
                            <span class="material-symbols-outlined text-[12px]">schedule</span> TELAT {{ $absenHariIni->menit_terlambat }}m
                        </span>
                    @elseif($absenHariIni->status_masuk === 'awal')
                        <span class="inline-flex items-center gap-1 text-[11px] font-bold text-blue-700 bg-blue-50 px-1.5 py-0.5 rounded border border-blue-200">
                            <span class="material-symbols-outlined text-[12px]">bolt</span> AWAL {{ abs($absenHariIni->menit_terlambat) }}m
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-700 bg-emerald-50 px-1.5 py-0.5 rounded border border-emerald-200">
                            <span class="material-symbols-outlined text-[12px]">check_circle</span> TEPAT
                        </span>
                    @endif

                    @if($absenHariIni->status_lokasi_masuk === 'luar_radius')
                        <span class="inline-flex items-center gap-1 text-[11px] font-bold text-amber-700 bg-amber-50 px-1.5 py-0.5 rounded border border-amber-200">
                            <span class="material-symbols-outlined text-[12px]">wrong_location</span> Luar ({{ number_format($absenHariIni->jarak_masuk ?? 0, 0, ',', '.') }}m)
                        </span>
                    @elseif($absenHariIni->status_lokasi_masuk === 'valid')
                        <span class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-700 bg-emerald-50 px-1.5 py-0.5 rounded border border-emerald-200">
                            <span class="material-symbols-outlined text-[12px]">my_location</span> Valid
                        </span>
                    @endif
                </div>
                <a href="{{ route('karyawan.absen.riwayat') }}" class="mt-2 text-[11px] font-bold text-[#0b5e35] hover:underline flex items-center gap-1">Lihat Riwayat <span class="material-symbols-outlined text-[14px]">arrow_forward</span></a>
            </div>
        @elseif(isset($pengajuanHariIni) && $pengajuanHariIni)
            <div class="bg-slate-50 rounded-xl p-4 border border-slate-200 flex flex-col items-center justify-center text-center gap-2 h-full opacity-75 grayscale-[50%]">
                <div class="w-12 h-12 rounded-full bg-slate-200 text-slate-400 flex items-center justify-center mb-1">
                    <span class="material-symbols-outlined text-2xl">lock</span>
                </div>
                <h3 class="font-bold text-slate-600 text-sm mb-0.5">Absen Dinonaktifkan</h3>
                <p class="text-[11px] text-slate-500">Anda sedang {{ strtolower($pengajuanHariIni->jenis) }} hari ini.</p>
            </div>
        @else
            <div class="bg-white rounded-xl p-4 shadow-sm border border-slate-200 flex flex-col items-center justify-center text-center gap-2 h-full group hover:border-[#0b5e35] transition-colors">
                <div class="w-12 h-12 rounded-full bg-slate-50 text-[#0b5e35] flex items-center justify-center mb-1 group-hover:scale-110 transition-transform border border-slate-100">
                    <span class="material-symbols-outlined text-2xl">center_focus_strong</span>
                </div>
                <h3 class="font-bold text-slate-800 text-sm mb-0.5">Belum Absen Masuk</h3>
                <p class="text-[11px] text-slate-500 mb-2">Silakan catat kehadiran Anda hari ini.</p>
                <a href="{{ route('karyawan.absen.create') }}" class="w-full max-w-[200px] py-2 rounded-lg bg-[#0b5e35] hover:bg-[#063826] text-white text-[11px] font-bold shadow-sm transition-colors flex items-center justify-center gap-1.5">
                    <span class="material-symbols-outlined text-[16px]">photo_camera</span> Mulai Absen
                </a>
            </div>
        @endif

        {{-- 2. KARTU ABSEN PULANG --}}
        @if($absenHariIni && $absenHariIni->jam_masuk)
            @if($absenHariIni->jam_pulang)
                <div class="bg-white rounded-2xl p-5 shadow-sm border border-blue-200 flex flex-col items-center justify-center text-center gap-2 h-full">
                    <div class="w-12 h-12 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center mb-1">
                        <span class="material-symbols-outlined text-2xl">task_alt</span>
                    </div>
                    <h3 class="font-bold text-slate-800 text-sm mb-0.5">Absensi Pulang Tercatat</h3>
                    <p class="text-[11px] text-slate-500">Pukul <strong>{{ $absenHariIni->jam_pulang }}</strong></p>
                    <a href="{{ route('karyawan.absen.riwayat') }}" class="mt-2 text-[11px] font-bold text-blue-600 hover:underline flex items-center gap-1">Lihat Riwayat <span class="material-symbols-outlined text-[14px]">arrow_forward</span></a>
                </div>
            @else
                <div class="bg-white rounded-xl p-4 shadow-sm border border-slate-200 flex flex-col items-center justify-center text-center gap-2 h-full group hover:border-orange-400 transition-colors">
                    <div class="w-12 h-12 rounded-full bg-orange-50 text-orange-500 flex items-center justify-center mb-1 group-hover:scale-110 transition-transform border border-orange-100">
                        <span class="material-symbols-outlined text-2xl">logout</span>
                    </div>
                    <h3 class="font-bold text-slate-800 text-sm mb-0.5">Absen Pulang</h3>
                    <p class="text-[11px] text-slate-500 mb-2">Pastikan shift kerja Anda telah berakhir.</p>
                    <a href="{{ route('karyawan.absen.pulang') }}" class="w-full max-w-[200px] py-2 rounded-lg bg-orange-500 hover:bg-orange-600 text-white text-[11px] font-bold shadow-sm transition-colors flex items-center justify-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px]">photo_camera</span> Mulai Absen Pulang
                    </a>
                </div>
            @endif
        @else
            <div class="bg-slate-50 rounded-xl p-4 border border-slate-200 flex flex-col items-center justify-center text-center gap-2 h-full opacity-75 grayscale-[50%]">
                <div class="w-12 h-12 rounded-full bg-slate-200 text-slate-400 flex items-center justify-center mb-1">
                    <span class="material-symbols-outlined text-2xl">logout</span>
                </div>
                <h3 class="font-bold text-slate-600 text-sm mb-0.5">Absen Pulang</h3>
                <p class="text-[11px] text-slate-500">Belum ada absen masuk hari ini.</p>
            </div>
        @endif
    </div>

    {{-- KARTU PENGAJUAN (Shrink-0 agar ukurannya tetap ringkas) --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 shrink-0">
        {{-- Buat Pengajuan --}}
        <div class="bg-white rounded-xl p-3 shadow-sm border border-slate-200 flex items-center justify-between gap-3 group hover:border-purple-300 transition-colors cursor-pointer" onclick="window.location='{{ route('karyawan.pengajuan.create') }}'">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-purple-50 text-purple-600 flex items-center justify-center group-hover:scale-110 transition-transform shrink-0">
                    <span class="material-symbols-outlined text-lg">edit_document</span>
                </div>
                <div>
                    <h3 class="font-bold text-slate-800 text-xs">Buat Pengajuan</h3>
                    <p class="text-[11px] text-slate-500">Ajukan Izin, Sakit, atau Cuti.</p>
                </div>
            </div>
            <span class="material-symbols-outlined text-slate-300 group-hover:text-purple-500 transition-colors text-[18px]">chevron_right</span>
        </div>

        {{-- Riwayat Pengajuan --}}
        <div class="bg-white rounded-xl p-3 shadow-sm border border-slate-200 flex items-center justify-between gap-3 group hover:border-blue-300 transition-colors cursor-pointer" onclick="window.location='{{ route('karyawan.pengajuan.index') }}'">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center group-hover:scale-110 transition-transform shrink-0">
                    <span class="material-symbols-outlined text-lg">list_alt</span>
                </div>
                <div>
                    <h3 class="font-bold text-slate-800 text-xs">Riwayat Pengajuan</h3>
                    <p class="text-[11px] text-slate-500">Pantau status pengajuan Anda.</p>
                </div>
            </div>
            <span class="material-symbols-outlined text-slate-300 group-hover:text-blue-500 transition-colors text-[18px]">chevron_right</span>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    function updateClock() {
        const now = new Date();
        const utc = now.getTime() + (now.getTimezoneOffset() * 60000);
        const wita = new Date(utc + (3600000 * 8));

        const hh = String(wita.getHours()).padStart(2, '0');
        const mm = String(wita.getMinutes()).padStart(2, '0');
        const ss = String(wita.getSeconds()).padStart(2, '0');

        const el = document.getElementById('live-clock');
        if (el) el.innerText = `${hh}.${mm}.${ss}`;
    }
    updateClock();
    setInterval(updateClock, 1000);
</script>
@endpush