@extends($layout)
@section('title','Profil Akun')
@section('header_title','Profil Akun')
@section('header_subtitle','Identitas pengguna')
@section('content')
<div class="mx-auto w-full max-w-4xl space-y-5">
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="bg-gradient-to-br from-[#063826] to-[#0b7545] p-5 text-white sm:p-7">
            <div class="flex items-center gap-4">
                <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl border border-white/20 bg-white/10 text-2xl font-bold">{{ strtoupper(substr(auth()->user()->name ?? 'U',0,1)) }}</div>
                <div class="min-w-0"><p class="text-xs font-semibold uppercase tracking-wider text-emerald-100">Profil pengguna</p><h1 class="mt-1 break-words text-xl font-bold sm:text-2xl">{{ auth()->user()->name }}</h1><p class="mt-1 text-sm text-emerald-100">{{ match(auth()->user()->role ?? '') { 'admin'=>'Super Admin','hr'=>'Admin HR','pengurus'=>'Pengurus','karyawan'=>'Karyawan',default=>'Pengguna' } }}</p></div>
            </div>
        </div>
        <div class="grid grid-cols-1 gap-3 p-4 sm:grid-cols-2 sm:p-6">
            <div class="rounded-xl bg-slate-50 p-4"><p class="text-xs text-slate-500">Nama akun</p><p class="mt-1 break-words text-sm font-semibold text-slate-800">{{ auth()->user()->name }}</p></div>
            <div class="rounded-xl bg-slate-50 p-4"><p class="text-xs text-slate-500">Email login</p><p class="mt-1 break-all text-sm font-semibold text-slate-800">{{ auth()->user()->email }}</p></div>
            <div class="rounded-xl bg-slate-50 p-4"><p class="text-xs text-slate-500">Hak akses</p><p class="mt-1 text-sm font-semibold text-slate-800">{{ match(auth()->user()->role ?? '') { 'admin'=>'Super Admin','hr'=>'Admin HR','pengurus'=>'Pengurus','karyawan'=>'Karyawan',default=>'Pengguna' } }}</p></div>
            <div class="rounded-xl bg-slate-50 p-4"><p class="text-xs text-slate-500">Status akun</p><p class="mt-1 inline-flex items-center gap-1.5 text-sm font-semibold text-emerald-700"><span class="h-2 w-2 rounded-full bg-emerald-500"></span>Sedang digunakan</p></div>
        </div>
    </section>
    <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6"><h2 class="font-bold text-slate-900">Kelola akun</h2><p class="mt-1 text-sm leading-6 text-slate-500">Perubahan identitas dan hak akses akun sistem dikelola oleh Super Admin. Untuk informasi keamanan dan panduan akun, buka halaman pengaturan.</p><a href="{{ route('akun.pengaturan') }}" class="mt-4 inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 sm:w-auto"><span class="material-symbols-outlined text-lg">settings</span>Buka pengaturan akun</a></section>
</div>
@endsection