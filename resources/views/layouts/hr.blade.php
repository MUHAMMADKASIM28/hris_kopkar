<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Portal HR - HRIS')</title>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  @stack('styles')
  <style>
    .modal { transition: opacity 0.25s ease; }
    body.modal-active { overflow: hidden !important; }

    /* ==========================================
       CUSTOM DROPDOWN STYLE
       ========================================== */
    .select-modern {
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 12px center;
        background-size: 14px;
        padding-right: 36px !important;
        transition: all 0.2s ease;
        cursor: pointer;
        color: #1e293b;
    }

    .select-modern:hover {
        border-color: #0b5e35 !important;
        background-color: #f8fafc;
    }

    .select-modern:focus {
        border-color: #0b5e35 !important;
        box-shadow: 0 0 0 3px rgba(11, 94, 53, 0.15);
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%230b5e35' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
        background-color: #ffffff;
        outline: none;
    }

    .select-modern:disabled {
        background-color: #f1f5f9;
        cursor: not-allowed;
        opacity: 0.6;
    }
    
    /* ==========================================
       MODERN SELECT DROPDOWN
       ========================================== */
    .select-modern {
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 12px center;
        background-size: 14px;
        padding-right: 36px !important;
        transition: all 0.2s ease;
        cursor: pointer;
        color: #1e293b;
        font-weight: 500;
    }

    .select-modern:hover {
        border-color: #0b5e35 !important;
        background-color: #f8fafc;
    }

    .select-modern:focus {
        border-color: #0b5e35 !important;
        box-shadow: 0 0 0 3px rgba(11, 94, 53, 0.15);
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%230b5e35' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
        background-color: #ffffff;
        outline: none;
    }

    .select-modern:disabled {
        background-color: #f1f5f9;
        cursor: not-allowed;
        opacity: 0.6;
    }

    /* Option styling */
    .select-modern option {
        padding: 10px;
        background: #ffffff;
        color: #1e293b;
    }

    .select-modern option:checked {
        background: linear-gradient(0deg, #0b5e35 0%, #0b5e35 100%);
        color: #ffffff;
    }
  </style>
</head>
<body class="bg-slate-50 font-sans text-slate-800 antialiased min-h-screen">

  @php
      // Badge jumlah pengajuan menunggu — hanya query kalau user HR
      $menungguCount = 0;
      if (Auth::check() && Auth::user()->role === 'hr') {
          $menungguCount = \App\Models\Pengajuan::where('status', 'menunggu')->count();
      }
  @endphp

  <!-- SIDEBAR HR -->
  <aside class="fixed left-0 top-0 h-full w-64 bg-[#063826] z-50 flex flex-col justify-between shadow-xl">
    <div class="flex flex-col">
      <div class="h-20 px-4 flex items-center gap-3 border-b border-emerald-950/60 bg-[#042d1e]">
        <div class="h-11 w-11 rounded-lg bg-white p-1 flex items-center justify-center shrink-0 shadow-sm overflow-hidden">
            <img src="{{ asset('images/logo_kopkar.png') }}" alt="Logo" class="h-full w-full object-contain">
        </div>
        <div class="flex flex-col min-w-0">
          <span class="font-['Plus_Jakarta_Sans'] text-[15px] leading-tight text-white font-bold tracking-tight truncate">HRIS KOPKAR</span>
          <span class="text-[11px] text-emerald-300/80 uppercase tracking-wider truncate font-medium">Portal HR</span>
        </div>
      </div>

      <div class="px-4 py-3"><span class="text-[11px] text-emerald-300/60 uppercase px-1 tracking-wider font-semibold">Menu Utama</span></div>

      <nav class="flex flex-col gap-1.5 px-3">

        {{-- Dashboard HR --}}
        <a href="{{ route('hr.dashboard') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg {{ request()->routeIs('hr.dashboard') ? 'bg-[#0b5e35] text-white font-medium shadow-sm border-l-4 border-emerald-400' : 'text-emerald-100/75 hover:bg-[#0b4d2c]/60 hover:text-white' }} transition-colors">
          <span class="material-symbols-outlined text-[20px]">dashboard</span>
          <span class="text-sm">Dashboard HR</span>
        </a>

        {{-- Data Karyawan --}}
        <a href="{{ route('hr.karyawan.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg {{ request()->is('hr/karyawan*') ? 'bg-[#0b5e35] text-white font-medium shadow-sm border-l-4 border-emerald-400' : 'text-emerald-100/75 hover:bg-[#0b4d2c]/60 hover:text-white' }} transition-colors">
          <span class="material-symbols-outlined text-[20px]">badge</span>
          <span class="text-sm">Data Karyawan</span>
        </a>

        {{-- Monitoring Absensi --}}
        <a href="{{ route('hr.absensi.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg {{ request()->routeIs('hr.absensi.*') ? 'bg-[#0b5e35] text-white font-medium shadow-sm border-l-4 border-emerald-400' : 'text-emerald-100/75 hover:bg-[#0b4d2c]/60 hover:text-white' }} transition-colors">
          <span class="material-symbols-outlined text-[20px]">co_present</span>
          <span class="text-sm">Monitoring Absensi</span>
        </a>

        {{-- Pengajuan (dengan badge) --}}
        <a href="{{ route('hr.pengajuan.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg {{ request()->routeIs('hr.pengajuan.*') ? 'bg-[#0b5e35] text-white font-medium shadow-sm border-l-4 border-emerald-400' : 'text-emerald-100/75 hover:bg-[#0b4d2c]/60 hover:text-white' }} transition-colors">
          <span class="material-symbols-outlined text-[20px]">description</span>
          <span class="text-sm">Pengajuan</span>
          @if($menungguCount > 0)
            <span class="ml-auto bg-amber-500 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full min-w-[20px] text-center">
              {{ $menungguCount > 99 ? '99+' : $menungguCount }}
            </span>
          @endif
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
        <span class="text-sm text-slate-800 font-semibold">{{ Auth::user()->name ?? 'User HR' }}</span>
        <div class="w-9 h-9 rounded-full bg-emerald-100 flex items-center justify-center text-[#0b5e35] font-bold border border-emerald-200">
          {{ strtoupper(substr(Auth::user()->name ?? 'H', 0, 1)) }}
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