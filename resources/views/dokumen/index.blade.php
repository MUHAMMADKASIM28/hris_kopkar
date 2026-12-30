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

    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <h2 class="font-bold text-slate-900">Unggah dokumen</h2>
        <p class="mt-1 text-xs text-slate-500">PDF, JPG, PNG · Maksimal 5 MB · Penyimpanan privat. {{ $isHr ? 'HR dapat mengunggah dokumen pribadi dan dokumen resmi kepegawaian.' : 'Dokumen pribadi yang diunggah HR langsung tampil di sini. Anda dapat mengganti file dokumen pribadi jika perlu diperbaiki; kontrak dan dokumen resmi tetap dikelola HR.' }}</p>
        <form method="POST" enctype="multipart/form-data" action="{{ $isHr ? route('hr.karyawan.dokumen.store', $karyawan->id) : route('karyawan.dokumen.store') }}" class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
            @csrf
            <div><label class="mb-1 block text-xs font-semibold text-slate-600">Jenis dokumen</label><select name="jenis_dokumen" required class="w-full rounded-xl border border-slate-200 px-3 py-3 text-sm">@foreach(['KTP','Kartu Keluarga','BPJS Ketenagakerjaan','BPJS Kesehatan','NPWP','Ijazah','Sertifikat','Lainnya'] as $type)<option value="{{ $type }}">{{ $type }}</option>@endforeach @if($isHr)@foreach(['Kontrak Kerja','Perjanjian Kerja','SK Pengangkatan','Surat Mutasi','Surat Peringatan','Dokumen Kepegawaian Lainnya'] as $type)<option value="{{ $type }}">{{ $type }}</option>@endforeach @endif</select></div>
            <div><label class="mb-1 block text-xs font-semibold text-slate-600">Nomor dokumen</label><input name="nomor_dokumen" class="w-full rounded-xl border border-slate-200 px-3 py-3 text-sm"></div>
            <div><label class="mb-1 block text-xs font-semibold text-slate-600">Tanggal dokumen</label><input type="date" name="tanggal_dokumen" class="w-full rounded-xl border border-slate-200 px-3 py-3 text-sm"></div>
            <div><label class="mb-1 block text-xs font-semibold text-slate-600">File</label><input type="file" name="file" required accept=".pdf,.jpg,.jpeg,.png" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm"></div>
            <div class="sm:col-span-2"><label class="mb-1 block text-xs font-semibold text-slate-600">Keterangan</label><textarea name="keterangan" rows="2" class="w-full rounded-xl border border-slate-200 px-3 py-3 text-sm"></textarea></div>
            <div class="sm:col-span-2"><button class="rounded-xl bg-[#0b5e35] px-5 py-3 text-sm font-bold text-white">Simpan dokumen</button></div>
        </form>
    </section>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-5 py-4"><h2 class="font-bold text-slate-900">Daftar dokumen</h2><p class="mt-1 text-xs text-slate-500">Hanya dokumen aktif yang ditampilkan, termasuk dokumen pribadi yang diunggah HR. Karyawan dapat mengganti dokumen pribadi; file sebelumnya dihapus setelah file baru berhasil disimpan.</p></div>
        @forelse($documents as $document)
            <div class="flex flex-col gap-3 border-b border-slate-100 p-4 last:border-0 sm:flex-row sm:items-center">
                <div class="flex min-w-0 flex-1 items-start gap-3"><span class="material-symbols-outlined rounded-xl bg-slate-100 p-2 text-slate-600">description</span><div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2"><p class="font-semibold text-slate-800">{{ $document->jenis_dokumen }}</p><span class="rounded-full px-2 py-1 text-[10px] font-bold {{ $document->status === 'Aktif' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">{{ $document->status }}</span></div>
                    <p class="mt-0.5 break-all text-xs text-slate-500">{{ $document->kategori }} · {{ $document->file_name }} · {{ $document->created_at->format('d/m/Y') }}</p>
                    @if($document->nomor_dokumen)<p class="mt-1 text-xs text-slate-500">Nomor: {{ $document->nomor_dokumen }}</p>@endif
                    @if($document->keterangan)<p class="mt-1 text-xs text-slate-500">{{ $document->keterangan }}</p>@endif
                </div></div>
                <div class="flex flex-wrap items-center gap-2">
                    @if(strtolower(pathinfo($document->file_path, PATHINFO_EXTENSION)) === 'pdf')
                        <a href="{{ route('files.legal.viewer', $document->id) }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-800 transition hover:bg-emerald-100"><span class="material-symbols-outlined text-base">open_in_new</span>Buka di tab baru</a>
                    @else
                        <a href="{{ route('files.legal', [$document->id, 'preview']) }}" target="_blank" rel="noopener" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold">Lihat</a>
                    @endif
                    <a href="{{ route('files.legal', [$document->id, 'download']) }}" class="rounded-lg bg-slate-100 px-3 py-2 text-xs font-semibold text-slate-700">Unduh</a>
                    <details class="relative">
                        <summary class="cursor-pointer list-none rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">Detail</summary>
                        <div class="absolute right-0 z-20 mt-2 w-72 max-w-[85vw] rounded-xl border border-slate-200 bg-white p-4 text-xs shadow-xl">
                            <p><span class="font-semibold text-slate-600">Kategori:</span> {{ $document->kategori }}</p>
                            <p class="mt-2"><span class="font-semibold text-slate-600">Jenis:</span> {{ $document->jenis_dokumen }}</p>
                            <p class="mt-2"><span class="font-semibold text-slate-600">Nomor:</span> {{ $document->nomor_dokumen ?: '—' }}</p>
                            <p class="mt-2"><span class="font-semibold text-slate-600">Tanggal dokumen:</span> {{ $document->tanggal_dokumen?->format('d/m/Y') ?: '—' }}</p>
                            <p class="mt-2"><span class="font-semibold text-slate-600">Nama file:</span> {{ $document->file_name }}</p>
                            <p class="mt-2"><span class="font-semibold text-slate-600">Ukuran:</span> {{ $document->file_size ? number_format($document->file_size / 1024, 1, ',', '.') . ' KB' : '—' }}</p>
                            <p class="mt-2"><span class="font-semibold text-slate-600">Diunggah:</span> {{ $document->created_at?->format('d/m/Y H:i') ?: '—' }}</p>
                            <p class="mt-2"><span class="font-semibold text-slate-600">Keterangan:</span> {{ $document->keterangan ?: '—' }}</p>
                        </div>
                    </details>
                    @if($document->status === 'Aktif' && ($isHr || $document->kategori === 'Pribadi'))
                        <details class="relative">
                            <summary class="cursor-pointer list-none rounded-lg bg-amber-100 px-3 py-2 text-xs font-semibold text-amber-800 hover:bg-amber-200">Edit</summary>
                            <form method="POST" enctype="multipart/form-data" action="{{ $isHr ? route('hr.karyawan.dokumen.update', [$karyawan->id, $document->id]) : route('karyawan.dokumen.update', $document->id) }}" class="absolute right-0 z-20 mt-2 w-80 max-w-[88vw] space-y-3 rounded-xl border border-slate-200 bg-white p-4 shadow-xl">
                                @csrf
                                @method('PUT')
                                <div><label class="mb-1 block text-xs font-semibold text-slate-600">Nomor dokumen</label><input name="nomor_dokumen" value="{{ $document->nomor_dokumen }}" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm"></div>
                                <div><label class="mb-1 block text-xs font-semibold text-slate-600">Tanggal dokumen</label><input type="date" name="tanggal_dokumen" value="{{ $document->tanggal_dokumen?->format('Y-m-d') }}" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm"></div>
                                <div><label class="mb-1 block text-xs font-semibold text-slate-600">Keterangan</label><textarea name="keterangan" rows="2" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">{{ $document->keterangan }}</textarea></div>
                                <div><label class="mb-1 block text-xs font-semibold text-slate-600">Ganti file (opsional)</label><input type="file" name="file" accept=".pdf,.jpg,.jpeg,.png" class="w-full text-xs"><p class="mt-1 text-[11px] text-slate-500">Kosongkan jika hanya mengubah detail. Maksimal 5 MB.</p></div>
                                <button class="w-full rounded-lg bg-amber-600 px-3 py-2.5 text-xs font-bold text-white">Simpan perubahan</button>
                            </form>
                        </details>
                        <form method="POST" action="{{ $isHr ? route('hr.karyawan.dokumen.destroy', [$karyawan->id, $document->id]) : route('karyawan.dokumen.destroy', $document->id) }}" onsubmit="return confirm('Hapus dokumen ini secara permanen? File juga akan dihapus dari penyimpanan.')" class="inline">
                            @csrf
                            @method('DELETE')
                            <button class="rounded-lg border border-red-200 px-3 py-2 text-xs font-semibold text-red-700 hover:bg-red-50">Hapus</button>
                        </form>
                    @endif
                </div>
            </div>
        @empty<p class="p-8 text-center text-sm text-slate-500">Belum ada dokumen yang diunggah.</p>@endforelse
    </section>
</div>
@endsection
