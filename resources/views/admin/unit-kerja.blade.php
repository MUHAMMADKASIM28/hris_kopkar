@extends('layouts.admin')

@section('title', 'Master Unit Kerja - HRIS')
@section('header_title', 'Master Data')
@section('header_subtitle', 'Unit Kerja & Cabang')

@section('content')
  <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-3">
    <div>
      <h1 class="font-['Plus_Jakarta_Sans'] text-2xl text-slate-900 font-bold">Master Unit Kerja</h1>
      <p class="text-sm text-slate-500 mt-1">Kelola data cabang, lokasi kerja, dan koordinat titik absensi.</p>
    </div>
    <button type="button" onclick="toggleModal('modal-tambah')" class="flex items-center gap-1.5 px-4 h-9 rounded-md bg-[#0b5e35] hover:bg-[#004424] text-white font-medium text-sm">
      <span class="material-symbols-outlined text-[18px]">add</span>
      <span>Tambah Unit Baru</span>
    </button>
  </div>

  <x-data-table-client
    :per-page="10"
    search-placeholder="Cari nama unit atau divisi..."
    :filters="[
        ['field' => 'status', 'placeholder' => 'Semua Status', 'options' => ['1' => 'Aktif', '0' => 'Nonaktif']]
    ]"
  >
    <x-slot:header>
      <thead class="[&_tr]:border-b">
        <tr class="border-b border-slate-200 bg-slate-50/50">
          <th class="h-11 px-4 text-left font-medium text-slate-500">Divisi</th>
          <th class="h-11 px-4 text-left font-medium text-slate-500">Nama Unit / Cabang</th>
          <th class="h-11 px-4 text-left font-medium text-slate-500">Koordinat GPS</th>
          <th class="h-11 px-4 text-left font-medium text-slate-500">Status</th>
          <th class="h-11 px-4 text-center font-medium text-slate-500">Aksi</th>
        </tr>
      </thead>
    </x-slot:header>

    @forelse($units as $unit)
      <tr class="border-b border-slate-200 hover:bg-slate-50" data-status="{{ $unit->is_active ? '1' : '0' }}">
        <td class="p-4">
          @if($unit->divisi)
            <span class="px-2.5 py-1 rounded-full text-xs font-semibold border {{ $unit->divisi->badge_class ?? 'bg-slate-100 text-slate-700 border-slate-200' }}">
              {{ $unit->divisi->nama_divisi }}
            </span>
          @else
            <span class="text-red-500 text-xs font-semibold">Belum diset</span>
          @endif
        </td>
        <td class="p-4 font-medium text-slate-800">{{ $unit->nama_unit }}</td>
        <td class="p-4 font-mono text-xs text-slate-600">
          @if($unit->latitude && $unit->longitude)
            {{ $unit->latitude }}, {{ $unit->longitude }}<br>
            <a href="https://www.google.com/maps?q={{ $unit->latitude }},{{ $unit->longitude }}" target="_blank" class="text-blue-600 hover:underline inline-flex items-center gap-1 mt-0.5">
              <span class="material-symbols-outlined text-[14px]">map</span> Cek di Google Maps
            </a><br>
            <span class="text-emerald-600 font-bold">Radius: {{ $unit->radius_toleransi ?? 50 }}m</span>
          @else
            <span class="text-red-500 font-semibold">Belum diset</span>
          @endif
        </td>
        <td class="p-4">
          @if($unit->is_active)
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
            {{-- Hapus parameter grupShift dari pemanggilan JS --}}
            <button type="button" onclick="openModalEdit(@js($unit->id), @js($unit->divisi_id), @js($unit->nama_unit), @js($unit->latitude), @js($unit->longitude), @js($unit->radius_toleransi ?? 50), @js((bool) $unit->is_active))" class="text-amber-600 hover:text-amber-800 font-medium hover:underline">Edit</button>
            
            <form action="{{ route('admin.unit-kerja.delete', $unit->id) }}" method="POST" class="inline"
                  data-confirm="Yakin ingin menghapus unit kerja <b>{{ $unit->nama_unit }}</b>?"
                  data-confirm-type="danger"
                  data-confirm-title="Hapus Unit Kerja"
                  data-confirm-text="Ya, Hapus">
                @csrf @method('DELETE')
                <button type="submit" class="text-red-600 hover:text-red-800 font-medium hover:underline">Hapus</button>
            </form>
          </div>
        </td>
      </tr>
    @empty
      <tr data-empty="true">
        <td colspan="5" class="h-24 text-center text-slate-500">Belum ada data Unit Kerja.</td>
      </tr>
    @endforelse
  </x-data-table-client>
@endsection

