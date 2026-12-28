@extends($layout)
@section('title','Pengaturan Akun')
@section('header_title','Pengaturan')
@section('header_subtitle','Informasi akun dan keamanan')
@section('content')
<div class="mx-auto w-full max-w-5xl space-y-5 sm:space-y-6">
    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
        <div class="flex items-start gap-4">
            <span class="material-symbols-outlined rounded-2xl bg-emerald-50 p-3 text-emerald-700">manage_accounts</span>
            <div class="min-w-0"><p class="text-xs font-semibold uppercase tracking-wider text-emerald-700">Pengaturan akun</p><h1 class="mt-1 font-['Plus_Jakarta_Sans'] text-xl font-bold text-slate-900 sm:text-2xl">Akun HRIS Kopkar</h1><p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">Halaman ini menampilkan informasi akun dan panduan keamanan. Pengaturan yang belum didukung sistem tidak ditampilkan sebagai kontrol aktif.</p></div>
        </div>
    </section>
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-4 py-4 sm:px-6"><h2 class="font-bold text-slate-900">Informasi akun</h2><p class="mt-1 text-xs text-slate-500">Identitas akun yang sedang digunakan.</p></div>
        <div class="grid grid-cols-1 gap-3 p-4 sm:grid-cols-2 sm:p-6">
            <div class="rounded-xl bg-slate-50 p-4"><p class="text-xs text-slate-500">Nama pengguna</p><p class="mt-1 break-words text-sm font-semibold text-slate-800">{{ auth()->user()->name }}</p></div>
            <div class="rounded-xl bg-slate-50 p-4"><p class="text-xs text-slate-500">Email login</p><p class="mt-1 break-all text-sm font-semibold text-slate-800">{{ auth()->user()->email }}</p></div>
            <div class="rounded-xl bg-slate-50 p-4"><p class="text-xs text-slate-500">Hak akses</p><p class="mt-1 text-sm font-semibold text-slate-800">{{ match(auth()->user()->role ?? '') { 'admin' => 'Super Admin', 'hr' => 'Admin HR', 'pengurus' => 'Pengurus', 'karyawan' => 'Karyawan', default => 'Pengguna' } }}</p></div>
            <div class="rounded-xl bg-slate-50 p-4"><p class="text-xs text-slate-500">Status sesi</p><p class="mt-1 inline-flex items-center gap-1.5 text-sm font-semibold text-emerald-700"><span class="h-2 w-2 rounded-full bg-emerald-500"></span>Login aktif</p></div>
        </div>
    </section>
    <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
        <div class="flex items-start gap-3"><span class="material-symbols-outlined rounded-xl bg-amber-50 p-2 text-amber-700">lock</span><div><h2 class="font-bold text-slate-900">Keamanan akun</h2><p class="mt-1 text-sm leading-6 text-slate-500">Jangan membagikan kata sandi atau kode akses kepada orang lain. Jika Anda perlu mengganti atau mengatur ulang kata sandi, hubungi Super Admin/Admin HR melalui prosedur pengelolaan akun yang berlaku.</p></div></div>
    </section>
    <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between"><div><h2 class="font-bold text-slate-900">Keluar dari perangkat ini</h2><p class="mt-1 text-xs leading-5 text-slate-500">Gunakan logout jika selesai menggunakan HRIS, terutama pada perangkat bersama.</p></div><form method="POST" action="{{ route('logout') }}" class="w-full sm:w-auto">@csrf<button type="submit" class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-xl border border-red-200 bg-red-50 px-5 py-2.5 text-sm font-bold text-red-700 hover:bg-red-100 sm:w-auto"><span class="material-symbols-outlined text-lg">logout</span>Keluar aplikasi</button></form></div>
    </section>
</div>
@endsection