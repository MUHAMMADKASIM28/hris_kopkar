@extends('layouts.hr')

@section('title', 'Master KPI - HRIS')
@section('header_title', 'Kinerja')
@section('header_subtitle', 'Master Indikator KPI')

@section('content')
  <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-3">
    <div>
      <h1 class="font-['Plus_Jakarta_Sans'] text-2xl text-slate-900 font-bold">Master KPI Jabatan</h1>
      <p class="text-sm text-slate-500 mt-1">Pilih jabatan untuk mengelola indikator penilaian kinerjanya.</p>
    </div>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
      
            {{-- KIRI: Daftar Posisi --}}
      <div class="lg:col-span-4 bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden flex flex-col h-[calc(100vh-12rem)]"
           x-data="{ search: '' }">
           
          <div class="p-4 border-b border-slate-200 bg-slate-50 shrink-0">
              <h3 class="font-bold text-slate-800 text-sm mb-3">Daftar Posisi / Jabatan</h3>
              {{-- Input Pencarian --}}
              <div class="relative">
                  <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[20px]">search</span>
                  <input type="text" x-model="search" placeholder="Cari jabatan..." 
                         class="w-full h-9 pl-10 pr-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm transition-shadow">
              </div>
          </div>

          <div class="overflow-y-auto flex-1 p-2 space-y-1">
              @foreach($posisis as $pos)
                  {{-- Tambahkan x-show untuk filter berdasarkan input --}}
                  <a href="{{ route('hr.kpi.index', ['posisi_id' => $pos->id]) }}" 
                     x-show="'{{ strtolower($pos->nama_posisi) }} {{ strtolower($pos->unitKerja->nama_unit ?? '') }}'.includes(search.toLowerCase())"
                     class="block px-4 py-3 rounded-lg transition-colors border {{ request('posisi_id') == $pos->id ? 'bg-emerald-50 border-emerald-200' : 'border-transparent hover:bg-slate-50' }}">
                      <div class="flex justify-between items-center">
                          <div>
                              <div class="font-bold text-sm {{ request('posisi_id') == $pos->id ? 'text-[#0b5e35]' : 'text-slate-800' }}">{{ $pos->nama_posisi }}</div>
                              <div class="text-[11px] text-slate-500">{{ $pos->unitKerja->nama_unit ?? '-' }}</div>
                          </div>
                          <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-slate-200 text-slate-600">{{ $pos->kpi_templates_count }} KPI</span>
                      </div>
                  </a>
              @endforeach
              
              {{-- Tampilkan pesan jika tidak ada hasil --}}
              <div x-show="search.length > 0 && !Array.from(document.querySelectorAll('a')).some(el => el.style.display !== 'none' && el.href.includes('posisi_id'))" 
                   style="display: none;" 
                   class="text-center py-6 text-slate-400 text-sm">
                  <span class="material-symbols-outlined text-3xl mb-1 opacity-50">search_off</span>
                  <p>Jabatan tidak ditemukan.</p>
              </div>
          </div>
      </div>

      {{-- KANAN: Detail KPI Posisi Terpilih --}}
      <div class="lg:col-span-8 bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden flex flex-col h-[calc(100vh-12rem)]">
          @if($selectedPosisi)
              @php
                  // Hitung total bobot untuk validasi visual
                  $totalBobot = $kpiTemplates->sum('bobot');
                  $isValidBobot = $totalBobot == 100;
              @endphp
              
              <div class="p-4 border-b border-slate-200 flex justify-between items-center shrink-0 {{ $isValidBobot ? 'bg-emerald-50' : 'bg-amber-50' }}">
    <div>
        <h3 class="font-bold text-slate-800 text-sm">KPI: {{ $selectedPosisi->nama_posisi }}</h3>
        <div class="text-[11px] font-bold mt-1 {{ $isValidBobot ? 'text-emerald-600' : 'text-amber-600' }}">
            Total Bobot: {{ $totalBobot }}%
            @if(!$isValidBobot) (Harus tepat 100%) @else (Valid) @endif
        </div>
    </div>
    <div class="flex items-center gap-2">
        <a href="{{ route('hr.kpi.evaluasi.index', ['posisi_id' => $selectedPosisi->id, 'periode' => now()->format('Y-m')]) }}"
           class="px-3 py-1.5 rounded-lg bg-blue-600 text-white text-xs font-bold hover:bg-blue-700 flex items-center gap-1">
            <span class="material-symbols-outlined text-[16px]">grading</span>
            Buka Penilaian
        </a>
        <button type="button" onclick="toggleModal('modal-tambah-kpi')" class="px-3 py-1.5 rounded-lg bg-[#0b5e35] text-white text-xs font-bold hover:bg-[#004424]">
            + Tambah KPI
        </button>
    </div>
