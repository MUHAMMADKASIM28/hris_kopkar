@extends('layouts.karyawan')

@section('title', 'Ajukan Izin/Sakit/Cuti - Portal Karyawan')
@section('header_title', 'Pengajuan')
@section('header_subtitle', 'Ajukan Izin / Sakit / Cuti')

@section('content')
<div class="w-full flex flex-col gap-6 pb-10">

    {{-- Header --}}
    <div class="bg-[#0b5e35] rounded-2xl p-6 text-white shadow-sm">
        <h1 class="font-['Plus_Jakarta_Sans'] text-2xl font-bold">Form Pengajuan</h1>
        <p class="text-emerald-100 text-sm mt-1">Isi data dengan benar. HR akan memverifikasi pengajuan Anda.</p>
    </div>

    <form action="{{ route('karyawan.pengajuan.store') }}" method="POST" enctype="multipart/form-data"
        class="w-full bg-white rounded-2xl shadow-sm border border-slate-200 p-6 flex flex-col gap-6">
        @csrf

        {{-- Jenis --}}
        <div>
            <label class="block text-sm font-bold text-slate-700 mb-3">Jenis Pengajuan <span class="text-red-500">*</span></label>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <label class="cursor-pointer">
                    <input type="radio" name="jenis" value="izin" class="peer sr-only" {{ old('jenis') == 'izin' ? 'checked' : '' }} required>
                    <div class="p-4 rounded-xl border-2 border-slate-200 peer-checked:border-blue-500 peer-checked:bg-blue-50 text-center transition-all hover:border-blue-300">
                        <span class="material-symbols-outlined text-blue-600 text-3xl">event_available</span>
                        <div class="text-sm font-bold text-slate-700 mt-2">Izin</div>
                    </div>
                </label>
                <label class="cursor-pointer">
                    <input type="radio" name="jenis" value="sakit" class="peer sr-only" {{ old('jenis') == 'sakit' ? 'checked' : '' }}>
                    <div class="p-4 rounded-xl border-2 border-slate-200 peer-checked:border-red-500 peer-checked:bg-red-50 text-center transition-all hover:border-red-300">
                        <span class="material-symbols-outlined text-red-600 text-3xl">sick</span>
                        <div class="text-sm font-bold text-slate-700 mt-2">Sakit</div>
                    </div>
                </label>
                <label class="cursor-pointer">
                    <input type="radio" name="jenis" value="cuti" class="peer sr-only" {{ old('jenis') == 'cuti' ? 'checked' : '' }}>
                    <div class="p-4 rounded-xl border-2 border-slate-200 peer-checked:border-purple-500 peer-checked:bg-purple-50 text-center transition-all hover:border-purple-300">
                        <span class="material-symbols-outlined text-purple-600 text-3xl">beach_access</span>
                        <div class="text-sm font-bold text-slate-700 mt-2">Cuti</div>
                    </div>
                </label>
            </div>
            @error('jenis')
                <p class="text-red-600 text-xs mt-2 font-medium">{{ $message }}</p>
            @enderror
        </div>

        {{-- Tanggal --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Tanggal Mulai <span class="text-red-500">*</span></label>
                <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai') }}" required min="{{ now()->toDateString() }}"
                    class="w-full h-12 px-4 rounded-xl border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none font-medium text-slate-800">
                @error('tanggal_mulai')
                    <p class="text-red-600 text-xs mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Tanggal Selesai <span class="text-red-500">*</span></label>
                <input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai') }}" required min="{{ now()->toDateString() }}"
                    class="w-full h-12 px-4 rounded-xl border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none font-medium text-slate-800">
                @error('tanggal_selesai')
                    <p class="text-red-600 text-xs mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Alasan --}}
        <div>
            <label class="block text-sm font-bold text-slate-700 mb-2">Alasan <span class="text-red-500">*</span></label>
            <textarea name="alasan" rows="5" required minlength="10" maxlength="1000"
                class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none font-medium text-slate-800 resize-none"
                placeholder="Jelaskan alasan pengajuan Anda (min. 10 karakter)...">{{ old('alasan') }}</textarea>
            <p class="text-xs text-slate-500 mt-1">Min. 10 karakter, maks. 1000 karakter.</p>
            @error('alasan')
                <p class="text-red-600 text-xs mt-1 font-medium">{{ $message }}</p>
            @enderror
        </div>

        {{-- Lampiran --}}
        <div>
            <label class="block text-sm font-bold text-slate-700 mb-2">
                Lampiran <span id="lampiran-required" class="text-red-500 hidden">*</span>
                <span class="text-slate-400 font-normal text-xs">(JPG/PNG/PDF, maks 5MB)</span>
            </label>
            <input type="file" name="lampiran" id="lampiran-input" accept=".jpg,.jpeg,.png,.pdf"
                class="w-full h-12 px-4 pt-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm text-slate-700 bg-white file:mr-3 file:py-1.5 file:px-4 file:rounded-lg file:border-0 file:bg-[#0b5e35] file:text-white file:font-bold file:text-xs hover:file:bg-[#063826] cursor-pointer">
            <p id="lampiran-hint" class="text-xs text-slate-500 mt-1">Untuk <strong>izin</strong> tidak perlu lampiran. Untuk <strong>sakit</strong> wajib melampirkan surat dokter.</p>
            @error('lampiran')
                <p class="text-red-600 text-xs mt-1 font-medium">{{ $message }}</p>
            @enderror
        </div>

        {{-- Tombol --}}
        <div class="flex flex-col sm:flex-row gap-3 pt-3 border-t border-slate-100">
            <a href="{{ route('karyawan.pengajuan.index') }}"
                class="flex-1 h-12 flex items-center justify-center rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold transition-colors">
                Batal
            </a>
            <button type="submit"
                class="flex-1 h-12 flex items-center justify-center gap-2 rounded-xl bg-[#0b5e35] hover:bg-[#063826] text-white font-bold shadow-sm transition-colors">
                <span class="material-symbols-outlined text-[20px]">send</span>
                Kirim Pengajuan
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const radios        = document.querySelectorAll('input[name="jenis"]');
    const lampiranInput = document.getElementById('lampiran-input');
    const reqMark       = document.getElementById('lampiran-required');
    const hint          = document.getElementById('lampiran-hint');

    function updateLampiranUI() {
        const jenis = document.querySelector('input[name="jenis"]:checked')?.value;

        if (jenis === 'sakit') {
            reqMark.classList.remove('hidden');
            lampiranInput.required = true;
            hint.innerHTML = 'Untuk <strong>sakit</strong> wajib melampirkan <strong>surat dokter</strong>.';
        } else {
            reqMark.classList.add('hidden');
            lampiranInput.required = false;

            if (jenis === 'cuti') {
                hint.innerHTML = 'Untuk <strong>cuti</strong> lampiran opsional (form cuti masih dalam pengembangan).';
            } else {
                hint.innerHTML = 'Untuk <strong>izin</strong> tidak perlu lampiran. Untuk <strong>sakit</strong> wajib melampirkan surat dokter.';
            }
        }
    }

    radios.forEach(r => r.addEventListener('change', updateLampiranUI));
    updateLampiranUI();
</script>
@endpush