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
  <title>@yield('title', 'Portal Admin - HRIS')</title>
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
  <!-- Overlay Gelap di HP saat Sidebar terbuka -->
  <div x-show="sidebarOpen" x-transition.opacity @click="sidebarOpen = false" class="fixed inset-0 bg-black/50 z-40 lg:hidden" style="display: none;"></div>

  <!-- SIDEBAR ADMIN -->
  <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" 
         class="fixed left-0 top-0 h-full w-64 bg-[#063826] z-50 flex flex-col justify-between shadow-xl transition-transform duration-300 lg:translate-x-0">
    <div class="flex flex-col h-full overflow-y-auto custom-scrollbar">
      <!-- HEADER SIDEBAR -->
      <div class="h-20 px-4 flex items-center gap-3 border-b border-emerald-950/60 bg-[#042d1e] shrink-0">
        <div class="h-11 w-11 rounded-lg bg-white p-1 flex items-center justify-center shrink-0 shadow-sm overflow-hidden">
            <img src="{{ asset('images/logo_kopkar.png') }}" alt="Logo Koperasi" class="h-full w-full object-contain">
        </div>
        <div class="flex flex-col min-w-0">
          <span class="font-['Plus_Jakarta_Sans'] text-[15px] leading-tight text-white font-bold tracking-tight truncate">HRIS KOPKAR</span>
          <span class="text-[11px] text-emerald-300/80 uppercase tracking-wider truncate font-medium">{{ match(Auth::user()->role ?? '') { 'admin' => 'Super Admin', 'hr' => 'Admin HR', 'pengurus' => 'Pengurus', 'karyawan' => 'Karyawan', default => 'Administrator' } }}</span>
        </div>
      </div>
      
      <div class="px-4 py-3"><span class="text-[11px] text-emerald-300/60 uppercase px-1 tracking-wider font-semibold">Menu Utama</span></div>
      
      <!-- NAVIGASI DINAMIS -->
      <nav class="flex flex-col gap-1.5 px-3 pb-4">
        <a href="{{ route('admin.dashboard') }}" @click="sidebarOpen = false" class="flex items-center gap-2 px-3 py-2 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-[#0b5e35] text-white font-medium shadow-sm border-l-4 border-emerald-400' : 'text-emerald-100/75 hover:bg-[#0b4d2c]/60 hover:text-white' }} transition-colors">
          <span class="material-symbols-outlined text-[20px]">dashboard</span>
          <span class="text-sm">Dashboard</span>
        </a>
        
        {{-- MENU DIVISI --}}
        <a href="{{ route('admin.divisi.index') }}" @click="sidebarOpen = false" class="flex items-center gap-2 px-3 py-2 rounded-lg {{ request()->routeIs('admin.divisi*') ? 'bg-[#0b5e35] text-white font-medium shadow-sm border-l-4 border-emerald-400' : 'text-emerald-100/75 hover:bg-[#0b4d2c]/60 hover:text-white' }} transition-colors">
          <span class="material-symbols-outlined text-[20px]">account_tree</span>
          <span class="text-sm">Divisi</span>
        </a>
        
        <a href="{{ route('admin.unit-kerja.index') }}" @click="sidebarOpen = false" class="flex items-center gap-2 px-3 py-2 rounded-lg {{ request()->routeIs('admin.unit-kerja*') ? 'bg-[#0b5e35] text-white font-medium shadow-sm border-l-4 border-emerald-400' : 'text-emerald-100/75 hover:bg-[#0b4d2c]/60 hover:text-white' }} transition-colors">
          <span class="material-symbols-outlined text-[20px]">corporate_fare</span>
          <span class="text-sm">Unit Kerja</span>
        </a>
        
        <a href="{{ route('admin.posisi.index') }}" @click="sidebarOpen = false" class="flex items-center gap-2 px-3 py-2 rounded-lg {{ request()->routeIs('admin.posisi*') ? 'bg-[#0b5e35] text-white font-medium shadow-sm border-l-4 border-emerald-400' : 'text-emerald-100/75 hover:bg-[#0b4d2c]/60 hover:text-white' }} transition-colors">
          <span class="material-symbols-outlined text-[20px]">work</span>
          <span class="text-sm">Posisi Jabatan</span>
        </a>
        
        <a href="{{ route('admin.golongan.index') }}" @click="sidebarOpen = false" class="flex items-center gap-2 px-3 py-2 rounded-lg {{ request()->routeIs('admin.golongan*') ? 'bg-[#0b5e35] text-white font-medium shadow-sm border-l-4 border-emerald-400' : 'text-emerald-100/75 hover:bg-[#0b4d2c]/60 hover:text-white' }} transition-colors">
          <span class="material-symbols-outlined text-[20px]">military_tech</span>
          <span class="text-sm">Golongan</span>
        </a>

        {{-- MENU SHIFT --}}
        <a href="{{ route('admin.shift.index') }}" @click="sidebarOpen = false" class="flex items-center gap-2 px-3 py-2 rounded-lg {{ request()->routeIs('admin.shift*') ? 'bg-[#0b5e35] text-white font-medium shadow-sm border-l-4 border-emerald-400' : 'text-emerald-100/75 hover:bg-[#0b4d2c]/60 hover:text-white' }} transition-colors">
          <span class="material-symbols-outlined text-[20px]">schedule</span>
          <span class="text-sm">Shift</span>
        </a>
        
        {{-- PEMISAH MENU AKSES --}}
        <div class="px-1 py-2 mt-2">
            <div class="border-t border-emerald-800/50"></div>
            <span class="text-[11px] text-emerald-300/60 uppercase tracking-wider font-semibold mt-2 block">Sistem Akses</span>
        </div>

        {{-- MENU AKUN KARYAWAN --}}
        <a href="{{ route('admin.user.index') }}" @click="sidebarOpen = false" class="flex items-center gap-2 px-3 py-2 rounded-lg {{ request()->routeIs('admin.user.index') || request()->routeIs('admin.users.index') ? 'bg-[#0b5e35] text-white font-medium shadow-sm border-l-4 border-emerald-400' : 'text-emerald-100/75 hover:bg-[#0b4d2c]/60 hover:text-white' }} transition-colors">
          <span class="material-symbols-outlined text-[22px]">group</span>
          <span class="text-[14px]">Akun Karyawan</span>
        </a>

        {{-- MENU AKUN SISTEM (ADMIN & HR) --}}
        <a href="{{ route('admin.users.system') }}" @click="sidebarOpen = false" class="flex items-center gap-2 px-3 py-2 rounded-lg {{ request()->routeIs('admin.users.system') ? 'bg-[#0b5e35] text-white font-medium shadow-sm border-l-4 border-emerald-400' : 'text-emerald-100/75 hover:bg-[#0b4d2c]/60 hover:text-white' }} transition-colors">
          <span class="material-symbols-outlined text-[22px]">admin_panel_settings</span>
          <span class="text-[14px]">Akun Sistem</span>
        </a>

        {{-- MENU TEMPAT SAMPAH --}}
        <a href="{{ route('admin.recycle-bin.index') }}" @click="sidebarOpen = false" class="flex items-center gap-2 px-3 py-2 rounded-lg {{ request()->routeIs('admin.recycle-bin*') ? 'bg-[#0b5e35] text-white font-medium shadow-sm border-l-4 border-emerald-400' : 'text-emerald-100/75 hover:bg-[#0b4d2c]/60 hover:text-white' }} transition-colors">
          <span class="material-symbols-outlined text-[22px]">delete_sweep</span>
          <span class="text-[14px]">Tempat Sampah</span>
        </a>
      </nav>
    </div>

    <!-- LOGOUT -->
    <div class="p-4 border-t border-emerald-950/60 shrink-0">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="flex items-center justify-center gap-2 w-full py-2 px-3 rounded-lg bg-red-600 hover:bg-red-700 text-white transition-colors shadow-sm text-sm font-semibold">
                <span class="material-symbols-outlined text-[18px]">logout</span>
                <span>Keluar Aplikasi</span>
            </button>
        </form>
    </div>
  </aside>

  {{-- WRAPPER UTAMA --}}
  <div class="lg:pl-64 flex flex-col min-h-screen">
    
    <!-- HEADER ATAS -->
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
      
      <div class="relative flex shrink-0 items-center gap-2 sm:gap-3" x-data="{ accountMenuOpen: false }">
        
        <button type="button" @click="accountMenuOpen = !accountMenuOpen" @keydown.escape.window="accountMenuOpen = false" :aria-expanded="accountMenuOpen.toString()" aria-haspopup="true" class="flex min-w-0 items-center gap-2 rounded-xl border border-transparent py-1 pl-2 pr-1.5 text-left transition hover:border-slate-200 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
          <span class="hidden max-w-40 truncate text-sm font-semibold text-slate-800 sm:block">{{ Auth::user()->name ?? 'Pengguna' }}</span>
          <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-emerald-200 bg-emerald-100 text-sm font-bold text-[#0b5e35]">{{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}</span>
          <span class="material-symbols-outlined hidden text-slate-400 sm:block">expand_more</span>
        </button>
        <div x-cloak x-show="accountMenuOpen" x-transition.origin.top.right @click.outside="accountMenuOpen = false" class="absolute right-0 top-full z-50 mt-2 w-64 overflow-hidden rounded-2xl border border-slate-200 bg-white py-2 shadow-xl">
          <div class="border-b border-slate-100 px-4 py-3"><p class="truncate text-sm font-bold text-slate-900">{{ Auth::user()->name ?? 'Pengguna' }}</p><p class="mt-0.5 truncate text-xs text-slate-500">{{ Auth::user()->email }}</p><p class="mt-1 text-[11px] font-semibold uppercase tracking-wide text-emerald-700">SUPER ADMIN</p></div>
          <div class="p-1.5">
            @if((Auth::user()->role ?? '') === 'karyawan')
              <a href="{{ route('karyawan.profil.edit') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-emerald-50 hover:text-emerald-800"><span class="material-symbols-outlined text-lg">person</span>Profil saya</a>
            @else
              <a href="{{ route('akun.pengaturan') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-emerald-50 hover:text-emerald-800"><span class="material-symbols-outlined text-lg">person</span>Profil akun</a>
            @endif
            <a href="{{ route('akun.pengaturan') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-emerald-50 hover:text-emerald-800"><span class="material-symbols-outlined text-lg">settings</span>Pengaturan</a>
          </div>
          <div class="border-t border-slate-100 p-1.5"><form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left text-sm font-semibold text-red-700 hover:bg-red-50"><span class="material-symbols-outlined text-lg">logout</span>Keluar aplikasi</button></form></div>
        </div>
      </div>
    </header>

    <!-- AREA KONTEN UTAMA -->
    <main class="flex-1 w-full px-4 lg:px-6 pt-4 pb-24 lg:py-6 flex flex-col gap-4 relative">
      @yield('content')
    </main>
  </div>

  <nav aria-label="Navigasi utama mobile" class="fixed inset-x-0 bottom-0 z-40 border-t border-slate-200 bg-white/95 px-2 pt-2 pb-[max(0.5rem,env(safe-area-inset-bottom))] shadow-[0_-8px_24px_rgba(15,23,42,0.08)] backdrop-blur-xl lg:hidden"><div class="mx-auto grid max-w-xl grid-cols-4 gap-1">
      <a href="{{ route('admin.dashboard') }}" class="flex flex-col items-center gap-1 rounded-xl px-1 py-1.5 {{ request()->routeIs('admin.dashboard') ? 'bg-emerald-50 text-[#0b5e35]' : 'text-slate-500' }}"><span class="material-symbols-outlined text-[21px]">space_dashboard</span><span class="text-[10px] font-semibold">Beranda</span></a>
      <a href="{{ route('admin.divisi.index') }}" class="flex flex-col items-center gap-1 rounded-xl px-1 py-1.5 {{ request()->routeIs('admin.divisi.*') ? 'bg-emerald-50 text-[#0b5e35]' : 'text-slate-500' }}"><span class="material-symbols-outlined text-[21px]">account_tree</span><span class="text-[10px] font-semibold">Divisi</span></a>
      <a href="{{ route('admin.user.index') }}" class="flex flex-col items-center gap-1 rounded-xl px-1 py-1.5 {{ request()->routeIs('admin.user.*') || request()->routeIs('admin.users.*') ? 'bg-emerald-50 text-[#0b5e35]' : 'text-slate-500' }}"><span class="material-symbols-outlined text-[21px]">manage_accounts</span><span class="text-[10px] font-semibold">Akun</span></a>
      <a href="{{ route('admin.recycle-bin.index') }}" class="flex flex-col items-center gap-1 rounded-xl px-1 py-1.5 {{ request()->routeIs('admin.recycle-bin.*') ? 'bg-emerald-50 text-[#0b5e35]' : 'text-slate-500' }}"><span class="material-symbols-outlined text-[21px]">delete_sweep</span><span class="text-[10px] font-semibold">Arsip</span></a>
    </div></nav>

  @stack('modals')
  @stack('scripts')

  {{-- TOAST COMPONENT --}}
  @include('components.toast')
  
  {{-- CONFIRM DIALOG COMPONENT --}}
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
        if (e.defaultPrevented) return; // Jangan kunci saat dialog/AJAX masih mengambil alih.
        if (form.action.includes('logout')) return;

        if (form.dataset.submitting === 'true') {
            e.preventDefault();
            return;
        }

        const submitBtn = e.submitter || form.querySelector('button:not([type]), button[type="submit"], input[type="submit"]');
        form.dataset.submitting = 'true';

        // Pastikan nilai tombol submit tetap ikut terkirim saat tombol dinonaktifkan.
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