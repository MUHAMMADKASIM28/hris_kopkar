@extends($layout)

@section('title', 'Dokumen Karyawan - HRIS')
@section('header_title', 'Dokumen Karyawan')
@section('header_subtitle', 'Dokumen pribadi dan administrasi kepegawaian')
@section('header_actions')
    @if($isHr)
        <a href="{{ route('hr.karyawan.show', $karyawan->id) }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-emerald-200 hover:bg-emerald-50 hover:text-emerald-800"><span class="material-symbols-outlined text-lg">arrow_back</span>Kembali ke detail</a>
    @else
        <a href="{{ route('karyawan.profil.show') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-emerald-200 hover:bg-emerald-50 hover:text-emerald-800"><span class="material-symbols-outlined text-lg">arrow_back</span>Kembali ke profil</a>
    @endif
@endsection

@section('content')
<div class="mx-auto w-full max-w-7xl space-y-5 pb-10">
    @if($isHr)
        <section class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-white px-4 py-3.5 shadow-sm sm:px-5">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-emerald-50 text-sm font-bold text-emerald-800">{{ strtoupper(substr($karyawan->nama_lengkap, 0, 1)) }}</div>
            <div class="min-w-0">
                <h2 class="truncate text-base font-bold text-slate-900 sm:text-lg">{{ $karyawan->nama_lengkap }}</h2>
                <p class="mt-0.5 text-xs font-medium text-slate-500">NIK {{ $karyawan->nik ?: '—' }}</p>
            </div>
        </section>
    @endif
    @if(session('success'))<div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>@endif
    @if($errors->any())<div role="alert" class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>@endif

    <section class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="p-4 border-b border-slate-200 bg-slate-50 shrink-0 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-bold text-slate-800 text-sm">Daftar Berkas</h2>
                <p class="mt-1 text-xs text-slate-500">Hanya dokumen aktif yang ditampilkan. Klik Detail untuk membuka preview berkas.</p>
            </div>
            <button type="button" onclick="toggleModal('modal-tambah-dokumen')" class="ui-action-button"><span>Tambah Dokumen</span></button>
                <span class="material-symbols-outlined text-lg">add</span>Tambah Dokumen
            </button>
        </div>
        <div class="ui-table-scroll overflow-x-auto" data-scroll-hint role="region" aria-label="Tabel dokumen karyawan. Geser secara horizontal untuk melihat semua kolom." tabindex="0">
            <table class="ui-data-table w-full text-sm text-left">
                <thead class="bg-slate-100 text-slate-600 text-[10px] uppercase tracking-wider sticky top-0 z-10">
                    <tr>
                        <th class="py-3.5 px-4 font-bold">Jenis Dokumen</th>
                        <th class="py-3.5 px-4 font-bold">Nomor Dokumen</th>
                        <th class="py-3.5 px-4 font-bold">Tanggal</th>
                        <th class="py-3.5 px-4 font-bold">File</th>
                        <th class="py-3.5 px-4 font-bold">Kategori</th>
                        <th class="py-3.5 px-4 text-center font-bold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($documents as $document)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="py-3 px-4">
                                <div class="font-bold text-slate-800">{{ $document->jenis_dokumen }}</div>
                                <div class="mt-0.5 text-[11px] text-slate-500">Diunggah {{ $document->created_at?->format('d/m/Y') ?: '—' }}</div>
                            </td>
                            <td class="py-3 px-4 text-xs font-mono text-slate-600">{{ $document->nomor_dokumen ?: '—' }}</td>
                            <td class="py-3 px-4 whitespace-nowrap text-xs text-slate-600">{{ $document->tanggal_dokumen?->format('d/m/Y') ?: '—' }}</td>
                            <td class="py-3 px-4">
                                <div class="max-w-[220px] truncate text-xs font-medium text-slate-700" title="{{ $document->file_name }}">{{ $document->file_name }}</div>
                                <div class="mt-0.5 text-[10px] text-slate-400">{{ $document->file_size ? number_format($document->file_size / 1024, 1, ',', '.') . ' KB' : '—' }}</div>
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-1 text-[10px] font-bold rounded-md {{ $document->kategori === 'Pribadi' ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-purple-50 text-purple-700 border border-purple-200' }}">{{ $document->kategori }}</span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <div class="flex items-center justify-center gap-3 whitespace-nowrap">
                                    @if(strtolower(pathinfo($document->file_path, PATHINFO_EXTENSION)) === 'pdf')
                                        <a href="{{ route('files.legal.viewer', $document->id) }}" target="_blank" rel="noopener" class="text-blue-600 hover:text-blue-800 font-bold hover:underline transition-colors text-xs">Detail</a>
                                    @else
                                        <a href="{{ route('files.legal', [$document->id, 'preview']) }}" target="_blank" rel="noopener" class="text-blue-600 hover:text-blue-800 font-bold hover:underline transition-colors text-xs">Detail</a>
                                    @endif
                                    @if($document->status === 'Aktif' && ($isHr || $document->kategori === 'Pribadi'))
                                        <button type="button" onclick="toggleModal('modal-edit-dokumen-{{ $document->id }}')" class="text-amber-600 hover:text-amber-800 font-bold hover:underline transition-colors text-xs">Edit</button>
                                        <form action="{{ $isHr ? route('hr.karyawan.dokumen.destroy', [$karyawan->id, $document->id]) : route('karyawan.dokumen.destroy', $document->id) }}" method="POST" class="inline"
                                              data-confirm="Hapus dokumen <b>{{ $document->jenis_dokumen }}</b>? File akan dihapus dari penyimpanan dan data dokumen tidak dapat dipulihkan."
                                              data-confirm-type="danger" data-confirm-title="Hapus Dokumen" data-confirm-text="Ya, Hapus Dokumen">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800 font-bold hover:underline transition-colors text-xs">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-slate-500">Belum ada dokumen yang diunggah.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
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
                    <div><label class="block text-xs font-bold text-slate-700 mb-1">Jenis Dokumen <span class="text-red-500">*</span></label><select name="jenis_dokumen" required class="w-full h-9 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm">@foreach(['KTP','Kartu Keluarga','BPJS Ketenagakerjaan','BPJS Kesehatan','NPWP','Ijazah','Sertifikat','Lainnya'] as $type)<option value="{{ $type }}">{{ $type }}</option>@endforeach @if($isHr)@foreach(['Kontrak Kerja','Perjanjian Kerja','SK Pengangkatan','Surat Mutasi','Surat Peringatan','Dokumen Kepegawaian Lainnya'] as $type)<option value="{{ $type }}">{{ $type }}</option>@endforeach @endif</select></div>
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
@endpush