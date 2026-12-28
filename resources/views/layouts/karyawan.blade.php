<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
  <meta name="theme-color" content="#063826">
  <meta name="mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
  <link rel="apple-touch-icon" href="{{ asset('images/pwa-icon.svg') }}">
  <title>@yield('title', 'Portal Karyawan - HRIS')</title>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  
  @stack('styles')
  
  <style>
    .modal { transition: opacity 0.25s ease; }
    body.modal-active { overflow: hidden !important; }
  </style>
</head>
<body class="dashboard-shell bg-slate-50 font-sans text-slate-800 antialiased min-h-screen {{ request()->routeIs('admin.dashboard', 'hr.dashboard', 'pengurus.dashboard', 'karyawan.dashboard') ? 'dashboard-home' : '' }}" x-data="{ sidebarOpen: false }">
  <x-page-skeleton />

  @php
    $karyawanLayout = Auth::user()->karyawan;
    $sedangCuti = $karyawanLayout ? \App\Models\Pengajuan::where('karyawan_id', $karyawanLayout->id)
        ->where('status', 'disetujui')
        ->where('tanggal_mulai', '<=', now()->toDateString())
        ->where('tanggal_selesai', '>=', now()->toDateString())
        ->exists() : false;
  @endphp

  <!-- Overlay Gelap di HP saat Sidebar terbuka -->
  <div x-show="sidebarOpen" 
       x-transition.opacity 
       @click="sidebarOpen = false" 
       class="fixed inset-0 bg-black/50 z-40 lg:hidden" 
       style="display: none;"></div>

  <!-- SIDEBAR KARYAWAN (Responsive Drawer) -->
  <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" 
         class="fixed left-0 top-0 h-full w-64 bg-[#063826] z-50 flex flex-col justify-between shadow-xl transition-transform duration-300 lg:translate-x-0">
    <div class="flex flex-col">
      <div class="h-20 px-4 flex items-center gap-3 border-b border-emerald-950/60 bg-[#042d1e] shrink-0">
        <div class="h-10 w-10 lg:h-11 lg:w-11 rounded-lg bg-white p-1 flex items-center justify-center shrink-0 shadow-sm overflow-hidden">
            <img src="{{ asset('images/logo_kopkar.png') }}" alt="Logo" class="h-full w-full object-contain">
        </div>
        <div class="flex flex-col min-w-0">
          <span class="font-['Plus_Jakarta_Sans'] text-[15px] leading-tight text-white font-bold tracking-tight truncate">HRIS KOPKAR</span>
          <span class="text-[11px] text-emerald-300/80 uppercase tracking-wider truncate font-medium">Portal Karyawan</span>
        </div>
      </div>
      
      <div class="px-4 py-3"><span class="text-[11px] text-emerald-300/60 uppercase px-1 tracking-wider font-semibold">Menu Utama</span></div>
      
      <nav class="flex flex-col gap-1.5 px-3">
        <a href="{{ route('karyawan.dashboard') }}" @click="sidebarOpen = false" class="flex items-center gap-2 px-3 py-2 rounded-lg {{ request()->routeIs('karyawan.dashboard') ? 'bg-[#0b5e35] text-white font-medium shadow-sm border-l-4 border-emerald-400' : 'text-emerald-100/75 hover:bg-[#0b4d2c]/60 hover:text-white' }} transition-colors">
          <span class="material-symbols-outlined text-[20px]">space_dashboard</span>
          <span class="text-sm">Dashboard</span>
        </a>
        @if(!$sedangCuti)
            <a href="{{ route('karyawan.absen.create') }}" @click="sidebarOpen = false" class="flex items-center gap-2 px-3 py-2 rounded-lg {{ request()->routeIs('karyawan.absen.create') ? 'bg-[#0b5e35] text-white font-medium shadow-sm border-l-4 border-emerald-400' : 'text-emerald-100/75 hover:bg-[#0b4d2c]/60 hover:text-white' }} transition-colors">
              <span class="material-symbols-outlined text-[20px]">co_present</span>
              <span class="text-sm">Absensi Kehadiran</span>
            </a>
        @endif
        <a href="{{ route('karyawan.absen.riwayat') }}" @click="sidebarOpen = false" class="flex items-center gap-2 px-3 py-2 rounded-lg {{ request()->routeIs('karyawan.absen.riwayat') ? 'bg-[#0b5e35] text-white font-medium shadow-sm border-l-4 border-emerald-400' : 'text-emerald-100/75 hover:bg-[#0b4d2c]/60 hover:text-white' }} transition-colors">
          <span class="material-symbols-outlined text-[20px]">history</span>
          <span class="text-sm">Riwayat Absensi</span>
        </a>
        <a href="{{ route('karyawan.utj.index') }}" @click="sidebarOpen = false" class="flex items-center gap-2 px-3 py-2 rounded-lg {{ request()->routeIs('karyawan.utj.*') ? 'bg-[#0b5e35] text-white font-medium shadow-sm border-l-4 border-emerald-400' : 'text-emerald-100/75 hover:bg-[#0b4d2c]/60 hover:text-white' }} transition-colors">
          <span class="material-symbols-outlined text-[20px]">picture_as_pdf</span>
          <span class="text-sm">Uraian Tugas (UTJ)</span>
        </a>
        <a href="{{ route('karyawan.pengajuan.index') }}" @click="sidebarOpen = false" class="flex items-center gap-2 px-3 py-2 rounded-lg {{ request()->routeIs('karyawan.pengajuan.*') ? 'bg-[#0b5e35] text-white font-medium shadow-sm border-l-4 border-emerald-400' : 'text-emerald-100/75 hover:bg-[#0b4d2c]/60 hover:text-white' }} transition-colors">
          <span class="material-symbols-outlined text-[20px]">description</span>
          <span class="text-sm">Pengajuan</span>
        </a>
        <a href="{{ route('karyawan.kpi.index') }}" @click="sidebarOpen = false" class="flex items-center gap-2 px-3 py-2 rounded-lg {{ request()->routeIs('karyawan.kpi.*') ? 'bg-[#0b5e35] text-white font-medium shadow-sm border-l-4 border-emerald-400' : 'text-emerald-100/75 hover:bg-[#0b4d2c]/60 hover:text-white' }} transition-colors">
          <span class="material-symbols-outlined text-[20px]">leaderboard</span>
          <span class="text-sm">Penilaian KPI</span>
        </a>
      </nav>
    </div>
    

    <div class="p-4 border-t border-emerald-950/60">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="flex items-center justify-center gap-2 w-full py-2 px-3 rounded-lg bg-red-600 hover:bg-red-700 text-white transition-colors shadow-sm text-sm font-semibold">
                <span class="material-symbols-outlined text-[18px]">logout</span>
                <span>Keluar Aplikasi</span>
            </button>
        </form>
    </div>
  </aside>

  <div class="lg:pl-64 flex flex-col min-h-screen">
    <!-- HEADER ATAS (Responsive) -->
    <header class="sticky top-0 h-16 bg-white/95 backdrop-blur-xl border-b border-slate-200 shadow-sm z-30 flex items-center justify-between px-4 lg:px-6">
      <div class="flex items-center gap-3">
        <!-- Tombol Hamburger (Hanya di HP) -->
        <button @click="sidebarOpen = true" class="lg:hidden p-1.5 rounded-lg text-slate-600 hover:bg-slate-100 transition-colors">
          <span class="material-symbols-outlined text-2xl">menu</span>
        </button>

        <div class="flex items-center gap-2 text-sm text-slate-500">
          <span class="font-bold text-[#004424] font-['Plus_Jakarta_Sans'] text-base lg:text-lg truncate">@yield('header_title')</span>
          <span class="hidden sm:inline-block">/</span>
          <span class="hidden sm:inline-block text-xs lg:text-sm">@yield('header_subtitle')</span>
        </div>
      </div>
      
      <div class="flex items-center gap-2 lg:gap-3">
        <button id="pwa-install-button" type="button" hidden class="inline-flex items-center gap-1.5 rounded-lg bg-[#0b5e35] px-3 py-2 text-xs font-bold text-white shadow-sm hover:bg-[#063826]" aria-label="Instal aplikasi HRIS Kopkar"><span class="material-symbols-outlined text-base">download</span><span>Instal</span></button>
        <span class="text-xs lg:text-sm text-slate-800 font-semibold hidden sm:block">{{ Auth::user()->name ?? 'Karyawan' }}</span>
        <div class="w-8 h-8 lg:w-9 lg:h-9 rounded-full bg-emerald-100 flex items-center justify-center text-[#0b5e35] font-bold border border-emerald-200 text-sm">
          {{ strtoupper(substr(Auth::user()->name ?? 'K', 0, 1)) }}
        </div>
      </div>
    </header>

    <!-- KONTEN UTAMA -->
    <main class="flex-1 w-full px-4 lg:px-6 py-4 pb-24 lg:pb-6 flex flex-col gap-4 relative">
      @yield('content')
    </main>
  </div>
  
  <!-- Navigasi bawah khusus layar mobile -->
  <nav aria-label="Navigasi utama mobile" class="fixed inset-x-0 bottom-0 z-40 border-t border-slate-200 bg-white/95 px-2 pt-2 pb-[max(0.5rem,env(safe-area-inset-bottom))] shadow-[0_-8px_24px_rgba(15,23,42,0.08)] backdrop-blur-xl lg:hidden">
    <div class="mx-auto grid max-w-xl grid-cols-5 gap-1">
      <a href="{{ route('karyawan.dashboard') }}" class="flex min-w-0 flex-col items-center justify-center gap-1 rounded-xl px-1 py-1.5 text-center {{ request()->routeIs('karyawan.dashboard') ? 'bg-emerald-50 text-[#0b5e35]' : 'text-slate-500' }}" aria-current="{{ request()->routeIs('karyawan.dashboard') ? 'page' : 'false' }}"><span class="material-symbols-outlined text-[21px]">space_dashboard</span><span class="text-[10px] font-semibold">Beranda</span></a>
      @if(!$sedangCuti)
      <a href="{{ route('karyawan.absen.create') }}" class="flex min-w-0 flex-col items-center justify-center gap-1 rounded-xl px-1 py-1.5 text-center {{ request()->routeIs('karyawan.absen.create') || request()->routeIs('karyawan.absen.pulang') ? 'bg-emerald-50 text-[#0b5e35]' : 'text-slate-500' }}" aria-current="{{ request()->routeIs('karyawan.absen.create') || request()->routeIs('karyawan.absen.pulang') ? 'page' : 'false' }}"><span class="material-symbols-outlined text-[21px]">fingerprint</span><span class="text-[10px] font-semibold">Absensi</span></a>
      @else
      <a href="{{ route('karyawan.absen.riwayat') }}" class="flex min-w-0 flex-col items-center justify-center gap-1 rounded-xl px-1 py-1.5 text-center {{ request()->routeIs('karyawan.absen.*') ? 'bg-emerald-50 text-[#0b5e35]' : 'text-slate-500' }}"><span class="material-symbols-outlined text-[21px]">history</span><span class="text-[10px] font-semibold">Riwayat</span></a>
      @endif
      <a href="{{ route('karyawan.pengajuan.index') }}" class="flex min-w-0 flex-col items-center justify-center gap-1 rounded-xl px-1 py-1.5 text-center {{ request()->routeIs('karyawan.pengajuan.*') ? 'bg-emerald-50 text-[#0b5e35]' : 'text-slate-500' }}"><span class="material-symbols-outlined text-[21px]">description</span><span class="text-[10px] font-semibold">Pengajuan</span></a>
      <a href="{{ route('karyawan.kpi.index') }}" class="flex min-w-0 flex-col items-center justify-center gap-1 rounded-xl px-1 py-1.5 text-center {{ request()->routeIs('karyawan.kpi.*') ? 'bg-emerald-50 text-[#0b5e35]' : 'text-slate-500' }}"><span class="material-symbols-outlined text-[21px]">leaderboard</span><span class="text-[10px] font-semibold">KPI</span></a>
      <a href="{{ route('karyawan.utj.index') }}" class="flex min-w-0 flex-col items-center justify-center gap-1 rounded-xl px-1 py-1.5 text-center {{ request()->routeIs('karyawan.utj.*') ? 'bg-emerald-50 text-[#0b5e35]' : 'text-slate-500' }}"><span class="material-symbols-outlined text-[21px]">folder_open</span><span class="text-[10px] font-semibold">UTJ</span></a>
    </div>
  </nav>

  @stack('modals')
  @stack('scripts')

  {{-- TOAST & CONFIRM COMPONENTS --}}
  @include('components.toast')
  @include('components.confirm-dialog')

  <script>
    function toggleModal(modalID) {
        const modal = document.getElementById(modalID);
        if(modal) {
            modal.classList.toggle('opacity-0');
            modal.classList.toggle('pointer-events-none');
            document.body.classList.toggle('modal-active');
        }
    }

    // Global anti-double-submit: kunci form sampai navigasi/respons selesai.
    document.addEventListener('submit', function (e) {
        const form = e.target;
        if (!(form instanceof HTMLFormElement)) return;
        if (e.defaultPrevented) return;
        if (form.action.includes('logout')) return;

        if (form.dataset.submitting === 'true') {
            e.preventDefault();
            return;
        }

        const submitBtn = e.submitter || form.querySelector('button:not([type]), button[type="submit"], input[type="submit"]');
        form.dataset.submitting = 'true';

        if (submitBtn && submitBtn.name && submitBtn.value) {
            let hidden = form.querySelector('input[type="hidden"][data-submit-shadow]');
            if (!hidden) {
                hidden = document.createElement('input');
                hidden.type = 'hidden';
                hidden.dataset.submitShadow = 'true';
                form.appendChild(hidden);
            }
            hidden.name = submitBtn.name;
            hidden.value = submitBtn.value;
        }

        form.querySelectorAll('button:not([type]), button[type="submit"], input[type="submit"]').forEach((button) => {
            button.disabled = true;
            button.classList.add('opacity-75', 'cursor-not-allowed');
        });

        if (submitBtn && submitBtn.tagName === 'BUTTON') {
            submitBtn.classList.add('is-loading');
            submitBtn.innerHTML = `
                <span class="inline-flex items-center justify-center gap-2">
                    <svg class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                    <span>Memproses...</span>
                </span>`;
        }
    });

        // Skeleton Loading Logic
    window.addEventListener('load', function () {
        const skeleton = document.getElementById('global-skeleton');
        if (!skeleton) return;
        skeleton.style.transition = 'opacity 0.3s ease';
        skeleton.style.opacity = '0';
        setTimeout(() => { skeleton.style.display = 'none'; }, 300);
    });

    // Gunakan skeleton yang sama saat form valid dikirim; tidak perlu template/clone.
    document.addEventListener('submit', function (e) {
        const form = e.target;
        if (!(form instanceof HTMLFormElement) || form.action.includes('logout')) return;
        const skeleton = document.getElementById('global-skeleton');
        if (!skeleton) return;
        skeleton.style.transition = 'none';
        skeleton.style.display = 'flex';
        skeleton.style.opacity = '1';
        requestAnimationFrame(() => { skeleton.style.transition = 'opacity 0.2s ease'; });
    });
  </script>
</body>
</html>