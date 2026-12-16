@extends('layouts.admin')

@section('title', 'Master Posisi - HRIS')
@section('header_title', 'Master Data')
@section('header_subtitle', 'Posisi & Jabatan')

@section('content')
  <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-3">
    <div>
      <h1 class="font-['Plus_Jakarta_Sans'] text-2xl text-slate-900 font-bold">Master Posisi Jabatan</h1>
      <p class="text-sm text-slate-500 mt-1">Kelola data posisi, jabatan struktural, dan UTJ (Uraian Tugas Jabatan).</p>
    </div>
    <button type="button" onclick="toggleModal('modal-tambah')" class="flex items-center gap-1.5 px-4 h-9 rounded-md bg-[#0b5e35] hover:bg-[#004424] text-white font-medium text-sm">
      <span class="material-symbols-outlined text-[18px]">add</span>
      <span>Tambah Posisi</span>
    </button>
  </div>

  <x-data-table-client
    :per-page="10"
    search-placeholder="Cari nama posisi atau unit kerja..."
    :filters="[
        ['field' => 'status', 'placeholder' => 'Semua Status', 'options' => ['1' => 'Aktif', '0' => 'Nonaktif']]
    ]"
  >
    <x-slot:header>
      <thead class="[&_tr]:border-b">
        <tr class="border-b border-slate-200 bg-slate-50/50">
          <th class="h-11 px-4 text-left font-medium text-slate-500">Unit Kerja</th>
          <th class="h-11 px-4 text-left font-medium text-slate-500">Nama Posisi</th>
          <th class="h-11 px-4 text-left font-medium text-slate-500">UTJ</th>
          <th class="h-11 px-4 text-left font-medium text-slate-500">Status</th>
          <th class="h-11 px-4 text-center font-medium text-slate-500">Aksi</th>
        </tr>
      </thead>
    </x-slot:header>

    @forelse($posisis as $posisi)
      <tr class="border-b border-slate-200 hover:bg-slate-50" data-status="{{ $posisi->is_active ? '1' : '0' }}">
        <td class="p-4">
          @if($posisi->unitKerja)
            <div class="flex flex-col">
              <span class="text-sm font-medium text-slate-800">{{ $posisi->unitKerja->nama_unit }}</span>
              @if($posisi->unitKerja->divisi)
                <span class="text-[11px] text-purple-600">{{ $posisi->unitKerja->divisi->nama_divisi }}</span>
              @endif
            </div>
          @else
            <span class="text-red-500 text-xs font-semibold">Belum diset</span>
          @endif
        </td>
        <td class="p-4 font-bold text-slate-800">{{ $posisi->nama_posisi }}</td>
        
        {{-- Kolom UTJ --}}
        <td class="p-4">
          @if($posisi->utj_file)
            <button type="button"
              onclick="previewUtj('{{ $posisi->utj_url }}', '{{ $posisi->utj_download_url }}', '{{ $posisi->utj_file_name }}')"
              class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-red-50 hover:bg-red-100 text-red-700 text-xs font-medium border border-red-200">
              <span class="material-symbols-outlined text-[14px]">picture_as_pdf</span>
              Lihat UTJ
            </button>
          @else
            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-slate-100 text-slate-500 text-[11px] font-medium border border-slate-200">
              <span class="material-symbols-outlined text-[12px]">block</span>
              Belum ada
            </span>
          @endif
        </td>

        {{-- Kolom Status --}}
        <td class="p-4">
          @if($posisi->is_active)
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold border border-emerald-100">
              <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Aktif
            </span>
          @else
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 text-xs font-semibold border border-slate-200">
              <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span> Nonaktif
            </span>
          @endif
        </td>

        {{-- Kolom Aksi --}}
        <td class="p-4 text-center">
          <div class="flex items-center justify-center gap-3">
            <button type="button" onclick="toggleModal('modal-edit-{{ $posisi->id }}')" class="text-amber-600 hover:text-amber-800 font-medium hover:underline">Edit</button>
            
            <form action="{{ route('admin.posisi.delete', $posisi->id) }}" method="POST" class="inline"
                  data-confirm="Yakin ingin menghapus posisi <b>{{ $posisi->nama_posisi }}</b>? File UTJ juga akan terhapus."
                  data-confirm-type="danger"
                  data-confirm-title="Hapus Posisi"
                  data-confirm-text="Ya, Hapus">
                @csrf @method('DELETE')
                <button type="submit" class="text-red-600 hover:text-red-800 font-medium hover:underline">Hapus</button>
            </form>
          </div>
        </td>
      </tr>
    @empty
      <tr data-empty="true">
        <td colspan="5" class="h-24 text-center text-slate-500">Belum ada data Posisi.</td>
      </tr>
    @endforelse
  </x-data-table-client>
