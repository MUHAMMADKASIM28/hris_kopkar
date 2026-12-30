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
    .mobile-nav-item { display:flex; min-width:0; min-height:3.1rem; flex-direction:column; align-items:center; justify-content:center; gap:.18rem; border-radius:.8rem; padding:.35rem .15rem; color:#64748b; font-size:.65rem; font-weight:700; transition:color .16s ease,background .16s ease; }
    .mobile-nav-item .material-symbols-outlined { font-size:1.35rem; line-height:1.25rem; }
    .mobile-nav-item.is-active { color:#0b5e35; background:#ecfdf5; }
    .mobile-nav-attendance { position:relative; display:flex; min-width:0; flex-direction:column; align-items:center; justify-content:flex-end; gap:.22rem; margin-top:-1.55rem; padding:0 .1rem .25rem; color:#0b5e35; font-size:.63rem; font-weight:800; line-height:1.1; text-align:center; }
    .mobile-nav-attendance-icon { display:flex; width:3.45rem; height:3.45rem; align-items:center; justify-content:center; border:4px solid #fff; border-radius:9999px; background:linear-gradient(145deg,#0f8a50,#07532f); color:#fff; box-shadow:0 5px 14px rgb(7 83 47 / .28),0 0 0 1px rgb(11 94 53 / .08); }
    .mobile-nav-attendance-icon .material-symbols-outlined { font-size:1.8rem; }
    .mobile-nav-attendance-label { max-width:100%; white-space:nowrap; }
    .mobile-nav-attendance.is-checkout .mobile-nav-attendance-icon { background:linear-gradient(145deg,#f59e0b,#ea580c); box-shadow:0 5px 14px rgb(234 88 12 / .25); }
    .mobile-nav-attendance.is-checkout { color:#c2410c; }
    .mobile-nav-attendance.is-complete .mobile-nav-attendance-icon { background:linear-gradient(145deg,#64748b,#475569); box-shadow:0 5px 14px rgb(71 85 105 / .2); }
    .mobile-nav-attendance.is-complete { color:#475569; }
    @media (max-width:360px) { .mobile-nav-attendance-icon { width:3.1rem; height:3.1rem; } .mobile-nav-item { font-size:.6rem; } }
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
    $absensiHariIniLayout = $karyawanLayout ? \App\Models\Absensi::where('karyawan_id', $karyawanLayout->id)->whereDate('tanggal', now()->toDateString())->first() : null;
    $sudahCheckInLayout = (bool) $absensiHariIniLayout?->jam_masuk;
    $sudahCheckOutLayout = (bool) $absensiHariIniLayout?->jam_pulang;
    $routeAbsensiMobile = $sedangCuti || ($sudahCheckInLayout && $sudahCheckOutLayout) ? 'karyawan.absen.riwayat' : ($sudahCheckInLayout ? 'karyawan.absen.pulang' : 'karyawan.absen.create');
    $labelAbsensiMobile = $sedangCuti ? 'Riwayat' : ($sudahCheckOutLayout ? 'Selesai' : ($sudahCheckInLayout ? 'Absen Pulang' : 'Absen Masuk'));
    $ikonAbsensiMobile = $sedangCuti || $sudahCheckOutLayout ? 'task_alt' : ($sudahCheckInLayout ? 'logout' : 'fingerprint');
  @endphp

  <!-- Overlay Gelap di HP saat Sidebar terbuka -->
  <div x-show="sidebarOpen" 
       x-transition.opacity 
       @click="sidebarOpen = false" 
       class="fixed inset-0 bg-black/50 z-40 lg:hidden" 
       style="display: none;"></div>

  <!-- SIDEBAR KARYAWAN (Responsive Drawer) -->
  <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" 
         class="fixed left-0 top-0 h-full w-64 bg-[#063826] z-50 hidden lg:flex flex-col justify-between shadow-xl transition-transform duration-300 lg:translate-x-0">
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
        <a href="{{ route('karyawan.profil.show') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg {{ request()->routeIs('karyawan.profil.*') ? 'bg-[#0b5e35] text-white font-medium shadow-sm border-l-4 border-emerald-400' : 'text-emerald-100/75 hover:bg-[#0b4d2c]/60 hover:text-white' }} transition-colors"><span class="material-symbols-outlined">person</span><span class="text-sm">Profil Saya</span></a>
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
        <button @click="sidebarOpen = true" class="hidden p-1.5 rounded-lg text-slate-600 hover:bg-slate-100 transition-colors">
          <span class="material-symbols-outlined text-2xl">menu</span>
        </button>

        <div class="flex min-w-0 items-center gap-2 text-sm text-slate-500">
          <span class="shrink-0 font-bold text-[#004424] font-['Plus_Jakarta_Sans'] text-base lg:text-lg sm:hidden">HRIS KOPKAR</span>
          <span class="hidden shrink-0 font-bold text-[#004424] font-['Plus_Jakarta_Sans'] text-base lg:text-lg sm:inline">HRIS KARYAWAN</span>
          <span class="hidden shrink-0 sm:inline">/</span>
          <span class="hidden truncate text-xs font-medium text-slate-600 lg:text-sm sm:inline">@yield('header_title', 'Dashboard Saya')</span>
        </div>
      </div>
      
      <div class="relative flex shrink-0 items-center gap-2 sm:gap-3" x-data="{ accountMenuOpen: false }">
        <button type="button" @click="accountMenuOpen = !accountMenuOpen" @keydown.escape.window="accountMenuOpen = false" :aria-expanded="accountMenuOpen.toString()" aria-haspopup="true" class="flex min-w-0 items-center gap-2 rounded-xl border border-transparent py-1 pl-2 pr-1.5 text-left transition hover:border-slate-200 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
          <span class="hidden max-w-40 truncate text-sm font-semibold text-slate-800 sm:block">{{ Auth::user()->name ?? 'Pengguna' }}</span>
          <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-emerald-200 bg-emerald-100 text-sm font-bold text-[#0b5e35]">{{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}</span>
        </button>
        <div x-cloak x-show="accountMenuOpen" x-transition.origin.top.right @click.outside="accountMenuOpen = false" class="absolute right-0 top-full z-50 mt-2 w-64 overflow-hidden rounded-2xl border border-slate-200 bg-white py-2 shadow-xl">
          <div class="border-b border-slate-100 px-4 py-3"><p class="truncate text-sm font-bold text-slate-900">{{ Auth::user()->name ?? 'Pengguna' }}</p><p class="mt-0.5 truncate text-xs text-slate-500">{{ Auth::user()->email }}</p><p class="mt-1 text-[11px] font-semibold uppercase tracking-wide text-emerald-700">KARYAWAN</p></div>
          <div class="p-1.5">
            <button id="pwa-install-button" type="button" hidden class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left text-sm font-semibold text-emerald-800 hover:bg-emerald-50" aria-label="Instal aplikasi HRIS Kopkar"><span class="material-symbols-outlined text-lg">download</span>Instal aplikasi</button>
            @if((Auth::user()->role ?? '') === 'karyawan')
              <a href="{{ route('karyawan.profil.show') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-emerald-50 hover:text-emerald-800"><span class="material-symbols-outlined text-lg">person</span>Profil saya</a>
            @else
              <a href="{{ route('akun.profil') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-emerald-50 hover:text-emerald-800"><span class="material-symbols-outlined text-lg">person</span>Profil akun</a>
            @endif
            <a href="{{ route('akun.pengaturan') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-emerald-50 hover:text-emerald-800"><span class="material-symbols-outlined text-lg">settings</span>Pengaturan akun</a>
          </div>
          <div class="border-t border-slate-100 p-1.5"><form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left text-sm font-semibold text-red-700 hover:bg-red-50"><span class="material-symbols-outlined text-lg">logout</span>Keluar aplikasi</button></form></div>
        </div>
      </div>
    </header>

    <!-- KONTEN UTAMA -->
    <main class="flex-1 w-full px-4 lg:px-6 py-5 pb-24 lg:pb-6 flex flex-col gap-5 relative">
      @if(!request()->routeIs('karyawan.dashboard', 'karyawan.absen.create', 'karyawan.absen.pulang') && View::hasSection('header_title'))
        <section class="mx-auto flex w-full max-w-7xl flex-col gap-3 sm:flex-row sm:items-center sm:justify-between" aria-labelledby="employee-page-title">
          <div class="min-w-0">
            <h1 id="employee-page-title" class="font-['Plus_Jakarta_Sans'] text-xl font-bold tracking-tight text-slate-900 sm:text-2xl">@yield('header_title')</h1>
            @hasSection('header_subtitle')
              <p class="mt-1 max-w-3xl text-sm leading-relaxed text-slate-500">@yield('header_subtitle')</p>
            @endif
          </div>
          @hasSection('header_actions')
            <div class="flex w-full flex-wrap items-center gap-2 sm:w-auto sm:justify-end">@yield('header_actions')</div>
          @endif
        </section>
      @endif
      @yield('content')
    </main>
  </div>
  
  <!-- Navigasi bawah khusus layar mobile -->
  <nav aria-label="Navigasi utama mobile" class="mobile-bottom-nav fixed inset-x-0 bottom-0 z-40 border-t border-slate-200 bg-white/95 px-3 pt-2 pb-[max(0.5rem,env(safe-area-inset-bottom))] shadow-[0_-8px_24px_rgba(15,23,42,0.08)] backdrop-blur-xl lg:hidden">
    <div class="mx-auto grid max-w-xl grid-cols-5 items-end gap-1">
      <a href="{{ route('karyawan.dashboard') }}" class="mobile-nav-item {{ request()->routeIs('karyawan.dashboard') ? 'is-active' : '' }}"><span class="material-symbols-outlined">space_dashboard</span><span>Beranda</span></a>
      <a href="{{ route('karyawan.pengajuan.index') }}" class="mobile-nav-item {{ request()->routeIs('karyawan.pengajuan.*') ? 'is-active' : '' }}"><span class="material-symbols-outlined">description</span><span>Pengajuan</span></a>
      <a href="{{ route($routeAbsensiMobile) }}" class="mobile-nav-attendance {{ $sudahCheckInLayout && !$sudahCheckOutLayout && !$sedangCuti ? 'is-checkout' : '' }} {{ $sudahCheckOutLayout || $sedangCuti ? 'is-complete' : '' }}" aria-label="{{ $labelAbsensiMobile }}"><span class="mobile-nav-attendance-icon"><span class="material-symbols-outlined">{{ $ikonAbsensiMobile }}</span></span><span class="mobile-nav-attendance-label">{{ $labelAbsensiMobile }}</span></a>
      <a href="{{ route('karyawan.kpi.index') }}" class="mobile-nav-item {{ request()->routeIs('karyawan.kpi.*') ? 'is-active' : '' }}"><span class="material-symbols-outlined">leaderboard</span><span>KPI</span></a>
      <a href="{{ route('karyawan.profil.show') }}" class="mobile-nav-item {{ request()->routeIs('karyawan.profil.*') ? 'is-active' : '' }}"><span class="material-symbols-outlined">person</span><span>Profil</span></a>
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
        // Confirmation dialog must run before the global submit lock is applied.
        if (form.dataset.confirm && form.dataset.confirmed !== 'true') return;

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
        if (form.dataset.confirm && form.dataset.confirmed !== 'true') return;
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