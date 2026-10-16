@extends('layouts.hr')

@section('title', 'Approval Pengajuan - HRIS')
@section('header_title', 'Pengajuan')
@section('header_subtitle', 'Approval Izin / Sakit / Cuti')

@section('content')

  {{-- Header --}}
  <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
      <h1 class="font-['Plus_Jakarta_Sans'] text-2xl text-slate-900 font-bold">Approval Pengajuan</h1>
      <p class="text-sm text-slate-500 mt-1">Proses pengajuan izin, sakit, dan cuti karyawan.</p>
    </div>
  </div>

  {{-- Statistik / Filter Tabs --}}
  <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
    <a href="{{ route('hr.pengajuan.index', ['status' => 'menunggu']) }}"
       class="block rounded-xl p-4 border-2 {{ $filterStatus == 'menunggu' ? 'bg-amber-100 border-amber-400' : 'bg-amber-50 border-amber-200 hover:border-amber-300' }} transition-colors">
      <div class="text-xs font-bold text-amber-700 uppercase tracking-wider">Menunggu</div>
      <div class="text-2xl font-bold text-amber-800 mt-1">{{ $statistik['menunggu'] }}</div>
    </a>
    <a href="{{ route('hr.pengajuan.index', ['status' => 'disetujui']) }}"
       class="block rounded-xl p-4 border-2 {{ $filterStatus == 'disetujui' ? 'bg-emerald-100 border-emerald-400' : 'bg-emerald-50 border-emerald-200 hover:border-emerald-300' }} transition-colors">
      <div class="text-xs font-bold text-emerald-700 uppercase tracking-wider">Disetujui</div>
      <div class="text-2xl font-bold text-emerald-800 mt-1">{{ $statistik['disetujui'] }}</div>
    </a>
    <a href="{{ route('hr.pengajuan.index', ['status' => 'ditolak']) }}"
       class="block rounded-xl p-4 border-2 {{ $filterStatus == 'ditolak' ? 'bg-red-100 border-red-400' : 'bg-red-50 border-red-200 hover:border-red-300' }} transition-colors">
      <div class="text-xs font-bold text-red-700 uppercase tracking-wider">Ditolak</div>
      <div class="text-2xl font-bold text-red-800 mt-1">{{ $statistik['ditolak'] }}</div>
    </a>
    <a href="{{ route('hr.pengajuan.index', ['status' => 'semua']) }}"
       class="block rounded-xl p-4 border-2 {{ $filterStatus == 'semua' ? 'bg-slate-100 border-slate-400' : 'bg-slate-50 border-slate-200 hover:border-slate-300' }} transition-colors">
      <div class="text-xs font-bold text-slate-600 uppercase tracking-wider">Semua</div>
      <div class="text-2xl font-bold text-slate-800 mt-1">{{ $statistik['total'] }}</div>
    </a>
  </div>

  {{-- Filter --}}
  <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4">
    <form method="GET" class="flex flex-wrap items-end gap-3">
      <input type="hidden" name="status" value="{{ $filterStatus }}">

      <div class="flex-1 min-w-[200px]">
        <label class="block text-xs font-bold text-slate-600 mb-1">Cari Karyawan</label>
        <input type="text" name="q" value="{{ $search }}" placeholder="Nama atau NIK..."
          class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm">
      </div>

      <div>
        <label class="block text-xs font-bold text-slate-600 mb-1">Jenis</label>
        <select name="jenis" class="h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm bg-white">
          <option value="">Semua Jenis</option>
          <option value="izin"  {{ $filterJenis == 'izin' ? 'selected' : '' }}>Izin</option>
          <option value="sakit" {{ $filterJenis == 'sakit' ? 'selected' : '' }}>Sakit</option>
          <option value="cuti"  {{ $filterJenis == 'cuti' ? 'selected' : '' }}>Cuti</option>
        </select>
      </div>

      <button type="submit" class="h-10 px-4 rounded-lg bg-[#0b5e35] hover:bg-[#063826] text-white text-sm font-bold transition-colors">
        Filter
      </button>

      @if($search || $filterJenis)
        <a href="{{ route('hr.pengajuan.index', ['status' => $filterStatus]) }}"
           class="h-10 px-3 inline-flex items-center text-sm font-bold text-slate-500 hover:text-slate-800">
          Reset
        </a>
      @endif
    </form>
  </div>

  {{-- Daftar --}}
  <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
    @if($pengajuans->count() === 0)
      <div class="p-12 text-center">
        <span class="material-symbols-outlined text-5xl text-slate-300">inbox</span>
        <p class="mt-3 text-slate-500 font-medium">Tidak ada pengajuan dengan filter ini.</p>
      </div>
    @else
      <div class="divide-y divide-slate-100">
        @foreach($pengajuans as $p)
          @php
            $badgeJenis  = $p->badge_jenis;
            $badgeStatus = $p->badge_status;
          @endphp
          <a href="{{ route('hr.pengajuan.show', $p->id) }}" class="block p-5 hover:bg-slate-50 transition-colors">
            <div class="flex flex-col sm:flex-row sm:items-center gap-4">
              {{-- Avatar --}}
              <div class="w-12 h-12 rounded-full bg-emerald-100 flex items-center justify-center shrink-0 font-bold text-[#0b5e35] border border-emerald-200">
                {{ strtoupper(substr($p->karyawan->nama_lengkap ?? '?', 0, 1)) }}
              </div>

              {{-- Info --}}
              <div class="flex-1 min-w-0">
                <div class="flex flex-wrap items-center gap-2 mb-1">
                  <span class="font-bold text-slate-800">{{ $p->karyawan->nama_lengkap ?? '-' }}</span>
                  <span class="text-xs font-mono text-slate-500">{{ $p->karyawan->nik ?? '-' }}</span>
                </div>
                <div class="flex flex-wrap items-center gap-2 mb-1.5">
                  <span class="px-2 py-0.5 text-xs font-bold rounded {{ $badgeJenis['class'] }}">{{ $badgeJenis['label'] }}</span>
                  <span class="px-2 py-0.5 text-xs font-bold rounded {{ $badgeStatus['class'] }}">{{ $badgeStatus['label'] }}</span>
                  <span class="text-xs text-slate-400">·</span>
                  <span class="text-xs text-slate-600 font-medium">{{ $p->durasi_hari }} hari</span>
                </div>
                <div class="text-sm font-bold text-slate-700">
                  {{ $p->tanggal_mulai->translatedFormat('d M Y') }}
                  @if(!$p->tanggal_mulai->equalTo($p->tanggal_selesai))
                    — {{ $p->tanggal_selesai->translatedFormat('d M Y') }}
                  @endif
                </div>
                <div class="text-xs text-slate-500 mt-0.5 line-clamp-1">{{ $p->alasan }}</div>
              </div>

              {{-- Tanggal diajukan --}}
              <div class="text-right shrink-0">
                <div class="text-[10px] uppercase tracking-wider text-slate-400 font-bold">Diajukan</div>
                <div class="text-xs text-slate-600 font-medium">{{ $p->created_at->translatedFormat('d M Y H:i') }}</div>
              </div>

              <span class="material-symbols-outlined text-slate-400 shrink-0">chevron_right</span>
            </div>
          </a>
        @endforeach
      </div>

      <div class="p-4 border-t border-slate-100">
        {{ $pengajuans->links() }}
      </div>
    @endif
  </div>

@endsection