@extends('layouts.admin')

@section('title', 'Master Golongan - HRIS')
@section('header_title', 'Master Data')
@section('header_subtitle', 'Golongan / Grade')

@section('content')
  

  <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white p-6 rounded-xl shadow-sm border border-slate-200">
    <div>
      <h1 class="font-['Plus_Jakarta_Sans'] text-2xl text-slate-900 font-bold">Master Golongan / Grade</h1>
      <p class="text-sm text-slate-500 mt-1">Kelola tingkatan golongan kepangkatan karyawan (Misal: Golongan III/A).</p>
    </div>
    <button type="button" onclick="toggleModal('modal-tambah')" class="flex items-center gap-2 px-4 h-10 rounded-lg bg-[#0b5e35] hover:bg-[#004424] text-white transition-all shadow-sm font-semibold text-sm">
      <span class="material-symbols-outlined text-[20px]">add</span>
      <span>Tambah Golongan</span>
    </button>
  </div>

  <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-slate-200">
    <table class="w-full text-left border-collapse">
      <thead>
        <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider border-b border-slate-200">
          <th class="py-3 px-4 font-semibold">Nama Golongan</th>
          <th class="py-3 px-4 font-semibold">Keterangan / Kepangkatan</th>
          <th class="py-3 px-4 font-semibold">Status</th>
          <th class="py-3 px-4 font-semibold text-center">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-100 text-sm">
        @forelse($golongans as $gol)
        <tr class="hover:bg-slate-50 transition-colors">
          <td class="py-3 px-4 font-bold text-[#0b5e35]">{{ $gol->nama_golongan }}</td>
          <td class="py-3 px-4 text-slate-500">{{ $gol->keterangan ?? '-' }}</td>
          <td class="py-3 px-4">
            @if($gol->is_active)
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
              <button type="button" onclick="toggleModal('modal-edit-{{ $gol->id }}')" class="text-amber-600 hover:text-amber-800 font-medium hover:underline transition-colors">Edit</button>
              <button type="button" onclick="toggleModal('modal-hapus-{{ $gol->id }}')" class="text-red-600 hover:text-red-800 font-medium hover:underline transition-colors">Hapus</button>
            </div>
          </td>
        </tr>
        @empty
        <tr>
            <td colspan="4" class="py-8 text-center text-slate-500">Belum ada data Golongan yang didaftarkan.</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
@endsection

