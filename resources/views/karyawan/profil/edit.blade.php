@extends('layouts.karyawan')
@section('title','Profil Saya')
@section('header_title','Profil Saya')
@section('header_subtitle','Kelola informasi pribadi')
@section('header_actions')
    <a href="{{ route('karyawan.profil.show') }}" class="inline-flex min-h-10 w-full items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-emerald-200 hover:bg-emerald-50 hover:text-emerald-800 sm:w-auto"><span class="material-symbols-outlined text-lg">arrow_back</span>Kembali ke profil</a>
@endsection
@section('content')
<div class="mx-auto w-full max-w-6xl space-y-5">
    @if(session('success'))<div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>@endif
    @if($errors->any())<div role="alert" class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>@endif
    <section class="overflow-hidden rounded-2xl border border-emerald-900/10 bg-gradient-to-br from-[#063826] via-[#0b5e35] to-[#128052] p-5 text-white shadow-sm sm:p-7">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
            <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl border border-white/20 bg-white/10 text-2xl font-bold">{{ strtoupper(substr($karyawan->nama_lengkap ?: 'K', 0, 1)) }}</div>
            <div class="min-w-0 flex-1"><p class="text-xs font-semibold uppercase tracking-[0.16em] text-emerald-100">Profil karyawan</p><h1 class="mt-1 break-words font-['Plus_Jakarta_Sans'] text-xl font-bold sm:text-2xl">{{ $karyawan->nama_lengkap }}</h1><p class="mt-1 text-sm text-emerald-100">NIK {{ $karyawan->nik ?: '—' }}</p></div>
            <div class="rounded-xl border border-white/15 bg-white/10 px-4 py-3"><p class="text-xs text-emerald-100">Status kepegawaian</p><p class="mt-1 text-sm font-semibold">{{ $karyawan->status_karyawan ?: 'Belum diatur' }}</p></div>
        </div>
    </section>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <nav aria-label="Bagian profil" class="flex overflow-x-auto border-b border-slate-200">
            <button type="button" data-profile-tab="biodata" aria-selected="true" class="profile-tab shrink-0 border-b-2 border-[#0b5e35] px-4 py-4 text-sm font-bold text-[#0b5e35] sm:px-6"><span class="material-symbols-outlined mr-1 align-middle text-lg">person</span>Biodata & Kontak</button>
            <button type="button" data-profile-tab="jabatan" aria-selected="false" class="profile-tab shrink-0 border-b-2 border-transparent px-4 py-4 text-sm font-medium text-slate-500 sm:px-6"><span class="material-symbols-outlined mr-1 align-middle text-lg">corporate_fare</span>Penempatan & Posisi</button>
            <button type="button" data-profile-tab="legalitas" aria-selected="false" class="profile-tab shrink-0 border-b-2 border-transparent px-4 py-4 text-sm font-medium text-slate-500 sm:px-6"><span class="material-symbols-outlined mr-1 align-middle text-lg">account_balance</span>Legalitas & Akun</button>
            <button type="button" data-profile-tab="dokumen" aria-selected="false" class="profile-tab shrink-0 border-b-2 border-transparent px-4 py-4 text-sm font-medium text-slate-500 sm:px-6"><span class="material-symbols-outlined mr-1 align-middle text-lg">description</span>Dokumen</button>
        </nav>

        <form method="POST" action="{{ route('karyawan.profil.update') }}" class="p-4 sm:p-6">
            @csrf
            @method('PUT')
            <section data-profile-panel="biodata" class="profile-panel">
                <div class="mb-5"><h2 class="font-bold text-slate-900">Biodata & Kontak</h2><p class="mt-1 text-xs text-slate-500">Perbarui data pribadi dan informasi kontak Anda.</p></div>
                <div class="grid grid-cols-1 gap-x-5 gap-y-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach(['nama_lengkap'=>'Nama lengkap','nik_ktp'=>'NIK KTP','no_telp'=>'Nomor HP / WhatsApp','tempat_lahir'=>'Tempat lahir','nama_ibu_kandung'=>'Nama ibu kandung'] as $key=>$label)
                    <div><label class="mb-1.5 block text-xs font-semibold text-slate-600" for="{{ $key }}">{{ $label }}</label><input class="w-full rounded-xl border border-slate-200 px-3.5 py-3 text-sm focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10" id="{{ $key }}" name="{{ $key }}" value="{{ old($key, $karyawan->$key) }}" {{ $key === 'nama_lengkap' ? 'required' : '' }}></div>
                    @endforeach
                    <div><label class="mb-1.5 block text-xs font-semibold text-slate-600" for="tanggal_lahir">Tanggal lahir</label><input type="date" class="w-full rounded-xl border border-slate-200 px-3.5 py-3 text-sm" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir', $karyawan->tanggal_lahir?->format('Y-m-d')) }}"></div>
                    <div><label class="mb-1.5 block text-xs font-semibold text-slate-600" for="jenis_kelamin">Jenis kelamin</label><select class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-3 text-sm" id="jenis_kelamin" name="jenis_kelamin"><option value="">Pilih jenis kelamin</option><option value="L" @selected(old('jenis_kelamin', $karyawan->jenis_kelamin) === 'L')>Laki-laki</option><option value="P" @selected(old('jenis_kelamin', $karyawan->jenis_kelamin) === 'P')>Perempuan</option></select></div>
                    <div><label class="mb-1.5 block text-xs font-semibold text-slate-600" for="agama">Agama</label><select class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-3 text-sm" id="agama" name="agama"><option value="">Pilih agama</option>@foreach(['Islam','Kristen','Katolik','Hindu','Buddha','Konghucu'] as $value)<option value="{{ $value }}" @selected(old('agama', $karyawan->agama) === $value)>{{ $value }}</option>@endforeach</select></div>
                    <div><label class="mb-1.5 block text-xs font-semibold text-slate-600" for="status_pernikahan">Status pernikahan</label><select class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-3 text-sm" id="status_pernikahan" name="status_pernikahan"><option value="">Pilih status</option>@foreach(['Belum Menikah','Menikah','Janda/Duda'] as $value)<option value="{{ $value }}" @selected(old('status_pernikahan', $karyawan->status_pernikahan) === $value)>{{ $value }}</option>@endforeach</select></div>
                    <div class="sm:col-span-2 lg:col-span-3"><label class="mb-1.5 block text-xs font-semibold text-slate-600" for="alamat">Alamat domisili</label><textarea class="w-full rounded-xl border border-slate-200 px-3.5 py-3 text-sm" rows="3" id="alamat" name="alamat">{{ old('alamat', $karyawan->alamat) }}</textarea></div>
                </div>
            </section>

            <section data-profile-panel="jabatan" class="profile-panel hidden">
                <div class="mb-5"><h2 class="font-bold text-slate-900">Penempatan & Posisi</h2><p class="mt-1 text-xs text-slate-500">Informasi ini dikelola oleh HR/Admin dan hanya dapat dilihat.</p></div>
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach(['NIK internal'=>$karyawan->nik,'Divisi'=>$karyawan->unitKerja->divisi->nama_divisi ?? '—','Unit kerja'=>$karyawan->unitKerja->nama_unit ?? '—','Posisi / Seksi'=>$karyawan->posisi->nama_posisi ?? '—','Golongan'=>$karyawan->golongan->nama_golongan ?? '—','Status karyawan'=>$karyawan->status_karyawan ?: '—'] as $label=>$value)
                    <div class="rounded-xl border border-slate-100 bg-slate-50 p-4"><p class="text-xs text-slate-500">{{ $label }}</p><p class="mt-1 break-words text-sm font-semibold text-slate-800">{{ $value }}</p></div>
                    @endforeach
                </div>
                <p class="mt-4 rounded-xl bg-amber-50 px-4 py-3 text-xs text-amber-800">Jika ada data penempatan yang tidak sesuai, silakan hubungi Admin HR.</p>
            </section>

            <section data-profile-panel="legalitas" class="profile-panel hidden">
                <div class="mb-5"><h2 class="font-bold text-slate-900">Legalitas & Akun</h2><p class="mt-1 text-xs text-slate-500">Pendidikan, jaminan sosial, rekening, dan informasi akun login.</p></div>
                <div class="grid grid-cols-1 gap-x-5 gap-y-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach(['jenjang_pendidikan'=>'Pendidikan terakhir','jurusan'=>'Jurusan','no_bpjs_tk'=>'BPJS Ketenagakerjaan','no_bpjs_kesehatan'=>'BPJS Kesehatan','nama_bank'=>'Nama bank','nomor_rekening'=>'Nomor rekening'] as $key=>$label)
                    <div><label class="mb-1.5 block text-xs font-semibold text-slate-600" for="{{ $key }}">{{ $label }}</label><input class="w-full rounded-xl border border-slate-200 px-3.5 py-3 text-sm" id="{{ $key }}" name="{{ $key }}" value="{{ old($key, $karyawan->$key) }}"></div>
                    @endforeach
                </div>
                <div class="mt-6 flex flex-col gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4 sm:flex-row sm:items-center sm:justify-between"><div><p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Email login</p><p class="mt-1 break-all text-sm font-semibold text-slate-800">{{ auth()->user()->email }}</p></div><a href="{{ route('akun.pengaturan') }}" class="inline-flex min-h-10 items-center justify-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100"><span class="material-symbols-outlined text-lg">settings</span>Atur email & kata sandi</a></div>
            </section>

            <section data-profile-panel="dokumen" class="profile-panel hidden">
                <div class="mb-5"><h2 class="font-bold text-slate-900">Dokumen pribadi & kepegawaian</h2><p class="mt-1 text-xs text-slate-500">Dokumen yang sudah tersimpan. Klik nama dokumen untuk membuka preview.</p></div>
                <div class="mb-5 divide-y divide-slate-100 rounded-xl border border-slate-200">
                    @forelse($documents as $document)
                        <a href="{{ route('files.legal', [$document->id, 'preview']) }}" target="_blank" rel="noopener" class="flex items-center justify-between gap-3 px-4 py-3 transition hover:bg-slate-50">
                            <span class="flex min-w-0 items-center gap-3"><span class="material-symbols-outlined shrink-0 text-emerald-700">description</span><span class="min-w-0"><span class="block truncate text-sm font-semibold text-slate-800">{{ $document->jenis_dokumen }}</span><span class="block truncate text-xs text-slate-500">{{ $document->file_name ?: 'File dokumen' }} · {{ $document->kategori }}</span></span></span>
                            <span class="material-symbols-outlined shrink-0 text-slate-400">open_in_new</span>
                        </a>
                    @empty
                        <p class="px-4 py-5 text-center text-sm text-slate-500">Belum ada dokumen aktif.</p>
                    @endforelse
                </div>
                <a href="{{ route('karyawan.dokumen.index') }}" class="inline-flex min-h-11 items-center gap-2 rounded-xl bg-[#0b5e35] px-5 py-3 text-sm font-bold text-white"><span class="material-symbols-outlined">folder_open</span>Kelola dokumen saya</a>
            </section>

            <div class="mt-6 flex flex-col-reverse gap-2 border-t border-slate-100 pt-4 sm:flex-row sm:items-center sm:justify-between"><p class="text-xs text-slate-500">Simpan perubahan setelah selesai memperbarui data.</p><button type="submit" class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-xl bg-[#0b5e35] px-6 py-3 text-sm font-bold text-white hover:bg-[#08482b] sm:w-auto"><span class="material-symbols-outlined text-lg">save</span>Simpan perubahan</button></div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
(() => {
    const tabs = [...document.querySelectorAll('[data-profile-tab]')];
    const panels = [...document.querySelectorAll('[data-profile-panel]')];
    if (!tabs.length || !panels.length) return;
    const activate = (name) => {
        tabs.forEach((tab) => {
            const active = tab.dataset.profileTab === name;
            tab.setAttribute('aria-selected', active ? 'true' : 'false');
            tab.classList.toggle('border-[#0b5e35]', active);
            tab.classList.toggle('text-[#0b5e35]', active);
            tab.classList.toggle('font-bold', active);
            tab.classList.toggle('border-transparent', !active);
            tab.classList.toggle('text-slate-500', !active);
            tab.classList.toggle('font-medium', !active);
        });
        panels.forEach((panel) => panel.classList.toggle('hidden', panel.dataset.profilePanel !== name));
    };
    tabs.forEach((tab) => tab.addEventListener('click', () => activate(tab.dataset.profileTab)));
    @if($errors->hasAny(['jenjang_pendidikan','jurusan','no_bpjs_tk','no_bpjs_kesehatan','nama_bank','nomor_rekening']))
        activate('legalitas');
    @else
        activate('biodata');
    @endif
})();
</script>
@endpush