@push('modals')
  {{-- MODAL TAMBAH --}}
  <div class="modal opacity-0 pointer-events-none fixed inset-0 z-[100] flex items-center justify-center bg-black/50 backdrop-blur-sm overflow-y-auto py-10" id="modal-tambah">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-lg m-auto">
      <div class="bg-[#063826] px-6 py-4 border-b border-emerald-950 flex justify-between items-center">
        <div class="flex items-center gap-2 text-white">
          <span class="material-symbols-outlined">add_business</span>
          <h3 class="font-bold text-lg">Tambah Unit Baru</h3>
        </div>
        <button type="button" onclick="toggleModal('modal-tambah')" class="text-emerald-200 hover:text-white"><span class="material-symbols-outlined">close</span></button>
      </div>
      <form action="{{ route('admin.unit-kerja.store') }}" method="POST" class="p-6 space-y-4">
        @csrf
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1">Divisi *</label>
                    <x-select 
              name="divisi_id" 
              required 
              placeholder="-- Pilih Divisi --" 
              :options="$divisis->mapWithKeys(function($d) { return [$d->id => $d->nama_divisi . ($d->kode ? ' ('.$d->kode.')' : '')]; })->toArray()" 
          />
        </div>
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Unit / Cabang *</label>
          <input type="text" name="nama_unit" required placeholder="Contoh: Swalayan Mart 1" class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none">
        </div>
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1">Keterangan (Opsional)</label>
          <textarea name="keterangan" rows="2" class="w-full p-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm"></textarea>
        </div>
        <div class="border-t border-slate-200 pt-4 mt-2">
          <label class="block text-sm font-bold text-slate-800 mb-2">Pengaturan Koordinat Lokasi Kantor *</label>
          <div class="mb-3">
            <button type="button" onclick="ambilLokasiSaya('lat-tambah', 'lng-tambah', 'preview-tambah', this)" class="w-full h-10 px-4 rounded-lg bg-blue-50 text-blue-700 border border-blue-200 font-semibold text-sm hover:bg-blue-100 flex items-center justify-center gap-2">
              <span class="material-symbols-outlined text-[18px]">my_location</span>
              Gunakan Lokasi Perangkat Saat Ini
            </button>
          </div>
          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="block text-[13px] font-semibold text-slate-700 mb-1">Latitude *</label>
              <input type="text" id="lat-tambah" name="latitude" required placeholder="-6.2088" oninput="updatePreview('lat-tambah', 'lng-tambah', 'preview-tambah')" class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm font-mono">
            </div>
            <div>
              <label class="block text-[13px] font-semibold text-slate-700 mb-1">Longitude *</label>
              <input type="text" id="lng-tambah" name="longitude" required placeholder="106.8456" oninput="updatePreview('lat-tambah', 'lng-tambah', 'preview-tambah')" class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm font-mono">
            </div>
            <div class="col-span-2">
              <label class="block text-[13px] font-semibold text-slate-700 mb-1">Radius Toleransi Absen (Meter) *</label>
              <input type="number" name="radius_toleransi" value="50" required min="10" class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm">
            </div>
          </div>
          <div id="preview-tambah" class="mt-3 hidden"></div>
        </div>
        <div class="pt-4 flex justify-end gap-2 border-t border-slate-100 mt-6">
          <button type="button" onclick="toggleModal('modal-tambah')" class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 font-medium">Batal</button>
          <button type="submit" class="px-4 py-2 rounded-lg bg-[#0b5e35] text-white font-medium">Simpan Unit</button>
        </div>
      </form>
    </div>
  </div>

  {{-- MODAL EDIT --}}
  <div class="modal opacity-0 pointer-events-none fixed inset-0 z-[100] flex items-center justify-center bg-black/50 backdrop-blur-sm overflow-y-auto py-10" id="modal-edit">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-lg m-auto">
      <div class="bg-[#063826] px-6 py-4 border-b border-emerald-950 flex justify-between items-center">
        <div class="flex items-center gap-2 text-white">
          <span class="material-symbols-outlined">edit_square</span>
          <h3 class="font-bold text-lg">Edit Unit Kerja</h3>
        </div>
        <button type="button" onclick="toggleModal('modal-edit')" class="text-emerald-200 hover:text-white"><span class="material-symbols-outlined">close</span></button>
      </div>
      <form id="form-edit" method="POST" class="p-6 space-y-4">
        @csrf @method('PUT')
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1">Divisi *</label>
                    <x-select 
              name="divisi_id" 
              id="edit-divisi"
              required 
              placeholder="-- Pilih Divisi --" 
              :options="$divisis->mapWithKeys(function($d) { return [$d->id => $d->nama_divisi . ($d->kode ? ' ('.$d->kode.')' : '')]; })->toArray()" 
          />
        </div>
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Unit / Cabang *</label>
          <input type="text" id="edit-nama" name="nama_unit" required class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none">
        </div>
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1">Keterangan (Opsional)</label>
          <textarea id="edit-keterangan" name="keterangan" rows="2" class="w-full p-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm"></textarea>
        </div>
        <div class="border-t border-slate-200 pt-4 mt-2">
          <label class="block text-sm font-bold text-slate-800 mb-2">Perbarui Koordinat Lokasi Kantor *</label>
          <div class="mb-3">
            <button type="button" onclick="ambilLokasiSaya('lat-edit', 'lng-edit', 'preview-edit', this)" class="w-full h-10 px-4 rounded-lg bg-blue-50 text-blue-700 border border-blue-200 font-semibold text-sm hover:bg-blue-100 flex items-center justify-center gap-2">
              <span class="material-symbols-outlined text-[18px]">my_location</span>
              Gunakan Lokasi Perangkat Saat Ini
            </button>
          </div>
          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="block text-[13px] font-semibold text-slate-700 mb-1">Latitude *</label>
              <input type="text" id="lat-edit" name="latitude" required oninput="updatePreview('lat-edit', 'lng-edit', 'preview-edit')" class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm font-mono">
            </div>
            <div>
              <label class="block text-[13px] font-semibold text-slate-700 mb-1">Longitude *</label>
              <input type="text" id="lng-edit" name="longitude" required oninput="updatePreview('lat-edit', 'lng-edit', 'preview-edit')" class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm font-mono">
            </div>
            <div class="col-span-2">
              <label class="block text-[13px] font-semibold text-slate-700 mb-1">Radius Toleransi Absen (Meter) *</label>
              <input type="number" id="edit-radius" name="radius_toleransi" required min="10" class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm">
            </div>
          </div>
          <div id="preview-edit" class="mt-3 hidden"></div>
        </div>
        <div class="flex items-center pt-2">
          <input type="checkbox" name="is_active" id="edit-active" value="1" class="w-4 h-4 text-[#0b5e35] border-slate-300 rounded">
          <label for="edit-active" class="ml-2 text-sm font-semibold text-slate-700">Unit Sedang Aktif Beroperasi</label>
        </div>
        <div class="pt-4 flex justify-end gap-2 border-t border-slate-100 mt-6">
          <button type="button" onclick="toggleModal('modal-edit')" class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 font-medium">Batal</button>
          <button type="submit" class="px-4 py-2 rounded-lg bg-[#0b5e35] text-white font-medium">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
