@extends($layout)

@section('title', 'Dokumen Karyawan - HRIS')
@section('header_title', 'Dokumen Karyawan')
@section('header_subtitle', 'Dokumen pribadi dan administrasi kepegawaian')
@section('header_actions')
    <div class="ui-primary-action-group">
        <button type="button" onclick="toggleModal('modal-tambah-dokumen')" class="ui-action-button">
            <span class="material-symbols-outlined text-[18px]">add</span>
            <span>Tambah Dokumen</span>
        </button>
    </div>
@endsection

@section('content')

    {{-- Tabel Dokumen menggunakan komponen dan pola halaman Data Pegawai HR --}}
    <x-data-table-client
        :per-page="10"
        search-placeholder="Cari jenis, nomor dokumen, atau nama file..."
    >
        <x-slot:header>
            <thead class="[&_tr]:border-b">
                <tr class="border-b border-slate-200 bg-slate-50/50">
                    <th class="h-11 px-4 text-left font-medium text-slate-500">Jenis Dokumen</th>
                    <th class="h-11 px-4 text-left font-medium text-slate-500">Nomor Dokumen</th>
                    <th class="h-11 px-4 text-left font-medium text-slate-500">Tanggal</th>
                    <th class="h-11 px-4 text-left font-medium text-slate-500">Nama File</th>
                    <th class="h-11 px-4 text-left font-medium text-slate-500">Kategori</th>
                    <th class="h-11 px-4 text-center font-medium text-slate-500">Aksi</th>
                </tr>
            </thead>
        </x-slot:header>

        @php
            $documentGroups = [
                'Pribadi' => $documents->where('kategori', 'Pribadi'),
                'Kepegawaian' => $documents->reject(fn ($document) => $document->kategori === 'Pribadi'),
            ];
        @endphp
        @foreach($documentGroups as $kategoriDokumen => $groupDocuments)
            <tr class="border-b border-slate-200 bg-slate-100">
                <td colspan="6" class="px-4 py-3">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined {{ $kategoriDokumen === 'Pribadi' ? 'text-blue-700' : 'text-purple-700' }}">{{ $kategoriDokumen === 'Pribadi' ? 'person' : 'work' }}</span>
                        <span class="font-bold text-slate-800">{{ $kategoriDokumen === 'Pribadi' ? 'Dokumen Pribadi Karyawan' : 'Dokumen Administrasi Kepegawaian' }}</span>
                        <span class="text-xs text-slate-500">({{ $groupDocuments->count() }})</span>
                    </div>
                </td>
            </tr>
            @forelse($groupDocuments as $document)
            <tr class="border-b border-slate-200 hover:bg-slate-50">
                <td class="p-4">
                    <div class="font-bold text-slate-900">{{ $document->jenis_dokumen }}</div>
                    <div class="mt-0.5 text-[11px] text-slate-500">Diunggah {{ $document->created_at?->format('d/m/Y') ?: '—' }}</div>
                </td>
                <td class="p-4 font-mono text-xs font-bold text-slate-600">{{ $document->nomor_dokumen ?: '—' }}</td>
                <td class="p-4 whitespace-nowrap text-xs text-slate-600">{{ $document->tanggal_dokumen?->format('d/m/Y') ?: '—' }}</td>
                <td class="p-4">
                    <div class="max-w-[220px] truncate text-xs font-medium text-slate-700" title="{{ $document->file_name }}">{{ $document->file_name }}</div>
                    <div class="mt-0.5 text-[10px] text-slate-400">{{ $document->file_size ? number_format($document->file_size / 1024, 1, ',', '.') . ' KB' : '—' }}</div>
                </td>
                <td class="p-4">
                    @if($document->kategori === 'Pribadi')
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 text-[11px] font-bold border border-blue-100">Pribadi</span>
                    @else
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-purple-50 text-purple-700 text-[11px] font-bold border border-purple-100">{{ $document->kategori }}</span>
                    @endif
                </td>
                <td class="p-4 text-center">
                    <div class="flex items-center justify-center gap-3 whitespace-nowrap">
                        @if(strtolower(pathinfo($document->file_path, PATHINFO_EXTENSION)) === 'pdf')
                            <a href="{{ route('files.legal.viewer', $document->id) }}" target="_blank" rel="noopener" class="text-blue-600 hover:text-blue-800 font-medium hover:underline transition-colors text-sm">Detail</a>
                        @else
                            <a href="{{ route('files.legal', [$document->id, 'preview']) }}" target="_blank" rel="noopener" class="text-blue-600 hover:text-blue-800 font-medium hover:underline transition-colors text-sm">Detail</a>
                        @endif
                        @if($document->status === 'Aktif' && ($isHr || $document->kategori === 'Pribadi'))
                            <button type="button" onclick="toggleModal('modal-edit-dokumen-{{ $document->id }}')" class="text-amber-600 hover:text-amber-800 font-medium hover:underline transition-colors text-sm">Edit</button>
                            <form action="{{ $isHr ? route('hr.karyawan.dokumen.destroy', [$karyawan->id, $document->id]) : route('karyawan.dokumen.destroy', $document->id) }}" method="POST" class="inline"
                                  data-confirm="Hapus dokumen <b>{{ $document->jenis_dokumen }}</b>? File akan dihapus dari penyimpanan dan data dokumen tidak dapat dipulihkan."
                                  data-confirm-type="danger"
                                  data-confirm-title="Hapus Dokumen"
                                  data-confirm-text="Ya, Hapus Dokumen">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 font-medium hover:underline transition-colors text-sm">Hapus</button>
                            </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
                <tr data-empty="true">
                    <td colspan="6" class="h-16 text-center text-slate-400">Belum ada dokumen dalam kategori ini.</td>
                </tr>
            @endforelse
        @endforeach
    </x-data-table-client>
