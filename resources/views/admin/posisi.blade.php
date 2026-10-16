@extends('layouts.admin')

@section('title', 'Master Posisi - HRIS')
@section('header_title', 'Master Data')
@section('header_subtitle', 'Posisi & Jabatan')

@section('content')
  <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white p-6 rounded-xl shadow-sm border border-slate-200">
    <div>
      <h1 class="font-['Plus_Jakarta_Sans'] text-2xl text-slate-900 font-bold">Master Posisi Jabatan</h1>
      <p class="text-sm text-slate-500 mt-1">Kelola data posisi, jabatan struktural, dan UTJ (Uraian Tugas Jabatan).</p>
    </div>
    <button type="button" onclick="toggleModal('modal-tambah')" class="flex items-center gap-2 px-4 h-10 rounded-lg bg-[#0b5e35] hover:bg-[#004424] text-white transition-all shadow-sm font-semibold text-sm">
      <span class="material-symbols-outlined text-[20px]">add</span>
      <span>Tambah Posisi</span>
    </button>
  </div>

  <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-slate-200">
    <table class="w-full text-left border-collapse">
      <thead>
        <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider border-b border-slate-200">
          <th class="py-3 px-4 font-semibold">Unit Kerja</th>
          <th class="py-3 px-4 font-semibold">Nama Posisi</th>
          <th class="py-3 px-4 font-semibold">Hierarki</th>
          <th class="py-3 px-4 font-semibold">UTJ</th>
          <th class="py-3 px-4 font-semibold">Status</th>
          <th class="py-3 px-4 font-semibold text-center">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-100 text-sm">
        @forelse($posisis as $posisi)
        <tr class="hover:bg-slate-50 transition-colors">
          <td class="py-3 px-4">
            @if($posisi->unitKerja)
              <div class="flex flex-col">
                <span class="text-xs font-semibold text-slate-800">{{ $posisi->unitKerja->nama_unit }}</span>
                @if($posisi->unitKerja->divisi)
                  <span class="text-[11px] text-purple-600">{{ $posisi->unitKerja->divisi->nama_divisi }}</span>
                @endif
              </div>
            @else
              <span class="text-red-500 text-xs font-semibold">Belum diset</span>
            @endif
          </td>

          <td class="py-3 px-4 font-semibold text-slate-800">{{ $posisi->nama_posisi }}</td>

          <td class="py-3 px-4">
            <span class="px-2.5 py-1 rounded-md bg-slate-100 text-slate-700 font-mono text-xs font-bold border border-slate-200">
              LVL - {{ $posisi->level_hierarki }}
            </span>
          </td>

          {{-- KOLOM UTJ --}}
          <td class="py-3 px-4">
            @if($posisi->utj_file)
              <button type="button"
                onclick="previewUtj('{{ $posisi->utj_url }}', '{{ $posisi->utj_download_url }}', '{{ $posisi->utj_file_name }}')"
                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-red-50 hover:bg-red-100 text-red-700 text-xs font-bold border border-red-200 transition-colors">
                <span class="material-symbols-outlined text-[14px]">picture_as_pdf</span>
                Lihat UTJ
              </button>
            @else
              <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-slate-100 text-slate-500 text-[11px] font-bold border border-slate-200">
                <span class="material-symbols-outlined text-[12px]">block</span>
                Belum ada
              </span>
            @endif
          </td>

          <td class="py-3 px-4">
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

          <td class="py-3 px-4 text-center">
            <div class="flex items-center justify-center gap-3">
              <button type="button" onclick="toggleModal('modal-edit-{{ $posisi->id }}')" class="text-amber-600 hover:text-amber-800 font-medium hover:underline transition-colors">Edit</button>
              <button type="button" onclick="toggleModal('modal-hapus-{{ $posisi->id }}')" class="text-red-600 hover:text-red-800 font-medium hover:underline transition-colors">Hapus</button>
            </div>
          </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="py-8 text-center text-slate-500">Belum ada data Posisi yang didaftarkan.</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
@endsection