@endsection

@push('modals')
  {{-- MODAL PREVIEW UTJ --}}
  <div class="modal opacity-0 pointer-events-none fixed inset-0 z-[100] flex items-center justify-center bg-black/70 backdrop-blur-sm" id="modal-preview-utj">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-5xl overflow-hidden m-auto">
      <div class="bg-[#063826] px-6 py-4 border-b border-emerald-950 flex justify-between items-center">
        <div class="flex items-center gap-2 text-white">
          <span class="material-symbols-outlined">picture_as_pdf</span>
          <h3 class="font-bold text-lg" id="preview-utj-title">Preview UTJ</h3>
        </div>
        <button type="button" onclick="closePreviewUtj()" class="text-emerald-200 hover:text-white"><span class="material-symbols-outlined">close</span></button>
      </div>
      <iframe id="preview-utj-frame" class="w-full" style="height: 75vh; border: none;" src=""></iframe>
      <div class="px-6 py-3 bg-slate-50 border-t border-slate-200 flex justify-end gap-2">
        <a id="preview-utj-download" href="" download class="px-4 py-2 rounded-lg bg-[#0b5e35] text-white font-medium inline-flex items-center gap-1.5 text-sm">
          <span class="material-symbols-outlined text-[18px]">download</span>
          Download
        </a>
      </div>
    </div>
  </div>

  {{-- MODAL TAMBAH --}}
  <div class="modal opacity-0 pointer-events-none fixed inset-0 z-[100] flex items-center justify-center bg-black/50 backdrop-blur-sm overflow-y-auto py-10" id="modal-tambah">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-md m-auto">
      <div class="bg-[#063826] px-6 py-4 border-b border-emerald-950 flex justify-between items-center">
        <div class="flex items-center gap-2 text-white">
          <span class="material-symbols-outlined">work_history</span>
          <h3 class="font-bold text-lg">Tambah Posisi</h3>
        </div>
        <button type="button" onclick="toggleModal('modal-tambah')" class="text-emerald-200 hover:text-white"><span class="material-symbols-outlined">close</span></button>
      </div>
      <form action="{{ route('admin.posisi.store') }}" method="POST" enctype="multipart/form-data" class="px-6 py-3 space-y-4">
        @csrf
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1">Unit Kerja *</label>
                    <x-select 
              name="unit_kerja_id" 
              required 
              placeholder="-- Pilih Unit Kerja --" 
              :options="$unitKerjas->mapWithKeys(function($uk) { return [$uk->id => ($uk->divisi->nama_divisi ?? '?') . ' - ' . $uk->nama_unit]; })->toArray()" 
          />
        </div>
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Posisi / Jabatan *</label>
          <input type="text" name="nama_posisi" required placeholder="Contoh: Pelaksana Kasir" class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none">
        </div>

        <div class="pt-3 border-t border-slate-200">
          <label class="block text-sm font-bold text-slate-800 mb-2 flex items-center gap-1.5">
            <span class="material-symbols-outlined text-red-600 text-[18px]">picture_as_pdf</span>
            UTJ (Uraian Tugas Jabatan)
          </label>
          <input type="file" name="utj_file" accept="application/pdf" class="w-full h-11 px-3 py-2 rounded-lg border border-slate-300 text-sm file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:bg-[#0b5e35] file:text-white file:text-xs file:font-bold hover:file:bg-[#004424] file:cursor-pointer">
          <p class="text-[11px] text-slate-500 mt-1">Format: PDF. Maksimal 10 MB. Opsional.</p>
        </div>

        <div class="pt-3 flex justify-end gap-2 border-t border-slate-100 mt-4">
          <button type="button" onclick="toggleModal('modal-tambah')" class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 font-medium">Batal</button>
          <button type="submit" class="px-4 py-2 rounded-lg bg-[#0b5e35] text-white font-medium">Simpan Posisi</button>
        </div>
      </form>
    </div>
  </div>

  {{-- MODAL EDIT --}}
  @foreach($posisis as $posisi)
    <div class="modal opacity-0 pointer-events-none fixed inset-0 z-[100] flex items-center justify-center bg-black/50 backdrop-blur-sm overflow-y-auto py-10" id="modal-edit-{{ $posisi->id }}">
      <div class="bg-white rounded-xl shadow-2xl w-full max-w-md m-auto">
        <div class="bg-[#063826] px-6 py-4 border-b border-emerald-950 flex justify-between items-center">
          <div class="flex items-center gap-2 text-white">
            <span class="material-symbols-outlined">edit_square</span>
            <h3 class="font-bold text-lg">Edit Posisi</h3>
          </div>
          <button type="button" onclick="toggleModal('modal-edit-{{ $posisi->id }}')" class="text-emerald-200 hover:text-white"><span class="material-symbols-outlined">close</span></button>
        </div>
        <form action="{{ route('admin.posisi.update', $posisi->id) }}" method="POST" enctype="multipart/form-data" class="px-6 py-3 space-y-4">
          @csrf @method('PUT')
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Unit Kerja *</label>
                        <x-select 
                name="unit_kerja_id" 
                required 
                placeholder="-- Pilih Unit Kerja --" 
                :value="$posisi->unit_kerja_id"
                :options="$unitKerjas->mapWithKeys(function($uk) { return [$uk->id => ($uk->divisi->nama_divisi ?? '?') . ' - ' . $uk->nama_unit]; })->toArray()" 
            />
          </div>
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Posisi / Jabatan *</label>
            <input type="text" name="nama_posisi" value="{{ $posisi->nama_posisi }}" required class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none">
          </div>

          <div class="pt-3 border-t border-slate-200">
            <label class="block text-sm font-bold text-slate-800 mb-2 flex items-center gap-1.5">
              <span class="material-symbols-outlined text-red-600 text-[18px]">picture_as_pdf</span>
              UTJ
            </label>
            @if($posisi->utj_file)
              <div class="mb-3 p-3 rounded-lg bg-red-50 border border-red-200 flex items-center justify-between gap-2">
                <div class="flex items-center gap-2 min-w-0">
                  <span class="material-symbols-outlined text-red-600 text-[20px]">description</span>
                  <div class="min-w-0">
                    <div class="text-xs font-bold text-slate-800 truncate">{{ $posisi->utj_file_name }}</div>
                  </div>
                </div>
                <button type="button" onclick="previewUtj('{{ $posisi->utj_url }}', '{{ $posisi->utj_download_url }}', '{{ $posisi->utj_file_name }}')" class="shrink-0 text-[11px] font-bold text-[#0b5e35] hover:underline">Lihat</button>
              </div>
            @endif
            <input type="file" name="utj_file" accept="application/pdf" class="w-full h-11 px-3 py-2 rounded-lg border border-slate-300 text-sm file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:bg-[#0b5e35] file:text-white file:text-xs file:font-bold hover:file:bg-[#004424] file:cursor-pointer">
            <p class="text-[11px] text-slate-500 mt-1">
              @if($posisi->utj_file)
                Biarkan kosong jika tidak ingin mengganti UTJ.
              @else
                Format: PDF. Maksimal 10 MB.
              @endif
            </p>
          </div>
          <div class="flex items-center pt-1">
            <input type="checkbox" name="is_active" id="active-posisi-{{ $posisi->id }}" value="1" {{ $posisi->is_active ? 'checked' : '' }} class="w-4 h-4 text-[#0b5e35] border-slate-300 rounded">
            <label for="active-posisi-{{ $posisi->id }}" class="ml-2 text-sm font-semibold text-slate-700">Posisi Masih Aktif</label>
          </div>
          <div class="pt-3 flex justify-end gap-2 border-t border-slate-100 mt-4">
            <button type="button" onclick="toggleModal('modal-edit-{{ $posisi->id }}')" class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 font-medium">Batal</button>
            <button type="submit" class="px-4 py-2 rounded-lg bg-[#0b5e35] text-white font-medium">Simpan</button>
          </div>
        </form>
      </div>
    </div>
  @endforeach
@endpush

@push('scripts')
<script>
    function previewUtj(previewUrl, downloadUrl, fileName) {
        document.getElementById('preview-utj-title').textContent = fileName || 'Preview UTJ';
        document.getElementById('preview-utj-frame').src = previewUrl;
        document.getElementById('preview-utj-download').href = downloadUrl;
        document.getElementById('preview-utj-download').setAttribute('download', fileName || 'utj.pdf');
        toggleModal('modal-preview-utj');
    }

    function closePreviewUtj() {
        document.getElementById('preview-utj-frame').src = '';
        toggleModal('modal-preview-utj');
    }
</script>
@endpush