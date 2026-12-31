@extends('layouts.hr')

@section('title', 'Dashboard HR - HRIS KOPKAR')
@section('header_title', 'Dashboard HR')
@section('header_subtitle', 'Ringkasan Kepegawaian')

@section('content')

  <!-- Greeting -->
  <section class="relative mb-4 overflow-hidden rounded-2xl bg-gradient-to-r from-[#063826] via-[#0b5e35] to-[#147a49] p-5 sm:p-6 text-white shadow-sm">
    <div class="pointer-events-none absolute -right-10 -top-16 h-48 w-48 rounded-full border-[24px] border-white/5"></div>
    <div class="relative flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
      <div class="min-w-0">
        <p class="text-xs font-semibold uppercase tracking-[0.16em] text-emerald-100/80">Dashboard Human Resources</p>
        <h1 class="mt-1 font-['Plus_Jakarta_Sans'] text-xl sm:text-2xl font-bold tracking-tight">
          Selamat Datang, {{ Auth::user()->name }}!
        </h1>
        <p class="mt-1 text-sm text-emerald-50/90">Ringkasan kehadiran dan pengajuan karyawan.</p>
      </div>
      <div class="flex shrink-0 flex-col gap-2 rounded-xl border border-white/15 bg-white/10 px-4 py-3 backdrop-blur-sm sm:min-w-[230px]">
        <div class="flex items-center gap-2 text-xs font-medium text-emerald-50">
          <span class="material-symbols-outlined text-base">calendar_today</span>
          <span>{{ now('Asia/Makassar')->translatedFormat('l, d F Y') }}</span>
        </div>
        <div class="flex items-center gap-2">
          <span class="material-symbols-outlined text-xl text-emerald-100">schedule</span>
          <time id="hr-dashboard-clock" class="font-mono text-2xl font-bold tabular-nums" datetime="{{ now('Asia/Makassar')->toIso8601String() }}">{{ now('Asia/Makassar')->format('H:i:s') }}</time>
          <span class="text-xs text-emerald-100">WITA</span>
        </div>
      </div>
    </div>
  </section>
  @push('scripts')
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const clock = document.getElementById('hr-dashboard-clock');
      if (!clock) return;
      const updateClock = () => {
        clock.textContent = new Intl.DateTimeFormat('id-ID', {
          timeZone: 'Asia/Makassar', hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false
        }).format(new Date());
      };
      updateClock();
      window.setInterval(updateClock, 1000);
    });
  </script>
  @endpush

  {{-- ========================================== --}}
  {{-- GRID ATAS: NOTIFIKASI KONTRAK & WIDGET KPI --}}
  {{-- ========================================== --}}
  {{-- Hapus items-start agar kedua card tingginya sama (stretch) --}}
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-4">
      
      {{-- KIRI: PANEL NOTIFIKASI KONTRAK (Lebar 2 Kolom) --}}
      <div class="lg:col-span-2">
          @if($kontrak30Hari->count() > 0)
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden flex flex-col h-full">
                
                {{-- Header Panel --}}
                <div class="px-4 py-2 border-b border-slate-200 bg-slate-50 flex items-center justify-between shrink-0">
                    <div class="flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-amber-500 text-[18px]">notifications_active</span>
                        <h3 class="font-bold text-slate-800 text-[13px]">Notifikasi Masa Kontrak (≤ 30 Hari)</h3>
                    </div>
                    <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-700 text-[10px] font-bold border border-amber-200">
                        {{ $kontrak30Hari->count() }} Karyawan
                    </span>
                </div>

                {{-- Area List (max-h 154px pas untuk 2 data) --}}
                <div class="overflow-y-auto custom-scrollbar max-h-[154px] flex-1">
                    <div class="divide-y divide-slate-100">
                        @foreach($kontrak30Hari as $k)
                            @php
                                $tmtDate = \Carbon\Carbon::parse($k->tmt_habis_kontrak)->startOfDay();
                                $today = now()->startOfDay();
                                $selisihHari = (int) $today->diffInDays($tmtDate, false);
                                
                                if ($selisihHari > 7) {
                                    $statusWaktu = 'Sisa ' . $selisihHari . ' Hari';
                                    $badgeColor = 'bg-amber-50 text-amber-700 border-amber-200';
                                } elseif ($selisihHari > 0) {
                                    $statusWaktu = 'Sisa ' . $selisihHari . ' Hari';
                                    $badgeColor = 'bg-red-50 text-red-700 border-red-200';
                                } elseif ($selisihHari === 0) {
                                    $statusWaktu = 'Hari Ini';
                                    $badgeColor = 'bg-red-50 text-red-700 border-red-200';
                                } else {
                                    $statusWaktu = 'Lewat ' . abs($selisihHari) . ' Hari';
                                    $badgeColor = 'bg-red-100 text-red-800 border-red-300';
                                }
                            @endphp
                            
                            <a href="{{ route('hr.karyawan.show', $k->id) }}" class="flex items-start justify-between p-3 hover:bg-slate-50 transition-colors group">
                                <div class="flex items-start gap-3 min-w-0 pr-4">
                                    <div class="w-8 h-8 rounded-full bg-slate-100 text-slate-600 flex items-center justify-center font-bold text-[11px] shrink-0 border border-slate-200 mt-0.5">
                                        {{ strtoupper(substr($k->nama_lengkap, 0, 1)) }}
                                    </div>
                                    <div class="flex flex-col min-w-0">
                                        <span class="font-bold text-slate-800 text-sm group-hover:text-[#0b5e35] truncate">{{ $k->nama_lengkap }}</span>
                                        <span class="text-[11px] text-slate-500 truncate">{{ $k->nik }} · {{ $k->status_karyawan }}</span>
                                        <span class="text-[11px] text-slate-400 truncate">{{ $k->unitKerja->nama_unit ?? '-' }} · {{ $k->posisi->nama_posisi ?? '-' }}</span>
                                    </div>
                                </div>
                                <div class="flex flex-col items-end shrink-0 mt-0.5">
                                    <span class="text-[11px] font-mono text-slate-500 mb-1">{{ $tmtDate->translatedFormat('d M Y') }}</span>
                                    <span class="inline-block px-2 py-0.5 rounded text-[9px] font-bold border {{ $badgeColor }}">
                                        {{ $statusWaktu }}
                                    </span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
          @else
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden h-full flex flex-col items-center justify-center p-6 text-center min-h-[193px]">
                <span class="material-symbols-outlined text-4xl text-emerald-300 mb-2">verified</span>
                <h3 class="font-bold text-slate-800 text-sm">Tidak Ada Kontrak Habis</h3>
                <p class="text-xs text-slate-500 mt-1">Tidak ada masa kontrak karyawan yang berakhir dalam 30 hari ke depan.</p>
            </div>
          @endif
      </div>

      {{-- KANAN: WIDGET MONITORING KPI BULAN INI (Lebar 1 Kolom) --}}
      <div class="lg:col-span-1 bg-white rounded-xl shadow-sm border border-slate-200 flex flex-col h-full">
          
          {{-- Header: Judul dan Periode Sejajar --}}
          <div class="px-4 py-2 border-b border-slate-200 bg-[#0b5e35]/5 flex items-center justify-between shrink-0">
              <h3 class="font-bold text-[#0b5e35] text-[13px] flex items-center gap-1.5">
                  <span class="material-symbols-outlined text-[16px] text-[#0b5e35]">leaderboard</span>
                  Penilaian KPI
              </h3>
              <p class="text-[10px] text-slate-500 uppercase tracking-wider font-bold">
                  {{ \Carbon\Carbon::createFromFormat('Y-m', $periodeSekarang)->translatedFormat('F Y') }}
              </p>
          </div>
          
          {{-- Body KPI --}}
          <div class="p-4 flex flex-col justify-between flex-1">
              <div>
                  <div class="flex items-end justify-between mb-1">
                      <div>
                          <div class="text-2xl font-bold text-slate-800">{{ $sudahDinilai }} <span class="text-xs text-slate-400 font-medium">/ {{ $totalKaryawanAktif }}</span></div>
                          <div class="text-[11px] font-semibold text-slate-500">Karyawan dinilai</div>
                      </div>
                      <div class="text-right pb-1">
                          <span class="text-lg font-bold {{ $persentaseKpi == 100 ? 'text-emerald-600' : 'text-amber-600' }}">{{ $persentaseKpi }}%</span>
                      </div>
                  </div>
                  
                  {{-- Progress Bar --}}
                  <div class="w-full bg-slate-100 rounded-full h-2 mt-2 border border-slate-200">
                      <div class="bg-[#0b5e35] h-2 rounded-full transition-all duration-500" style="width: {{ $persentaseKpi }}%"></div>
                  </div>
              </div>

              {{-- Badge Status (Diperbesar agar sejajar dengan card kiri) --}}
              @if($belumDinilai > 0)
                  <a href="{{ route('hr.kpi.evaluasi.index', ['periode' => $periodeSekarang]) }}" 
                     class="flex items-center gap-2 text-xs font-bold text-amber-600 bg-amber-50 hover:bg-amber-100 py-2.5 px-3 rounded-lg border border-amber-200 transition-colors group mt-4">
                      <span class="material-symbols-outlined text-[18px]">pending_actions</span>
                      {{ $belumDinilai }} karyawan belum dinilai
                      <span class="material-symbols-outlined text-[16px] ml-auto group-hover:translate-x-0.5 transition-transform">arrow_forward</span>
                  </a>
              @else
                  <div class="flex items-center gap-2 text-xs font-bold text-emerald-600 bg-emerald-50 py-2.5 px-3 rounded-lg border border-emerald-100 mt-4">
                      <span class="material-symbols-outlined text-[18px]">check_circle</span>
                      Semua karyawan sudah dinilai
                  </div>
              @endif
          </div>
          
      </div>

  </div>

  {{-- ========================================== --}}
  {{-- BANNER: PENGAJUAN MENUNGGU --}}
  {{-- ========================================== --}}
  @if($pengajuanMenunggu > 0)
    <a href="{{ route('hr.pengajuan.index') }}"
        class="flex items-center gap-4 p-5 rounded-xl bg-amber-50 border-2 border-amber-300 hover:bg-amber-100 transition-colors mb-4">
        <div class="w-12 h-12 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center border border-amber-300 shrink-0">
            <span class="material-symbols-outlined text-2xl">pending_actions</span>
        </div>
        <div class="flex-1 min-w-0">
            <div class="font-bold text-amber-900 text-base">
                {{ $pengajuanMenunggu }} pengajuan menunggu persetujuan {{ Auth::user()->role === 'hr' ? 'Anda' : 'Admin HR' }}
            </div>
            <div class="text-sm text-amber-700">
                {{ Auth::user()->role === 'hr' ? 'Klik untuk meninjau dan memproses pengajuan.' : 'Super Admin dapat memantau; keputusan tetap dilakukan Admin HR.' }}
            </div>
        </div>
        <span class="material-symbols-outlined text-amber-700 shrink-0">arrow_forward</span>
    </a>
  @endif

  {{-- ========================================== --}}
  {{-- VISUALISASI DATA (STATISTIK) --}}
  {{-- ========================================== --}}
  <section class="mb-4">
    <h2 class="text-sm font-bold text-slate-600 uppercase tracking-wider mb-3">Statistik Kepegawaian</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        
        {{-- 1. Komposisi Divisi --}}
        <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-200">
            <h3 class="font-bold text-slate-800 text-sm mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined text-[#0b5e35]">corporate_fare</span> Komposisi Divisi
            </h3>
            <div class="relative h-48 w-full flex justify-center">
                <canvas id="chartDivisi"></canvas>
            </div>
        </div>

        {{-- 2. Komposisi Seksi (Unit Kerja) --}}
        <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-200">
            <h3 class="font-bold text-slate-800 text-sm mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined text-[#0b5e35]">schema</span> Komposisi Unit Kerja
            </h3>
            <div class="relative h-48 w-full">
                <canvas id="chartUnit"></canvas>
            </div>
        </div>

        {{-- 3. Komposisi Status Karyawan --}}
        <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-200">
            <h3 class="font-bold text-slate-800 text-sm mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined text-[#0b5e35]">badge</span> Status Karyawan
            </h3>
            <div class="relative h-48 w-full flex justify-center">
                <canvas id="chartStatus"></canvas>
            </div>
        </div>

        {{-- 4. Komposisi Umur --}}
        <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-200">
            <h3 class="font-bold text-slate-800 text-sm mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined text-[#0b5e35]">cake</span> Komposisi Umur
            </h3>
            <div class="relative h-48 w-full">
                <canvas id="chartUmur"></canvas>
            </div>
        </div>

        {{-- 5. Komposisi Jenis Kelamin --}}
        <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-200">
            <h3 class="font-bold text-slate-800 text-sm mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined text-[#0b5e35]">wc</span> Komposisi Jenis Kelamin
            </h3>
            <div class="relative h-48 w-full flex justify-center">
                <canvas id="chartGender"></canvas>
            </div>
        </div>

        {{-- 6. Komposisi Pendidikan --}}
        <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-200">
            <h3 class="font-bold text-slate-800 text-sm mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined text-[#0b5e35]">school</span> Komposisi Pendidikan
            </h3>
            <div class="relative h-48 w-full">
                <canvas id="chartPendidikan"></canvas>
            </div>
        </div>

    </div>
  </section>

  {{-- ========================================== --}}
  {{-- STATISTIK KEHADIRAN HARI INI --}}
  {{-- ========================================== --}}
  <section class="mb-4">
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
  <section class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-4">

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
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Palet Warna Hijau (Sesuai Tema)
        const colors = ['#0b5e35', '#10b981', '#34d399', '#6ee7b7', '#a7f3d0', '#d1fae5'];
        
        // Pengaturan default Chart.js
        Chart.defaults.font.family = "'Inter', sans-serif";
        Chart.defaults.color = '#64748b';

        // 1. Chart Divisi (Doughnut)
        new Chart(document.getElementById('chartDivisi'), {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($komposisiDivisi->keys()) !!},
                datasets: [{
                    data: {!! json_encode($komposisiDivisi->values()) !!},
                    backgroundColor: colors,
                    borderWidth: 0
                }]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'right' } }, cutout: '70%' }
        });

        // 2. Chart Unit Kerja (Bar Horizontal)
        new Chart(document.getElementById('chartUnit'), {
            type: 'bar',
            data: {
                labels: {!! json_encode($komposisiUnit->keys()->map(fn($k) => Str::limit($k, 15))) !!},
                datasets: [{
                    label: 'Jumlah',
                    data: {!! json_encode($komposisiUnit->values()) !!},
                    backgroundColor: '#10b981',
                    borderRadius: 4
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { x: { grid: { display: false } }, y: { grid: { display: false } } }
            }
        });

        // 3. Chart Gender (Doughnut)
        new Chart(document.getElementById('chartGender'), {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($komposisiGender->keys()) !!},
                datasets: [{
                    data: {!! json_encode($komposisiGender->values()) !!},
                    backgroundColor: ['#0b5e35', '#a7f3d0'],
                    borderWidth: 0
                }]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'right' } }, cutout: '70%' }
        });

        // 4. Chart Umur (Bar Vertikal)
        new Chart(document.getElementById('chartUmur'), {
            type: 'bar',
            data: {
                labels: {!! json_encode(array_keys($komposisiUmur)) !!},
                datasets: [{
                    label: 'Jumlah',
                    data: {!! json_encode(array_values($komposisiUmur)) !!},
                    backgroundColor: '#34d399',
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } }, x: { grid: { display: false } } }
            }
        });

        // 5. Chart Pendidikan (Bar Vertikal)
        new Chart(document.getElementById('chartPendidikan'), {
            type: 'bar',
            data: {
                labels: {!! json_encode($komposisiPendidikan->keys()) !!},
                datasets: [{
                    label: 'Jumlah',
                    data: {!! json_encode($komposisiPendidikan->values()) !!},
                    backgroundColor: '#10b981',
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } }, x: { grid: { display: false } } }
            }
        });

        // 6. Chart Status Karyawan (Doughnut)
        new Chart(document.getElementById('chartStatus'), {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($komposisiStatus->keys()) !!},
                datasets: [{
                    data: {!! json_encode($komposisiStatus->values()) !!},
                    backgroundColor: ['#0b5e35', '#34d399', '#a7f3d0'],
                    borderWidth: 0
                }]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'right' } }, cutout: '70%' }
        });
    });
</script>
@endpush