@endsection

@push('modals')
    {{-- MODAL TAMBAH DOKUMEN --}}
    <div class="modal opacity-0 pointer-events-none fixed inset-0 z-[100] flex items-center justify-center bg-black/50 backdrop-blur-sm overflow-y-auto py-10 px-4" id="modal-tambah-dokumen">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-2xl m-auto overflow-hidden">
            <div class="bg-[#063826] px-6 py-4 border-b border-emerald-950 flex justify-between items-center">
                <div><h3 class="font-bold text-lg text-white">Tambah Dokumen</h3><p class="mt-0.5 text-xs text-emerald-100">Unggah berkas dokumen karyawan</p></div>
                <button type="button" onclick="toggleModal('modal-tambah-dokumen')" class="text-emerald-200 hover:text-white"><span class="material-symbols-outlined">close</span></button>
            </div>
            <form method="POST" enctype="multipart/form-data" action="{{ $isHr ? route('hr.karyawan.dokumen.store', $karyawan->id) : route('karyawan.dokumen.store') }}" class="p-6">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @if($isHr)
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Kategori Dokumen <span class="text-red-500">*</span></label>
                        <x-select
                            id="kategori-dokumen-baru"
                            placeholder="-- Pilih Kategori --"
                            required
                            :options="['Pribadi' => 'Dokumen Pribadi', 'Kepegawaian' => 'Administrasi Kepegawaian']"
                        />
                    </div>
                    @endif
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Jenis Dokumen <span class="text-red-500">*</span></label>
                        <x-select
                            id="jenis-dokumen-baru"
                            name="jenis_dokumen"
                            required
                            placeholder="{{ $isHr ? '-- Pilih Kategori Terlebih Dahulu --' : '-- Pilih Jenis Dokumen --' }}"
                            :options="$isHr ? [] : ['KTP', 'Kartu Keluarga', 'BPJS Ketenagakerjaan', 'BPJS Kesehatan', 'NPWP', 'Ijazah', 'Sertifikat', 'Lainnya']"
                            :disabled="$isHr"
                        />
                    </div>
                    <div><label class="block text-xs font-bold text-slate-700 mb-1">Nomor Dokumen</label><input type="text" name="nomor_dokumen" class="w-full h-9 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm"></div>
                    <div><label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Dokumen</label><input type="date" name="tanggal_dokumen" class="w-full h-9 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm"></div>
                    <div><label class="block text-xs font-bold text-slate-700 mb-1">File <span class="text-red-500">*</span></label><input type="file" name="file" required accept=".pdf,.jpg,.jpeg,.png" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm"><p class="mt-1 text-[11px] text-slate-500">PDF, JPG, PNG · Maksimal 5 MB</p></div>
                    <div class="md:col-span-2"><label class="block text-xs font-bold text-slate-700 mb-1">Keterangan</label><textarea name="keterangan" rows="3" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm"></textarea></div>
                </div>
                <div class="pt-4 flex justify-end gap-2 border-t border-slate-100 mt-6">
                    <button type="button" onclick="toggleModal('modal-tambah-dokumen')" class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 font-medium hover:bg-slate-200 text-sm">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-[#0b5e35] text-white font-medium hover:bg-[#004424] text-sm">Simpan Dokumen</button>
                </div>
            </form>
        </div>
    </div>

    @foreach($documents as $document)
        @if($document->status === 'Aktif' && ($isHr || $document->kategori === 'Pribadi'))
            {{-- MODAL EDIT DOKUMEN --}}
            <div class="modal opacity-0 pointer-events-none fixed inset-0 z-[100] flex items-center justify-center bg-black/50 backdrop-blur-sm overflow-y-auto py-10 px-4" id="modal-edit-dokumen-{{ $document->id }}">
                <div class="bg-white rounded-xl shadow-2xl w-full max-w-2xl m-auto overflow-hidden">
                    <div class="bg-[#063826] px-6 py-4 border-b border-emerald-950 flex justify-between items-center">
                        <div>
                            <h3 class="font-bold text-lg text-white">Edit Dokumen</h3>
                            <p class="mt-0.5 text-xs text-emerald-100">{{ $document->jenis_dokumen }}</p>
                        </div>
                        <button type="button" onclick="toggleModal('modal-edit-dokumen-{{ $document->id }}')" class="text-emerald-200 hover:text-white"><span class="material-symbols-outlined">close</span></button>
                    </div>
                    <form method="POST" enctype="multipart/form-data" action="{{ $isHr ? route('hr.karyawan.dokumen.update', [$karyawan->id, $document->id]) : route('karyawan.dokumen.update', $document->id) }}" class="p-6">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Nomor Dokumen</label>
                                <input type="text" name="nomor_dokumen" value="{{ $document->nomor_dokumen }}" class="w-full h-9 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Dokumen</label>
                                <input type="date" name="tanggal_dokumen" value="{{ $document->tanggal_dokumen?->format('Y-m-d') }}" class="w-full h-9 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-xs font-bold text-slate-700 mb-1">Keterangan</label>
                                <textarea name="keterangan" rows="3" class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm">{{ $document->keterangan }}</textarea>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-xs font-bold text-slate-700 mb-1">Ganti File (Opsional)</label>
                                <input type="file" name="file" accept=".pdf,.jpg,.jpeg,.png" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm">
                                <p class="text-[11px] text-slate-500 mt-1">PDF, JPG, atau PNG. Maksimal 5 MB. Kosongkan jika hanya mengubah detail dokumen.</p>
                            </div>
                        </div>
                        <div class="pt-4 flex justify-end gap-2 border-t border-slate-100 mt-6">
                            <button type="button" onclick="toggleModal('modal-edit-dokumen-{{ $document->id }}')" class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 font-medium hover:bg-slate-200 text-sm">Batal</button>
                            <button type="submit" class="px-4 py-2 rounded-lg bg-[#0b5e35] text-white font-medium hover:bg-[#004424] text-sm">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    @endforeach

