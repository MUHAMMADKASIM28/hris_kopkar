@extends('layouts.admin')

@section('title', 'Master Divisi - HRIS')
@section('header_title', 'Master Data')
@section('header_subtitle', 'Divisi Perusahaan')

@section('content')
  @php
    $columns = [
        [
            'label' => 'Nama Divisi',
            'render' => fn($d) => '<span class="px-2.5 py-1 rounded-full text-xs font-semibold border ' . $d->badge_class . '">' . e($d->nama_divisi) . '</span>',
        ],
        [
            'label' => 'Kode',
            'render' => fn($d) => $d->kode
                ? '<span class="px-2 py-1 rounded bg-slate-100 text-slate-700 font-mono text-xs">' . e($d->kode) . '</span>'
                : '<span class="text-slate-400">-</span>',
        ],
        [
            'label' => 'Keterangan',
            'render' => fn($d) => '<span class="text-slate-600">' . e($d->keterangan ?? '-') . '</span>',
        ],
        [
            'label' => 'Jumlah Unit',
            'align' => 'text-center',
            'render' => fn($d) => '<span class="px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-semibold border border-blue-100">' . ($d->unit_kerjas_count ?? 0) . ' unit</span>',
        ],
        [
            'label' => 'Status',
            'render' => fn($d) => $d->is_active
                ? '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold border border-emerald-100"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Aktif</span>'
                : '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 text-xs font-semibold border border-slate-200"><span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span> Nonaktif</span>',
        ],
        [
            'label' => 'Aksi',
            'align' => 'text-center',
            'render' => fn($d) => '<div class="flex items-center justify-center gap-3">
                <button type="button" onclick="openModalEdit(\'' . $d->id . '\', \'' . addslashes($d->nama_divisi) . '\', \'' . addslashes($d->kode ?? '') . '\', \'' . addslashes($d->keterangan ?? '') . '\', ' . ($d->is_active ? 'true' : 'false') . ')" class="text-amber-600 hover:text-amber-800 font-medium hover:underline">Edit</button>
                <button type="button" onclick="toggleModal(\'modal-hapus-' . $d->id . '\')" class="text-red-600 hover:text-red-800 font-medium hover:underline">Hapus</button>
            </div>',
        ],
    ];
  @endphp

  {{-- Header --}}
  <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white p-6 rounded-xl shadow-sm border border-slate-200">
    <div>
      <h1 class="font-['Plus_Jakarta_Sans'] text-2xl text-slate-900 font-bold">Master Divisi</h1>
      <p class="text-sm text-slate-500 mt-1">Kelola tingkatan tertinggi struktur organisasi.</p>
    </div>
    <button type="button" onclick="toggleModal('modal-tambah')" class="flex items-center gap-2 px-4 h-10 rounded-lg bg-[#0b5e35] hover:bg-[#004424] text-white font-semibold text-sm">
      <span class="material-symbols-outlined text-[20px]">add</span>
      <span>Tambah Divisi</span>
    </button>
  </div>

  {{-- Filter --}}
  <x-data-table-filter
    :action="route('admin.divisi.index')"
    :filters="[
        ['type' => 'search', 'name' => 'q', 'placeholder' => 'Cari nama divisi, kode, atau keterangan...'],
        ['type' => 'select', 'name' => 'is_active', 'placeholder' => 'Semua Status', 'options' => ['1' => 'Aktif', '0' => 'Nonaktif']],
    ]"
  />

  {{-- TABEL — dibungkus fragment untuk AJAX --}}
  @fragment('data-table-section')
    <x-data-table :paginator="$divisis" :columns="$columns" />

    {{-- Modal hapus per item --}}
    @foreach($divisis as $divisi)
      <div class="modal opacity-0 pointer-events-none fixed inset-0 z-[100] flex items-center justify-center bg-black/50 backdrop-blur-sm" id="modal-hapus-{{ $divisi->id }}">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-sm overflow-hidden text-center">
          <div class="p-6">
            <div class="w-16 h-16 rounded-full bg-red-100 flex items-center justify-center mx-auto mb-4">
              <span class="material-symbols-outlined text-red-600 text-3xl">delete_forever</span>
            </div>
            <h3 class="font-['Plus_Jakarta_Sans'] font-bold text-xl text-slate-800 mb-2">Hapus Divisi?</h3>
            <p class="text-sm text-slate-500 mb-6">Yakin ingin menghapus <b>{{ $divisi->nama_divisi }}</b>?</p>
            <div class="flex items-center justify-center gap-3">
              <button type="button" onclick="toggleModal('modal-hapus-{{ $divisi->id }}')" class="px-4 py-2 w-full rounded-lg bg-slate-100 text-slate-700 font-medium hover:bg-slate-200">Batal</button>
              <form action="{{ route('admin.divisi.delete', $divisi->id) }}" method="POST" class="w-full">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 w-full rounded-lg bg-red-600 text-white font-medium hover:bg-red-700">Ya, Hapus</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    @endforeach
  @endfragment
@endsection

@push('modals')
  {{-- Modal Tambah --}}
  <div class="modal opacity-0 pointer-events-none fixed inset-0 z-[100] flex items-center justify-center bg-black/50 backdrop-blur-sm overflow-y-auto py-10" id="modal-tambah">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-md m-auto">
      <div class="bg-[#063826] px-6 py-4 flex justify-between items-center">
        <h3 class="text-white font-bold text-lg">Tambah Divisi</h3>
        <button type="button" onclick="toggleModal('modal-tambah')" class="text-emerald-200"><span class="material-symbols-outlined">close</span></button>
      </div>
      <form action="{{ route('admin.divisi.store') }}" method="POST" class="px-6 py-4 space-y-4">
        @csrf
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Divisi *</label>
          <input type="text" name="nama_divisi" required class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none">
        </div>
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1">Kode</label>
          <input type="text" name="kode" maxlength="10" class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none">
        </div>
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1">Keterangan</label>
          <textarea name="keterangan" rows="2" class="w-full p-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm"></textarea>
        </div>
        <div class="pt-3 flex justify-end gap-2 border-t border-slate-100 mt-4">
          <button type="button" onclick="toggleModal('modal-tambah')" class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 font-medium">Batal</button>
          <button type="submit" class="px-4 py-2 rounded-lg bg-[#0b5e35] text-white font-medium">Simpan</button>
        </div>
      </form>
    </div>
  </div>

  {{-- Modal Edit --}}
  <div class="modal opacity-0 pointer-events-none fixed inset-0 z-[100] flex items-center justify-center bg-black/50 backdrop-blur-sm overflow-y-auto py-10" id="modal-edit">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-md m-auto">
      <div class="bg-[#063826] px-6 py-4 flex justify-between items-center">
        <h3 class="text-white font-bold text-lg">Edit Divisi</h3>
        <button type="button" onclick="toggleModal('modal-edit')" class="text-emerald-200"><span class="material-symbols-outlined">close</span></button>
      </div>
      <form id="form-edit" method="POST" class="px-6 py-4 space-y-4">
        @csrf
        @method('PUT')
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
          <input type="checkbox" name="is_active" id="edit-active" value="1" class="w-4 h-4">
          <label for="edit-active" class="ml-2 text-sm font-semibold text-slate-700">Aktif</label>
        </div>
        <div class="pt-3 flex justify-end gap-2 border-t border-slate-100 mt-4">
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
        document.getElementById('edit-nama').value = nama;
        document.getElementById('edit-kode').value = kode;
        document.getElementById('edit-keterangan').value = keterangan;
        document.getElementById('edit-active').checked = isActive;
        toggleModal('modal-edit');
    }
</script>
@endpush