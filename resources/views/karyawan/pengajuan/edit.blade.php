@extends('layouts.karyawan')

@section('title', 'Edit Pengajuan - Portal Karyawan')
@section('header_title', 'Edit Pengajuan')
@section('header_subtitle', 'Ubah pengajuan sebelum diproses oleh HR.')
@section('header_actions')
    <a href="{{ route('karyawan.pengajuan.index') }}" class="inline-flex min-h-10 w-full items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-emerald-200 hover:bg-emerald-50 hover:text-emerald-800 sm:w-auto"><span class="material-symbols-outlined text-lg">arrow_back</span>Kembali ke pengajuan</a>
@endsection

@push('styles')
<style>
    /* Form panjang harus dapat discroll pada layar ponsel. */
    body.form-page { overflow-x: hidden; }
    /* Memastikan textarea tidak bisa di-resize manual agar layout tidak rusak */
    textarea { resize: none; }
</style>
@endpush

@section('content')
<script>document.body.classList.add('form-page');</script>

{{-- Container Utama --}}
<div class="w-full max-w-[1400px] mx-auto flex min-h-[calc(100vh-190px)] flex-col gap-4 pb-6">

    {{-- Form Utama --}}
    <form action="{{ route('karyawan.pengajuan.update', $pengajuan->id) }}" method="POST" enctype="multipart/form-data" 
          class="bg-white rounded-xl shadow-sm border border-slate-200 flex flex-1 flex-col min-h-0">
        @csrf
        @method('PUT')

        {{-- Area Grid Utama (Kiri & Kanan) --}}
        <div class="flex-1 p-4 sm:p-6 lg:p-7 grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-7 items-stretch">
            
            {{-- KOLOM KIRI (5 Kolom) --}}
            <div class="lg:col-span-5 flex flex-col gap-4">
                {{-- 1. Pilih Jenis Pengajuan --}}
                <div>
                    <label class="block text-[11px] font-bold text-slate-700 mb-1.5 uppercase tracking-wider">Jenis Pengajuan <span class="text-red-500">*</span></label>
                    <div class="grid grid-cols-3 gap-2">
                        <label class="cursor-pointer relative">
                            <input type="radio" name="jenis" value="izin" class="peer sr-only" {{ old('jenis', $pengajuan->jenis) == 'izin' ? 'checked' : '' }} required>
                            <div class="px-2 py-3 rounded-lg border-2 border-slate-200 peer-checked:border-blue-500 peer-checked:bg-blue-50 hover:border-blue-300 transition-all flex flex-col items-center justify-center text-center gap-1">
                                <span class="material-symbols-outlined text-blue-600 text-[22px]">event_available</span>
                                <div class="text-[12px] font-bold text-slate-700 peer-checked:text-blue-700">Izin</div>
                            </div>
                        </label>
                        <label class="cursor-pointer relative">
                            <input type="radio" name="jenis" value="sakit" class="peer sr-only" {{ old('jenis', $pengajuan->jenis) == 'sakit' ? 'checked' : '' }}>
                            <div class="px-2 py-3 rounded-lg border-2 border-slate-200 peer-checked:border-red-500 peer-checked:bg-red-50 hover:border-red-300 transition-all flex flex-col items-center justify-center text-center gap-1">
                                <span class="material-symbols-outlined text-red-600 text-[22px]">sick</span>
                                <div class="text-[12px] font-bold text-slate-700 peer-checked:text-red-700">Sakit</div>
                            </div>
                        </label>
                        <label class="cursor-pointer relative">
                            <input type="radio" name="jenis" value="cuti" class="peer sr-only" {{ old('jenis', $pengajuan->jenis) == 'cuti' ? 'checked' : '' }}>
                            <div class="px-2 py-3 rounded-lg border-2 border-slate-200 peer-checked:border-purple-500 peer-checked:bg-purple-50 hover:border-purple-300 transition-all flex flex-col items-center justify-center text-center gap-1">
                                <span class="material-symbols-outlined text-purple-600 text-[22px]">beach_access</span>
                                <div class="text-[12px] font-bold text-slate-700 peer-checked:text-purple-700">Cuti</div>
                            </div>
                        </label>
                    </div>
                    @error('jenis')<p class="text-red-500 text-[10px] mt-1 font-medium">{{ $message }}</p>@enderror
                </div>

                {{-- 2. Tanggal --}}
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1 uppercase tracking-wider">Tanggal Mulai <span class="text-red-500">*</span></label>
                        <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai', $pengajuan->tanggal_mulai->format('Y-m-d')) }}" required min="{{ now()->toDateString() }}"
                            class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none font-medium text-slate-800 text-xs">
                        @error('tanggal_mulai')<p class="text-red-500 text-[10px] mt-1 font-medium">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1 uppercase tracking-wider">Tanggal Selesai <span class="text-red-500">*</span></label>
                        <input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai', $pengajuan->tanggal_selesai->format('Y-m-d')) }}" required min="{{ now()->toDateString() }}"
                            class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none font-medium text-slate-800 text-xs">
                        @error('tanggal_selesai')<p class="text-red-500 text-[10px] mt-1 font-medium">{{ $message }}</p>@enderror
                    </div>
                </div>

                {{-- Panel Informasi: disamakan dengan halaman Tambah Pengajuan --}}
                <div class="hidden lg:block mt-auto rounded-xl border border-blue-200 bg-blue-50 p-4">
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-blue-600 text-xl">info</span>
                        <div>
                            <p class="text-sm font-bold text-blue-900">Informasi Pengajuan</p>
                            <p class="mt-1 text-xs leading-relaxed text-blue-700">Pastikan jenis pengajuan dan rentang tanggal sudah benar. Untuk pengajuan sakit, lampiran surat dokter wajib disertakan. Periksa kembali alasan sebelum menyimpan perubahan.</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- KOLOM KANAN (7 Kolom) - Dibagi 2 (Alasan & Bukti) --}}
            <div class="lg:col-span-7 flex min-h-0 flex-col">
                <div class="grid flex-1 grid-cols-1 md:grid-cols-2 items-stretch gap-4">
                    
                    {{-- Bagian Alasan --}}
                    <div class="flex flex-col h-full">
                        <label class="block text-[11px] font-bold text-slate-700 mb-1.5 uppercase tracking-wider">Alasan Pengajuan <span class="text-red-500">*</span></label>
                        <textarea name="alasan" required minlength="10" maxlength="1000"
                            class="w-full flex-1 min-h-[320px] box-border px-4 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none font-medium text-slate-800 text-sm leading-relaxed"
                            placeholder="Jelaskan alasan pengajuan Anda secara detail (min. 10 karakter)...">{{ old('alasan', $pengajuan->alasan) }}</textarea>
                        @error('alasan')<p class="text-red-500 text-[10px] mt-1 font-medium">{{ $message }}</p>@enderror
                    </div>

                    {{-- Bagian Bukti Lampiran & Preview --}}
                    <div class="flex flex-col h-full">
                        <label class="block text-[11px] font-bold text-slate-700 mb-1.5 uppercase tracking-wider">
                            Bukti Lampiran <span id="lampiran-required" class="text-red-500 hidden">*</span>
                        </label>
                        
                        {{-- Input File --}}
                        <input type="file" name="lampiran" id="lampiran-input" accept=".jpg,.jpeg,.png,.pdf"
                            class="w-full h-10 px-2 pt-1.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-[11px] text-slate-700 bg-white file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:bg-[#0b5e35] file:text-white file:font-bold file:text-[10px] hover:file:bg-[#063826] cursor-pointer shrink-0">
                        
                        {{-- Kotak Preview (Mengisi sisa ruang) --}}
                        <div id="preview-container" class="mt-3 flex-1 min-h-[260px] box-border w-full border-2 border-dashed border-slate-300 rounded-lg bg-slate-50 flex flex-col items-center justify-center overflow-hidden relative">
                            {{-- Default Placeholder --}}
                            <div class="text-slate-400 text-center flex flex-col items-center gap-1 p-4">
                                <span class="material-symbols-outlined text-4xl">upload_file</span>
                                <span class="text-[11px] font-medium">Belum ada file baru dipilih</span>
                            </div>
                        </div>
                        <p id="lampiran-hint" class="text-[10px] text-slate-500 mt-2 shrink-0">Kosongkan jika lampiran tidak diganti. Format: JPG, PNG, PDF (Maks 5MB).</p>
                        @if($pengajuan->lampiran_url)
                            <a href="{{ $pengajuan->lampiran_url }}" target="_blank" rel="noopener" class="mt-1 inline-flex text-[10px] font-semibold text-blue-600 hover:underline">Lihat lampiran saat ini</a>
                        @endif
                        @error('lampiran')<p class="text-red-500 text-[10px] mt-1 font-medium">{{ $message }}</p>@enderror
                    </div>

                </div>
            </div>

        </div>

        {{-- FOOTER: Tombol Aksi --}}
        <div class="px-4 sm:px-5 py-3 bg-slate-50 border-t border-slate-200 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2 shrink-0">
            <a href="{{ route('karyawan.pengajuan.index') }}" class="inline-flex min-h-10 w-full sm:w-auto items-center justify-center text-center px-5 py-2 rounded-lg bg-white border border-slate-300 text-slate-700 font-bold text-[12px] leading-none hover:bg-slate-100 transition-colors">
                Batal
            </a>
            <button type="submit" class="w-full sm:w-auto justify-center px-6 py-2 rounded-lg bg-[#0b5e35] hover:bg-[#063826] text-white font-bold text-[12px] shadow-sm transition-colors flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[16px]">send</span> Simpan Perubahan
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
    const previewBox    = document.getElementById('preview-container');

    // 1. Update UI Form berdasarkan jenis yang dipilih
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

    // 2. Tampilkan Preview File
    lampiranInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        previewBox.innerHTML = ''; // Kosongkan preview sebelumnya

        if (!file) {
            // Kembalikan ke placeholder default jika user membatalkan pilihan
            previewBox.innerHTML = `
                <div class="text-slate-400 text-center flex flex-col items-center gap-1 p-4">
                    <span class="material-symbols-outlined text-4xl">upload_file</span>
                    <span class="text-[11px] font-medium">Belum ada file dipilih</span>
                </div>
            `;
            return;
        }

        const fileType = file.type;
        const reader = new FileReader();

        if (fileType.startsWith('image/')) {
            // Jika Gambar
            reader.onload = function(e) {
                previewBox.innerHTML = `<img src="${e.target.result}" class="w-full h-full object-contain bg-slate-800 p-1">`;
            }
            reader.readAsDataURL(file);
        } else if (fileType === 'application/pdf') {
            // Jika PDF
            previewBox.innerHTML = `
                <div class="flex flex-col items-center justify-center h-full w-full bg-red-50 text-red-600 p-4">
                    <span class="material-symbols-outlined text-5xl mb-2">picture_as_pdf</span>
                    <span class="text-[11px] font-bold text-center w-full truncate px-2">${file.name}</span>
                    <span class="text-[9px] text-slate-500 mt-1">Dokumen PDF Terpilih</span>
                </div>
            `;
        } else {
            previewBox.innerHTML = `<div class="text-slate-500 text-xs text-center">File tidak didukung.</div>`;
        }
    });
</script>
@endpush