@if($isHr)
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const kategori = document.querySelector('[data-select-wrapper] select#kategori-dokumen-baru');
    const jenis = document.querySelector('[data-select-wrapper] select#jenis-dokumen-baru');
    if (!kategori || !jenis) return;

    const pilihanJenis = {
        Pribadi: ['KTP', 'Kartu Keluarga', 'BPJS Ketenagakerjaan', 'BPJS Kesehatan', 'NPWP', 'Ijazah', 'Sertifikat', 'Lainnya'],
        Kepegawaian: ['Kontrak Kerja', 'Perjanjian Kerja', 'SK Pengangkatan', 'Surat Mutasi', 'Surat Peringatan', 'Dokumen Kepegawaian Lainnya']
    };

    kategori.addEventListener('change', function () {
        const daftar = pilihanJenis[kategori.value] || [];
        jenis.innerHTML = '<option value="">-- Pilih Jenis Dokumen --</option>';
        daftar.forEach(function (nama) {
            const option = document.createElement('option');
            option.value = nama;
            option.textContent = nama;
            jenis.appendChild(option);
        });
        jenis.value = '';
        jenis.disabled = daftar.length === 0;
        jenis.dispatchEvent(new Event('change', { bubbles: true }));
        const wrapper = jenis.closest('[data-select-wrapper]');
        if (typeof wrapper?.__refreshSelect === 'function') wrapper.__refreshSelect();
    });
});
</script>
@endpush
@endif

@endpush