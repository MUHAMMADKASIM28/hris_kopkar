@extends($layout)
@section('title','Pengaturan Akun')
@section('header_title','Pengaturan Akun')
@section('header_subtitle','Kelola email login dan kata sandi')
@section('content')
<div class="w-full">
    <div class="grid grid-cols-1 items-stretch gap-4 lg:grid-cols-2">
        <section class="flex h-full flex-col rounded-xl border border-slate-200 bg-white">
            <div class="border-b border-slate-100 px-4 py-4 sm:px-5">
                <h2 class="text-base font-bold text-slate-900">Email login</h2>
                <p class="mt-1 text-xs text-slate-500">Ubah email yang digunakan untuk masuk.</p>
            </div>
            <form method="POST" action="{{ route('akun.email.update') }}" class="flex flex-1 flex-col gap-6 p-4 sm:p-5">
                @csrf
                @method('PUT')
                <div class="flex-1 space-y-4 pb-5">
                    <div>
                        <label for="email" class="mb-1.5 block min-h-[18px] text-xs font-semibold text-slate-600">Email baru</label>
                        <input id="email" name="email" type="email" required autocomplete="email" value="{{ old('email',auth()->user()->email) }}" class="h-11 w-full rounded-lg border border-slate-300 px-3 text-sm outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/10">
                    </div>
                    <div>
                        <label for="email_current_password" class="mb-1.5 block min-h-[18px] text-xs font-semibold text-slate-600">Kata sandi saat ini</label>
                        <input id="email_current_password" name="current_password" type="password" required autocomplete="current-password" class="h-11 w-full rounded-lg border border-slate-300 px-3 text-sm outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/10">
                    </div>
                </div>
                <button type="submit" class="inline-flex min-h-11 w-full shrink-0 items-center justify-center rounded-lg bg-[#0b5e35] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#08482b]">Simpan email</button>
            </form>
        </section>

        <section class="flex h-full flex-col rounded-xl border border-slate-200 bg-white">
            <div class="border-b border-slate-100 px-4 py-4 sm:px-5">
                <h2 class="text-base font-bold text-slate-900">Kata sandi</h2>
                <p class="mt-1 text-xs text-slate-500">Gunakan minimal 8 karakter.</p>
            </div>
            <form method="POST" action="{{ route('akun.password.update') }}" class="flex flex-1 flex-col gap-6 p-4 sm:p-5">
                @csrf
                @method('PUT')
                <div class="flex-1 space-y-4 pb-5">
                    <div>
                        <label for="password_current" class="mb-1.5 block min-h-[18px] text-xs font-semibold text-slate-600">Kata sandi saat ini</label>
                        <input id="password_current" name="current_password" type="password" required autocomplete="current-password" class="h-11 w-full rounded-lg border border-slate-300 px-3 text-sm outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/10">
                    </div>
                    <div>
                        <label for="password" class="mb-1.5 block min-h-[18px] text-xs font-semibold text-slate-600">Kata sandi baru</label>
                        <input id="password" name="password" type="password" required minlength="8" autocomplete="new-password" class="h-11 w-full rounded-lg border border-slate-300 px-3 text-sm outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/10">
                    </div>
                    <div>
                        <label for="password_confirmation" class="mb-1.5 block min-h-[18px] text-xs font-semibold text-slate-600">Ulangi kata sandi baru</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password" class="h-11 w-full rounded-lg border border-slate-300 px-3 text-sm outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/10">
                    </div>
                </div>
                <button type="submit" class="inline-flex min-h-11 w-full shrink-0 items-center justify-center rounded-lg bg-[#0b5e35] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#08482b]">Perbarui kata sandi</button>
            </form>
        </section>
    </div>
</div>
@endsection