@push('modals')
  <!-- MODAL TAMBAH -->
  <div class="modal opacity-0 pointer-events-none fixed inset-0 z-[100] flex items-center justify-center bg-black/50 backdrop-blur-sm" id="modal-tambah">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-md overflow-hidden transform transition-all text-left">
      <div class="bg-[#063826] px-6 py-4 border-b border-emerald-950 flex justify-between items-center">
        <div class="flex items-center gap-2 text-white">
            <span class="material-symbols-outlined">military_tech</span>
            <h3 class="font-['Plus_Jakarta_Sans'] font-bold text-lg">Tambah Golongan</h3>
        </div>
        <button type="button" onclick="toggleModal('modal-tambah')" class="text-emerald-200 hover:text-white"><span class="material-symbols-outlined">close</span></button>
      </div>
      <form action="{{ route('admin.golongan.store') }}" method="POST" class="p-6 space-y-4">
        @csrf
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Golongan *</label>
          <input type="text" name="nama_golongan" required placeholder="Contoh: Golongan III/A" class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] focus:outline-none">
        </div>
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1">Keterangan / Kepangkatan</label>
          <input type="text" name="keterangan" placeholder="Contoh: Penata Muda" class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] focus:outline-none">
        </div>
        <div class="pt-4 flex justify-end gap-2 border-t border-slate-100 mt-6">
          <button type="button" onclick="toggleModal('modal-tambah')" class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 font-medium hover:bg-slate-200">Batal</button>
          <button type="submit" class="px-4 py-2 rounded-lg bg-[#0b5e35] text-white font-medium hover:bg-[#004424]">Simpan Golongan</button>
        </div>
      </form>
    </div>
  </div>

  <!-- MODAL EDIT & HAPUS -->
  @foreach($golongans as $gol)
    <!-- Modal Edit -->
    <div class="modal opacity-0 pointer-events-none fixed inset-0 z-[100] flex items-center justify-center bg-black/50 backdrop-blur-sm" id="modal-edit-{{ $gol->id }}">
      <div class="bg-white rounded-xl shadow-2xl w-full max-w-md overflow-hidden transform transition-all text-left">
        <div class="bg-[#063826] px-6 py-4 border-b border-emerald-950 flex justify-between items-center">
          <div class="flex items-center gap-2 text-white">
              <span class="material-symbols-outlined">edit_square</span>
              <h3 class="font-['Plus_Jakarta_Sans'] font-bold text-lg">Edit Golongan</h3>
          </div>
          <button type="button" onclick="toggleModal('modal-edit-{{ $gol->id }}')" class="text-emerald-200 hover:text-white"><span class="material-symbols-outlined">close</span></button>
        </div>
        <form action="{{ route('admin.golongan.update', $gol->id) }}" method="POST" class="p-6 space-y-4">
          @csrf
          @method('PUT')
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Golongan *</label>
            <input type="text" name="nama_golongan" value="{{ $gol->nama_golongan }}" required class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] focus:outline-none">
          </div>
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Keterangan / Kepangkatan</label>
            <input type="text" name="keterangan" value="{{ $gol->keterangan }}" class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] focus:outline-none">
          </div>
          <div class="flex items-center pt-1">
            <input type="checkbox" name="is_active" id="active-gol-{{ $gol->id }}" value="1" {{ $gol->is_active ? 'checked' : '' }} class="w-4 h-4 text-[#0b5e35] border-slate-300 rounded focus:ring-2 focus:ring-[#0b5e35] cursor-pointer">
            <label for="active-gol-{{ $gol->id }}" class="ml-2 text-sm font-semibold text-slate-700 cursor-pointer">Golongan Masih Berlaku/Aktif</label>
          </div>
          <div class="pt-4 flex justify-end gap-2 border-t border-slate-100 mt-6">
            <button type="button" onclick="toggleModal('modal-edit-{{ $gol->id }}')" class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 font-medium hover:bg-slate-200">Batal</button>
            <button type="submit" class="px-4 py-2 rounded-lg bg-[#0b5e35] text-white font-medium hover:bg-[#004424]">Simpan Perubahan</button>
          </div>
        </form>
      </div>
    </div>

    <!-- Modal Hapus -->
    <div class="modal opacity-0 pointer-events-none fixed inset-0 z-[100] flex items-center justify-center bg-black/50 backdrop-blur-sm" id="modal-hapus-{{ $gol->id }}">
      <div class="bg-white rounded-xl shadow-2xl w-full max-w-sm overflow-hidden transform transition-all text-center">
        <div class="p-6">
          <div class="w-16 h-16 rounded-full bg-red-100 flex items-center justify-center mx-auto mb-4">
            <span class="material-symbols-outlined text-red-600 text-3xl">delete_forever</span>
          </div>
          <h3 class="font-['Plus_Jakarta_Sans'] font-bold text-xl text-slate-800 mb-2">Hapus Golongan?</h3>
          <p class="text-sm text-slate-500 mb-6">Apakah Anda yakin ingin menghapus <b>{{ $gol->nama_golongan }}</b>?</p>
          <div class="flex items-center justify-center gap-3">
            <button type="button" onclick="toggleModal('modal-hapus-{{ $gol->id }}')" class="px-4 py-2 w-full rounded-lg bg-slate-100 text-slate-700 font-medium hover:bg-slate-200">Batal</button>
            <form action="{{ route('admin.golongan.delete', $gol->id) }}" method="POST" class="w-full">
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