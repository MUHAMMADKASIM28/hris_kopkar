<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Portal Karyawan - HRIS')</title>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  @stack('styles')
</head>
<body class="bg-slate-50 font-sans text-slate-800 antialiased min-h-screen">
  
  <!-- SIDEBAR KARYAWAN -->
  <aside class="fixed left-0 top-0 h-full w-64 bg-[#063826] z-50 flex flex-col justify-between shadow-xl">
    <div class="flex flex-col">
      <!-- HEADER SIDEBAR -->
      <div class="h-20 px-4 flex items-center gap-3 border-b border-emerald-950/60 bg-[#042d1e]">
        <div class="h-11 w-11 rounded-lg bg-white p-1 flex items-center justify-center shrink-0 shadow-sm overflow-hidden">
            <img src="{{ asset('images/logo_kopkar.png') }}" alt="Logo" class="h-full w-full object-contain">
        </div>
        <div class="flex flex-col min-w-0">
          <span class="font-['Plus_Jakarta_Sans'] text-[15px] leading-tight text-white font-bold tracking-tight truncate">HRIS KOPKAR</span>
          <span class="text-[11px] text-emerald-300/80 uppercase tracking-wider truncate font-medium">Portal Karyawan</span>
        </div>
      </div>
      
      <div class="px-4 py-3"><span class="text-[11px] text-emerald-300/60 uppercase px-1 tracking-wider font-semibold">Menu Utama</span></div>
      
      <!-- NAVIGASI KARYAWAN -->
      <nav class="flex flex-col gap-1.5 px-3">
        <a href="{{ route('karyawan.dashboard') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg {{ request()->routeIs('karyawan.dashboard') ? 'bg-[#0b5e35] text-white font-medium shadow-sm border-l-4 border-emerald-400' : 'text-emerald-100/75 hover:bg-[#0b4d2c]/60 hover:text-white' }} transition-colors">
          <span class="material-symbols-outlined text-[20px]">space_dashboard</span>
          <span class="text-sm">Dashboard</span>
        </a>

        {{-- Absensi Kehadiran (form input absen) --}}
        <a href="{{ route('karyawan.absen.create') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg {{ request()->routeIs('karyawan.absen.create') ? 'bg-[#0b5e35] text-white font-medium shadow-sm border-l-4 border-emerald-400' : 'text-emerald-100/75 hover:bg-[#0b4d2c]/60 hover:text-white' }} transition-colors">
          <span class="material-symbols-outlined text-[20px]">co_present</span>
          <span class="text-sm">Absensi Kehadiran</span>
        </a>

        {{-- Riwayat Absensi --}}
        <a href="{{ route('karyawan.absen.riwayat') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg {{ request()->routeIs('karyawan.absen.riwayat') ? 'bg-[#0b5e35] text-white font-medium shadow-sm border-l-4 border-emerald-400' : 'text-emerald-100/75 hover:bg-[#0b4d2c]/60 hover:text-white' }} transition-colors">
          <span class="material-symbols-outlined text-[20px]">history</span>
          <span class="text-sm">Riwayat Absensi</span>
        </a>

        {{-- UTJ --}}
        <a href="{{ route('karyawan.utj.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg {{ request()->routeIs('karyawan.utj.*') ? 'bg-[#0b5e35] text-white font-medium shadow-sm border-l-4 border-emerald-400' : 'text-emerald-100/75 hover:bg-[#0b4d2c]/60 hover:text-white' }} transition-colors">
          <span class="material-symbols-outlined text-[20px]">picture_as_pdf</span>
          <span class="text-sm">Uraian Tugas (UTJ)</span>
        </a>

        <a href="{{ route('karyawan.pengajuan.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg {{ request()->routeIs('karyawan.pengajuan.*') ? 'bg-[#0b5e35] text-white font-medium shadow-sm border-l-4 border-emerald-400' : 'text-emerald-100/75 hover:bg-[#0b4d2c]/60 hover:text-white' }} transition-colors">
          <span class="material-symbols-outlined text-[20px]">description</span>
          <span class="text-sm">Pengajuan</span>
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
    <!-- HEADER KANAN ATAS -->
    <header class="fixed top-0 left-64 right-0 h-16 bg-white/95 backdrop-blur-xl border-b border-slate-200 shadow-sm z-40 flex items-center justify-between px-6">
      <div class="flex items-center gap-4">
        <div class="flex items-center gap-2 text-sm text-slate-500">
          <span class="font-bold text-[#004424] font-['Plus_Jakarta_Sans'] text-lg">@yield('header_title')</span>
          <span class="hidden sm:inline-block">/</span>
          <span class="hidden sm:inline-block">@yield('header_subtitle')</span>
        </div>
      </div>
      
      <div class="flex items-center gap-3">
        <span class="text-sm text-slate-800 font-semibold">{{ Auth::user()->name ?? 'Karyawan' }}</span>
        <div class="w-9 h-9 rounded-full bg-emerald-100 flex items-center justify-center text-[#0b5e35] font-bold border border-emerald-200">
          {{ strtoupper(substr(Auth::user()->name ?? 'K', 0, 1)) }}
        </div>
      </div>
    </header>

    <!-- KONTEN UTAMA -->
    <main class="relative pt-24 min-h-screen w-full px-6 py-6 flex flex-col gap-6">
      @yield('content')
    </main>
  </div>
  
  @stack('modals')
  @stack('scripts')

  {{-- TOAST COMPONENT --}}
  @include('components.toast')
</body>
</html>