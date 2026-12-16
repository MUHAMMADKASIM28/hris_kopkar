@extends('layouts.admin')

@section('title', 'Master Shift - HRIS')
@section('header_title', 'Master Data')
@section('header_subtitle', 'Shift Kerja')

@section('content')
  <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-3">
    <div>
      <h1 class="font-['Plus_Jakarta_Sans'] text-2xl text-slate-900 font-bold">Master Shift Kerja</h1>
      <p class="text-sm text-slate-500 mt-1">Kelola daftar shift tiap unit kerja.</p>
    </div>
    <button type="button" onclick="toggleModal('modal-tambah')" class="flex items-center gap-1.5 px-4 h-9 rounded-md bg-[#0b5e35] hover:bg-[#004424] text-white font-medium text-sm">
      <span class="material-symbols-outlined text-[18px]">add</span>
      <span>Tambah Shift</span>
    </button>
  </div>

  <x-data-table-client
    :per-page="10"
    search-placeholder="Cari nama shift atau unit kerja..."
    :filters="[
        ['field' => 'status', 'placeholder' => 'Semua Status', 'options' => ['1' => 'Aktif', '0' => 'Nonaktif']]
    ]"
  >
    <x-slot:header>
      <thead class="[&_tr]:border-b">
        <tr class="border-b border-slate-200 bg-slate-50/50">
          <th class="h-11 px-4 text-left font-medium text-slate-500">Nama Shift</th>
          <th class="h-11 px-4 text-left font-medium text-slate-500">Unit Kerja</th>
          <th class="h-11 px-4 text-left font-medium text-slate-500">Jam Masuk</th>
          <th class="h-11 px-4 text-left font-medium text-slate-500">Jam Pulang</th>
          <th class="h-11 px-4 text-left font-medium text-slate-500">Status</th>
          <th class="h-11 px-4 text-center font-medium text-slate-500">Aksi</th>
        </tr>
      </thead>
    </x-slot:header>

    @forelse($shifts as $shift)
      <tr class="border-b border-slate-200 hover:bg-slate-50" data-status="{{ $shift->is_active ? '1' : '0' }}">
        <td class="p-4 font-medium text-slate-800">{{ $shift->nama_shift }}</td>
        
        {{-- Kolom Unit Kerja / Global --}}
        <td class="p-4">
          @if($shift->unitKerja)
            <span class="px-2.5 py-1 rounded-md bg-blue-50 text-blue-700 text-[10px] font-bold border border-blue-200">
              {{ $shift->unitKerja->nama_unit }}
            </span>
          @else
            <span class="px-2.5 py-1 rounded-md bg-emerald-50 text-emerald-700 text-[10px] font-bold border border-emerald-200 flex items-center gap-1 w-fit">
              Semua Unit
            </span>
          @endif
        </td>

        <td class="p-4 font-mono text-slate-700">{{ substr($shift->jam_masuk, 0, 5) }}</td>
        <td class="p-4 font-mono text-slate-700">{{ substr($shift->jam_pulang, 0, 5) }}</td>
        <td class="p-4">
          @if($shift->is_active)
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold border border-emerald-100">
              <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Aktif
            </span>
          @else
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 text-xs font-semibold border border-slate-200">
              <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span> Nonaktif
            </span>
          @endif
        </td>
        <td class="p-4 text-center">
          <div class="flex items-center justify-center gap-3">
            <button type="button" onclick="toggleModal('modal-edit-{{ $shift->id }}')" class="text-amber-600 hover:text-amber-800 font-medium hover:underline">Edit</button>
            
            <form action="{{ route('admin.shift.delete', $shift->id) }}" method="POST" class="inline"
                  data-confirm="Yakin ingin menghapus shift <b>{{ $shift->nama_shift }}</b>?"
                  data-confirm-type="danger"
                  data-confirm-title="Hapus Shift"
                  data-confirm-text="Ya, Hapus">
                @csrf @method('DELETE')
                <button type="submit" class="text-red-600 hover:text-red-800 font-medium hover:underline">Hapus</button>
            </form>
          </div>
        </td>
      </tr>
    @empty
      <tr data-empty="true">
        <td colspan="6" class="h-24 text-center text-slate-500">Belum ada data Shift.</td>
      </tr>
    @endforelse
  </x-data-table-client>
@endsection

