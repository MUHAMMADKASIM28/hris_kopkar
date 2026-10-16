@extends('layouts.admin')

@section('title', 'Master Shift - HRIS')
@section('header_title', 'Master Data')
@section('header_subtitle', 'Shift Kerja')

@section('content')
  

  <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white p-6 rounded-xl shadow-sm border border-slate-200">
    <div>
      <h1 class="font-['Plus_Jakarta_Sans'] text-2xl text-slate-900 font-bold">Master Shift Kerja</h1>
      <p class="text-sm text-slate-500 mt-1">Kelola daftar shift yang berlaku di setiap grup unit kerja.</p>
    </div>
    <button type="button" onclick="toggleModal('modal-tambah')" class="flex items-center gap-2 px-4 h-10 rounded-lg bg-[#0b5e35] hover:bg-[#004424] text-white transition-all shadow-sm font-semibold text-sm">
      <span class="material-symbols-outlined text-[20px]">add</span>
      <span>Tambah Shift</span>
    </button>
  </div>

  {{-- FILTER GRUP --}}
  <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4">
    <form method="GET" class="flex flex-wrap items-center gap-2">
      <span class="text-xs font-bold text-slate-600 mr-1">Filter Grup:</span>
      <a href="{{ route('admin.shift.index') }}"
         class="px-3 py-1.5 rounded-lg text-xs font-bold transition-colors {{ !$grupFilter ? 'bg-[#0b5e35] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
        Semua
      </a>
      @foreach($grupList as $key => $label)
        <a href="{{ route('admin.shift.index', ['grup' => $key]) }}"
           class="px-3 py-1.5 rounded-lg text-xs font-bold transition-colors {{ $grupFilter === $key ? 'bg-[#0b5e35] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
          {{ $label }}
        </a>
      @endforeach
    </form>
  </div>

  {{-- TABEL --}}
  <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-slate-200">
    <table class="w-full text-left border-collapse">
      <thead>
        <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider border-b border-slate-200">
          <th class="py-3 px-4 font-semibold">Nama Shift</th>
          <th class="py-3 px-4 font-semibold">Grup</th>
          <th class="py-3 px-4 font-semibold">Jam Masuk</th>
          <th class="py-3 px-4 font-semibold">Jam Pulang</th>
          <th class="py-3 px-4 font-semibold">Status</th>
          <th class="py-3 px-4 font-semibold text-center">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-100 text-sm">
        @forelse($shifts as $shift)
        <tr class="hover:bg-slate-50 transition-colors">
          <td class="py-3 px-4 font-bold text-slate-800">{{ $shift->nama_shift }}</td>
          <td class="py-3 px-4">
            @php
              $badgeMap = [
                'kantor'   => 'bg-blue-50 text-blue-700 border-blue-100',
                'pabrik'   => 'bg-slate-100 text-slate-700 border-slate-200',
                'swalayan' => 'bg-purple-50 text-purple-700 border-purple-100',
                'kolam'    => 'bg-cyan-50 text-cyan-700 border-cyan-100',
                'k3'       => 'bg-emerald-50 text-emerald-700 border-emerald-100',
                'phoenam'  => 'bg-amber-50 text-amber-700 border-amber-100',
              ];
              $badge = $badgeMap[$shift->grup_shift] ?? 'bg-slate-100 text-slate-700 border-slate-200';
            @endphp
            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $badge }}">
              {{ $grupList[$shift->grup_shift] ?? $shift->grup_shift }}
            </span>
          </td>
          <td class="py-3 px-4 font-mono text-slate-700 font-bold">{{ substr($shift->jam_masuk, 0, 5) }}</td>
          <td class="py-3 px-4 font-mono text-slate-700 font-bold">{{ substr($shift->jam_pulang, 0, 5) }}</td>
          <td class="py-3 px-4">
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
          <td class="py-3 px-4 text-center">
            <div class="flex items-center justify-center gap-3">
              <button type="button" onclick="toggleModal('modal-edit-{{ $shift->id }}')" class="text-amber-600 hover:text-amber-800 font-medium hover:underline transition-colors">Edit</button>
              <button type="button" onclick="toggleModal('modal-hapus-{{ $shift->id }}')" class="text-red-600 hover:text-red-800 font-medium hover:underline transition-colors">Hapus</button>
            </div>
          </td>
        </tr>
        @empty
    
        @endforelse
      </tbody>
    </table>
  </div>
@endsection

