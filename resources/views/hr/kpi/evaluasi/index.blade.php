@extends('layouts.hr')

@section('title', 'Penilaian KPI - HRIS')
@section('header_title', 'Kinerja')
@section('header_subtitle', 'Penilaian KPI Karyawan')

@section('content')
  <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-3">
    <div>
      <h1 class="font-['Plus_Jakarta_Sans'] text-2xl text-slate-900 font-bold">Penilaian KPI</h1>
      <p class="text-sm text-slate-500 mt-1">Input nilai realisasi pencapaian kinerja karyawan.</p>
    </div>

    <a href="{{ route('hr.kpi.index') }}" class="px-4 py-2 rounded-lg bg-white border border-slate-200 text-slate-600 font-bold text-sm hover:bg-slate-50 transition-colors shadow-sm">
        Kembali ke Master KPI
    </a>
  </div>

    {{-- Filter Periode & Posisi --}}
  <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 mb-4">
    <form method="GET" class="flex flex-wrap items-end gap-3">
      <div class="flex-1 min-w-[200px]">
        <label class="block text-[11px] font-bold text-slate-600 mb-1 uppercase tracking-wider">Periode (Bulan/Tahun)</label>
        <input type="month" name="periode" value="{{ $periode }}"
            onchange="this.form.submit()"
            class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm font-bold text-slate-700 cursor-pointer">
      </div>

      <div class="flex-1 min-w-[200px]">
        <label class="block text-[11px] font-bold text-slate-600 mb-1 uppercase tracking-wider">Filter Jabatan</label>
        <x-select
            name="posisi_id"
            onchange="this.form.submit()"
            placeholder="Semua Jabatan"
            :value="$posisiId"
            :options="$posisis->pluck('nama_posisi', 'id')->toArray()"
        />
      </div>

      <div class="flex-1 min-w-[200px]">
        <label class="block text-[11px] font-bold text-slate-600 mb-1 uppercase tracking-wider">Cari Karyawan</label>
        <input type="text" name="q" value="{{ $search ?? '' }}" placeholder="Nama atau NIK..."
          class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm">
      </div>

      <button type="submit" class="h-10 px-5 rounded-lg bg-[#0b5e35] hover:bg-[#063826] text-white text-sm font-bold shadow-sm">Cari</button>

      {{-- TOMBOL EXPORT (Diperbaiki) --}}
      <div class="ml-auto">
          {{-- Label transparan (spasi) agar tombol sejajar dengan input --}}
          <label class="block text-[11px] font-bold text-transparent mb-1 uppercase tracking-wider select-none">&nbsp;</label>
          <x-export-buttons 
              :excelRoute="route('hr.kpi.evaluasi.export-excel', request()->all())"
              :pdfRoute="route('hr.kpi.evaluasi.export-pdf', request()->all())"
          />
      </div>
    </form>
  </div>

  {{-- Tabel Karyawan --}}
  <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
      <div class="ui-table-scroll overflow-x-auto" data-scroll-hint role="region" aria-label="Tabel data. Geser secara horizontal untuk melihat semua kolom." tabindex="0">
        <table class="ui-data-table w-full text-sm text-left">
          <thead>
            <tr class="border-b border-slate-200 bg-slate-50/50 text-[11px] uppercase tracking-wider text-slate-500">
              <th class="h-11 px-4 font-semibold">
                <a href="{{ route('hr.kpi.evaluasi.index', array_merge(request()->except('page'), ['sort' => 'nama', 'direction' => ($direction ?? 'asc') === 'asc' ? 'desc' : 'asc'])) }}" class="inline-flex items-center gap-1 hover:text-[#0b5e35]">
                  Karyawan <span class="material-symbols-outlined text-[14px]">{{ ($direction ?? 'asc') === 'asc' ? 'arrow_upward' : 'arrow_downward' }}</span>
                </a>
              </th>
              <th class="h-11 px-4 font-semibold">Jabatan</th>
              <th class="h-11 px-4 font-semibold text-center">Total Skor</th>
              <th class="h-11 px-4 font-semibold text-center">Status</th>
              <th class="h-11 px-4 text-center font-semibold">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            @forelse($karyawans as $k)
              @php
                  $eval = $evaluations->get($k->id);
              @endphp
              <tr class="hover:bg-slate-50 transition-colors">
                <td class="py-3 px-4">
                  <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-slate-100 flex items-center justify-center text-slate-600 font-bold border border-slate-200 shrink-0">
                      {{ strtoupper(substr($k->nama_lengkap ?? '?', 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                      <div class="font-bold text-slate-800 truncate">{{ $k->nama_lengkap }}</div>
                      <div class="text-[11px] font-mono text-slate-500">{{ $k->nik }}</div>
                    </div>
                  </div>
                </td>
                <td class="py-3 px-4 text-slate-600 font-medium">{{ $k->posisi->nama_posisi ?? '-' }}</td>
                <td class="py-3 px-4 text-center font-bold text-slate-800 text-base">
                    {{ $eval ? number_format($eval->total_score, 2) : '-' }}
                </td>
                <td class="py-3 px-4 text-center">
                    @if($eval)
                        @if($eval->status === 'final')
                            <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-bold border border-emerald-200">Final</span>
                        @else
                            <span class="px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 text-[10px] font-bold border border-amber-200">Draft</span>
                        @endif
                    @else
                        <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-500 text-[10px] font-bold border border-slate-200">Belum Dinilai</span>
                    @endif
                </td>
                <td class="py-3 px-4 text-center">
                  <a href="{{ route('hr.kpi.evaluasi.form', ['karyawan_id' => $k->id, 'periode' => $periode]) }}"
                     class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md
                        @if(!$eval) bg-blue-50 text-blue-700 hover:bg-blue-100 border-blue-200
                        @elseif($eval->status === 'final') bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border-emerald-200
                        @else bg-amber-50 text-amber-700 hover:bg-amber-100 border-amber-200
                        @endif
                        text-xs font-bold transition-colors border">
                    @if(!$eval)
                        Input Nilai
                    @elseif($eval->status === 'final')
                        Lihat Nilai
                    @else
                        Edit Nilai
                    @endif
                  </a>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="5" class="py-12 text-center text-slate-500">Tidak ada data karyawan yang sesuai dengan filter.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
      <div class="px-5 py-4 border-t border-slate-200 bg-slate-50/50 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="text-xs font-medium text-slate-500">Menampilkan <span class="font-bold text-slate-800">{{ $karyawans->firstItem() ?? 0 }}–{{ $karyawans->lastItem() ?? 0 }}</span> dari <span class="font-bold text-slate-800">{{ $karyawans->total() }}</span> data</div>
        <div>{{ $karyawans->links() }}</div>
      </div>
  </div>
@endsection