@push('modals')
  {{-- MODAL TAMBAH --}}
  <div class="modal opacity-0 pointer-events-none fixed inset-0 z-[100] flex items-center justify-center bg-black/50 backdrop-blur-sm" id="modal-tambah">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-md overflow-hidden">
      <div class="bg-[#063826] px-6 py-4 border-b border-emerald-950 flex justify-between items-center">
        <div class="flex items-center gap-2 text-white">
          <span class="material-symbols-outlined">schedule</span>
          <h3 class="font-bold text-lg">Tambah Shift</h3>
        </div>
        <button type="button" onclick="toggleModal('modal-tambah')" class="text-emerald-200 hover:text-white"><span class="material-symbols-outlined">close</span></button>
      </div>
      <form action="{{ route('admin.shift.store') }}" method="POST" class="p-6 space-y-4">
        @csrf
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Shift *</label>
          <input type="text" name="nama_shift" required placeholder="Contoh: SHIFT PAGI" class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none">
        </div>
        
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1">Unit Kerja (Opsional)</label>
                    <x-select 
              name="unit_kerja_id" 
              placeholder="Berlaku Semua Unit" 
              :options="$units->pluck('nama_unit', 'id')->toArray()" 
          />
          <p class="text-[11px] text-slate-500 mt-1">Pilih unit jika shift ini eksklusif. Kosongkan jika dipakai bersama.</p>
        </div>

        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Jam Masuk *</label>
            <input type="time" name="jam_masuk" required class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none">
          </div>
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Jam Pulang *</label>
            <input type="time" name="jam_pulang" required class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none">
          </div>
        </div>
        <div class="pt-4 flex justify-end gap-2 border-t border-slate-100 mt-6">
          <button type="button" onclick="toggleModal('modal-tambah')" class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 font-medium hover:bg-slate-200">Batal</button>
          <button type="submit" class="px-4 py-2 rounded-lg bg-[#0b5e35] text-white font-medium hover:bg-[#004424]">Simpan Shift</button>
        </div>
      </form>
    </div>
  </div>

  {{-- MODAL EDIT --}}
  @foreach($shifts as $shift)
    <div class="modal opacity-0 pointer-events-none fixed inset-0 z-[100] flex items-center justify-center bg-black/50 backdrop-blur-sm" id="modal-edit-{{ $shift->id }}">
      <div class="bg-white rounded-xl shadow-2xl w-full max-w-md overflow-hidden">
        <div class="bg-[#063826] px-6 py-4 border-b border-emerald-950 flex justify-between items-center">
          <div class="flex items-center gap-2 text-white">
            <span class="material-symbols-outlined">edit_square</span>
            <h3 class="font-bold text-lg">Edit Shift</h3>
          </div>
          <button type="button" onclick="toggleModal('modal-edit-{{ $shift->id }}')" class="text-emerald-200 hover:text-white"><span class="material-symbols-outlined">close</span></button>
        </div>
        <form action="{{ route('admin.shift.update', $shift->id) }}" method="POST" class="p-6 space-y-4">
          @csrf @method('PUT')
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Shift *</label>
            <input type="text" name="nama_shift" value="{{ $shift->nama_shift }}" required class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none">
          </div>
          
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Unit Kerja (Opsional)</label>
                        <x-select 
                name="unit_kerja_id" 
                placeholder="-- Global (Berlaku Semua Unit) --" 
                :value="$shift->unit_kerja_id"
                :options="$units->pluck('nama_unit', 'id')->toArray()" 
            />
          </div>

          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="block text-sm font-semibold text-slate-700 mb-1">Jam Masuk *</label>
              <input type="time" name="jam_masuk" value="{{ substr($shift->jam_masuk, 0, 5) }}" required class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none">
            </div>
            <div>
              <label class="block text-sm font-semibold text-slate-700 mb-1">Jam Pulang *</label>
              <input type="time" name="jam_pulang" value="{{ substr($shift->jam_pulang, 0, 5) }}" required class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none">
            </div>
          </div>
          <div class="flex items-center">
            <input type="checkbox" name="is_active" id="active-{{ $shift->id }}" value="1" {{ $shift->is_active ? 'checked' : '' }} class="w-4 h-4 text-[#0b5e35] border-slate-300 rounded">
            <label for="active-{{ $shift->id }}" class="ml-2 text-sm font-semibold text-slate-700">Shift Masih Aktif</label>
          </div>
          <div class="pt-4 flex justify-end gap-2 border-t border-slate-100 mt-6">
            <button type="button" onclick="toggleModal('modal-edit-{{ $shift->id }}')" class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 font-medium">Batal</button>
            <button type="submit" class="px-4 py-2 rounded-lg bg-[#0b5e35] text-white font-medium">Simpan</button>
          </div>
        </form>
      </div>
    </div>
  @endforeach
@endpush