@push('modals')
  {{-- MODAL TAMBAH --}}
  <div class="modal opacity-0 pointer-events-none fixed inset-0 z-[100] flex items-center justify-center bg-black/50 backdrop-blur-sm" id="modal-tambah">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-md overflow-hidden transform transition-all text-left">
      <div class="bg-[#063826] px-6 py-4 border-b border-emerald-950 flex justify-between items-center">
        <div class="flex items-center gap-2 text-white">
            <span class="material-symbols-outlined">schedule</span>
            <h3 class="font-['Plus_Jakarta_Sans'] font-bold text-lg">Tambah Shift</h3>
        </div>
        <button type="button" onclick="toggleModal('modal-tambah')" class="text-emerald-200 hover:text-white"><span class="material-symbols-outlined">close</span></button>
      </div>
      <form action="{{ route('admin.shift.store') }}" method="POST" class="p-6 space-y-4">
        @csrf
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Shift *</label>
          <input type="text" name="nama_shift" required placeholder="Contoh: SHIFT 1 TOKO" class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] focus:outline-none">
        </div>
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1">Grup Shift *</label>
          <select name="grup_shift" required class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] focus:outline-none bg-white">
            <option value="">-- Pilih Grup --</option>
            @foreach($grupList as $key => $label)
              <option value="{{ $key }}">{{ $label }}</option>
            @endforeach
          </select>
        </div>
        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Jam Masuk *</label>
            <input type="time" name="jam_masuk" required class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] focus:outline-none">
          </div>
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Jam Pulang *</label>
            <input type="time" name="jam_pulang" required class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] focus:outline-none">
          </div>
        </div>
        
        <div class="pt-4 flex justify-end gap-2 border-t border-slate-100 mt-6">
          <button type="button" onclick="toggleModal('modal-tambah')" class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 font-medium hover:bg-slate-200">Batal</button>
          <button type="submit" class="px-4 py-2 rounded-lg bg-[#0b5e35] text-white font-medium hover:bg-[#004424]">Simpan Shift</button>
        </div>
      </form>
    </div>
  </div>

  {{-- MODAL EDIT & HAPUS --}}
  @foreach($shifts as $shift)
    {{-- MODAL EDIT --}}
    <div class="modal opacity-0 pointer-events-none fixed inset-0 z-[100] flex items-center justify-center bg-black/50 backdrop-blur-sm" id="modal-edit-{{ $shift->id }}">
      <div class="bg-white rounded-xl shadow-2xl w-full max-w-md overflow-hidden transform transition-all text-left">
        <div class="bg-[#063826] px-6 py-4 border-b border-emerald-950 flex justify-between items-center">
          <div class="flex items-center gap-2 text-white">
              <span class="material-symbols-outlined">edit_square</span>
              <h3 class="font-['Plus_Jakarta_Sans'] font-bold text-lg">Edit Shift</h3>
          </div>
          <button type="button" onclick="toggleModal('modal-edit-{{ $shift->id }}')" class="text-emerald-200 hover:text-white"><span class="material-symbols-outlined">close</span></button>
        </div>
        <form action="{{ route('admin.shift.update', $shift->id) }}" method="POST" class="p-6 space-y-4">
          @csrf
          @method('PUT')
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Shift *</label>
            <input type="text" name="nama_shift" value="{{ $shift->nama_shift }}" required class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] focus:outline-none">
          </div>
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Grup Shift *</label>
            <select name="grup_shift" required class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] focus:outline-none bg-white">
              @foreach($grupList as $key => $label)
                <option value="{{ $key }}" {{ $shift->grup_shift === $key ? 'selected' : '' }}>{{ $label }}</option>
              @endforeach
            </select>
          </div>
          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="block text-sm font-semibold text-slate-700 mb-1">Jam Masuk *</label>
              <input type="time" name="jam_masuk" value="{{ substr($shift->jam_masuk, 0, 5) }}" required class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] focus:outline-none">
            </div>
            <div>
              <label class="block text-sm font-semibold text-slate-700 mb-1">Jam Pulang *</label>
              <input type="time" name="jam_pulang" value="{{ substr($shift->jam_pulang, 0, 5) }}" required class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] focus:outline-none">
            </div>
          </div>
          
          <div class="flex items-center pt-1">
            <input type="checkbox" name="is_active" id="active-{{ $shift->id }}" value="1" {{ $shift->is_active ? 'checked' : '' }} class="w-4 h-4 text-[#0b5e35] border-slate-300 rounded focus:ring-2 focus:ring-[#0b5e35] cursor-pointer">
            <label for="active-{{ $shift->id }}" class="ml-2 text-sm font-semibold text-slate-700 cursor-pointer">Shift Masih Aktif</label>
          </div>
          <div class="pt-4 flex justify-end gap-2 border-t border-slate-100 mt-6">
            <button type="button" onclick="toggleModal('modal-edit-{{ $shift->id }}')" class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 font-medium hover:bg-slate-200">Batal</button>
            <button type="submit" class="px-4 py-2 rounded-lg bg-[#0b5e35] text-white font-medium hover:bg-[#004424]">Simpan Perubahan</button>
          </div>
        </form>
      </div>
    </div>

    {{-- MODAL HAPUS --}}
    <div class="modal opacity-0 pointer-events-none fixed inset-0 z-[100] flex items-center justify-center bg-black/50 backdrop-blur-sm" id="modal-hapus-{{ $shift->id }}">
      <div class="bg-white rounded-xl shadow-2xl w-full max-w-sm overflow-hidden transform transition-all text-center">
        <div class="p-6">
          <div class="w-16 h-16 rounded-full bg-red-100 flex items-center justify-center mx-auto mb-4">
            <span class="material-symbols-outlined text-red-600 text-3xl">delete_forever</span>
          </div>
          <h3 class="font-['Plus_Jakarta_Sans'] font-bold text-xl text-slate-800 mb-2">Hapus Shift?</h3>
          <p class="text-sm text-slate-500 mb-6">Yakin ingin menghapus <b>{{ $shift->nama_shift }}</b>?</p>
          <div class="flex items-center justify-center gap-3">
            <button type="button" onclick="toggleModal('modal-hapus-{{ $shift->id }}')" class="px-4 py-2 w-full rounded-lg bg-slate-100 text-slate-700 font-medium hover:bg-slate-200">Batal</button>
            <form action="{{ route('admin.shift.delete', $shift->id) }}" method="POST" class="w-full">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 w-full rounded-lg bg-red-600 text-white font-medium hover:bg-red-700">Ya, Hapus</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  @endforeach
@endpush