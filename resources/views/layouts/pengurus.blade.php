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
  <title>@yield('title', 'Portal Pengurus - HRIS')</title>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  @stack('styles')
</head>
<body class="dashboard-shell bg-slate-50 font-sans text-slate-800 antialiased min-h-screen {{ request()->routeIs('admin.dashboard', 'hr.dashboard', 'pengurus.dashboard', 'karyawan.dashboard') ? 'dashboard-home' : '' }}" x-data="{ sidebarOpen: false }">
  <x-page-skeleton />
  <div x-show="sidebarOpen" x-transition.opacity @click="sidebarOpen = false" class="fixed inset-0 bg-black/50 z-40 lg:hidden" style="display:none"></div>

  <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed left-0 top-0 h-full w-64 bg-[#063826] z-50 flex flex-col justify-between shadow-xl transition-transform duration-300 lg:translate-x-0">
    <div class="min-h-0 flex-1 overflow-y-auto">
      <div class="h-20 px-4 flex items-center gap-3 border-b border-emerald-950/60 bg-[#042d1e]">
        <div class="h-11 w-11 rounded-lg bg-white p-1 flex items-center justify-center shrink-0">
          <img src="{{ asset('images/logo_kopkar.png') }}" alt="Logo Kopkar" class="h-full w-full object-contain">
        </div>
        <div class="flex flex-col min-w-0">
          <span class="font-['Plus_Jakarta_Sans'] text-[15px] text-white font-bold tracking-tight">HRIS KOPKAR</span>
          <span class="text-[11px] text-emerald-300/80 uppercase tracking-wider font-medium">Portal Pengurus</span>
        </div>
      </div>
      <div class="px-4 py-3"><span class="text-[11px] text-emerald-300/60 uppercase px-1 tracking-wider font-semibold">Monitoring</span></div>
      <nav class="px-3 pb-4 space-y-1">
        @foreach([
          ['pengurus.dashboard','Dashboard','space_dashboard','pengurus.dashboard'],
          ['pengurus.karyawan.index','Data Karyawan','groups','pengurus.karyawan.*'],
          ['pengurus.absensi.index','Monitoring Absensi','co_present','pengurus.absensi.*'],
          ['pengurus.pengajuan.index','Pengajuan','description','pengurus.pengajuan.*'],
          ['pengurus.kpi.index','Kinerja (KPI)','leaderboard','pengurus.kpi.*'],
          ['pengurus.laporan.index','Laporan HR','summarize','pengurus.laporan.*'],
        ] as [$routeName,$label,$icon,$active])
          <a href="{{ route($routeName) }}" @click="sidebarOpen = false" class="flex items-center gap-2 px-3 py-2 rounded-lg {{ request()->routeIs($active) ? 'bg-[#0b5e35] text-white font-medium border-l-4 border-emerald-400' : 'text-emerald-100/75 hover:bg-[#0b4d2c]/60 hover:text-white' }}">
            <span class="material-symbols-outlined text-[20px]">{{ $icon }}</span><span class="text-sm">{{ $label }}</span>
          </a>
        @endforeach
      </nav>
    </div>
    <div class="shrink-0 p-4 border-t border-emerald-950/60">
      <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="flex items-center justify-center gap-2 w-full py-2 px-3 rounded-lg bg-red-600 hover:bg-red-700 text-white transition-colors text-sm font-semibold">
          <span class="material-symbols-outlined text-[18px]">logout</span>
          <span>Keluar Aplikasi</span>
        </button>
      </form>
    </div>
  </aside>

  <div class="min-w-0 lg:pl-64 flex flex-col min-h-screen">
    <header class="sticky top-0 h-16 bg-white/95 backdrop-blur-xl border-b border-slate-200 shadow-sm z-30 flex items-center justify-between px-4 lg:px-6">
      <div class="flex items-center gap-3">
        <button @click="sidebarOpen = true" class="lg:hidden p-1.5 rounded-lg text-slate-600 hover:bg-slate-100">
          <span class="material-symbols-outlined text-2xl">menu</span>
        </button>
        <div class="flex items-center gap-2 text-sm text-slate-500">
          <span class="font-bold text-[#004424] font-['Plus_Jakarta_Sans'] text-base lg:text-lg">@yield('header_title')</span>
          <span class="hidden sm:inline">/</span>
          <span class="hidden sm:inline">@yield('header_subtitle')</span>
        </div>
      </div>
      <div class="flex items-center gap-3">
        <span class="text-sm text-slate-800 font-semibold hidden sm:block">{{ Auth::user()->name ?? 'Pengurus' }}</span>
        <div class="w-9 h-9 rounded-full bg-emerald-100 flex items-center justify-center text-[#0b5e35] font-bold border border-emerald-200">
          {{ strtoupper(substr(Auth::user()->name ?? 'P', 0, 1)) }}
        </div>
      </div>
    </header>
    <main class="flex-1 min-w-0 w-full px-3 sm:px-4 lg:px-6 pt-4 pb-24 sm:pt-5 lg:py-6 flex flex-col gap-4">
      @yield('content')
    </main>
  </div>
  <nav aria-label="Navigasi utama mobile" class="fixed inset-x-0 bottom-0 z-40 border-t border-slate-200 bg-white/95 px-2 pt-2 pb-[max(0.5rem,env(safe-area-inset-bottom))] shadow-[0_-8px_24px_rgba(15,23,42,0.08)] backdrop-blur-xl lg:hidden"><div class="mx-auto grid max-w-xl grid-cols-4 gap-1">
      <a href="{{ route('pengurus.dashboard') }}" class="flex flex-col items-center gap-1 rounded-xl px-1 py-1.5 {{ request()->routeIs('pengurus.dashboard') ? 'bg-emerald-50 text-[#0b5e35]' : 'text-slate-500' }}"><span class="material-symbols-outlined text-[21px]">space_dashboard</span><span class="text-[10px] font-semibold">Beranda</span></a>
      <a href="{{ route('pengurus.karyawan.index') }}" class="flex flex-col items-center gap-1 rounded-xl px-1 py-1.5 {{ request()->routeIs('pengurus.karyawan.*') ? 'bg-emerald-50 text-[#0b5e35]' : 'text-slate-500' }}"><span class="material-symbols-outlined text-[21px]">groups</span><span class="text-[10px] font-semibold">Karyawan</span></a>
      <a href="{{ route('pengurus.absensi.index') }}" class="flex flex-col items-center gap-1 rounded-xl px-1 py-1.5 {{ request()->routeIs('pengurus.absensi.*') ? 'bg-emerald-50 text-[#0b5e35]' : 'text-slate-500' }}"><span class="material-symbols-outlined text-[21px]">co_present</span><span class="text-[10px] font-semibold">Absensi</span></a>
      <a href="{{ route('pengurus.laporan.index') }}" class="flex flex-col items-center gap-1 rounded-xl px-1 py-1.5 {{ request()->routeIs('pengurus.laporan.*') ? 'bg-emerald-50 text-[#0b5e35]' : 'text-slate-500' }}"><span class="material-symbols-outlined text-[21px]">summarize</span><span class="text-[10px] font-semibold">Laporan</span></a>
    </div></nav>

  @stack('scripts')
  @include('components.toast')
  <script>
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
