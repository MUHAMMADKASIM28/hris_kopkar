@extends('layouts.karyawan')

@section('title', 'Dashboard - Portal Karyawan')
@section('header_title', 'Dashboard Saya')
@section('header_subtitle', 'Ringkasan aktivitas kerja')

@push('styles')
<style>
    .employee-dashboard { color: #172b23; }
    .employee-hero {
        background: radial-gradient(circle at 88% 12%, rgba(167,243,208,.2), transparent 17rem),
                    linear-gradient(120deg, #073b29 0%, #0b5e35 58%, #117447 100%);
        box-shadow: 0 16px 34px rgba(6,56,38,.15);
    }
    .employee-panel { border: 1px solid #e4ece6; box-shadow: 0 4px 18px rgba(15,23,42,.045); }
    .employee-stat { border: 1px solid #e6eee8; background: #fff; }
    .employee-shortcut { transition: transform .16s ease, border-color .16s ease, box-shadow .16s ease; }
    .employee-shortcut:hover { transform: translateY(-2px); box-shadow: 0 8px 22px rgba(15,23,42,.07); }
    @media (max-width: 639px) { .dashboard-checkin-action { display: none !important; } }
    @media (max-width: 639px) {
        .employee-hero { border-radius: 1.15rem; }
        .employee-stat { padding: .9rem; }
    }
</style>
@endpush

@section('content')
@php
    $sudahMasuk = $absenHariIni && $absenHariIni->jam_masuk;
    $sudahPulang = $absenHariIni && $absenHariIni->jam_pulang;
    $sedangIzin = (bool) $pengajuanHariIni;
    $shiftHariIni = $absenHariIni?->shift;
    $formatJam = fn ($jam) => $jam ? substr((string) $jam, 0, 5) : '—';
@endphp

<div class="employee-dashboard mx-auto flex w-full max-w-7xl flex-col gap-5 pb-5">
    <section class="employee-hero overflow-hidden rounded-2xl px-5 py-6 text-white sm:px-7 sm:py-7">
        <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
            <div>
                <div class="mb-2 inline-flex items-center gap-2 rounded-full border border-emerald-200/25 bg-white/10 px-3 py-1 text-[11px] font-semibold tracking-wide text-emerald-50">
                    <span class="h-2 w-2 rounded-full bg-emerald-300"></span>
                    AKUN AKTIF
                </div>
                <h1 class="font-['Plus_Jakarta_Sans'] text-2xl font-bold tracking-tight sm:text-3xl">
                    Selamat pagi 👋
                </h1>
                <p class="mt-1 text-sm text-emerald-50/85">Halo, {{ Auth::user()->name }}. Ringkasan aktivitas kerja Anda hari ini.</p>
                
            </div>
            <div class="inline-flex items-center gap-2 self-start rounded-full border border-white/15 bg-white/10 px-3 py-2 sm:self-center">
                <span class="material-symbols-outlined text-lg text-emerald-100">schedule</span>
                <span id="live-date" class="text-[11px] font-semibold text-emerald-100/85"></span>
                <span class="h-4 w-px bg-white/20"></span>
                <span id="live-clock" class="font-mono text-base font-bold tabular-nums tracking-wide">--:--:--</span>
                <span class="text-[10px] font-semibold uppercase tracking-wider text-emerald-100/75">WITA</span>
            </div>
        </div>
    </section>

    <section class="employee-panel overflow-hidden rounded-2xl bg-white">
        <div class="flex flex-col gap-3 border-b border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <div>
                <p class="text-xs font-bold uppercase tracking-[.12em] text-emerald-700">Status absensi hari ini</p>
                <h2 class="mt-1 text-lg font-bold text-slate-900">
                    @if($sudahPulang) Absensi selesai
                    @elseif($sudahMasuk) Sudah check-in
                    @elseif($sedangIzin) Sedang {{ ucfirst($pengajuanHariIni->jenis) }}
                    @else Belum check-in @endif
                </h2>
                @if($sedangIzin && $sudahMasuk)
                    <p class="mt-1 text-xs font-medium text-amber-700">
                        Pengajuan {{ ucfirst($pengajuanHariIni->jenis) }} disetujui untuk hari ini. Catatan check-in Anda tetap tercatat.
                    </p>
                @elseif($sedangIzin)
                    <p class="mt-1 text-xs font-medium text-emerald-700">
                        Pengajuan {{ ucfirst($pengajuanHariIni->jenis) }} disetujui. Anda tidak perlu melakukan absensi hari ini.
                    </p>
                @endif
            </div>
            <div class="flex flex-col items-start gap-2 sm:flex-row sm:items-center">
                @if(!$sedangIzin && !$sudahMasuk)
                    <a href="{{ route('karyawan.absen.create') }}" class="dashboard-checkin-action inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-[#0b5e35] px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-[#08482b]">
                        <span class="material-symbols-outlined text-lg">login</span> Check-in sekarang
                    </a>
                @elseif(!$sedangIzin && !$sudahPulang)
                    <a href="{{ route('karyawan.absen.pulang') }}" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-orange-500 px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-orange-600">
                        <span class="material-symbols-outlined text-lg">logout</span> Check-out sekarang
                    </a>
                @else
                    <a href="{{ route('karyawan.absen.riwayat') }}" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-bold text-slate-700 transition hover:bg-slate-50">
                        <span class="material-symbols-outlined text-lg">history</span> Lihat riwayat
                    </a>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-2 divide-y divide-slate-100 sm:grid-cols-3 sm:divide-x sm:divide-y-0">
            <div class="order-1 px-5 py-5 sm:px-6">
                <p class="text-xs font-medium text-slate-500">Jam masuk</p>
                <p class="mt-2 text-3xl font-bold tracking-tight text-slate-900">{{ $sudahMasuk ? $formatJam($absenHariIni->jam_masuk) : '—:—' }}</p>
                <p class="mt-1 text-xs text-slate-500">{{ $sudahMasuk ? 'Tercatat hari ini' : 'Belum tercatat' }}</p>
            </div>
            <div class="order-3 col-span-2 px-5 py-5 sm:order-2 sm:col-span-1 sm:px-6">
                <p class="text-xs font-medium text-slate-500">Jadwal shift</p>
                <p class="mt-2 text-2xl font-bold tracking-tight text-slate-900">
                    @if($shiftHariIni) {{ $formatJam($shiftHariIni->jam_masuk) }} – {{ $formatJam($shiftHariIni->jam_pulang) }}
                    @else Belum dipilih @endif
                </p>
                <p class="mt-1 text-xs text-slate-500">{{ $shiftHariIni?->nama_shift ?? 'Shift ditentukan saat check-in' }}</p>
            </div>
            <div class="order-2 px-5 py-5 sm:order-3 sm:px-6">
                <p class="text-xs font-medium text-slate-500">Jam pulang</p>
                <p class="mt-2 text-3xl font-bold tracking-tight text-slate-900">{{ $sudahPulang ? $formatJam($absenHariIni->jam_pulang) : '—:—' }}</p>
                <p class="mt-1 text-xs text-slate-500">{{ $sudahPulang ? 'Check-out tercatat' : 'Belum check-out' }}</p>
            </div>
        </div>

        <div class="flex flex-col gap-3 border-t border-slate-100 bg-slate-50/70 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <div class="hidden items-center gap-2 text-sm sm:flex">
                <span class="font-semibold text-slate-700">
                    @if($sudahPulang)
                        Absensi hari ini sudah lengkap
                    @elseif($sudahMasuk && $sedangIzin)
                        Check-in sudah tercatat; pengajuan {{ ucfirst($pengajuanHariIni->jenis) }} juga disetujui
                    @elseif($sudahMasuk)
                        Absensi berjalan
                    @elseif($sedangIzin)
                        Pengajuan {{ ucfirst($pengajuanHariIni->jenis) }} disetujui untuk hari ini
                    @endif
                </span>
            </div>

        </div>
    </section>

    <section class="grid grid-cols-2 gap-3 xl:grid-cols-4">
        <div class="employee-stat rounded-xl p-4">
            <div class="flex items-center justify-between gap-2"><p class="text-xs font-medium text-slate-500">Hadir bulan ini</p><span class="material-symbols-outlined text-emerald-700">event_available</span></div>
            <p class="mt-3 text-3xl font-bold tabular-nums text-slate-900">{{ number_format($hadirBulanIni) }}</p>
            <p class="mt-1 text-[11px] text-slate-400">Hari tercatat</p>
        </div>
        <div class="employee-stat rounded-xl p-4">
            <div class="flex items-center justify-between gap-2"><p class="text-xs font-medium text-slate-500">Terlambat</p><span class="material-symbols-outlined text-amber-600">schedule</span></div>
            <p class="mt-3 text-3xl font-bold tabular-nums text-slate-900">{{ number_format($terlambatBulanIni) }}</p>
            <p class="mt-1 text-[11px] text-slate-400">Kehadiran bulan ini</p>
        </div>
        <div class="employee-stat rounded-xl p-4">
            <div class="flex items-center justify-between gap-2"><p class="text-xs font-medium text-slate-500">Izin / cuti</p><span class="material-symbols-outlined text-violet-600">event_busy</span></div>
            <p class="mt-3 text-3xl font-bold tabular-nums text-slate-900">{{ number_format($izinCutiBulanIni) }}</p>
            <p class="mt-1 text-[11px] text-slate-400">Pengajuan bulan ini</p>
        </div>
        <div class="employee-stat rounded-xl p-4">
            <div class="flex items-center justify-between gap-2"><p class="text-xs font-medium text-slate-500">Pengajuan diproses</p><span class="material-symbols-outlined text-blue-600">pending_actions</span></div>
            <p class="mt-3 text-3xl font-bold tabular-nums text-slate-900">{{ number_format($pengajuanDiproses) }}</p>
            <p class="mt-1 text-[11px] text-slate-400">Menunggu pemeriksaan HR</p>
        </div>
    </section>

    <section class="employee-panel rounded-2xl bg-white p-5 sm:p-6">
        <div class="mb-4 flex items-center justify-between">
            <div><h2 class="font-bold text-slate-900">Akses cepat</h2><p class="mt-1 text-xs text-slate-500">Menu yang sering Anda gunakan</p></div>
        </div>
        <div class="grid grid-cols-2 gap-3 sm:grid-cols-5">
            <a href="{{ route('karyawan.absen.riwayat') }}" class="employee-shortcut flex items-center gap-3 rounded-xl border border-slate-100 p-3 hover:border-emerald-200">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700"><span class="material-symbols-outlined">history</span></span><span class="text-sm font-semibold leading-tight text-slate-700">Riwayat Absensi</span>
            </a>
            <a href="{{ route('karyawan.pengajuan.index') }}" class="employee-shortcut flex items-center gap-3 rounded-xl border border-slate-100 p-3 hover:border-violet-200">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-violet-50 text-violet-700"><span class="material-symbols-outlined">description</span></span><span class="text-sm font-semibold text-slate-700">Pengajuan</span>
            </a>
            <a href="{{ route('karyawan.kpi.index') }}" class="employee-shortcut flex items-center gap-3 rounded-xl border border-slate-100 p-3 hover:border-blue-200">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-700"><span class="material-symbols-outlined">trending_up</span></span><span class="text-sm font-semibold text-slate-700">KPI</span>
            </a>
            <a href="{{ route('karyawan.utj.index') }}" class="employee-shortcut flex items-center gap-3 rounded-xl border border-slate-100 p-3 hover:border-amber-200">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-700"><span class="material-symbols-outlined">account_balance_wallet</span></span><span class="text-sm font-semibold text-slate-700">UTJ</span>
            </a>
            <a href="{{ route('karyawan.profil.show') }}" class="employee-shortcut flex items-center gap-3 rounded-xl border border-slate-100 p-3"><span class="material-symbols-outlined">person</span><span class="text-sm font-semibold">Profil</span></a>
        </div>
    </section>

    <section class="employee-panel overflow-hidden rounded-2xl bg-white">
        <div class="border-b border-slate-100 px-5 py-4 sm:px-6">
            <h2 class="font-bold text-slate-900">Aktivitas terbaru</h2>
            <p class="mt-1 text-xs text-slate-500">Riwayat aktivitas absensi dan pengajuan Anda.</p>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($aktivitasTerbaru as $aktivitas)
                <div class="flex items-center gap-3 px-5 py-4 sm:px-6">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full {{ $aktivitas['jenis'] === 'absensi' ? 'bg-emerald-50 text-emerald-700' : 'bg-violet-50 text-violet-700' }}">
                        <span class="material-symbols-outlined">{{ $aktivitas['jenis'] === 'absensi' ? 'login' : 'description' }}</span>
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-semibold text-slate-800">{{ $aktivitas['judul'] }}</p>
                        <p class="mt-1 text-xs text-slate-500">{{ $aktivitas['waktu'] }}</p>
                    </div>
                    <span class="shrink-0 rounded-full px-2.5 py-1 text-[10px] font-bold {{ $aktivitas['status'] === 'Berhasil' || $aktivitas['status'] === 'Disetujui' ? 'bg-emerald-50 text-emerald-700' : ($aktivitas['status'] === 'Ditolak' ? 'bg-red-50 text-red-700' : 'bg-amber-50 text-amber-700') }}">{{ $aktivitas['status'] }}</span>
                </div>
            @empty
                <div class="px-5 py-10 text-center">
                    <span class="material-symbols-outlined text-3xl text-slate-300">history</span>
                    <p class="mt-2 text-sm font-medium text-slate-600">Belum ada aktivitas terbaru</p>
                    <p class="mt-1 text-xs text-slate-400">Aktivitas Anda akan muncul di sini.</p>
                </div>
            @endforelse
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    function updateClock() {
        const now = new Date();
        const clock = new Intl.DateTimeFormat('id-ID', {
            timeZone: 'Asia/Makassar', hour: '2-digit', minute: '2-digit', second: '2-digit', hourCycle: 'h23'
        }).format(now);
        const date = new Intl.DateTimeFormat('id-ID', {
            timeZone: 'Asia/Makassar', weekday: 'short', day: '2-digit', month: 'short', year: 'numeric'
        }).format(now);
        const clockEl = document.getElementById('live-clock');
        const dateEl = document.getElementById('live-date');
        if (clockEl) clockEl.textContent = clock;
        if (dateEl) dateEl.textContent = date;
    }
    updateClock();
    setInterval(updateClock, 1000);
</script>
@endpush