@push('modals')
  {{-- ============================================ --}}
  {{-- MODAL PREVIEW UTJ                             --}}
  {{-- ============================================ --}}
  <div class="modal opacity-0 pointer-events-none fixed inset-0 z-[100] flex items-center justify-center bg-black/70 backdrop-blur-sm" id="modal-preview-utj">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-5xl overflow-hidden transform transition-all m-auto">
      <div class="bg-[#063826] px-6 py-4 border-b border-emerald-950 flex justify-between items-center">
        <div class="flex items-center gap-2 text-white">
            <span class="material-symbols-outlined">picture_as_pdf</span>
            <h3 class="font-['Plus_Jakarta_Sans'] font-bold text-lg" id="preview-utj-title">Preview UTJ</h3>
        </div>
        <button type="button" onclick="closePreviewUtj()" class="text-emerald-200 hover:text-white"><span class="material-symbols-outlined">close</span></button>
      </div>
      <iframe id="preview-utj-frame" class="w-full" style="height: 75vh; border: none;" src=""></iframe>
      <div class="px-6 py-3 bg-slate-50 border-t border-slate-200 flex justify-end gap-2">
        <a id="preview-utj-download" href="" download class="px-4 py-2 rounded-lg bg-[#0b5e35] text-white font-medium hover:bg-[#004424] inline-flex items-center gap-1.5 text-sm">
          <span class="material-symbols-outlined text-[18px]">download</span>
          Download
        </a>
      </div>
    </div>
  </div>

  {{-- ============================================ --}}
  {{-- MODAL TAMBAH POSISI + UTJ                     --}}
  {{-- ============================================ --}}
  <div class="modal opacity-0 pointer-events-none fixed inset-0 z-[100] flex items-center justify-center bg-black/50 backdrop-blur-sm" id="modal-tambah">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-md overflow-hidden transform transition-all text-left">
      <div class="bg-[#063826] px-6 py-4 border-b border-emerald-950 flex justify-between items-center">
        <div class="flex items-center gap-2 text-white">
            <span class="material-symbols-outlined">work_history</span>
            <h3 class="font-['Plus_Jakarta_Sans'] font-bold text-lg">Tambah Posisi</h3>
        </div>
        <button type="button" onclick="toggleModal('modal-tambah')" class="text-emerald-200 hover:text-white"><span class="material-symbols-outlined">close</span></button>
      </div>
      <form action="{{ route('admin.posisi.store') }}" method="POST" enctype="multipart/form-data" class="px-6 py-3 space-y-4">
        @csrf
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1">Unit Kerja *</label>
          <select name="unit_kerja_id" required class="select-modern w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] focus:outline-none">
            <option value="">-- Pilih Unit Kerja --</option>
            @foreach($unitKerjas as $uk)
              <option value="{{ $uk->id }}">{{ $uk->divisi->nama_divisi ?? '?' }} → {{ $uk->nama_unit }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Posisi / Jabatan *</label>
          <input type="text" name="nama_posisi" required placeholder="Contoh: Pelaksana Kasir" class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] focus:outline-none">
        </div>
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1">Level Hierarki (1-20) *</label>
          <input type="number" name="level_hierarki" min="1" max="20" value="1" required class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] focus:outline-none">
        </div>

        {{-- UTJ UPLOAD --}}
        <div class="pt-3 border-t border-slate-200">
          <label class="block text-sm font-bold text-slate-800 mb-2 flex items-center gap-1.5">
            <span class="material-symbols-outlined text-red-600 text-[18px]">picture_as_pdf</span>
            UTJ (Uraian Tugas Jabatan)
          </label>
          <input type="file" name="utj_file" accept="application/pdf"
            class="w-full h-11 px-3 py-2 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] focus:outline-none text-sm file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:bg-[#0b5e35] file:text-white file:text-xs file:font-bold hover:file:bg-[#004424] file:cursor-pointer">
          <p class="text-[11px] text-slate-500 mt-1">Format: PDF. Maksimal 10 MB. Opsional.</p>
        </div>

        <div class="pt-3 flex justify-end gap-2 border-t border-slate-100 mt-4">
          <button type="button" onclick="toggleModal('modal-tambah')" class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 font-medium hover:bg-slate-200">Batal</button>
          <button type="submit" class="px-4 py-2 rounded-lg bg-[#0b5e35] text-white font-medium hover:bg-[#004424]">Simpan Posisi</button>
        </div>
      </form>
    </div>
  </div>

  {{-- MODAL EDIT & HAPUS --}}
  @foreach($posisis as $posisi)
    {{-- Modal Edit --}}
    <div class="modal opacity-0 pointer-events-none fixed inset-0 z-[100] flex items-center justify-center bg-black/50 backdrop-blur-sm" id="modal-edit-{{ $posisi->id }}">
      <div class="bg-white rounded-xl shadow-2xl w-full max-w-md overflow-hidden transform transition-all text-left">
        <div class="bg-[#063826] px-6 py-4 border-b border-emerald-950 flex justify-between items-center">
          <div class="flex items-center gap-2 text-white">
              <span class="material-symbols-outlined">edit_square</span>
              <h3 class="font-['Plus_Jakarta_Sans'] font-bold text-lg">Edit Posisi</h3>
          </div>
          <button type="button" onclick="toggleModal('modal-edit-{{ $posisi->id }}')" class="text-emerald-200 hover:text-white"><span class="material-symbols-outlined">close</span></button>
        </div>
        <form action="{{ route('admin.posisi.update', $posisi->id) }}" method="POST" enctype="multipart/form-data" class="px-6 py-3 space-y-4">
          @csrf
          @method('PUT')
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Unit Kerja *</label>
            <select name="unit_kerja_id" required class="select-modern w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] focus:outline-none">
              @foreach($unitKerjas as $uk)
                <option value="{{ $uk->id }}" {{ $posisi->unit_kerja_id === $uk->id ? 'selected' : '' }}>{{ $uk->divisi->nama_divisi ?? '?' }} → {{ $uk->nama_unit }}</option>
              @endforeach
            </select>
          </div>
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Posisi / Jabatan *</label>
            <input type="text" name="nama_posisi" value="{{ $posisi->nama_posisi }}" required class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] focus:outline-none">
          </div>
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Level Hierarki (1-20) *</label>
            <input type="number" name="level_hierarki" min="1" max="20" value="{{ $posisi->level_hierarki }}" required class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] focus:outline-none">
          </div>

          {{-- UTJ UPLOAD --}}
          <div class="pt-3 border-t border-slate-200">
            <label class="block text-sm font-bold text-slate-800 mb-2 flex items-center gap-1.5">
              <span class="material-symbols-outlined text-red-600 text-[18px]">picture_as_pdf</span>
              UTJ (Uraian Tugas Jabatan)
            </label>

            @if($posisi->utj_file)
              <div class="mb-3 p-3 rounded-lg bg-red-50 border border-red-200 flex items-center justify-between gap-2">
                <div class="flex items-center gap-2 min-w-0">
                  <span class="material-symbols-outlined text-red-600 text-[20px]">description</span>
                  <div class="min-w-0">
                    <div class="text-xs font-bold text-slate-800 truncate">{{ $posisi->utj_file_name }}</div>
                  </div>
                </div>
                <button type="button" onclick="previewUtj('{{ $posisi->utj_url }}', '{{ $posisi->utj_download_url }}', '{{ $posisi->utj_file_name }}')"
                  class="shrink-0 text-[11px] font-bold text-[#0b5e35] hover:underline">Lihat</button>
              </div>
            @endif

            <input type="file" name="utj_file" accept="application/pdf"
              class="w-full h-11 px-3 py-2 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] focus:outline-none text-sm file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:bg-[#0b5e35] file:text-white file:text-xs file:font-bold hover:file:bg-[#004424] file:cursor-pointer">
            <p class="text-[11px] text-slate-500 mt-1">
              @if($posisi->utj_file)
                Biarkan kosong jika tidak ingin mengganti UTJ.
              @else
                Format: PDF. Maksimal 10 MB.
              @endif
            </p>
          </div>

          <div class="flex items-center pt-1">
            <input type="checkbox" name="is_active" id="active-posisi-{{ $posisi->id }}" value="1" {{ $posisi->is_active ? 'checked' : '' }} class="w-4 h-4 text-[#0b5e35] border-slate-300 rounded focus:ring-2 focus:ring-[#0b5e35] cursor-pointer">
            <label for="active-posisi-{{ $posisi->id }}" class="ml-2 text-sm font-semibold text-slate-700 cursor-pointer">Posisi Masih Berlaku/Aktif</label>
          </div>
          <div class="pt-3 flex justify-end gap-2 border-t border-slate-100 mt-4">
            <button type="button" onclick="toggleModal('modal-edit-{{ $posisi->id }}')" class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 font-medium hover:bg-slate-200">Batal</button>
            <button type="submit" class="px-4 py-2 rounded-lg bg-[#0b5e35] text-white font-medium hover:bg-[#004424]">Simpan Perubahan</button>
          </div>
        </form>
      </div>
    </div>

    {{-- Modal Hapus --}}
    <div class="modal opacity-0 pointer-events-none fixed inset-0 z-[100] flex items-center justify-center bg-black/50 backdrop-blur-sm" id="modal-hapus-{{ $posisi->id }}">
      <div class="bg-white rounded-xl shadow-2xl w-full max-w-sm overflow-hidden transform transition-all text-center">
        <div class="p-6">
          <div class="w-16 h-16 rounded-full bg-red-100 flex items-center justify-center mx-auto mb-4">
            <span class="material-symbols-outlined text-red-600 text-3xl">delete_forever</span>
          </div>
          <h3 class="font-['Plus_Jakarta_Sans'] font-bold text-xl text-slate-800 mb-2">Hapus Posisi?</h3>
          <p class="text-sm text-slate-500 mb-6">Apakah Anda yakin ingin menghapus <b>{{ $posisi->nama_posisi }}</b>? File UTJ juga akan terhapus.</p>
          <div class="flex items-center justify-center gap-3">
            <button type="button" onclick="toggleModal('modal-hapus-{{ $posisi->id }}')" class="px-4 py-2 w-full rounded-lg bg-slate-100 text-slate-700 font-medium hover:bg-slate-200">Batal</button>
            <form action="{{ route('admin.posisi.delete', $posisi->id) }}" method="POST" class="w-full">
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

@push('scripts')
<script>
    // Preview UTJ — pakai route /utj/preview/... (header inline, tidak kena IDM)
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