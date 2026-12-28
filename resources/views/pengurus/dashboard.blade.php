@extends('layouts.pengurus')

@section('title', 'Dashboard Pengurus - HRIS KOPKAR')
@section('header_title', 'Dashboard Pengurus')
@section('header_subtitle', 'Ringkasan & Laporan')

@section('content')
  <section class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
    <div>
      <h1 class="font-['Plus_Jakarta_Sans'] text-2xl text-slate-900 font-bold tracking-tight">Selamat Datang, {{ Auth::user()->name }}!</h1>
      <p class="text-sm text-slate-500 mt-1">Ringkasan kondisi kepegawaian per {{ now()->translatedFormat('l, d F Y') }}.</p>
    </div>
    <span class="inline-flex items-center gap-2 self-start px-3 py-2 rounded-lg bg-blue-50 text-blue-700 border border-blue-200 text-xs font-bold">
      <span class="material-symbols-outlined text-base">visibility</span>
      MODE BACA SAJA
    </span>
  </section>

  <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
      <div class="flex items-center justify-between"><p class="text-sm text-slate-500 font-medium">Karyawan Aktif</p><span class="material-symbols-outlined text-emerald-700">groups</span></div>
      <p class="text-3xl font-bold text-slate-900 mt-3 tabular-nums">{{ number_format($totalKaryawan) }}</p>
      <p class="text-xs text-slate-400 mt-1">Total karyawan aktif</p>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
      <div class="flex items-center justify-between"><p class="text-sm text-slate-500 font-medium">Sudah Absen Masuk</p><span class="material-symbols-outlined text-emerald-700">login</span></div>
      <p class="text-3xl font-bold text-slate-900 mt-3 tabular-nums">{{ number_format($sudahAbsenMasuk) }}</p>
      <p class="text-xs text-slate-400 mt-1">Kehadiran hari ini</p>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
      <div class="flex items-center justify-between"><p class="text-sm text-slate-500 font-medium">Sudah Absen Pulang</p><span class="material-symbols-outlined text-blue-700">logout</span></div>
      <p class="text-3xl font-bold text-slate-900 mt-3 tabular-nums">{{ number_format($sudahAbsenPulang) }}</p>
      <p class="text-xs text-slate-400 mt-1">Kehadiran hari ini</p>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
      <div class="flex items-center justify-between"><p class="text-sm text-slate-500 font-medium">Belum Absen Masuk</p><span class="material-symbols-outlined text-amber-600">schedule</span></div>
      <p class="text-3xl font-bold text-slate-900 mt-3 tabular-nums">{{ number_format($belumAbsen) }}</p>
      <p class="text-xs text-slate-400 mt-1">Di luar pengajuan yang disetujui</p>
    </div>
  </section>

  <section class="grid grid-cols-1 lg:grid-cols-3 gap-4">
    <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
      <div class="px-5 py-4 border-b border-slate-100">
        <h2 class="font-bold text-slate-800">Ringkasan Pengajuan</h2>
        <p class="text-xs text-slate-500 mt-1">Jumlah pengajuan berdasarkan status, tanpa menampilkan identitas atau lampiran.</p>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 p-5">
        <div class="rounded-lg bg-amber-50 border border-amber-100 p-4"><p class="text-xs font-semibold text-amber-700">Menunggu</p><p class="text-2xl font-bold text-amber-800 mt-2 tabular-nums">{{ number_format($pengajuanMenunggu) }}</p></div>
        <div class="rounded-lg bg-emerald-50 border border-emerald-100 p-4"><p class="text-xs font-semibold text-emerald-700">Disetujui</p><p class="text-2xl font-bold text-emerald-800 mt-2 tabular-nums">{{ number_format($pengajuanDisetujui) }}</p></div>
        <div class="rounded-lg bg-red-50 border border-red-100 p-4"><p class="text-xs font-semibold text-red-700">Ditolak</p><p class="text-2xl font-bold text-red-800 mt-2 tabular-nums">{{ number_format($pengajuanDitolak) }}</p></div>
      </div>
      <div class="px-5 pb-5"><p class="text-xs text-slate-500">Persetujuan dan penolakan pengajuan hanya dapat dilakukan oleh Admin HR.</p></div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
      <div class="flex items-center justify-between"><h2 class="font-bold text-slate-800">Monitoring KPI</h2><span class="text-xs text-slate-500">{{ $periode }}</span></div>
      <p class="text-3xl font-bold text-slate-900 mt-4 tabular-nums">{{ number_format($kpiSelesai) }}</p>
      <p class="text-xs text-slate-500 mt-1">Evaluasi tercatat bulan ini</p>
      <div class="w-full h-2 bg-slate-100 rounded-full mt-4 overflow-hidden"><div class="h-2 bg-emerald-700 rounded-full" style="width: {{ $persentaseKpi }}%"></div></div>
      <p class="text-sm font-bold text-emerald-800 mt-2">{{ $persentaseKpi }}% dibanding jumlah karyawan aktif</p>
    </div>
  </section>

  <section class="grid grid-cols-1 lg:grid-cols-2 gap-4">
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
      <h2 class="font-bold text-slate-800">Status Kepegawaian</h2>
      <p class="text-xs text-slate-500 mt-1">Komposisi karyawan aktif berdasarkan status kerja.</p>
      <div class="mt-4 divide-y divide-slate-100">
        @forelse($komposisiStatus as $status)
          <div class="flex items-center justify-between py-3 gap-4"><span class="text-sm text-slate-600">{{ $status->label }}</span><span class="text-sm font-bold text-slate-900 tabular-nums">{{ number_format($status->total) }}</span></div>
        @empty
          <p class="text-sm text-slate-500 py-4">Belum ada data ringkasan.</p>
        @endforelse
      </div>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
      <h2 class="font-bold text-slate-800">Informasi Umum</h2>
      <p class="text-xs text-slate-500 mt-1">Indikator administrasi yang dapat dipantau.</p>
      <div class="mt-4 flex items-center justify-between py-3 border-b border-slate-100 gap-4"><span class="text-sm text-slate-600">Kontrak berakhir dalam 30 hari</span><span class="text-lg font-bold text-slate-900 tabular-nums">{{ number_format($kontrakSegera) }}</span></div>
      <div class="mt-4 rounded-lg bg-blue-50 border border-blue-100 p-4">
        <div class="flex items-start gap-2"><span class="material-symbols-outlined text-blue-700">info</span><p class="text-xs leading-relaxed text-blue-800">Halaman ini hanya menyajikan data agregat. Data pribadi karyawan, detail absensi, dokumen, dan tindakan pengelolaan tetap berada pada kewenangan HR sesuai hak aksesnya.</p></div>
      </div>
    </div>
  </section>

  <section class="mb-4">
    <h2 class="text-sm font-bold text-slate-600 uppercase tracking-wider mb-3">Statistik Kepegawaian</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
      <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-200"><h3 class="font-bold text-slate-800 text-sm mb-4 flex items-center gap-2"><span class="material-symbols-outlined text-[#0b5e35]">corporate_fare</span> Komposisi Divisi</h3><div class="relative h-48 w-full flex justify-center"><canvas id="chartDivisi"></canvas></div></div>
      <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-200"><h3 class="font-bold text-slate-800 text-sm mb-4 flex items-center gap-2"><span class="material-symbols-outlined text-[#0b5e35]">schema</span> Komposisi Unit Kerja</h3><div class="relative h-48 w-full"><canvas id="chartUnit"></canvas></div></div>
      <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-200"><h3 class="font-bold text-slate-800 text-sm mb-4 flex items-center gap-2"><span class="material-symbols-outlined text-[#0b5e35]">badge</span> Status Karyawan</h3><div class="relative h-48 w-full flex justify-center"><canvas id="chartStatus"></canvas></div></div>
      <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-200"><h3 class="font-bold text-slate-800 text-sm mb-4 flex items-center gap-2"><span class="material-symbols-outlined text-[#0b5e35]">cake</span> Komposisi Umur</h3><div class="relative h-48 w-full"><canvas id="chartUmur"></canvas></div></div>
      <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-200"><h3 class="font-bold text-slate-800 text-sm mb-4 flex items-center gap-2"><span class="material-symbols-outlined text-[#0b5e35]">wc</span> Komposisi Jenis Kelamin</h3><div class="relative h-48 w-full flex justify-center"><canvas id="chartGender"></canvas></div></div>
      <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-200"><h3 class="font-bold text-slate-800 text-sm mb-4 flex items-center gap-2"><span class="material-symbols-outlined text-[#0b5e35]">school</span> Komposisi Pendidikan</h3><div class="relative h-48 w-full"><canvas id="chartPendidikan"></canvas></div></div>
    </div>
  </section>
@endsection

 
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof Chart === 'undefined') return;
    const colors = ['#0b5e35', '#10b981', '#34d399', '#6ee7b7', '#a7f3d0', '#d1fae5'];
    Chart.defaults.font.family = "'Inter', sans-serif";
    Chart.defaults.color = '#64748b';
    new Chart(document.getElementById('chartDivisi'), { type: 'doughnut', data: { labels: {!! json_encode($komposisiDivisi->keys()) !!}, datasets: [{ data: {!! json_encode($komposisiDivisi->values()) !!}, backgroundColor: colors, borderWidth: 0 }] }, options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'right' } }, cutout: '70%' } });
    new Chart(document.getElementById('chartUnit'), { type: 'bar', data: { labels: {!! json_encode($komposisiUnit->keys()->map(fn($nama) => \Illuminate\Support\Str::limit($nama, 15))) !!}, datasets: [{ label: 'Jumlah', data: {!! json_encode($komposisiUnit->values()) !!}, backgroundColor: '#10b981', borderRadius: 4 }] }, options: { indexAxis: 'y', responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { grid: { display: false }, beginAtZero: true }, y: { grid: { display: false } } } } });
    new Chart(document.getElementById('chartStatus'), { type: 'doughnut', data: { labels: {!! json_encode($komposisiStatus->pluck('label')) !!}, datasets: [{ data: {!! json_encode($komposisiStatus->pluck('total')) !!}, backgroundColor: colors, borderWidth: 0 }] }, options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'right' } }, cutout: '70%' } });
    new Chart(document.getElementById('chartUmur'), { type: 'bar', data: { labels: {!! json_encode(array_keys($komposisiUmur)) !!}, datasets: [{ label: 'Jumlah', data: {!! json_encode(array_values($komposisiUmur)) !!}, backgroundColor: '#34d399', borderRadius: 4 }] }, options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } }, x: { grid: { display: false } } } } });
    new Chart(document.getElementById('chartGender'), { type: 'doughnut', data: { labels: {!! json_encode($komposisiGender->keys()) !!}, datasets: [{ data: {!! json_encode($komposisiGender->values()) !!}, backgroundColor: ['#0b5e35', '#a7f3d0'], borderWidth: 0 }] }, options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'right' } }, cutout: '70%' } });
    new Chart(document.getElementById('chartPendidikan'), { type: 'bar', data: { labels: {!! json_encode($komposisiPendidikan->keys()) !!}, datasets: [{ label: 'Jumlah', data: {!! json_encode($komposisiPendidikan->values()) !!}, backgroundColor: '#10b981', borderRadius: 4 }] }, options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } }, x: { grid: { display: false } } } } });
});
</script>
@endpush
