@extends('layouts.karyawan')

@section('title', 'Dashboard - Portal Karyawan')
@section('header_title', 'Dashboard Saya')
@section('header_subtitle', 'Tinjauan Kehadiran')

@section('content')

  @php
      $adaPengajuanDisetujui = isset($pengajuanHariIni) && $pengajuanHariIni;
      $sudahAbsenMasuk       = $absenHariIni && $absenHariIni->jam_masuk;
  @endphp

  <!-- Banner Sambutan -->
  <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
      <div class="bg-gradient-to-r from-[#063826] to-[#0b5e35] px-6 py-8 md:p-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
          <div class="text-white">
              <h1 class="font-['Plus_Jakarta_Sans'] text-2xl md:text-3xl font-bold mb-2">Selamat Datang, {{ Auth::user()->name }}!</h1>
              <p class="text-emerald-100 text-sm md:text-base max-w-xl">Saat ini Anda login sebagai Karyawan. Jangan lupa untuk mencatatkan kehadiran Anda hari ini melalui sistem lokasi dan kamera terintegrasi.</p>
          </div>

          <!-- Kartu Tanggal & Jam -->
          <div class="shrink-0 bg-white/10 backdrop-blur-sm p-4 rounded-xl border border-white/20 flex items-stretch gap-4">
              <div class="flex flex-col justify-center text-center pr-4 border-r border-white/20">
                  <div class="text-emerald-50 text-[10px] font-bold uppercase tracking-wider mb-1">Tanggal</div>
                  <div class="text-lg font-bold text-white font-mono leading-tight">{{ now()->translatedFormat('d M Y') }}</div>
              </div>
              <div class="flex flex-col justify-center text-center">
                  <div class="text-emerald-50 text-[10px] font-bold uppercase tracking-wider mb-1">Waktu (WITA)</div>
                  <div id="live-clock" class="text-2xl font-bold text-emerald-300 font-mono tracking-wider leading-tight">--:--:--</div>
              </div>
          </div>
      </div>
  </div>

  {{-- ========================================= --}}
  {{-- INFO PENGAJUAN HARI INI (kalau ada) --}}
  {{-- ========================================= --}}
  @if($adaPengajuanDisetujui)
      @php
          $badgeJenis = $pengajuanHariIni->badge_jenis;
          $iconJenis  = match($pengajuanHariIni->jenis) {
              'izin'  => 'event_available',
              'sakit' => 'sick',
              'cuti'  => 'beach_access',
              default => 'info',
          };
      @endphp
      <div class="mt-2 rounded-xl border-2 border-purple-300 bg-purple-50 p-6 flex flex-col sm:flex-row items-start sm:items-center gap-4">
          <div class="shrink-0 w-14 h-14 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center border border-purple-200">
              <span class="material-symbols-outlined text-3xl">{{ $iconJenis }}</span>
          </div>
          <div class="flex-1">
              <div class="flex flex-wrap items-center gap-2 mb-1">
                  <span class="px-2.5 py-1 text-xs font-bold rounded {{ $badgeJenis['class'] }}">{{ $badgeJenis['label'] }}</span>
                  <span class="px-2.5 py-1 text-xs font-bold rounded bg-emerald-100 text-emerald-700">Disetujui</span>
              </div>
              <h3 class="font-bold text-purple-900 text-lg">
                  Anda sedang {{ strtolower($badgeJenis['label']) }} hari ini
              </h3>
              <p class="text-sm text-purple-700 mt-0.5">
                  Pengajuan {{ strtolower($badgeJenis['label']) }} Anda telah disetujui HR.
                  @if($sudahAbsenMasuk)
                      Anda sudah absen masuk pukul {{ $absenHariIni->jam_masuk }} — silakan absen pulang saat shift berakhir.
                  @else
                      Anda tidak perlu melakukan absensi hari ini.
                  @endif
              </p>
          </div>
          <a href="{{ route('karyawan.pengajuan.show', $pengajuanHariIni->id) }}"
              class="shrink-0 inline-flex items-center gap-1.5 text-sm font-bold text-purple-700 hover:text-purple-900 hover:underline">
              Lihat Detail
              <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
          </a>
      </div>
  @endif

  {{-- ========================================= --}}
  {{-- KARTU ABSENSI --}}
  {{-- Grid SELALU 2 kolom (tidak akan kosong) --}}
  {{-- Kartu masuk: tombol disabled kalau ada pengajuan disetujui --}}
  {{-- Kartu pulang: tampil aktif kalau sudah absen masuk --}}
  {{-- ========================================= --}}
  <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-2">

      {{-- ============================================= --}}
      {{-- KARTU ABSEN MASUK --}}
      {{-- ============================================= --}}
      @if($sudahAbsenMasuk)
          {{-- SUDAH ABSEN MASUK --}}
          <div class="bg-emerald-50 p-6 rounded-xl border border-emerald-200 flex flex-col items-center justify-center text-center gap-4">
              <div class="w-16 h-16 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center border border-emerald-200">
                  <span class="material-symbols-outlined text-3xl">check_circle</span>
              </div>
              <div>
                  <h3 class="font-bold text-slate-800 text-lg">Sudah Absen Masuk</h3>
                  <p class="text-sm text-slate-500 mt-1">
                      Pukul <strong>{{ $absenHariIni->jam_masuk }}</strong>
                      · {{ $absenHariIni->shift_label }}
                  </p>
                  @if($absenHariIni->status_lokasi_masuk === 'luar_radius')
                      <p class="text-xs text-amber-700 mt-1 font-bold">⚠ Di luar radius ({{ number_format($absenHariIni->jarak_masuk ?? 0, 0, ',', '.') }} m)</p>
                  @endif
              </div>
              <a href="{{ route('karyawan.absen.riwayat') }}" class="text-[#0b5e35] font-bold text-sm hover:underline">
                  Lihat Detail →
              </a>
          </div>
      @elseif($adaPengajuanDisetujui)
          {{-- BELUM ABSEN MASUK + ada pengajuan disetujui → tampil kartu tapi tombol disabled --}}
          <div class="bg-purple-50 p-6 rounded-xl border border-purple-200 flex flex-col items-center justify-center text-center gap-4 opacity-90">
              <div class="w-16 h-16 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center border border-purple-200">
                  <span class="material-symbols-outlined text-3xl">event_available</span>
              </div>
              <div>
                  <h3 class="font-bold text-slate-800 text-lg">Absen Masuk Dinonaktifkan</h3>
                  <p class="text-sm text-slate-500 mt-1">
                      Anda sedang <strong>{{ strtolower($pengajuanHariIni->badge_jenis['label']) }}</strong> hari ini.
                      Tidak perlu absen masuk.
                  </p>
              </div>
              <button disabled
                  class="mt-2 w-full md:w-auto px-8 py-3 rounded-lg bg-slate-300 text-slate-500 font-bold shadow-sm cursor-not-allowed flex items-center justify-center gap-2">
                  <span class="material-symbols-outlined text-[20px]">lock</span>
                  Tidak Dapat Absen Masuk
              </button>
          </div>
      @else
          {{-- BELUM ABSEN MASUK — normal --}}
          <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 flex flex-col items-center justify-center text-center gap-4 hover:shadow-md transition-shadow">
              <div class="w-16 h-16 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center border border-emerald-100">
                  <span class="material-symbols-outlined text-3xl">login</span>
              </div>
              <div>
                  <h3 class="font-bold text-slate-800 text-lg">Catat Kehadiran (Absen Masuk)</h3>
                  <p class="text-sm text-slate-500 mt-1">Gunakan kamera depan dan aktifkan GPS Anda untuk mencatat kehadiran di radius kantor.</p>
              </div>
              <a href="{{ route('karyawan.absen.create') }}" class="mt-2 w-full md:w-auto px-8 py-3 rounded-lg bg-[#0b5e35] hover:bg-[#063826] text-white font-bold shadow-sm transition-colors flex items-center justify-center gap-2">
                  <span class="material-symbols-outlined text-[20px]">photo_camera</span>
                  Mulai Absen Masuk
              </a>
          </div>
      @endif

      {{-- ============================================= --}}
      {{-- KARTU ABSEN PULANG --}}
      {{-- ============================================= --}}
      @if($sudahAbsenMasuk)
          @if($absenHariIni->jam_pulang)
              {{-- SUDAH ABSEN PULANG --}}
              <div class="bg-blue-50 p-6 rounded-xl border border-blue-200 flex flex-col items-center justify-center text-center gap-4">
                  <div class="w-16 h-16 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center border border-blue-200">
                      <span class="material-symbols-outlined text-3xl">task_alt</span>
                  </div>
                  <div>
                      <h3 class="font-bold text-slate-800 text-lg">Absensi Hari Ini Selesai</h3>
                      <p class="text-sm text-slate-500 mt-1">
                          Masuk: <strong>{{ $absenHariIni->jam_masuk }}</strong>
                          · Pulang: <strong>{{ $absenHariIni->jam_pulang }}</strong>
                      </p>
                      @if($absenHariIni->status_lokasi_pulang === 'luar_radius')
                          <p class="text-xs text-amber-700 mt-1 font-bold">⚠ Pulang di luar radius ({{ number_format($absenHariIni->jarak_pulang ?? 0, 0, ',', '.') }} m)</p>
                      @endif
                  </div>
                  <a href="{{ route('karyawan.absen.riwayat') }}" class="text-blue-700 font-bold text-sm hover:underline">
                      Lihat Riwayat →
                  </a>
              </div>
          @else
              {{-- SUDAH MASUK, BELUM PULANG --}}
              <div class="bg-white p-6 rounded-xl shadow-sm border-2 border-orange-300 flex flex-col items-center justify-center text-center gap-4 hover:shadow-md transition-shadow">
                  <div class="w-16 h-16 rounded-full bg-orange-50 text-orange-600 flex items-center justify-center border border-orange-100">
                      <span class="material-symbols-outlined text-3xl">logout</span>
                  </div>
                  <div>
                      <h3 class="font-bold text-slate-800 text-lg">Catat Kepulangan (Absen Pulang)</h3>
                      <p class="text-sm text-slate-500 mt-1">
                          Sudah absen masuk pukul <strong>{{ $absenHariIni->jam_masuk }}</strong>.
                          Silakan absen pulang saat shift Anda berakhir.
                      </p>
                  </div>
                  <a href="{{ route('karyawan.absen.pulang') }}" class="mt-2 w-full md:w-auto px-8 py-3 rounded-lg bg-orange-500 hover:bg-orange-600 text-white font-bold shadow-sm transition-colors flex items-center justify-center gap-2">
                      <span class="material-symbols-outlined text-[20px]">photo_camera</span>
                      Mulai Absen Pulang
                  </a>
              </div>
          @endif
      @elseif($adaPengajuanDisetujui)
          {{-- BELUM MASUK + ada pengajuan → kartu pulang disabled --}}
          <div class="bg-purple-50 p-6 rounded-xl border border-purple-200 flex flex-col items-center justify-center text-center gap-4 opacity-90">
              <div class="w-16 h-16 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center border border-purple-200">
                  <span class="material-symbols-outlined text-3xl">event_available</span>
              </div>
              <div>
                  <h3 class="font-bold text-slate-800 text-lg">Absen Pulang Dinonaktifkan</h3>
                  <p class="text-sm text-slate-500 mt-1">
                      Anda sedang <strong>{{ strtolower($pengajuanHariIni->badge_jenis['label']) }}</strong> hari ini.
                      Tidak perlu absen pulang.
                  </p>
              </div>
              <button disabled
                  class="mt-2 w-full md:w-auto px-8 py-3 rounded-lg bg-slate-300 text-slate-500 font-bold shadow-sm cursor-not-allowed flex items-center justify-center gap-2">
                  <span class="material-symbols-outlined text-[20px]">lock</span>
                  Tidak Dapat Absen Pulang
              </button>
          </div>
      @else
          {{-- BELUM MASUK & tidak ada pengajuan → placeholder --}}
          <div class="bg-slate-50 p-6 rounded-xl border border-slate-200 flex flex-col items-center justify-center text-center gap-4 opacity-75">
              <div class="w-16 h-16 rounded-full bg-slate-200 text-slate-500 flex items-center justify-center border border-slate-300">
                  <span class="material-symbols-outlined text-3xl">logout</span>
              </div>
              <div>
                  <h3 class="font-bold text-slate-700 text-lg">Catat Kepulangan (Absen Pulang)</h3>
                  <p class="text-sm text-slate-500 mt-1">Anda belum absen masuk hari ini.</p>
              </div>
              <button disabled class="mt-2 w-full md:w-auto px-8 py-3 rounded-lg bg-slate-300 text-slate-500 font-bold shadow-sm cursor-not-allowed flex items-center justify-center gap-2">
                  <span class="material-symbols-outlined text-[20px]">lock</span>
                  Belum Absen Masuk
              </button>
          </div>
      @endif

  </div>

  {{-- ========================================= --}}
  {{-- AKSES CEPAT PENGAJUAN --}}
  {{-- ========================================= --}}
  <div class="mt-6 bg-white p-5 rounded-xl border border-slate-200 flex items-center justify-between gap-4">
      <div class="flex items-center gap-3">
          <span class="material-symbols-outlined text-3xl text-[#0b5e35]">description</span>
          <div>
              <div class="font-bold text-slate-800">Butuh Izin, Sakit, atau Cuti?</div>
              <div class="text-sm text-slate-500">Ajukan melalui menu Pengajuan.</div>
          </div>
      </div>
      <a href="{{ route('karyawan.pengajuan.create') }}"
          class="shrink-0 px-4 py-2 rounded-lg bg-[#0b5e35] hover:bg-[#063826] text-white text-sm font-bold transition-colors">
          Ajukan
      </a>
  </div>

@endsection

@push('scripts')
<script>
    // ==========================================
    // JAM REAL-TIME (WITA - UTC+8)
    // ==========================================
    function updateClock() {
        const now = new Date();
        const utc = now.getTime() + (now.getTimezoneOffset() * 60000);
        const wita = new Date(utc + (3600000 * 8));

        const hh = String(wita.getHours()).padStart(2, '0');
        const mm = String(wita.getMinutes()).padStart(2, '0');
        const ss = String(wita.getSeconds()).padStart(2, '0');

        const el = document.getElementById('live-clock');
        if (el) el.innerText = `${hh}:${mm}:${ss}`;
    }

    updateClock();
    setInterval(updateClock, 1000);
</script>
@endpush