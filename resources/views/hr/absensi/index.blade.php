@extends('layouts.hr')

@section('title', 'Monitoring Absensi - HRIS')
@section('header_title', 'Absensi')
@section('header_subtitle', 'Monitoring Kehadiran')

@push('styles')
<style>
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

  {{-- Header & Filter Rentang Tanggal --}}
  <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
    <div>
      <h1 class="font-['Plus_Jakarta_Sans'] text-2xl text-slate-900 font-bold">Monitoring Absensi</h1>
      <p class="text-sm text-slate-500 mt-1">
        Periode: <span class="font-bold text-slate-700">{{ $tanggalMulaiObj->translatedFormat('d M Y') }}</span> s/d <span class="font-bold text-slate-700">{{ $tanggalAkhirObj->translatedFormat('d M Y') }}</span>
      </p>
    </div>

    <form method="GET" class="flex flex-wrap items-center gap-2">
      @foreach(['q', 'unit_kerja_id', 'status_masuk', 'status_lokasi'] as $field)
        @if(request($field))
          <input type="hidden" name="{{ $field }}" value="{{ request($field) }}">
        @endif
      @endforeach
      
      <div class="flex items-center gap-2 bg-white p-1 rounded-lg border border-slate-200 shadow-sm">
          <input type="date" name="start_date" value="{{ $startDate }}" 
            class="h-8 px-2 rounded-md border-none focus:ring-0 outline-none text-sm font-bold text-slate-700 cursor-pointer">
          <span class="text-slate-400 text-xs font-bold px-1">s/d</span>
          <input type="date" name="end_date" value="{{ $endDate }}" 
            onchange="this.form.submit()"
            class="h-8 px-2 rounded-md border-none focus:ring-0 outline-none text-sm font-bold text-slate-700 cursor-pointer">
      </div>
    </form>
  </div>

  {{-- Statistik (4 Kartu Seragam & Bersih) --}}
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-4">
    
    {{-- KARTU 1: Total Karyawan --}}
    <div class="bg-white rounded-xl p-4 shadow-sm border border-slate-200 flex flex-col justify-between h-full">
      <div class="flex items-center gap-2 mb-3">
        <span class="material-symbols-outlined text-slate-500 text-[20px]">groups</span>
        <h3 class="font-bold text-slate-800 text-sm">Total Karyawan</h3>
      </div>
      <div class="flex items-end justify-between mt-auto">
        <div class="text-3xl font-bold text-slate-800 font-['Plus_Jakarta_Sans'] leading-none">
          {{ $statistik['total_karyawan'] }}
        </div>
        <p class="text-[10px] text-slate-400 font-medium pb-1">Karyawan Aktif</p>
      </div>
    </div>

    {{-- KARTU 2: Hadir --}}
    <div class="bg-white rounded-xl p-4 shadow-sm border border-emerald-200 flex flex-col justify-between h-full">
      <div class="flex items-center gap-2 mb-3">
        <span class="material-symbols-outlined text-emerald-600 text-[20px]">co_present</span>
        <h3 class="font-bold text-slate-800 text-sm">Hadir</h3>
      </div>
      <div class="flex items-end justify-between mt-auto">
        <div class="text-3xl font-bold text-emerald-700 font-['Plus_Jakarta_Sans'] leading-none">
          {{ $statistik['sudah_absen'] }}
        </div>
        <p class="text-[10px] text-emerald-600/60 font-medium pb-1">Karyawan Unik</p>
      </div>
    </div>

    {{-- KARTU 3: Belum Absen --}}
    <div class="bg-white rounded-xl p-4 shadow-sm border border-red-200 flex flex-col justify-between h-full">
      <div class="flex items-center gap-2 mb-3">
        <span class="material-symbols-outlined text-red-600 text-[20px]">person_off</span>
        <h3 class="font-bold text-slate-800 text-sm">Belum Absen</h3>
      </div>
      <div class="flex items-end justify-between mt-auto">
        <div class="text-3xl font-bold text-red-700 font-['Plus_Jakarta_Sans'] leading-none">
          {{ $statistik['belum_absen'] }}
        </div>
        <p class="text-[10px] text-red-600/60 font-medium pb-1">Belum Hadir</p>
      </div>
    </div>

    {{-- KARTU 4: Terlambat --}}
    <div class="bg-white rounded-xl p-4 shadow-sm border border-orange-200 flex flex-col justify-between h-full">
      <div class="flex items-center gap-2 mb-3">
        <span class="material-symbols-outlined text-orange-600 text-[20px]">schedule</span>
        <h3 class="font-bold text-slate-800 text-sm">Terlambat</h3>
      </div>
      <div class="flex items-end justify-between mt-auto">
        <div class="text-3xl font-bold text-orange-700 font-['Plus_Jakarta_Sans'] leading-none">
          {{ $statistik['terlambat'] }}
        </div>
        <p class="text-[10px] text-orange-600/60 font-medium pb-1">Total Kejadian</p>
      </div>
    </div>

  </div>

  {{-- Filter Lanjutan --}}
  <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 mt-4">
    <form method="GET" class="flex flex-wrap items-end gap-3">
      {{-- Kirim parameter tanggal agar tidak hilang saat filter diklik --}}
      <input type="hidden" name="start_date" value="{{ $startDate }}">
      <input type="hidden" name="end_date" value="{{ $endDate }}">

      <div class="flex-1 min-w-[200px]">
        <label class="block text-[11px] font-bold text-slate-600 mb-1 uppercase tracking-wider">Cari Karyawan</label>
        <input type="text" name="q" value="{{ $search }}" placeholder="Nama atau NIK..."
          class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm">
      </div>

      <div class="flex-1 min-w-[200px]">
        <label class="block text-[11px] font-bold text-slate-600 mb-1 uppercase tracking-wider">Unit Kerja</label>
        <x-select 
            name="unit_kerja_id" 
            placeholder="Semua Unit" 
            :value="$unitKerjaId" 
            :options="$unitKerjas->pluck('nama_unit', 'id')->toArray()" 
        />
      </div>

      <div class="flex-1 min-w-[200px]">
        <label class="block text-[11px] font-bold text-slate-600 mb-1 uppercase tracking-wider">Status Masuk</label>
        <x-select 
            name="status_masuk" 
            placeholder="Semua Status" 
            :value="$statusMasuk" 
            :options="['tepat' => 'Tepat Waktu', 'telat' => 'Terlambat', 'awal' => 'Datang Awal']" 
        />
      </div>

      <button type="submit" class="h-10 px-5 rounded-lg bg-[#0b5e35] hover:bg-[#063826] text-white text-sm font-bold transition-colors shadow-sm">Filter</button>

      @if($search || $unitKerjaId || $statusMasuk || request('status_lokasi'))
        <a href="{{ route('hr.absensi.index', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="h-10 px-4 inline-flex items-center gap-1.5 rounded-lg text-sm font-bold text-white bg-red-500 hover:bg-red-600 shadow-sm transition-colors">
          <span class="material-symbols-outlined text-[16px]">close</span> Reset
        </a>
      @endif

            {{-- EXPORT BUTTONS (HANYA 1 TOMBOL EXCEL & 1 PDF) --}}
      <div class="ml-auto flex items-center gap-2">
          <a href="{{ route('hr.absensi.export-excel', request()->all()) }}" 
             class="h-10 px-4 inline-flex items-center gap-1.5 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100 text-sm font-bold transition-colors">
              <span class="material-symbols-outlined text-[18px]">table_view</span> Excel 
          </a>
          <a href="{{ route('hr.absensi.export-pdf', request()->all()) }}" 
             class="h-10 px-4 inline-flex items-center gap-1.5 rounded-lg bg-red-50 text-red-700 border border-red-200 hover:bg-red-100 text-sm font-bold transition-colors">
              <span class="material-symbols-outlined text-[18px]">picture_as_pdf</span> PDF 
          </a>
      </div>
    </form>
  </div>

  {{-- Tabel --}}
  <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden mt-4">
    @if($absensis->count() === 0)
      <div class="py-16 text-center">
          <div class="flex flex-col items-center justify-center text-slate-400">
              <div class="w-16 h-16 rounded-full bg-slate-50 flex items-center justify-center mb-3 border border-slate-200">
                  <span class="material-symbols-outlined text-3xl text-slate-300">search_off</span>
              </div>
              <p class="text-sm font-bold text-slate-700">Data tidak ditemukan</p>
              <p class="text-xs mt-1 text-slate-500">Coba ubah kata kunci pencarian atau filter Anda.</p>
          </div>
      </div>
    @else
      <div class="ui-table-scroll overflow-x-auto" data-scroll-hint role="region" aria-label="Tabel data. Geser secara horizontal untuk melihat semua kolom." tabindex="0">
        <table class="ui-data-table w-full text-sm text-left">
          <thead>
            <tr class="border-b border-slate-200 bg-slate-50/50 text-[11px] uppercase tracking-wider text-slate-500">
              <th class="h-11 px-4 text-left font-semibold whitespace-nowrap">
                <a href="{{ route('hr.absensi.index', array_merge(request()->except('page'), ['sort' => 'tanggal', 'direction' => ($sort ?? 'tanggal') === 'tanggal' && ($direction ?? 'desc') === 'asc' ? 'desc' : 'asc'])) }}" class="inline-flex items-center gap-1 hover:text-[#0b5e35]">
                  Tanggal <span class="material-symbols-outlined text-[14px]">{{ ($sort ?? 'tanggal') === 'tanggal' ? (($direction ?? 'desc') === 'asc' ? 'arrow_upward' : 'arrow_downward') : 'unfold_more' }}</span>
                </a>
              </th>
              <th class="h-11 px-4 text-left font-semibold">Karyawan</th>
              <th class="h-11 px-4 text-left font-semibold">Unit</th>
              <th class="h-11 px-4 text-left font-semibold">Jabatan</th>
              <th class="h-11 px-4 text-left font-semibold">Shift</th>
              @foreach(['jam_masuk' => 'Masuk', 'jam_pulang' => 'Pulang'] as $column => $label)
                <th class="h-11 px-4 text-left font-semibold whitespace-nowrap">
                  <a href="{{ route('hr.absensi.index', array_merge(request()->except('page'), ['sort' => $column, 'direction' => ($sort ?? 'tanggal') === $column && ($direction ?? 'desc') === 'asc' ? 'desc' : 'asc'])) }}" class="inline-flex items-center gap-1 hover:text-[#0b5e35]">
                    {{ $label }} <span class="material-symbols-outlined text-[14px]">{{ ($sort ?? 'tanggal') === $column ? (($direction ?? 'desc') === 'asc' ? 'arrow_upward' : 'arrow_downward') : 'unfold_more' }}</span>
                  </a>
                </th>
              @endforeach
              <th class="h-11 px-4 text-center font-semibold">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            @foreach($absensis as $a)
              <tr class="hover:bg-slate-50 transition-colors">
                <td class="py-3 px-4 whitespace-nowrap font-bold text-slate-800">
                  {{ \Carbon\Carbon::parse($a->tanggal)->translatedFormat('d M Y') }}
                </td>
                <td class="py-3 px-4">
                  <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-emerald-100 flex items-center justify-center text-[#0b5e35] text-sm font-bold border border-emerald-200 shrink-0">
                      {{ strtoupper(substr($a->karyawan->nama_lengkap ?? '?', 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                      <div class="font-bold text-slate-800 truncate">{{ $a->karyawan->nama_lengkap ?? '-' }}</div>
                      <div class="text-[11px] font-mono text-slate-500">{{ $a->karyawan->nik ?? '-' }}</div>
                    </div>
                  </div>
                </td>
                
                <td class="py-3 px-4 text-slate-600 font-medium whitespace-nowrap">{{ $a->karyawan->unitKerja->nama_unit ?? '-' }}</td>
                
                <td class="py-3 px-4 whitespace-nowrap">
                  @if($a->karyawan->posisi)
                    <span class="px-2 py-1 text-[10px] font-bold rounded-md bg-blue-50 text-blue-700 border border-blue-200">
                      {{ $a->karyawan->posisi->nama_posisi }}
                    </span>
                  @elseif($a->karyawan->direktorat)
                    <span class="px-2 py-1 text-[10px] font-bold rounded-md bg-purple-50 text-purple-700 border border-purple-200">
                      {{ $a->karyawan->direktorat }}
                    </span>
                  @else
                    <span class="text-xs text-slate-400">-</span>
                  @endif
                </td>

                <td class="py-3 px-4">
                  <span class="px-2.5 py-1 text-[10px] font-bold rounded-md bg-slate-100 text-slate-700 border border-slate-200">{{ $a->shift_label }}</span>
                </td>
                
                {{-- Kolom Masuk --}}
                <td class="py-3 px-4 whitespace-nowrap">
                  <div class="font-bold text-slate-800 font-mono text-base mb-1">{{ $a->jam_masuk ?? '-' }}</div>
                  @if($a->jam_masuk)
                    <div class="flex flex-col gap-1 items-start">
                      @if($a->status_masuk === 'telat')
                        <div class="flex items-center gap-1.5 text-[10px] font-semibold text-orange-600">
                          <span class="material-symbols-outlined text-[14px]">schedule</span> Telat {{ $a->menit_terlambat }} m
                        </div>
                      @elseif($a->status_masuk === 'awal')
                        <div class="flex items-center gap-1.5 text-[10px] font-semibold text-blue-600">
                          <span class="material-symbols-outlined text-[14px]">bolt</span> Awal {{ abs($a->menit_terlambat) }} m
                        </div>
                      @else
                        <div class="flex items-center gap-1.5 text-[10px] font-semibold text-emerald-600">
                          <span class="material-symbols-outlined text-[14px]">check_circle</span> Tepat
                        </div>
                      @endif

                      @if($a->status_lokasi_masuk === 'valid')
                        <div class="flex items-center gap-1 text-[10px] font-medium text-slate-500">
                          <span class="material-symbols-outlined text-[14px] text-emerald-500">my_location</span> Valid · {{ number_format($a->jarak_masuk ?? 0, 0, ',', '.') }} m
                        </div>
                      @elseif($a->status_lokasi_masuk === 'luar_radius')
                        <div class="flex items-center gap-1 text-[10px] font-medium text-slate-500">
                          <span class="material-symbols-outlined text-[14px] text-amber-500">wrong_location</span> Luar · {{ number_format($a->jarak_masuk ?? 0, 0, ',', '.') }} m
                        </div>
                      @endif
                    </div>
                  @endif
                </td>

                {{-- Kolom Pulang --}}
                <td class="py-3 px-4 whitespace-nowrap">
                  <div class="font-bold text-slate-800 font-mono text-base mb-1">{{ $a->jam_pulang ?? '-' }}</div>
                  @if($a->jam_pulang || in_array($a->status_pulang_laporan, ['Izin', 'Sakit']))
                    <div class="flex flex-col gap-1 items-start">
                      @if(!$a->jam_pulang && in_array($a->status_pulang_laporan, ['Izin', 'Sakit']))
                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold {{ $a->status_pulang_laporan === 'Sakit' ? 'bg-red-50 text-red-700 border border-red-200' : 'bg-blue-50 text-blue-700 border border-blue-200' }}">
                          {{ $a->status_pulang_laporan }}
                        </span>
                      @elseif($a->status_pulang === 'lembur')
                        <div class="flex items-center gap-1.5 text-[10px] font-semibold text-purple-600">
                          <span class="material-symbols-outlined text-[14px]">more_time</span> Lembur {{ $a->menit_pulang_selisih }} m
                        </div>
                      @elseif($a->status_pulang === 'pulang_awal')
                        <div class="flex items-center gap-1.5 text-[10px] font-semibold text-orange-600">
                          <span class="material-symbols-outlined text-[14px]">logout</span> Awal {{ abs($a->menit_pulang_selisih) }} m
                        </div>
                      @else
                        <div class="flex items-center gap-1.5 text-[10px] font-semibold text-emerald-600">
                          <span class="material-symbols-outlined text-[14px]">check_circle</span> Tepat
                        </div>
                      @endif

                      @if($a->jam_pulang && $a->status_lokasi_pulang === 'valid')
                        <div class="flex items-center gap-1 text-[10px] font-medium text-slate-500">
                          <span class="material-symbols-outlined text-[14px] text-emerald-500">my_location</span> Valid · {{ number_format($a->jarak_pulang ?? 0, 0, ',', '.') }} m
                        </div>
                      @elseif($a->jam_pulang && $a->status_lokasi_pulang === 'luar_radius')
                        <div class="flex items-center gap-1 text-[10px] font-medium text-slate-500">
                          <span class="material-symbols-outlined text-[14px] text-amber-500">wrong_location</span> Luar · {{ number_format($a->jarak_pulang ?? 0, 0, ',', '.') }} m
                        </div>
                      @endif
                    </div>
                  @endif
                </td>

                <td class="py-3 px-4 text-center">
                  <a href="{{ route('hr.absensi.show', $a->id) }}" class="text-blue-600 hover:text-blue-800 font-bold hover:underline transition-colors text-xs">
                    Detail
                  </a>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      <div class="px-5 py-4 border-t border-slate-200 bg-slate-50/50 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="text-xs font-medium text-slate-500">Menampilkan <span class="font-bold text-slate-800">{{ $absensis->firstItem() ?? 0 }}–{{ $absensis->lastItem() ?? 0 }}</span> dari <span class="font-bold text-slate-800">{{ $absensis->total() }}</span> data</div>
        <div>{{ $absensis->links() }}</div>
      </div>
    @endif
  </div>

@endsection