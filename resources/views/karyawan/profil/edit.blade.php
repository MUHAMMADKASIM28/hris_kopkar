@extends('layouts.karyawan')
@section('title','Profil Saya')
@section('header_title','Profil Saya')
@section('header_subtitle','Kelola informasi pribadi')
@section('content')
<div class="mx-auto w-full max-w-6xl space-y-5 sm:space-y-6">
    @if(session('success'))
        <div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div role="alert" class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>
    @endif

    <section class="overflow-hidden rounded-2xl border border-emerald-900/10 bg-gradient-to-br from-[#063826] via-[#0b5e35] to-[#128052] p-5 text-white shadow-sm sm:p-7">
        <div class="flex min-w-0 flex-col gap-4 sm:flex-row sm:items-center">
            <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl border border-white/20 bg-white/10 text-2xl font-bold shadow-inner">{{ strtoupper(substr($karyawan->nama_lengkap ?: 'K', 0, 1)) }}</div>
            <div class="min-w-0 flex-1">
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-emerald-100">Profil karyawan</p>
                <h1 class="mt-1 break-words font-['Plus_Jakarta_Sans'] text-xl font-bold sm:text-2xl">{{ $karyawan->nama_lengkap }}</h1>
                <p class="mt-1 text-sm text-emerald-100">NIK {{ $karyawan->nik ?: '—' }}</p>
            </div>
            <div class="rounded-xl border border-white/15 bg-white/10 px-4 py-3 sm:min-w-36">
                <p class="text-xs text-emerald-100">Status kepegawaian</p>
                <p class="mt-1 text-sm font-semibold">{{ $karyawan->status_karyawan ?: 'Belum diatur' }}</p>
            </div>
        </div>
    </section>

    <form method="POST" action="{{ route('karyawan.profil.update') }}" class="space-y-5 sm:space-y-6">
        @csrf
        @method('PUT')
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-4 py-4 sm:px-6">
                <div class="flex items-center gap-3">
                    <span class="material-symbols-outlined rounded-xl bg-emerald-50 p-2 text-emerald-700">person</span>
                    <div><h2 class="font-bold text-slate-900">Informasi pribadi</h2><p class="mt-0.5 text-xs text-slate-500">Data diri dan informasi yang dapat Anda perbarui.</p></div>
                </div>
            </div>
            <div class="grid grid-cols-1 gap-x-5 gap-y-4 p-4 sm:grid-cols-2 sm:p-6 lg:grid-cols-3">
                @foreach(['nama_lengkap'=>'Nama lengkap','nik_ktp'=>'NIK KTP','email'=>'Email pribadi / akun login','no_telp'=>'Nomor HP / WhatsApp','tempat_lahir'=>'Tempat lahir','nama_ibu_kandung'=>'Nama ibu kandung'] as $key=>$label)
                    <div class="min-w-0 {{ $key === 'nama_ibu_kandung' ? 'sm:col-span-2 lg:col-span-1' : '' }}">
                        <label class="mb-1.5 block text-xs font-semibold text-slate-600" for="{{ $key }}">{{ $label }}</label>
                        <input class="w-full min-w-0 rounded-xl border border-slate-200 bg-white px-3.5 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10" id="{{ $key }}" name="{{ $key }}" value="{{ old($key, $key === 'email' ? ($karyawan->email ?: auth()->user()->email) : $karyawan->$key) }}" {{ in_array($key, ['nama_lengkap','email']) ? 'required' : '' }}>
                    </div>
                @endforeach
                <div class="min-w-0"><label class="mb-1.5 block text-xs font-semibold text-slate-600" for="tanggal_lahir">Tanggal lahir</label><input class="w-full min-w-0 rounded-xl border border-slate-200 px-3.5 py-3 text-sm focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10" type="date" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir',$karyawan->tanggal_lahir?->format('Y-m-d')) }}"></div>
                <div class="min-w-0"><label class="mb-1.5 block text-xs font-semibold text-slate-600" for="jenis_kelamin">Jenis kelamin</label><select class="w-full min-w-0 rounded-xl border border-slate-200 bg-white px-3.5 py-3 text-sm focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10" id="jenis_kelamin" name="jenis_kelamin"><option value="">Pilih jenis kelamin</option><option value="L" @selected(old('jenis_kelamin',$karyawan->jenis_kelamin)==='L')>Laki-laki</option><option value="P" @selected(old('jenis_kelamin',$karyawan->jenis_kelamin)==='P')>Perempuan</option></select></div>
                <div class="min-w-0"><label class="mb-1.5 block text-xs font-semibold text-slate-600" for="agama">Agama</label><select class="w-full min-w-0 rounded-xl border border-slate-200 bg-white px-3.5 py-3 text-sm focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10" id="agama" name="agama"><option value="">Pilih agama</option>@foreach(['Islam','Kristen','Katolik','Hindu','Buddha','Konghucu'] as $v)<option value="{{ $v }}" @selected(old('agama',$karyawan->agama)===$v)>{{ $v }}</option>@endforeach</select></div>
                <div class="min-w-0"><label class="mb-1.5 block text-xs font-semibold text-slate-600" for="status_pernikahan">Status pernikahan</label><select class="w-full min-w-0 rounded-xl border border-slate-200 bg-white px-3.5 py-3 text-sm focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10" id="status_pernikahan" name="status_pernikahan"><option value="">Pilih status</option>@foreach(['Belum Menikah','Menikah','Janda/Duda'] as $v)<option value="{{ $v }}" @selected(old('status_pernikahan',$karyawan->status_pernikahan)===$v)>{{ $v }}</option>@endforeach</select></div>
                <div class="min-w-0 sm:col-span-2 lg:col-span-3"><label class="mb-1.5 block text-xs font-semibold text-slate-600" for="alamat">Alamat domisili</label><textarea class="w-full min-w-0 rounded-xl border border-slate-200 px-3.5 py-3 text-sm focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10" rows="3" id="alamat" name="alamat">{{ old('alamat',$karyawan->alamat) }}</textarea></div>
            </div>
        </section>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-4 py-4 sm:px-6"><div class="flex items-center gap-3"><span class="material-symbols-outlined rounded-xl bg-sky-50 p-2 text-sky-700">school</span><div><h2 class="font-bold text-slate-900">Pendidikan & administrasi</h2><p class="mt-0.5 text-xs text-slate-500">Informasi pendidikan, jaminan sosial, dan rekening.</p></div></div></div>
            <div class="grid grid-cols-1 gap-x-5 gap-y-4 p-4 sm:grid-cols-2 lg:grid-cols-3 sm:p-6">
                @foreach(['jenjang_pendidikan'=>'Pendidikan terakhir','jurusan'=>'Jurusan','no_bpjs_tk'=>'BPJS Ketenagakerjaan','no_bpjs_kesehatan'=>'BPJS Kesehatan','nama_bank'=>'Nama bank','nomor_rekening'=>'Nomor rekening'] as $key=>$label)
                    <div class="min-w-0"><label class="mb-1.5 block text-xs font-semibold text-slate-600" for="{{ $key }}">{{ $label }}</label><input class="w-full min-w-0 rounded-xl border border-slate-200 px-3.5 py-3 text-sm focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10" id="{{ $key }}" name="{{ $key }}" value="{{ old($key,$karyawan->$key) }}"></div>
                @endforeach
            </div>
        </section>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-4 py-4 sm:px-6"><div class="flex items-center gap-3"><span class="material-symbols-outlined rounded-xl bg-slate-100 p-2 text-slate-600">badge</span><div><h2 class="font-bold text-slate-900">Data kepegawaian</h2><p class="mt-0.5 text-xs text-slate-500">Informasi ini hanya dapat dikelola oleh HR/Admin.</p></div><span class="ml-auto rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-500">Hanya baca</span></div></div>
            <div class="grid grid-cols-1 gap-4 p-4 sm:grid-cols-2 sm:p-6 lg:grid-cols-3">
                @foreach(['NIK internal'=>$karyawan->nik,'Unit kerja'=>$karyawan->unitKerja->nama_unit ?? '—','Posisi'=>$karyawan->posisi->nama_posisi ?? '—','Golongan'=>$karyawan->golongan->nama_golongan ?? '—','Status'=>$karyawan->status_karyawan ?: '—'] as $label=>$value)
                    <div class="min-w-0 rounded-xl bg-slate-50 p-3.5"><p class="text-xs text-slate-500">{{ $label }}</p><p class="mt-1 break-words text-sm font-semibold text-slate-800">{{ $value }}</p></div>
                @endforeach
            </div>
        </section>

        <div class="flex flex-col-reverse gap-2 rounded-2xl border border-slate-200 bg-white p-3 shadow-sm sm:flex-row sm:items-center sm:justify-between sm:px-5">
            <p class="px-1 text-xs leading-5 text-slate-500">Perubahan informasi pribadi akan langsung tersimpan setelah disimpan.</p>
            <button type="submit" class="inline-flex min-h-12 w-full items-center justify-center gap-2 rounded-xl bg-[#0b5e35] px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-[#08482b] focus:outline-none focus:ring-4 focus:ring-emerald-700/20 sm:w-auto"><span class="material-symbols-outlined text-lg">save</span>Simpan perubahan</button>
        </div>
    </form>

    <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
        <div class="flex items-start gap-3"><span class="material-symbols-outlined rounded-xl bg-emerald-50 p-2 text-emerald-700">shield_person</span><div class="min-w-0"><h2 class="font-bold text-slate-900">Akun & keamanan</h2><p class="mt-1 text-xs leading-5 text-slate-500">Akun yang digunakan untuk masuk ke HRIS Kopkar.</p></div></div>
        <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div class="min-w-0 rounded-xl bg-slate-50 p-3.5"><p class="text-xs text-slate-500">Email akun</p><p class="mt-1 break-all text-sm font-semibold text-slate-800">{{ auth()->user()->email }}</p></div>
            <div class="min-w-0 rounded-xl bg-slate-50 p-3.5"><p class="text-xs text-slate-500">Nama akun</p><p class="mt-1 break-words text-sm font-semibold text-slate-800">{{ auth()->user()->name }}</p></div>
        </div>
        <div class="mt-4 flex flex-col gap-3 border-t border-slate-100 pt-4 sm:flex-row sm:items-center sm:justify-between">
            <div><p class="text-sm font-semibold text-slate-800">Keluar dari aplikasi</p><p class="mt-1 text-xs text-slate-500">Akhiri sesi HRIS pada perangkat ini.</p></div>
            <form method="POST" action="{{ route('logout') }}" class="w-full sm:w-auto">@csrf<button type="submit" class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-xl border border-red-200 bg-red-50 px-5 py-2.5 text-sm font-bold text-red-700 transition hover:bg-red-100 sm:w-auto"><span class="material-symbols-outlined text-lg">logout</span>Keluar aplikasi</button></form>
        </div>
    </section>
</div>
@endsection