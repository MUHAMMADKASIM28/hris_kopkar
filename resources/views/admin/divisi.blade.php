@extends('layouts.admin')

@section('title', 'Master Divisi - HRIS')
@section('header_title', 'Master Data')
@section('header_subtitle', 'Divisi Perusahaan')

@section('content')
  <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-3">
    <div>
      <h1 class="font-['Plus_Jakarta_Sans'] text-2xl text-slate-900 font-bold">Master Divisi</h1>
      <p class="text-sm text-slate-500 mt-1">Kelola tingkatan tertinggi struktur organisasi.</p>
    </div>
    <button type="button" onclick="toggleModal('modal-tambah')" class="flex items-center gap-1.5 px-4 h-9 rounded-md bg-[#0b5e35] hover:bg-[#004424] text-white font-medium text-sm">
      <span class="material-symbols-outlined text-[18px]">add</span>
      <span>Tambah Divisi</span>
    </button>
  </div>

  <x-data-table-client
    :per-page="10"
    search-placeholder="Cari nama divisi, kode, atau keterangan..."
    :filters="[
        ['field' => 'status', 'placeholder' => 'Semua Status', 'options' => ['1' => 'Aktif', '0' => 'Nonaktif']]
    ]"
  >
    <x-slot:header>
      <thead class="[&_tr]:border-b">
        <tr class="border-b border-slate-200 bg-slate-50/50">
          <th class="h-11 px-4 text-left font-medium text-slate-500">Nama Divisi</th>
          <th class="h-11 px-4 text-left font-medium text-slate-500">Kode</th>
          <th class="h-11 px-4 text-left font-medium text-slate-500">Keterangan</th>
          <th class="h-11 px-4 text-center font-medium text-slate-500">Jumlah Unit</th>
          <th class="h-11 px-4 text-left font-medium text-slate-500">Status</th>
          <th class="h-11 px-4 text-center font-medium text-slate-500">Aksi</th>
        </tr>
      </thead>
    </x-slot:header>

    @forelse($divisis as $divisi)
      <tr class="border-b border-slate-200 hover:bg-slate-50" data-status="{{ $divisi->is_active ? '1' : '0' }}">
        <td class="p-4">
          <span class="px-2.5 py-1 rounded-full text-xs font-semibold border {{ $divisi->badge_class }}">
            {{ $divisi->nama_divisi }}
          </span>
        </td>
        <td class="p-4">
          @if($divisi->kode)
            <span class="px-2 py-1 rounded bg-slate-100 text-slate-700 font-mono text-xs">{{ $divisi->kode }}</span>
          @else
            <span class="text-slate-400">-</span>
          @endif
        </td>
        <td class="p-4 text-slate-700">{{ $divisi->keterangan ?? '-' }}</td>
        <td class="p-4 text-center">
          <span class="px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-semibold border border-blue-100">
            {{ $divisi->unit_kerjas_count ?? 0 }} unit
          </span>
        </td>
        <td class="p-4">
          @if($divisi->is_active)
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
            <button type="button" onclick="openModalEdit(@js($divisi->id), @js($divisi->nama_divisi), @js($divisi->kode), @js($divisi->keterangan), @js((bool) $divisi->is_active))" class="text-amber-600 hover:text-amber-800 font-medium hover:underline">Edit</button>
            
            <form action="{{ route('admin.divisi.delete', $divisi->id) }}" method="POST" class="inline"
                  data-confirm="Yakin ingin menghapus divisi <b>{{ $divisi->nama_divisi }}</b>?"
                  data-confirm-type="danger"
                  data-confirm-title="Hapus Divisi"
                  data-confirm-text="Ya, Hapus">
                @csrf @method('DELETE')
                <button type="submit" class="text-red-600 hover:text-red-800 font-medium hover:underline">Hapus</button>
            </form>
          </div>
        </td>
      </tr>
    @empty
      <tr data-empty="true">
        <td colspan="6" class="h-24 text-center text-slate-500">Belum ada data Divisi.</td>
      </tr>
    @endforelse
  </x-data-table-client>