</div>

              <div class="ui-table-scroll overflow-auto flex-1" data-scroll-hint role="region" aria-label="Tabel indikator KPI. Geser secara horizontal untuk melihat semua kolom." tabindex="0">
                  <table class="ui-data-table w-full text-sm text-left">
                      <thead class="bg-slate-100 text-slate-600 text-[10px] uppercase tracking-wider sticky top-0 z-10">
                          <tr>
                              <th class="py-3 px-4 font-bold">Indikator KPI</th>
                              <th class="py-3 px-4 font-bold">Target</th>
                              <th class="py-3 px-4 font-bold text-center">Bobot</th>
                              <th class="py-3 px-4 text-center font-bold">Aksi</th>
                          </tr>
                      </thead>
                      <tbody class="divide-y divide-slate-100">
                          @forelse($kpiTemplates as $kpi)
                              <tr class="hover:bg-slate-50">
                                  <td class="py-3 px-4">
                                      <div class="font-bold text-slate-800">{{ $kpi->nama_kpi }}</div>
                                      @if($kpi->area_kinerja)
                                          <div class="text-[10px] text-blue-600 font-bold bg-blue-50 px-1.5 py-0.5 rounded inline-block mt-1">Area: {{ $kpi->area_kinerja }}</div>
                                      @endif
                                      <div class="text-[11px] text-slate-500 mt-1 italic">{{ $kpi->rumus }}</div>
                                  </td>
                                  <td class="py-3 px-4 text-xs text-slate-600">{{ $kpi->target }}</td>
                                  <td class="py-3 px-4 text-center font-bold text-slate-800 text-base">{{ $kpi->bobot }}%</td>
                                  <td class="py-3 px-4 text-center">
                                      <div class="flex items-center justify-center gap-2">
                                          <button type="button" onclick="openModalEdit(@js($kpi))" class="text-amber-600 hover:underline font-bold text-xs">Edit</button>
                                          <form action="{{ route('hr.kpi.delete', $kpi->id) }}" method="POST" class="inline"
                                                data-confirm="Hapus indikator <b>{{ $kpi->nama_kpi }}</b>?"
                                                data-confirm-type="danger" data-confirm-title="Hapus KPI" data-confirm-text="Ya, Hapus">
                                              @csrf @method('DELETE')
                                              <button type="submit" class="text-red-600 hover:underline font-bold text-xs">Hapus</button>
                                          </form>
                                      </div>
                                  </td>
                              </tr>
                          @empty
                              <tr>
                                  <td colspan="4" class="py-10 text-center text-slate-500">Belum ada indikator KPI untuk jabatan ini.</td>
                              </tr>
                          @endforelse
                      </tbody>
                  </table>
              </div>
          @else
              <div class="flex flex-col items-center justify-center h-full text-slate-400 p-8 text-center">
                  <span class="material-symbols-outlined text-6xl mb-3 text-slate-200">touch_app</span>
                  <p class="text-sm font-bold text-slate-600">Pilih Jabatan</p>
                  <p class="text-xs">Silakan pilih salah satu jabatan di sebelah kiri untuk melihat dan mengelola KPI-nya.</p>
              </div>
          @endif
      </div>
  </div>
@endsection

