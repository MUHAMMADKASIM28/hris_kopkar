@extends('layouts.hr')

@section('title', 'Dashboard HR - HRIS KOPKAR')
@section('header_title', 'Dashboard HR')
@section('header_subtitle', 'Ringkasan Kepegawaian')

@section('content')

  <!-- Greeting -->
  <section class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
    <div class="flex flex-col gap-1 min-w-0">
      <h1 class="font-['Plus_Jakarta_Sans'] text-2xl text-slate-900 font-bold tracking-tight">
        Selamat Datang, {{ Auth::user()->name }}!
      </h1>
      <p class="text-sm text-slate-500 max-w-2xl">
        Ringkasan kehadiran & pengajuan karyawan hari ini —
        <span class="font-semibold text-[#0b5e35]">{{ now()->translatedFormat('l, d F Y') }}</span>
      </p>
    </div>
  </section>

  {{-- ========================================== --}}
  {{-- BANNER: PENGAJUAN MENUNGGU --}}
  {{-- ========================================== --}}
  @if($pengajuanMenunggu > 0)
    <a href="{{ route('hr.pengajuan.index') }}"
        class="flex items-center gap-4 p-5 rounded-xl bg-amber-50 border-2 border-amber-300 hover:bg-amber-100 transition-colors">
        <div class="w-12 h-12 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center border border-amber-300 shrink-0">
            <span class="material-symbols-outlined text-2xl">pending_actions</span>
        </div>
        <div class="flex-1 min-w-0">
            <div class="font-bold text-amber-900 text-base">
                {{ $pengajuanMenunggu }} pengajuan menunggu persetujuan Anda
            </div>
            <div class="text-sm text-amber-700">
                Klik untuk melihat dan memproses pengajuan karyawan.
            </div>
        </div>
        <span class="material-symbols-outlined text-amber-700 shrink-0">arrow_forward</span>
    </a>
  @endif

  {{-- ========================================== --}}
  {{-- STATISTIK KEHADIRAN HARI INI --}}
  {{-- ========================================== --}}
  <section>
    <h2 class="text-sm font-bold text-slate-600 uppercase tracking-wider mb-3">Kehadiran Hari Ini</h2>
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-3">

      {{-- Total Karyawan --}}
      <div class="bg-white rounded-xl p-4 shadow-sm border border-slate-200">
        <div class="flex items-center gap-2 mb-1">
          <span class="material-symbols-outlined text-slate-400 text-[18px]">groups</span>
          <span class="text-[10px] uppercase tracking-wider text-slate-500 font-bold">Total Karyawan</span>
        </div>
        <div class="text-2xl font-bold text-slate-800 font-['Plus_Jakarta_Sans']">{{ $totalKaryawan }}</div>
      </div>

      {{-- Sudah Absen --}}
      <div class="bg-white rounded-xl p-4 shadow-sm border border-emerald-200">
        <div class="flex items-center gap-2 mb-1">
          <span class="material-symbols-outlined text-emerald-600 text-[18px]">check_circle</span>
          <span class="text-[10px] uppercase tracking-wider text-emerald-600 font-bold">Sudah Absen</span>
        </div>
        <div class="text-2xl font-bold text-emerald-700 font-['Plus_Jakarta_Sans']">{{ $sudahAbsenMasuk }}</div>
      </div>

      {{-- Belum Absen --}}
      <div class="bg-white rounded-xl p-4 shadow-sm border border-slate-200">
        <div class="flex items-center gap-2 mb-1">
          <span class="material-symbols-outlined text-slate-500 text-[18px]">schedule</span>
          <span class="text-[10px] uppercase tracking-wider text-slate-500 font-bold">Belum Absen</span>
        </div>
        <div class="text-2xl font-bold text-slate-700 font-['Plus_Jakarta_Sans']">{{ $belumAbsen }}</div>
      </div>

      {{-- Izin/Sakit --}}
      <div class="bg-white rounded-xl p-4 shadow-sm border border-blue-200">
        <div class="flex items-center gap-2 mb-1">
          <span class="material-symbols-outlined text-blue-600 text-[18px]">event_available</span>
          <span class="text-[10px] uppercase tracking-wider text-blue-600 font-bold">Izin/Sakit</span>
        </div>
        <div class="text-2xl font-bold text-blue-700 font-['Plus_Jakarta_Sans']">{{ $izinHariIni }}</div>
      </div>

      {{-- Luar Radius --}}
      <div class="bg-white rounded-xl p-4 shadow-sm border border-amber-200">
        <div class="flex items-center gap-2 mb-1">
          <span class="material-symbols-outlined text-amber-600 text-[18px]">wrong_location</span>
          <span class="text-[10px] uppercase tracking-wider text-amber-600 font-bold">Luar Radius</span>
        </div>
        <div class="text-2xl font-bold text-amber-700 font-['Plus_Jakarta_Sans']">{{ $luarRadiusHariIni }}</div>
      </div>
    </div>
  </section>

  {{-- ========================================== --}}
  {{-- GRID 2 KOLOM: PENGAJUAN & LUAR RADIUS --}}
  {{-- ========================================== --}}
  <section class="grid grid-cols-1 lg:grid-cols-2 gap-5">

    {{-- PENGAJUAN MENUNGGU --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
      <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
        <div class="flex items-center gap-2">
          <span class="material-symbols-outlined text-amber-600">pending_actions</span>
          <h3 class="font-bold text-slate-800">Pengajuan Menunggu</h3>
        </div>
        <a href="{{ route('hr.pengajuan.index') }}" class="text-xs font-bold text-[#0b5e35] hover:underline">Lihat Semua →</a>
      </div>

      @if($pengajuanTerbaru->count() === 0)
        <div class="p-8 text-center">
          <span class="material-symbols-outlined text-4xl text-slate-300">check_circle</span>
          <p class="text-sm text-slate-500 mt-2 font-medium">Tidak ada pengajuan menunggu.</p>
        </div>
      @else
        <div class="divide-y divide-slate-100">
          @foreach($pengajuanTerbaru as $p)
            @php $badgeJenis = $p->badge_jenis; @endphp
            <a href="{{ route('hr.pengajuan.show', $p->id) }}" class="block p-4 hover:bg-slate-50 transition-colors">
              <div class="flex items-center gap-3">
                <div class="flex-1 min-w-0">
                  <div class="flex items-center gap-2 mb-1">
                    <span class="px-2 py-0.5 text-[10px] font-bold rounded {{ $badgeJenis['class'] }}">{{ $badgeJenis['label'] }}</span>
                    <span class="text-xs font-bold text-slate-800">{{ $p->karyawan->nama_lengkap ?? '-' }}</span>
                  </div>
                  <div class="text-xs text-slate-500">
                    {{ $p->tanggal_mulai->translatedFormat('d M') }} — {{ $p->tanggal_selesai->translatedFormat('d M Y') }}
                    · {{ $p->durasi_hari }} hari
                  </div>
                </div>
                <span class="material-symbols-outlined text-slate-400 text-[18px]">chevron_right</span>
              </div>
            </a>
          @endforeach
        </div>
      @endif
    </div>

    {{-- ABSEN LUAR RADIUS --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
      <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
        <div class="flex items-center gap-2">
          <span class="material-symbols-outlined text-amber-600">wrong_location</span>
          <h3 class="font-bold text-slate-800">Absen Luar Radius Hari Ini</h3>
        </div>
        <a href="{{ route('hr.absensi.index') }}" class="text-xs font-bold text-[#0b5e35] hover:underline">Lihat Semua →</a>
      </div>

      @if($absenLuarRadius->count() === 0)
        <div class="p-8 text-center">
          <span class="material-symbols-outlined text-4xl text-emerald-300">verified</span>
          <p class="text-sm text-slate-500 mt-2 font-medium">Semua absensi dalam radius. 👍</p>
        </div>
      @else
        <div class="divide-y divide-slate-100">
          @foreach($absenLuarRadius as $a)
            <div class="p-4 flex items-center gap-3">
              <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center shrink-0 text-xs font-bold text-slate-600 border border-slate-200">
                {{ strtoupper(substr($a->karyawan->nama_lengkap ?? '?', 0, 1)) }}
              </div>
              <div class="flex-1 min-w-0">
                <div class="text-sm font-bold text-slate-800">{{ $a->karyawan->nama_lengkap ?? '-' }}</div>
                <div class="text-xs text-slate-500">
                  Masuk {{ $a->jam_masuk }} · <span class="font-bold text-amber-700">{{ number_format($a->jarak_masuk ?? 0, 0, ',', '.') }} m</span>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      @endif
    </div>
  </section>

  {{-- ========================================== --}}
  {{-- MASTER DATA --}}
  {{-- ========================================== --}}
  <section>
    <h2 class="text-sm font-bold text-slate-600 uppercase tracking-wider mb-3">Master Data</h2>
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

      <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-200 flex items-center justify-between">
        <div>
          <div class="text-[10px] uppercase tracking-wider text-slate-500 font-bold">Total Unit Kerja</div>
          <div class="text-3xl font-bold text-slate-900 mt-1 font-['Plus_Jakarta_Sans']">{{ $totalUnit }}</div>
        </div>
        <div class="w-10 h-10 rounded-lg bg-emerald-50 text-[#0b5e35] flex items-center justify-center">
          <span class="material-symbols-outlined text-2xl">corporate_fare</span>
        </div>
      </div>

      <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-200 flex items-center justify-between">
        <div>
          <div class="text-[10px] uppercase tracking-wider text-slate-500 font-bold">Total Posisi</div>
          <div class="text-3xl font-bold text-slate-900 mt-1 font-['Plus_Jakarta_Sans']">{{ $totalPosisi }}</div>
        </div>
        <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
          <span class="material-symbols-outlined text-2xl">work</span>
        </div>
      </div>

      <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-200 flex items-center justify-between">
        <div>
          <div class="text-[10px] uppercase tracking-wider text-slate-500 font-bold">Total Golongan</div>
          <div class="text-3xl font-bold text-slate-900 mt-1 font-['Plus_Jakarta_Sans']">{{ $totalGolongan }}</div>
        </div>
        <div class="w-10 h-10 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
          <span class="material-symbols-outlined text-2xl">military_tech</span>
        </div>
      </div>

    </div>
  </section>

@endsection