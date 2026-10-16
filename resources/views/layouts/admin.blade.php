<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Portal Admin - HRIS')</title>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  @stack('styles')
  <style>
    .modal { transition: opacity 0.25s ease; }
    body.modal-active { overflow: hidden !important; }
  </style>
</head>
<body class="bg-slate-50 font-sans text-slate-800 antialiased min-h-screen">
  
  <!-- SIDEBAR -->
  <aside class="fixed left-0 top-0 h-full w-64 bg-[#063826] z-50 flex flex-col justify-between shadow-xl">
    <div class="flex flex-col">
      <!-- HEADER SIDEBAR -->
      <div class="h-20 px-4 flex items-center gap-3 border-b border-emerald-950/60 bg-[#042d1e]">
        <div class="h-11 w-11 rounded-lg bg-white p-1 flex items-center justify-center shrink-0 shadow-sm overflow-hidden">
            <img src="{{ asset('images/logo_kopkar.png') }}" alt="Logo Koperasi" class="h-full w-full object-contain">
        </div>
        <div class="flex flex-col min-w-0">
          <span class="font-['Plus_Jakarta_Sans'] text-[15px] leading-tight text-white font-bold tracking-tight truncate">HRIS KOPKAR</span>
          <span class="text-[11px] text-emerald-300/80 uppercase tracking-wider truncate font-medium">{{ Auth::user()->role ?? 'Administrator' }}</span>
        </div>
      </div>
      
      <div class="px-4 py-3"><span class="text-[11px] text-emerald-300/60 uppercase px-1 tracking-wider font-semibold">Menu Utama</span></div>
      
      <!-- NAVIGASI DINAMIS -->
      <nav class="flex flex-col gap-1.5 px-3">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-[#0b5e35] text-white font-medium shadow-sm border-l-4 border-emerald-400' : 'text-emerald-100/75 hover:bg-[#0b4d2c]/60 hover:text-white' }} transition-colors">
          <span class="material-symbols-outlined text-[20px]">dashboard</span>
          <span class="text-sm">Dashboard</span>
        </a>
        
        {{-- MENU DIVISI --}}
        <a href="{{ route('admin.divisi.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg {{ request()->routeIs('admin.divisi*') ? 'bg-[#0b5e35] text-white font-medium shadow-sm border-l-4 border-emerald-400' : 'text-emerald-100/75 hover:bg-[#0b4d2c]/60 hover:text-white' }} transition-colors">
          <span class="material-symbols-outlined text-[20px]">account_tree</span>
          <span class="text-sm">Divisi</span>
        </a>
        
        <a href="{{ route('admin.unit-kerja.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg {{ request()->routeIs('admin.unit-kerja*') ? 'bg-[#0b5e35] text-white font-medium shadow-sm border-l-4 border-emerald-400' : 'text-emerald-100/75 hover:bg-[#0b4d2c]/60 hover:text-white' }} transition-colors">
          <span class="material-symbols-outlined text-[20px]">corporate_fare</span>
          <span class="text-sm">Unit Kerja</span>
        </a>
        
        <a href="{{ route('admin.posisi.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg {{ request()->routeIs('admin.posisi*') ? 'bg-[#0b5e35] text-white font-medium shadow-sm border-l-4 border-emerald-400' : 'text-emerald-100/75 hover:bg-[#0b4d2c]/60 hover:text-white' }} transition-colors">
          <span class="material-symbols-outlined text-[20px]">work</span>
          <span class="text-sm">Posisi Jabatan</span>
        </a>
        
        <a href="{{ route('admin.golongan.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg {{ request()->routeIs('admin.golongan*') ? 'bg-[#0b5e35] text-white font-medium shadow-sm border-l-4 border-emerald-400' : 'text-emerald-100/75 hover:bg-[#0b4d2c]/60 hover:text-white' }} transition-colors">
          <span class="material-symbols-outlined text-[20px]">military_tech</span>
          <span class="text-sm">Golongan</span>
        </a>

        {{-- MENU SHIFT --}}
        <a href="{{ route('admin.shift.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg {{ request()->routeIs('admin.shift*') ? 'bg-[#0b5e35] text-white font-medium shadow-sm border-l-4 border-emerald-400' : 'text-emerald-100/75 hover:bg-[#0b4d2c]/60 hover:text-white' }} transition-colors">
          <span class="material-symbols-outlined text-[20px]">schedule</span>
          <span class="text-sm">Master Shift</span>
        </a>
        
        <a href="{{ route('admin.users.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg {{ request()->routeIs('admin.users*') ? 'bg-[#0b5e35] text-white font-medium shadow-sm border-l-4 border-emerald-400' : 'text-emerald-100/75 hover:bg-[#0b4d2c]/60 hover:text-white' }} transition-colors">
          <span class="material-symbols-outlined text-[22px]">manage_accounts</span>
          <span class="text-[14px]">Manajemen Akun</span>
        </a>
      </nav>
    </div>

    <!-- LOGOUT -->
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

  <div class="pl-64">
    <!-- HEADER ATAS -->
    <header class="fixed top-0 left-64 right-0 h-16 bg-white/95 backdrop-blur-xl border-b border-slate-200 shadow-sm z-40 flex items-center justify-between px-6">
      <div class="flex items-center gap-4">
        <div class="flex items-center gap-2 text-sm text-slate-500">
          <span class="font-bold text-[#004424] font-['Plus_Jakarta_Sans'] text-lg">@yield('header_title')</span>
          <span>/</span>
          <span>@yield('header_subtitle')</span>
        </div>
      </div>
      
      <div class="flex items-center gap-3">
        <span class="text-sm text-slate-800 font-semibold">{{ Auth::user()->name ?? 'Admin Sistem' }}</span>
        <div class="w-9 h-9 rounded-full bg-emerald-100 flex items-center justify-center text-[#0b5e35] font-bold border border-emerald-200">
          {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
        </div>
      </div>
    </header>

    <!-- AREA KONTEN UTAMA -->
    <main class="relative pt-24 min-h-screen w-full px-6 py-6 flex flex-col gap-6">
      @yield('content')
    </main>
  </div>

  @stack('modals')
  @stack('scripts')

  {{-- TOAST COMPONENT --}}
  @include('components.toast')

  <script>
    function toggleModal(modalID) {
        const modal = document.getElementById(modalID);
        if(modal) {
            modal.classList.toggle('opacity-0');
            modal.classList.toggle('pointer-events-none');
            document.body.classList.toggle('modal-active');
        }
    }
  </script>
</body>
</html>