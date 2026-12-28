@extends($layout)
@section('title','Pengaturan Akun')
@section('header_title','Pengaturan Akun')
@section('header_subtitle','Email login dan keamanan')
@section('content')
<div class="mx-auto w-full max-w-5xl space-y-5">
    @if(session('success'))<div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>@endif
    @if($errors->any())<div role="alert" class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>@endif
    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
        <p class="text-xs font-semibold uppercase tracking-wider text-emerald-700">Pengaturan akun</p>
        <h1 class="mt-1 font-['Plus_Jakarta_Sans'] text-xl font-bold text-slate-900 sm:text-2xl">Kelola akses masuk Anda</h1>
        <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">Data pribadi seperti alamat, nomor telepon, pendidikan, dan rekening tetap dikelola melalui halaman Profil. Di sini Anda dapat mengubah email login dan kata sandi.</p>
    </section>
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-4 py-4 sm:px-6"><div class="flex items-center gap-3"><span class="material-symbols-outlined rounded-xl bg-sky-50 p-2 text-sky-700">mail</span><div><h2 class="font-bold text-slate-900">Ubah email login</h2><p class="mt-0.5 text-xs text-slate-500">Email baru akan digunakan saat Anda masuk berikutnya.</p></div></div></div>
        <form method="POST" action="{{ route('akun.email.update') }}" class="space-y-4 p-4 sm:p-6">@csrf @method('PUT')
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div><label for="email" class="mb-1.5 block text-xs font-semibold text-slate-600">Email login baru</label><input id="email" name="email" type="email" required autocomplete="email" value="{{ old('email',auth()->user()->email) }}" class="w-full rounded-xl border border-slate-200 px-3.5 py-3 text-sm outline-none focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10"></div>
                <div><label for="email_current_password" class="mb-1.5 block text-xs font-semibold text-slate-600">Konfirmasi kata sandi saat ini</label><input id="email_current_password" name="current_password" type="password" required autocomplete="current-password" class="w-full rounded-xl border border-slate-200 px-3.5 py-3 text-sm outline-none focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10"></div>
            </div>
            <div class="flex justify-end border-t border-slate-100 pt-4"><button type="submit" class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-xl bg-[#0b5e35] px-5 py-2.5 text-sm font-bold text-white hover:bg-[#08482b] sm:w-auto"><span class="material-symbols-outlined text-lg">save</span>Simpan email baru</button></div>
        </form>
    </section>
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-4 py-4 sm:px-6"><div class="flex items-center gap-3"><span class="material-symbols-outlined rounded-xl bg-amber-50 p-2 text-amber-700">lock</span><div><h2 class="font-bold text-slate-900">Ubah kata sandi</h2><p class="mt-0.5 text-xs text-slate-500">Gunakan kata sandi yang kuat dan tidak digunakan di tempat lain.</p></div></div></div>
        <form method="POST" action="{{ route('akun.password.update') }}" class="space-y-4 p-4 sm:p-6">@csrf @method('PUT')
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2"><label for="password_current" class="mb-1.5 block text-xs font-semibold text-slate-600">Kata sandi saat ini</label><input id="password_current" name="current_password" type="password" required autocomplete="current-password" class="w-full rounded-xl border border-slate-200 px-3.5 py-3 text-sm outline-none focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10"></div>
                <div><label for="password" class="mb-1.5 block text-xs font-semibold text-slate-600">Kata sandi baru</label><input id="password" name="password" type="password" required minlength="8" autocomplete="new-password" class="w-full rounded-xl border border-slate-200 px-3.5 py-3 text-sm outline-none focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10"><p class="mt-1 text-xs text-slate-500">Minimal 8 karakter.</p></div>
                <div><label for="password_confirmation" class="mb-1.5 block text-xs font-semibold text-slate-600">Ulangi kata sandi baru</label><input id="password_confirmation" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password" class="w-full rounded-xl border border-slate-200 px-3.5 py-3 text-sm outline-none focus:border-emerald-600 focus:ring-4 focus:ring-emerald-600/10"></div>
            </div>
            <div class="flex justify-end border-t border-slate-100 pt-4"><button type="submit" class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-xl bg-[#0b5e35] px-5 py-2.5 text-sm font-bold text-white hover:bg-[#08482b] sm:w-auto"><span class="material-symbols-outlined text-lg">key</span>Perbarui kata sandi</button></div>
        </form>
    </section>
</div>
@endsection