@extends('layouts.hr')

@section('title', 'Monitoring Absensi - HRIS')
@section('header_title', 'Absensi')
@section('header_subtitle', 'Monitoring Kehadiran')

@section('content')

  {{-- Header --}}
  <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <h1 class="font-['Plus_Jakarta_Sans'] text-2xl text-slate-900 font-bold">Monitoring Absensi</h1>
        <p class="text-sm text-slate-500 mt-1">
          {{ $tanggalObj->translatedFormat('l, d F Y') }}
        </p>
      </div>

      {{-- Filter Tanggal --}}
      <form method="GET" class="flex items-center gap-2">
        @foreach(['unit_kerja_id', 'shift_id', 'status_lokasi', 'status_masuk', 'q'] as $field)
          @if(request($field))
            <input type="hidden" name="{{ $field }}" value="{{ request($field) }}">
          @endif
        @endforeach
        <input type="date" name="tanggal" value="{{ $tanggal }}"
          class="h-11 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm font-medium">
        <button type="submit"
          class="h-11 px-5 rounded-lg bg-[#0b5e35] hover:bg-[#063826] text-white text-sm font-bold transition-colors">
          Tampilkan
        </button>
      </form>
    </div>
  </div>

  {{-- Statistik --}}
  <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-8 gap-3">
    <div class="bg-white rounded-xl p-4 shadow-sm border border-slate-200">
      <div class="text-[10px] uppercase tracking-wider text-slate-500 font-bold">Total Karyawan</div>
      <div class="text-2xl font-bold text-slate-800 mt-1 font-['Plus_Jakarta_Sans']">{{ $statistik['total_karyawan'] }}</div>
    </div>
    <div class="bg-emerald-50 rounded-xl p-4 shadow-sm border border-emerald-200">
      <div class="text-[10px] uppercase tracking-wider text-emerald-700 font-bold">Sudah Absen</div>
      <div class="text-2xl font-bold text-emerald-800 mt-1 font-['Plus_Jakarta_Sans']">{{ $statistik['sudah_absen'] }}</div>
    </div>
    <div class="bg-blue-50 rounded-xl p-4 shadow-sm border border-blue-200">
      <div class="text-[10px] uppercase tracking-wider text-blue-700 font-bold">Sudah Pulang</div>
      <div class="text-2xl font-bold text-blue-800 mt-1 font-['Plus_Jakarta_Sans']">{{ $statistik['sudah_pulang'] }}</div>
    </div>
    <div class="bg-orange-50 rounded-xl p-4 shadow-sm border border-orange-200">
      <div class="text-[10px] uppercase tracking-wider text-orange-700 font-bold">Terlambat</div>
      <div class="text-2xl font-bold text-orange-800 mt-1 font-['Plus_Jakarta_Sans']">{{ $statistik['terlambat'] }}</div>
    </div>
    <div class="bg-purple-50 rounded-xl p-4 shadow-sm border border-purple-200">
      <div class="text-[10px] uppercase tracking-wider text-purple-700 font-bold">Lembur</div>
      <div class="text-2xl font-bold text-purple-800 mt-1 font-['Plus_Jakarta_Sans']">{{ $statistik['lembur'] }}</div>
    </div>
    <div class="bg-purple-50 rounded-xl p-4 shadow-sm border border-purple-200">
      <div class="text-[10px] uppercase tracking-wider text-purple-700 font-bold">Izin/Sakit/Cuti</div>
      <div class="text-2xl font-bold text-purple-800 mt-1 font-['Plus_Jakarta_Sans']">{{ $statistik['izin_sakit_cuti'] }}</div>
    </div>
    <div class="bg-amber-50 rounded-xl p-4 shadow-sm border border-amber-200">
      <div class="text-[10px] uppercase tracking-wider text-amber-700 font-bold">Luar Radius</div>
      <div class="text-2xl font-bold text-amber-800 mt-1 font-['Plus_Jakarta_Sans']">{{ $statistik['luar_radius'] }}</div>
    </div>
    <div class="bg-red-50 rounded-xl p-4 shadow-sm border border-red-200">
      <div class="text-[10px] uppercase tracking-wider text-red-700 font-bold">Belum Absen</div>
      <div class="text-2xl font-bold text-red-800 mt-1 font-['Plus_Jakarta_Sans']">{{ $statistik['belum_absen'] }}</div>
    </div>
  </div>

  {{-- Filter Lanjutan --}}
  <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4">
    <form method="GET" class="flex flex-wrap items-end gap-3">
      <input type="hidden" name="tanggal" value="{{ $tanggal }}">

      <div class="flex-1 min-w-[200px]">
        <label class="block text-xs font-bold text-slate-600 mb-1">Cari Karyawan</label>
        <input type="text" name="q" value="{{ $search }}" placeholder="Nama atau NIK..."
          class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm">
      </div>

      <div>
        <label class="block text-xs font-bold text-slate-600 mb-1">Unit Kerja</label>
        <select name="unit_kerja_id" class="h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm bg-white">
          <option value="">Semua Unit</option>
          @foreach($unitKerjas as $u)
            <option value="{{ $u->id }}" {{ $unitKerjaId == $u->id ? 'selected' : '' }}>{{ $u->nama_unit }}</option>
          @endforeach
        </select>
      </div>

      <div>
        <label class="block text-xs font-bold text-slate-600 mb-1">Shift</label>
        <select name="shift_id" class="h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm bg-white">
          <option value="">Semua Shift</option>
          @foreach($shifts as $s)
            <option value="{{ $s->id }}" {{ $shiftId == $s->id ? 'selected' : '' }}>{{ $s->nama_shift }}</option>
          @endforeach
        </select>
      </div>

      <div>
        <label class="block text-xs font-bold text-slate-600 mb-1">Status Masuk</label>
        <select name="status_masuk" class="h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm bg-white">
          <option value="">Semua</option>
          <option value="tepat" {{ $statusMasuk == 'tepat' ? 'selected' : '' }}>Tepat Waktu</option>
          <option value="telat" {{ $statusMasuk == 'telat' ? 'selected' : '' }}>Terlambat</option>
          <option value="awal"  {{ $statusMasuk == 'awal' ? 'selected' : '' }}>Datang Awal</option>
        </select>
      </div>

      <div>
        <label class="block text-xs font-bold text-slate-600 mb-1">Status Lokasi</label>
        <select name="status_lokasi" class="h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm bg-white">
          <option value="">Semua</option>
          <option value="valid"          {{ $statusLokasi == 'valid' ? 'selected' : '' }}>Valid</option>
          <option value="luar_radius"    {{ $statusLokasi == 'luar_radius' ? 'selected' : '' }}>Luar Radius</option>
          <option value="tanpa_validasi" {{ $statusLokasi == 'tanpa_validasi' ? 'selected' : '' }}>Tanpa Validasi</option>
        </select>
      </div>

      <button type="submit" class="h-10 px-4 rounded-lg bg-[#0b5e35] hover:bg-[#063826] text-white text-sm font-bold transition-colors">
        Filter
      </button>

      @if($search || $unitKerjaId || $shiftId || $statusLokasi || $statusMasuk)
        <a href="{{ route('hr.absensi.index', ['tanggal' => $tanggal]) }}"
           class="h-10 px-3 inline-flex items-center text-sm font-bold text-slate-500 hover:text-slate-800">
          Reset
        </a>
      @endif
    </form>
  </div>

  {{-- Tabel --}}
  <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
    @if($absensis->count() === 0)
      <div class="p-12 text-center">
        <span class="material-symbols-outlined text-5xl text-slate-300">event_busy</span>
        <p class="mt-3 text-slate-500 font-medium">Tidak ada absensi pada tanggal ini.</p>
      </div>
    @else
      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead>
            <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider border-b border-slate-200">
              <th class="py-3 px-4 text-left font-bold">Karyawan</th>
              <th class="py-3 px-4 text-left font-bold">Unit</th>
              <th class="py-3 px-4 text-left font-bold">Shift</th>
              <th class="py-3 px-4 text-left font-bold">Masuk</th>
              <th class="py-3 px-4 text-left font-bold">Pulang</th>
              <th class="py-3 px-4 text-left font-bold">Lokasi</th>
              <th class="py-3 px-4 text-center font-bold">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            @foreach($absensis as $a)
              <tr class="hover:bg-slate-50 transition-colors">
                <td class="py-3 px-4">
                  <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center text-[#0b5e35] text-xs font-bold border border-emerald-200 shrink-0">
                      {{ strtoupper(substr($a->karyawan->nama_lengkap ?? '?', 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                      <div class="font-bold text-slate-800 truncate">{{ $a->karyawan->nama_lengkap ?? '-' }}</div>
                      <div class="text-[11px] font-mono text-slate-500">{{ $a->karyawan->nik ?? '-' }}</div>
                    </div>
                  </div>
                </td>
                <td class="py-3 px-4 text-slate-600">{{ $a->karyawan->unitKerja->nama_unit ?? '-' }}</td>
                <td class="py-3 px-4">
                  <span class="px-2 py-0.5 text-xs font-bold rounded bg-slate-100 text-slate-700">{{ $a->shift_label }}</span>
                </td>

                {{-- ============================================ --}}
                {{-- KOLOM MASUK --}}
                {{-- ============================================ --}}
                <td class="py-3 px-4">
                  <div class="font-bold text-slate-800">{{ $a->jam_masuk ?? '-' }}</div>
                  @if($a->jam_masuk)
                    {{-- Flag keterlambatan --}}
                    <div class="mt-0.5">
                      @if($a->status_masuk === 'telat')
                        <span class="inline-flex items-center gap-1 text-[10px] font-bold text-orange-700">
                          <span class="w-1.5 h-1.5 rounded-full bg-orange-500"></span>
                          TELAT {{ $a->menit_terlambat }} m
                        </span>
                      @elseif($a->status_masuk === 'awal')
                        <span class="inline-flex items-center gap-1 text-[10px] font-bold text-blue-700">
                          <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                          Awal {{ abs($a->menit_terlambat) }} m
                        </span>
                      @elseif($a->status_masuk === 'tepat')
                        <span class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-700">
                          <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                          Tepat
                        </span>
                      @endif
                    </div>

                    {{-- Validasi lokasi --}}
                    @if($a->status_lokasi_masuk === 'valid')
                      <span class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-700 mt-0.5">
                        ✓ Valid · {{ number_format($a->jarak_masuk ?? 0, 0, ',', '.') }} m
                      </span>
                    @elseif($a->status_lokasi_masuk === 'luar_radius')
                      <span class="inline-flex items-center gap-1 text-[10px] font-bold text-amber-700 mt-0.5">
                        ⚠ Luar · {{ number_format($a->jarak_masuk ?? 0, 0, ',', '.') }} m
                      </span>
                    @endif
                  @endif
                </td>

                {{-- ============================================ --}}
                {{-- KOLOM PULANG --}}
                {{-- ============================================ --}}
                <td class="py-3 px-4">
                  <div class="font-bold text-slate-800">{{ $a->jam_pulang ?? '-' }}</div>
                  @if($a->jam_pulang)
                    {{-- Flag pulang --}}
                    <div class="mt-0.5">
                      @if($a->status_pulang === 'lembur')
                        <span class="inline-flex items-center gap-1 text-[10px] font-bold text-purple-700">
                          <span class="w-1.5 h-1.5 rounded-full bg-purple-500"></span>
                          LEMBUR {{ $a->menit_pulang_selisih }} m
                        </span>
                      @elseif($a->status_pulang === 'pulang_awal')
                        <span class="inline-flex items-center gap-1 text-[10px] font-bold text-orange-700">
                          <span class="w-1.5 h-1.5 rounded-full bg-orange-500"></span>
                          Pulang Awal {{ abs($a->menit_pulang_selisih) }} m
                        </span>
                      @elseif($a->status_pulang === 'tepat')
                        <span class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-700">
                          <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                          Tepat
                        </span>
                      @endif
                    </div>

                    {{-- Validasi lokasi --}}
                    @if($a->status_lokasi_pulang === 'valid')
                      <span class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-700 mt-0.5">
                        ✓ Valid · {{ number_format($a->jarak_pulang ?? 0, 0, ',', '.') }} m
                      </span>
                    @elseif($a->status_lokasi_pulang === 'luar_radius')
                      <span class="inline-flex items-center gap-1 text-[10px] font-bold text-amber-700 mt-0.5">
                        ⚠ Luar · {{ number_format($a->jarak_pulang ?? 0, 0, ',', '.') }} m
                      </span>
                    @endif
                  @endif
                </td>

                <td class="py-3 px-4">
                  @if($a->foto_masuk_url)
                    <a href="{{ $a->foto_masuk_url }}" target="_blank"
                      class="inline-block w-10 h-10 rounded-md overflow-hidden border border-slate-200 hover:border-[#0b5e35]">
                      <img src="{{ $a->foto_masuk_url }}" class="w-full h-full object-cover">
                    </a>
                  @else
                    <span class="text-xs text-slate-400">-</span>
                  @endif
                </td>
                <td class="py-3 px-4 text-center">
                  <a href="{{ route('hr.absensi.show', $a->id) }}"
                    class="text-blue-600 hover:text-blue-800 font-bold hover:underline transition-colors text-xs">
                      Detail
                  </a>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <div class="p-4 border-t border-slate-100">
        {{ $absensis->links() }}
      </div>
    @endif
  </div>

@endsection