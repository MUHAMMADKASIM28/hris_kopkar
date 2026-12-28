@extends('layouts.karyawan')
@section('title','Profil Saya')
@section('header_title','Profil Saya')
@section('header_subtitle','Kelola informasi pribadi')
@section('content')
<div class="mx-auto w-full max-w-5xl space-y-5">
 <div class="rounded-2xl bg-gradient-to-r from-[#063826] to-[#0b7545] p-5 text-white"><p class="text-xs uppercase tracking-wider text-emerald-100">Profil Karyawan</p><h1 class="mt-1 text-xl font-bold">{{ $karyawan->nama_lengkap }}</h1><p class="mt-1 text-xs text-emerald-100">{{ $karyawan->nik }}</p></div>
 @if(session('success'))<div class="rounded-xl bg-emerald-50 p-3 text-sm text-emerald-800">{{ session('success') }}</div>@endif
 @if($errors->any())<div class="rounded-xl bg-red-50 p-3 text-sm text-red-700">{{ $errors->first() }}</div>@endif
 <form method="POST" action="{{ route('karyawan.profil.update') }}" class="space-y-5">@csrf @method('PUT')
 <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><h2 class="mb-1 font-bold">Informasi pribadi</h2><p class="mb-4 text-xs text-slate-500">Perubahan disimpan langsung tanpa persetujuan HR.</p><div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
 @foreach(['nama_lengkap'=>'Nama lengkap','nik_ktp'=>'NIK KTP','email'=>'Email pribadi / akun login','no_telp'=>'Nomor HP / WhatsApp','tempat_lahir'=>'Tempat lahir','nama_ibu_kandung'=>'Nama ibu kandung'] as $key=>$label)
 <div><label class="text-xs font-semibold text-slate-600" for="{{ $key }}">{{ $label }}</label><input class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm" id="{{ $key }}" name="{{ $key }}" value="{{ old($key, $key === 'email' ? ($karyawan->email ?: auth()->user()->email) : $karyawan->$key) }}" {{ $key === 'nama_lengkap' || $key === 'email' ? 'required' : '' }}></div>
 @endforeach
 <div><label class="text-xs font-semibold text-slate-600" for="tanggal_lahir">Tanggal lahir</label><input class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm" type="date" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir',$karyawan->tanggal_lahir?->format('Y-m-d')) }}"></div>
 <div><label class="text-xs font-semibold text-slate-600" for="jenis_kelamin">Jenis kelamin</label><select class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm" id="jenis_kelamin" name="jenis_kelamin"><option value="">Pilih</option><option value="L" @selected(old('jenis_kelamin',$karyawan->jenis_kelamin)==='L')>Laki-laki</option><option value="P" @selected(old('jenis_kelamin',$karyawan->jenis_kelamin)==='P')>Perempuan</option></select></div>
 <div><label class="text-xs font-semibold text-slate-600" for="agama">Agama</label><select class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm" id="agama" name="agama"><option value="">Pilih</option>@foreach(['Islam','Kristen','Katolik','Hindu','Buddha','Konghucu'] as $v)<option value="{{ $v }}" @selected(old('agama',$karyawan->agama)===$v)>{{ $v }}</option>@endforeach</select></div>
 <div><label class="text-xs font-semibold text-slate-600" for="status_pernikahan">Status pernikahan</label><select class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm" id="status_pernikahan" name="status_pernikahan"><option value="">Pilih</option>@foreach(['Belum Menikah','Menikah','Janda/Duda'] as $v)<option value="{{ $v }}" @selected(old('status_pernikahan',$karyawan->status_pernikahan)===$v)>{{ $v }}</option>@endforeach</select></div>
 <div class="sm:col-span-2"><label class="text-xs font-semibold text-slate-600" for="alamat">Alamat domisili</label><textarea class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm" rows="3" id="alamat" name="alamat">{{ old('alamat',$karyawan->alamat) }}</textarea></div>
 </div></section>
 <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><h2 class="mb-4 font-bold">Pendidikan & administrasi</h2><div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
 @foreach(['jenjang_pendidikan'=>'Pendidikan terakhir','jurusan'=>'Jurusan','no_bpjs_tk'=>'BPJS Ketenagakerjaan','no_bpjs_kesehatan'=>'BPJS Kesehatan','nama_bank'=>'Nama bank','nomor_rekening'=>'Nomor rekening'] as $key=>$label)
 <div><label class="text-xs font-semibold text-slate-600" for="{{ $key }}">{{ $label }}</label><input class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm" id="{{ $key }}" name="{{ $key }}" value="{{ old($key,$karyawan->$key) }}"></div>
 @endforeach
 </div></section>
 <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"><h2 class="font-bold">Data kepegawaian · Hanya-baca</h2><p class="mt-1 text-xs text-slate-500">Data ini dikelola oleh HR/Admin.</p><div class="mt-4 grid grid-cols-2 gap-4 text-sm"><div><p class="text-xs text-slate-500">NIK internal</p>{{ $karyawan->nik }}</div><div><p class="text-xs text-slate-500">Status</p>{{ $karyawan->status_karyawan ?: '—' }}</div><div><p class="text-xs text-slate-500">Unit kerja</p>{{ $karyawan->unitKerja->nama_unit ?? '—' }}</div><div><p class="text-xs text-slate-500">Posisi</p>{{ $karyawan->posisi->nama_posisi ?? '—' }}</div><div><p class="text-xs text-slate-500">Golongan</p>{{ $karyawan->golongan->nama_golongan ?? '—' }}</div></div></section>
 <div class="sticky bottom-20 flex justify-end rounded-xl border border-slate-200 bg-white/95 p-3 shadow-lg"><button class="w-full rounded-xl bg-[#0b5e35] px-6 py-3 text-sm font-bold text-white sm:w-auto" type="submit">Simpan perubahan</button></div>
 </form>
</form>

 <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
  <div class="flex items-start gap-3">
   <span class="material-symbols-outlined rounded-xl bg-emerald-50 p-2 text-emerald-700">manage_accounts</span>
   <div class="min-w-0 flex-1"><h2 class="font-bold text-slate-900">Akun & Keamanan</h2><p class="mt-1 text-xs text-slate-500">Informasi akun yang digunakan untuk masuk ke HRIS.</p></div>
  </div>
  <div class="mt-4 rounded-xl bg-slate-50 p-4">
   <p class="text-xs text-slate-500">Email akun</p>
   <p class="mt-1 break-all text-sm font-semibold text-slate-800">{{ auth()->user()->email }}</p>
   <p class="mt-3 text-xs text-slate-500">Nama akun</p>
   <p class="mt-1 text-sm font-semibold text-slate-800">{{ auth()->user()->name }}</p>
  </div>
  <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
   <div><p class="text-sm font-semibold text-slate-800">Keluar dari aplikasi</p><p class="mt-1 text-xs text-slate-500">Akhiri sesi HRIS pada perangkat ini.</p></div>
   <form method="POST" action="{{ route('logout') }}" class="w-full sm:w-auto">@csrf
    <button type="submit" class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-xl border border-red-200 bg-red-50 px-5 py-2.5 text-sm font-bold text-red-700 transition hover:bg-red-100 sm:w-auto"><span class="material-symbols-outlined text-lg">logout</span>Keluar Aplikasi</button>
   </form>
  </div>
 </section>
</div>
@endsection