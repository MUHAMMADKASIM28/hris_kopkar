@extends('layouts.admin')

@section('title', 'Dashboard Admin - HRIS')
@section('header_title', 'Dashboard')
@section('header_subtitle', 'Tinjauan Keamanan & Sistem')

@section('content')
  <!-- Greeting -->
  <section class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
    <div class="flex flex-col gap-1 min-w-0">
      <div class="flex items-center gap-2">
        <span class="inline-flex items-center gap-1 text-xs text-emerald-700 font-medium bg-emerald-50 px-2.5 py-0.5 rounded-full border border-emerald-200">
          <span class="h-2 w-2 rounded-full bg-emerald-600 animate-pulse"></span> Sistem Terhubung
        </span>
      </div>
      <h1 class="font-['Plus_Jakarta_Sans'] text-2xl text-slate-900 font-bold tracking-tight">Pusat Kendali Infrastruktur</h1>
      <p class="text-sm text-slate-500 max-w-2xl">Pantau aktivitas login pengguna, manajemen hak akses, dan pengaturan master data perusahaan.</p>
    </div>
  </section>

  <!-- KPI Cards -->
  <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
    <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-200 flex flex-col justify-between">
      <div class="flex items-start justify-between">
        <div class="flex flex-col">
          <span class="text-[11px] uppercase tracking-wider text-slate-500 font-bold">Total Pengguna Aktif</span>
          <span class="text-3xl font-bold text-slate-900 mt-1 font-['Plus_Jakarta_Sans']">{{ $totalPengguna }}</span>
        </div>
        <div class="w-10 h-10 rounded-lg bg-emerald-50 text-[#0b5e35] flex items-center justify-center">
          <span class="material-symbols-outlined text-2xl">group</span>
        </div>
      </div>
    </div>
    <div class="bg-white rounded-xl p-5 shadow-sm border border-slate-200 flex flex-col justify-between">
      <div class="flex items-start justify-between">
        <div class="flex flex-col">
          <span class="text-[11px] uppercase tracking-wider text-slate-500 font-bold">Total Cabang / Unit</span>
          <span class="text-3xl font-bold text-slate-900 mt-1 font-['Plus_Jakarta_Sans']">{{ $totalUnit }}</span>
        </div>
        <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
          <span class="material-symbols-outlined text-2xl">corporate_fare</span>
        </div>
      </div>
    </div>
    <div class="bg-amber-50 rounded-xl p-5 shadow-sm border border-amber-200 flex flex-col justify-between">
      <div class="flex items-start justify-between">
        <div class="flex flex-col">
          <span class="text-[11px] uppercase tracking-wider text-amber-800 font-bold">Belum Ganti Sandi</span>
          <span class="text-3xl font-bold text-amber-700 mt-1 font-['Plus_Jakarta_Sans']">{{ $belumGantiSandi }}</span>
        </div>
        <div class="w-10 h-10 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center">
          <span class="material-symbols-outlined text-2xl">lock_reset</span>
        </div>
      </div>
    </div>
  </section>

  <!-- Activity Log -->
  <section class="bg-white rounded-xl p-6 shadow-sm border border-slate-200 flex flex-col gap-4">
    <div class="flex items-center justify-between pb-2 border-b border-slate-100">
      <h2 class="font-['Plus_Jakarta_Sans'] text-lg text-slate-900 font-bold">Riwayat Akses Terakhir (Log Keamanan)</h2>
    </div>
    <div class="flex flex-col gap-3">
      @forelse($logKeamanan as $log)
      <div class="flex items-center justify-between p-3 rounded-lg bg-slate-50 border border-slate-100">
        <div class="flex items-center gap-3">
          <div class="w-8 h-8 rounded-full bg-emerald-100 text-[#004424] flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-sm">login</span>
          </div>
          <div class="flex flex-col">
            <span class="text-sm text-slate-800 font-semibold">{{ $log->name }} berhasil login</span>
            <span class="text-xs text-slate-500">IP Address: {{ $log->last_login_ip }}</span>
          </div>
        </div>
        <div class="text-xs text-slate-500 font-medium">{{ \Carbon\Carbon::parse($log->last_login_at)->diffForHumans() }}</div>
      </div>
      @empty
      <div class="p-3 text-sm text-center text-slate-500">Belum ada riwayat aktivitas.</div>
      @endforelse
    </div>
  </section>
@endsection