@endpush

@push('scripts')
<script>
    // Parameter grupShift sudah dihapus
    function openModalEdit(id, divisiId, nama, lat, lng, radius, isActive) {
        document.getElementById('form-edit').action = "/admin/unit-kerja/" + id;
        document.getElementById('edit-divisi').value = divisiId ?? '';
        document.getElementById('edit-nama').value = nama ?? '';
        document.getElementById('lat-edit').value = lat ?? '';
        document.getElementById('lng-edit').value = lng ?? '';
        document.getElementById('edit-radius').value = radius ?? 50;
        document.getElementById('edit-active').checked = (isActive === true || isActive == 1);
        updatePreview('lat-edit', 'lng-edit', 'preview-edit');
        toggleModal('modal-edit');
    }

    function ambilLokasiSaya(latId, lngId, previewId, button) {
        if (button?.dataset.loading === 'true') return;

        if (!navigator.geolocation) {
            alert("Browser Anda tidak mendukung Geolocation.");
            return;
        }

        if (button) {
            button.dataset.loading = 'true';
            button.disabled = true;
            button.classList.add('opacity-60', 'cursor-not-allowed');
        }

        const unlockButton = () => {
            if (!button) return;
            button.dataset.loading = 'false';
            button.disabled = false;
            button.classList.remove('opacity-60', 'cursor-not-allowed');
        };

        navigator.geolocation.getCurrentPosition(
            function(position) {
                const lat = position.coords.latitude.toFixed(6);
                const lng = position.coords.longitude.toFixed(6);
                document.getElementById(latId).value = lat;
                document.getElementById(lngId).value = lng;
                updatePreview(latId, lngId, previewId);
                unlockButton();
                alert("Berhasil mengambil koordinat perangkat saat ini!");
            },
            function(error) {
                unlockButton();
                alert("Gagal mendeteksi GPS. Pastikan izin lokasi browser Anda aktif.");
            },
            { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
        );
    }

    function updatePreview(latId, lngId, previewId) {
        const lat = document.getElementById(latId).value;
        const lng = document.getElementById(lngId).value;
        const previewDiv = document.getElementById(previewId);

        if (lat && lng) {
            previewDiv.innerHTML = '<a href="https://www.google.com/maps?q=' + lat + ',' + lng + '" target="_blank" class="text-xs text-blue-600 font-semibold hover:underline flex items-center gap-1 bg-blue-50/50 p-2 rounded border border-blue-100"><span class="material-symbols-outlined text-[16px]">map</span> <span>Pratinjau Koordinat di Google Maps (' + lat + ', ' + lng + ')</span></a>';
            previewDiv.classList.remove('hidden');
        } else {
            previewDiv.classList.add('hidden');
        }
    }
</script>
@endpush