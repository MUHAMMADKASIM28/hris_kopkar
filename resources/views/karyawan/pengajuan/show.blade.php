@extends('layouts.karyawan')

@section('title', 'Ajukan Izin/Sakit/Cuti - Portal Karyawan')
@section('header_title', 'Pengajuan')
@section('header_subtitle', 'Buat Pengajuan Baru')

@push('styles')
<style>
    body.form-page { overflow-x: hidden; }
</style>
@endpush

@section('content')
<script>document.body.classList.add('form-page');</script>

{{-- Container Utama: Memaksa tinggi pas layar --}}
<div class="w-full max-w-4xl min-w-0 mx-auto flex flex-col gap-3 pb-4">

    {{-- Header (Ringkas) --}}
    <div class="flex items-center gap-3 shrink-0">
        <a href="{{ route('karyawan.pengajuan.index') }}" class="w-9 h-9 rounded-lg bg-white border border-slate-200 flex items-center justify-center text-slate-500 hover:text-[#0b5e35] hover:border-[#0b5e35] shadow-sm transition-all">
            <span class="material-symbols-outlined text-[20px]">arrow_back</span>
        </a>
        <div>
            <h1 class="font-['Plus_Jakarta_Sans'] text-xl font-bold text-slate-900 leading-tight">Form Pengajuan</h1>
            <p class="text-xs text-slate-500 mt-0.5">Lengkapi data di bawah ini dengan benar.</p>
        </div>
    </div>

    {{-- Form Utama (Mengisi sisa layar) --}}
    <form action="{{ route('karyawan.pengajuan.store') }}" method="POST" enctype="multipart/form-data" 
          class="bg-white rounded-xl shadow-sm border border-slate-200 flex flex-col min-w-0">
        @csrf

        {{-- Area Input (Bisa scroll internal jika layar sangat kecil) --}}
        <div class="p-4 md:p-5 flex flex-col gap-4">
            
            {{-- 1. Pilih Jenis Pengajuan --}}
            <div>
                <label class="block text-[12px] font-bold text-slate-700 mb-1.5">Jenis Pengajuan <span class="text-red-500">*</span></label>
                <div class="grid grid-cols-3 gap-2 sm:gap-3">
                    {{-- Izin --}}
                    <label class="cursor-pointer relative">
                        <input type="radio" name="jenis" value="izin" class="peer sr-only" {{ old('jenis') == 'izin' ? 'checked' : '' }} required>
                        <div class="px-2 py-2.5 rounded-lg border-2 border-slate-200 peer-checked:border-blue-500 peer-checked:bg-blue-50 hover:border-blue-300 transition-all flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined text-blue-600 text-xl">event_available</span>
                            <div class="text-xs font-bold text-slate-700 peer-checked:text-blue-700">Izin</div>
                        </div>
                    </label>
                    {{-- Sakit --}}
                    <label class="cursor-pointer relative">
                        <input type="radio" name="jenis" value="sakit" class="peer sr-only" {{ old('jenis') == 'sakit' ? 'checked' : '' }}>
                        <div class="px-2 py-2.5 rounded-lg border-2 border-slate-200 peer-checked:border-red-500 peer-checked:bg-red-50 hover:border-red-300 transition-all flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined text-red-600 text-xl">sick</span>
                            <div class="text-xs font-bold text-slate-700 peer-checked:text-red-700">Sakit</div>
                        </div>
                    </label>
                    {{-- Cuti --}}
                    <label class="cursor-pointer relative">
                        <input type="radio" name="jenis" value="cuti" class="peer sr-only" {{ old('jenis') == 'cuti' ? 'checked' : '' }}>
                        <div class="px-2 py-2.5 rounded-lg border-2 border-slate-200 peer-checked:border-purple-500 peer-checked:bg-purple-50 hover:border-purple-300 transition-all flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined text-purple-600 text-xl">beach_access</span>
                            <div class="text-xs font-bold text-slate-700 peer-checked:text-purple-700">Cuti</div>
                        </div>
                    </label>
                </div>
                @error('jenis')<p class="text-red-500 text-[11px] mt-1 font-medium">{{ $message }}</p>@enderror
            </div>

            {{-- 2. Tanggal --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[12px] font-bold text-slate-700 mb-1">Tanggal Mulai <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai') }}" required min="{{ now()->toDateString() }}"
                        class="w-full h-9 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none font-medium text-slate-800 text-sm">
                    @error('tanggal_mulai')<p class="text-red-500 text-[11px] mt-1 font-medium">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-[12px] font-bold text-slate-700 mb-1">Tanggal Selesai <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai') }}" required min="{{ now()->toDateString() }}"
                        class="w-full h-9 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none font-medium text-slate-800 text-sm">
                    @error('tanggal_selesai')<p class="text-red-500 text-[11px] mt-1 font-medium">{{ $message }}</p>@enderror
                </div>
            </div>

            {{-- 3. Alasan --}}
            <div class="flex-1 flex flex-col">
                <label class="block text-[12px] font-bold text-slate-700 mb-1">Alasan Pengajuan <span class="text-red-500">*</span></label>
                <textarea name="alasan" required minlength="10" maxlength="1000"
                    class="w-full flex-1 min-h-[80px] px-3 py-2 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none font-medium text-slate-800 text-sm resize-none"
                    placeholder="Jelaskan alasan pengajuan Anda (min. 10 karakter)...">{{ old('alasan') }}</textarea>
                @error('alasan')<p class="text-red-500 text-[11px] mt-1 font-medium">{{ $message }}</p>@enderror
            </div>

            {{-- 4. Lampiran --}}
            <div class="bg-slate-50 border border-slate-200 rounded-lg p-3 shrink-0">
                <label class="block text-[12px] font-bold text-slate-700 mb-1">
                    Bukti Lampiran <span id="lampiran-required" class="text-red-500 hidden">*</span>
                </label>
                <input type="file" name="lampiran" id="lampiran-input" accept=".jpg,.jpeg,.png,.pdf"
                    class="w-full h-9 px-3 pt-1.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-[13px] text-slate-700 bg-white file:mr-3 file:py-1 file:px-3 file:rounded-md file:border-0 file:bg-[#0b5e35] file:text-white file:font-bold file:text-[10px] hover:file:bg-[#063826] cursor-pointer">
                <p id="lampiran-hint" class="text-[10px] text-slate-500 mt-1">Untuk <strong>izin</strong> tidak perlu lampiran. Untuk <strong>sakit</strong> wajib melampirkan surat dokter.</p>
                @error('lampiran')<p class="text-red-500 text-[11px] mt-1 font-medium">{{ $message }}</p>@enderror
            </div>

        </div>

        {{-- Tombol Aksi (Selalu di Bawah) --}}
        <div class="px-4 py-3 bg-slate-50 border-t border-slate-200 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2 sm:gap-3">
            <a href="{{ route('karyawan.pengajuan.index') }}" class="w-full sm:w-auto justify-center px-5 py-2.5 rounded-lg bg-white border border-slate-300 text-slate-700 font-bold text-sm hover:bg-slate-100 transition-colors">
                Batal
            </a>
            <button type="submit" class="w-full sm:w-auto justify-center px-6 py-2.5 rounded-lg bg-[#0b5e35] hover:bg-[#063826] text-white font-bold text-[13px] shadow-sm transition-colors flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[16px]">send</span> Kirim Pengajuan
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
                hint.innerHTML = 'Untuk <strong>cuti</strong> lampiran opsional.';
            } else {
                hint.innerHTML = 'Untuk <strong>izin</strong> tidak perlu lampiran.';
            }
        }
    }

    radios.forEach(r => r.addEventListener('change', updateLampiranUI));
    updateLampiranUI();
</script>
@endpush