@push('modals')
  @if($selectedPosisi)
    {{-- MODAL TAMBAH KPI --}}
    <div class="modal opacity-0 pointer-events-none fixed inset-0 z-[100] flex items-center justify-center bg-black/50 backdrop-blur-sm overflow-y-auto py-10" id="modal-tambah-kpi">
      <div class="bg-white rounded-xl shadow-2xl w-full max-w-2xl m-auto">
        <div class="bg-[#063826] px-6 py-4 border-b border-emerald-950 flex justify-between items-center">
          <h3 class="font-bold text-lg text-white">Tambah Indikator KPI</h3>
          <button type="button" onclick="toggleModal('modal-tambah-kpi')" class="text-emerald-200 hover:text-white"><span class="material-symbols-outlined">close</span></button>
        </div>
        <form action="{{ route('hr.kpi.store') }}" method="POST" class="p-6">
          @csrf
          <input type="hidden" name="posisi_id" value="{{ $selectedPosisi->id }}">
          
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">Area Kinerja (Opsional)</label>
                  <input type="text" name="area_kinerja" placeholder="Contoh: Akuntansi" class="w-full h-9 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm">
              </div>
              <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">Nama Indikator KPI *</label>
                  <input type="text" name="nama_kpi" required placeholder="Contoh: Tingkat akurasi input jurnal" class="w-full h-9 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm">
              </div>
              <div class="md:col-span-2">
                  <label class="block text-xs font-bold text-slate-700 mb-1">Tujuan KPI</label>
                  <input type="text" name="tujuan" placeholder="Contoh: Menjamin kebenaran data akuntansi" class="w-full h-9 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm">
              </div>
              <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">Target KPI *</label>
                  <input type="text" name="target" required placeholder="Contoh: ≥ 98% per bulan" class="w-full h-9 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm">
              </div>
              <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">Bobot (%) *</label>
                  <input type="number" name="bobot" required min="1" max="100" placeholder="Contoh: 20" class="w-full h-9 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm">
              </div>
              <div class="md:col-span-2">
                  <label class="block text-xs font-bold text-slate-700 mb-1">Rumus Pengukuran</label>
                  <input type="text" name="rumus" placeholder="Contoh: (Jumlah jurnal valid / Total jurnal) × 100%" class="w-full h-9 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm">
              </div>
          </div>
          
          <div class="pt-4 flex justify-end gap-2 border-t border-slate-100 mt-6">
            <button type="button" onclick="toggleModal('modal-tambah-kpi')" class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 font-medium hover:bg-slate-200 text-sm">Batal</button>
            <button type="submit" class="px-4 py-2 rounded-lg bg-[#0b5e35] text-white font-medium hover:bg-[#004424] text-sm">Simpan Indikator</button>
          </div>
        </form>
      </div>
    </div>

    {{-- MODAL EDIT KPI --}}
    <div class="modal opacity-0 pointer-events-none fixed inset-0 z-[100] flex items-center justify-center bg-black/50 backdrop-blur-sm overflow-y-auto py-10" id="modal-edit-kpi">
      <div class="bg-white rounded-xl shadow-2xl w-full max-w-2xl m-auto">
        <div class="bg-[#063826] px-6 py-4 border-b border-emerald-950 flex justify-between items-center">
          <h3 class="font-bold text-lg text-white">Edit Indikator KPI</h3>
          <button type="button" onclick="toggleModal('modal-edit-kpi')" class="text-emerald-200 hover:text-white"><span class="material-symbols-outlined">close</span></button>
        </div>
        <form id="form-edit-kpi" method="POST" class="p-6">
          @csrf @method('PUT')
          
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">Area Kinerja</label>
                  <input type="text" name="area_kinerja" id="edit-area" class="w-full h-9 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm">
              </div>
              <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">Nama Indikator KPI *</label>
                  <input type="text" name="nama_kpi" id="edit-nama" required class="w-full h-9 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm">
              </div>
              <div class="md:col-span-2">
                  <label class="block text-xs font-bold text-slate-700 mb-1">Tujuan KPI</label>
                  <input type="text" name="tujuan" id="edit-tujuan" class="w-full h-9 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm">
              </div>
              <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">Target KPI *</label>
                  <input type="text" name="target" id="edit-target" required class="w-full h-9 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm">
              </div>
              <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1">Bobot (%) *</label>
                  <input type="number" name="bobot" id="edit-bobot" required min="1" max="100" class="w-full h-9 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm">
              </div>
              <div class="md:col-span-2">
                  <label class="block text-xs font-bold text-slate-700 mb-1">Rumus Pengukuran</label>
                  <input type="text" name="rumus" id="edit-rumus" class="w-full h-9 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm">
              </div>
          </div>
          
          <div class="pt-4 flex justify-end gap-2 border-t border-slate-100 mt-6">
            <button type="button" onclick="toggleModal('modal-edit-kpi')" class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 font-medium hover:bg-slate-200 text-sm">Batal</button>
            <button type="submit" class="px-4 py-2 rounded-lg bg-[#0b5e35] text-white font-medium hover:bg-[#004424] text-sm">Simpan Perubahan</button>
          </div>
        </form>
      </div>
    </div>
  @endif
@endpush

@push('scripts')
<script>
    function openModalEdit(kpi) {
        document.getElementById('form-edit-kpi').action = "/hr/kpi/" + kpi.id;
        document.getElementById('edit-area').value = kpi.area_kinerja ?? '';
        document.getElementById('edit-nama').value = kpi.nama_kpi ?? '';
        document.getElementById('edit-tujuan').value = kpi.tujuan ?? '';
        document.getElementById('edit-target').value = kpi.target ?? '';
        document.getElementById('edit-bobot').value = kpi.bobot ?? '';
        document.getElementById('edit-rumus').value = kpi.rumus ?? '';
        toggleModal('modal-edit-kpi');
    }
</script>
@endpush