@endsection

@push('modals')
  <div class="modal opacity-0 pointer-events-none fixed inset-0 z-[100] flex items-center justify-center bg-black/50 backdrop-blur-sm" id="modal-tambah">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-md overflow-hidden">
      <div class="bg-[#063826] px-6 py-4 border-b border-emerald-950 flex justify-between items-center">
        <div class="flex items-center gap-2 text-white">
          <span class="material-symbols-outlined">account_tree</span>
          <h3 class="font-bold text-lg">Tambah Divisi</h3>
        </div>
        <button type="button" onclick="toggleModal('modal-tambah')" class="text-emerald-200 hover:text-white"><span class="material-symbols-outlined">close</span></button>
      </div>
      <form action="{{ route('admin.divisi.store') }}" method="POST" class="p-6 space-y-4">
        @csrf
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Divisi *</label>
          <input type="text" name="nama_divisi" required placeholder="Contoh: Bisnis" class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none">
        </div>
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1">Kode (Opsional)</label>
          <input type="text" name="kode" maxlength="10" placeholder="Contoh: BS" class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none">
        </div>
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1">Keterangan</label>
          <textarea name="keterangan" rows="2" class="w-full p-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm"></textarea>
        </div>
        <div class="pt-4 flex justify-end gap-2 border-t border-slate-100 mt-6">
          <button type="button" onclick="toggleModal('modal-tambah')" class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 font-medium hover:bg-slate-200">Batal</button>
          <button type="submit" class="px-4 py-2 rounded-lg bg-[#0b5e35] text-white font-medium hover:bg-[#004424]">Simpan</button>
        </div>
      </form>
    </div>
  </div>

  <div class="modal opacity-0 pointer-events-none fixed inset-0 z-[100] flex items-center justify-center bg-black/50 backdrop-blur-sm" id="modal-edit">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-md overflow-hidden">
      <div class="bg-[#063826] px-6 py-4 border-b border-emerald-950 flex justify-between items-center">
        <div class="flex items-center gap-2 text-white">
          <span class="material-symbols-outlined">edit_square</span>
          <h3 class="font-bold text-lg">Edit Divisi</h3>
        </div>
        <button type="button" onclick="toggleModal('modal-edit')" class="text-emerald-200 hover:text-white"><span class="material-symbols-outlined">close</span></button>
      </div>
      <form id="form-edit" method="POST" class="p-6 space-y-4">
        @csrf @method('PUT')
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Divisi *</label>
          <input type="text" id="edit-nama" name="nama_divisi" required class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none">
        </div>
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1">Kode</label>
          <input type="text" id="edit-kode" name="kode" maxlength="10" class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none">
        </div>
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1">Keterangan</label>
          <textarea id="edit-keterangan" name="keterangan" rows="2" class="w-full p-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm"></textarea>
        </div>
        <div class="flex items-center">
          <input type="checkbox" name="is_active" id="edit-active" value="1" class="w-4 h-4 text-[#0b5e35] border-slate-300 rounded">
          <label for="edit-active" class="ml-2 text-sm font-semibold text-slate-700">Aktif</label>
        </div>
        <div class="pt-4 flex justify-end gap-2 border-t border-slate-100 mt-6">
          <button type="button" onclick="toggleModal('modal-edit')" class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 font-medium">Batal</button>
          <button type="submit" class="px-4 py-2 rounded-lg bg-[#0b5e35] text-white font-medium">Simpan</button>
        </div>
      </form>
    </div>
  </div>
@endpush

@push('scripts')
<script>
    function openModalEdit(id, nama, kode, keterangan, isActive) {
        document.getElementById('form-edit').action = "/admin/divisi/" + id;
        document.getElementById('edit-nama').value = nama ?? '';
        document.getElementById('edit-kode').value = kode ?? '';
        document.getElementById('edit-keterangan').value = keterangan ?? '';
        document.getElementById('edit-active').checked = (isActive === true || isActive == 1);
        toggleModal('modal-edit');
    }
</script>
@endpush