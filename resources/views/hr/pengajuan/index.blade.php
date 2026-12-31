@extends('layouts.hr')

@section('title', 'Approval Pengajuan - HRIS')
@section('header_title', 'Pengajuan')
@section('header_subtitle', 'Approval Izin / Sakit / Cuti')

@push('styles')
<style>
    /* Highlight hijau pada ikon kalender bawaan browser */
    input[type="date"]::-webkit-calendar-picker-indicator {
        cursor: pointer;
        background-color: #dcfce7; 
        border-radius: 4px;
        padding: 3px;
        transition: all 0.2s;
    }
    input[type="date"]::-webkit-calendar-picker-indicator:hover {
        background-color: #bbf7d0; 
    }
</style>
@endpush

@section('content')

  {{-- Header & Filter Tanggal Rentang (Desain Lama) --}}
  <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
    <div>
      <h1 class="font-['Plus_Jakarta_Sans'] text-2xl text-slate-900 font-bold">Approval Pengajuan</h1>
      <p class="text-sm text-slate-500 mt-1">
        Periode: <span class="font-bold text-slate-700">{{ $tanggalMulaiObj->translatedFormat('d M Y') }}</span> s/d <span class="font-bold text-slate-700">{{ $tanggalAkhirObj->translatedFormat('d M Y') }}</span>
      </p>
    </div>

    <form method="GET" class="flex flex-wrap items-center gap-2">
      {{-- Menyimpan filter lain agar tidak hilang --}}
      <input type="hidden" name="status" value="{{ $filterStatus }}">
      @if(request('jenis')) <input type="hidden" name="jenis" value="{{ request('jenis') }}"> @endif
      @if(request('q')) <input type="hidden" name="q" value="{{ request('q') }}"> @endif

      <div class="flex items-center gap-1 bg-white p-1 rounded-lg border border-slate-200 shadow-sm">
          <input type="date" name="start_date" value="{{ $startDate }}" 
            class="h-8 px-1.5 rounded-md border-none focus:ring-0 outline-none text-sm font-bold text-slate-700 cursor-pointer">
          <span class="text-slate-400 text-[11px] font-bold px-1">s/d</span>
          <input type="date" name="end_date" value="{{ $endDate }}" 
            onchange="this.form.submit()"
            class="h-8 px-1.5 rounded-md border-none focus:ring-0 outline-none text-sm font-bold text-slate-700 cursor-pointer">
      </div>
    </form>
  </div>

  {{-- Statistik (4 Kartu Ringkas) --}}
  <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mt-4">
    <a href="{{ route('hr.pengajuan.index', array_merge(request()->all(), ['status' => 'menunggu'])) }}"
       class="rounded-xl p-3 border-2 transition-all shadow-sm {{ $filterStatus == 'menunggu' ? 'bg-amber-50 border-amber-400 ring-2 ring-amber-400/20' : 'bg-white border-slate-200 hover:border-amber-300' }}">
      <div class="text-[10px] text-amber-700 font-bold uppercase tracking-wider">Menunggu</div>
      <div class="text-2xl font-bold text-amber-800 mt-1">{{ $statistik['menunggu'] }}</div>
    </a>
    <a href="{{ route('hr.pengajuan.index', array_merge(request()->all(), ['status' => 'disetujui'])) }}"
       class="rounded-xl p-3 border-2 transition-all shadow-sm {{ $filterStatus == 'disetujui' ? 'bg-emerald-50 border-emerald-400 ring-2 ring-emerald-400/20' : 'bg-white border-slate-200 hover:border-emerald-300' }}">
      <div class="text-[10px] text-emerald-700 font-bold uppercase tracking-wider">Disetujui</div>
      <div class="text-2xl font-bold text-emerald-800 mt-1">{{ $statistik['disetujui'] }}</div>
    </a>
    <a href="{{ route('hr.pengajuan.index', array_merge(request()->all(), ['status' => 'ditolak'])) }}"
       class="rounded-xl p-3 border-2 transition-all shadow-sm {{ $filterStatus == 'ditolak' ? 'bg-red-50 border-red-400 ring-2 ring-red-400/20' : 'bg-white border-slate-200 hover:border-red-300' }}">
      <div class="text-[10px] text-red-700 font-bold uppercase tracking-wider">Ditolak</div>
      <div class="text-2xl font-bold text-red-800 mt-1">{{ $statistik['ditolak'] }}</div>
    </a>
    <a href="{{ route('hr.pengajuan.index', array_merge(request()->all(), ['status' => 'semua'])) }}"
       class="rounded-xl p-3 border-2 transition-all shadow-sm {{ $filterStatus == 'semua' ? 'bg-slate-100 border-slate-400 ring-2 ring-slate-400/20' : 'bg-white border-slate-200 hover:border-slate-400' }}">
      <div class="text-[10px] text-slate-600 font-bold uppercase tracking-wider">Semua</div>
      <div class="text-2xl font-bold text-slate-800 mt-1">{{ $statistik['total'] }}</div>
    </a>
  </div>

  {{-- Filter Pencarian & Export --}}
  <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 mt-4">
    <form method="GET" class="flex flex-wrap items-end gap-3">
      <input type="hidden" name="status" value="{{ $filterStatus }}">
      <input type="hidden" name="start_date" value="{{ $startDate }}">
      <input type="hidden" name="end_date" value="{{ $endDate }}">

      <div class="flex-1 min-w-[200px]">
        <label class="block text-[11px] font-bold text-slate-600 mb-1 uppercase tracking-wider">Cari Karyawan</label>
        <input type="text" name="q" value="{{ $search }}" placeholder="Nama atau NIK..."
          class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm">
      </div>

      <div class="flex-1 min-w-[200px]">
        <label class="block text-[11px] font-bold text-slate-600 mb-1 uppercase tracking-wider">Jenis Pengajuan</label>
        <x-select 
            name="jenis" 
            placeholder="Semua Jenis" 
            :value="$filterJenis" 
            :options="['izin' => 'Izin', 'sakit' => 'Sakit', 'cuti' => 'Cuti']" 
        />
      </div>

      <button type="submit" class="h-10 px-5 rounded-lg bg-[#0b5e35] hover:bg-[#063826] text-white text-sm font-bold transition-colors shadow-sm">Filter</button>

      @if($search || $filterJenis)
        <a href="{{ route('hr.pengajuan.index', ['status' => $filterStatus, 'start_date' => $startDate, 'end_date' => $endDate]) }}"
           class="h-10 px-4 inline-flex items-center gap-1.5 rounded-lg text-sm font-bold text-white bg-red-500 hover:bg-red-600 shadow-sm transition-colors">
          <span class="material-symbols-outlined text-[16px]">close</span> Reset
        </a>
      @endif

      {{-- Tombol Export --}}
      <div class="ml-auto">
          <x-export-buttons 
              :excelRoute="route('hr.pengajuan.export-excel', request()->all())"
              :pdfRoute="route('hr.pengajuan.export-pdf', request()->all())"
          />
      </div>
    </form>
  </div>

  {{-- Daftar Pengajuan --}}
  <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden mt-4">
    @if($pengajuans->count() === 0)
      <div class="py-16 text-center">
        <div class="flex flex-col items-center justify-center text-slate-400">
          <div class="w-16 h-16 rounded-full bg-slate-50 flex items-center justify-center mb-3 border border-slate-200">
            <span class="material-symbols-outlined text-3xl text-slate-300">search_off</span>
          </div>
          <p class="text-sm font-bold text-slate-700">Tidak ada pengajuan</p>
          <p class="text-xs mt-1 text-slate-500">Belum ada data pengajuan dengan filter ini.</p>
        </div>
      </div>
    @else
      <p class="ui-table-hint px-3 pt-3 sm:hidden"><span class="material-symbols-outlined text-base" aria-hidden="true">swipe</span> Geser tabel ke samping untuk melihat semua kolom</p>
      <div class="ui-table-scroll overflow-x-auto" data-scroll-hint role="region" aria-label="Tabel pengajuan. Geser secara horizontal untuk melihat semua kolom." tabindex="0">
        <table class="ui-data-table w-full min-w-[1000px] text-sm text-left">
          <thead>
            <tr class="border-b border-slate-200 bg-slate-50/50 text-[11px] uppercase tracking-wider text-slate-500">
              <th class="h-11 px-4 font-semibold">Karyawan</th>
              @foreach(['jenis' => 'Jenis', 'tanggal_mulai' => 'Tanggal Mulai', 'tanggal_selesai' => 'Tanggal Selesai', 'status' => 'Status', 'diajukan' => 'Diajukan'] as $column => $label)
                <th class="h-11 px-4 font-semibold whitespace-nowrap">
                  <a href="{{ route('hr.pengajuan.index', array_merge(request()->except('page'), ['sort' => $column, 'direction' => ($sort ?? 'diajukan') === $column && ($direction ?? 'desc') === 'asc' ? 'desc' : 'asc'])) }}" class="inline-flex items-center gap-1 hover:text-[#0b5e35]">
                    {{ $label }}
                    <span class="material-symbols-outlined text-[14px]">{{ ($sort ?? 'diajukan') === $column ? (($direction ?? 'desc') === 'asc' ? 'arrow_upward' : 'arrow_downward') : 'unfold_more' }}</span>
                  </a>
                </th>
              @endforeach
              <th class="h-11 px-4 text-center font-semibold">Durasi</th>
              <th class="h-11 px-4 text-center font-semibold">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            @foreach($pengajuans as $p)
              @php
                $badgeJenis = $p->badge_jenis;
                $badgeStatus = $p->badge_status;
              @endphp
              <tr class="hover:bg-slate-50 transition-colors">
                <td class="px-4 py-3">
                  <div class="font-semibold text-slate-800">{{ $p->karyawan->nama_lengkap ?? '-' }}</div>
                  <div class="mt-0.5 text-[11px] font-mono text-slate-500">{{ $p->karyawan->nik ?? '-' }}</div>
                </td>
                <td class="px-4 py-3 whitespace-nowrap">
                  <span class="inline-flex rounded-md border px-2 py-1 text-[10px] font-bold {{ $badgeJenis['class'] }}">{{ $badgeJenis['label'] }}</span>
                </td>
                <td class="px-4 py-3 whitespace-nowrap text-slate-700">{{ $p->tanggal_mulai->translatedFormat('d M Y') }}</td>
                <td class="px-4 py-3 whitespace-nowrap text-slate-700">{{ $p->tanggal_selesai->translatedFormat('d M Y') }}</td>
                <td class="px-4 py-3 whitespace-nowrap">
                  <span class="inline-flex rounded-md border px-2 py-1 text-[10px] font-bold {{ $badgeStatus['class'] }}">{{ $badgeStatus['label'] }}</span>
                </td>
                <td class="px-4 py-3 whitespace-nowrap text-slate-600">{{ $p->created_at->translatedFormat('d M Y, H:i') }}</td>
                <td class="px-4 py-3 text-center whitespace-nowrap font-semibold text-slate-700">{{ $p->durasi_hari }} hari</td>
                <td class="px-4 py-3 text-center">
                  <a href="{{ route('hr.pengajuan.show', $p->id) }}" class="inline-flex items-center justify-center rounded-md border border-blue-200 bg-blue-50 px-3 py-1.5 text-xs font-bold text-blue-700 hover:bg-blue-100">Detail</a>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      <div class="px-5 py-4 border-t border-slate-200 bg-slate-50/50 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="text-xs font-medium text-slate-500">Menampilkan <span class="font-bold text-slate-800">{{ $pengajuans->firstItem() ?? 0 }}–{{ $pengajuans->lastItem() ?? 0 }}</span> dari <span class="font-bold text-slate-800">{{ $pengajuans->total() }}</span> data</div>
        <div>{{ $pengajuans->links() }}</div>
      </div>
    @endif
  </div>

@endsection