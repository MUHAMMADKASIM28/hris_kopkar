@extends('layouts.hr')

@section('title', 'Detail Pengajuan - HRIS')
@section('header_title', 'Pengajuan')
@section('header_subtitle', 'Detail & Approval')

@section('content')

@php
    $badgeStatus = $pengajuan->badge_status;
    $jenis = strtolower($pengajuan->jenis);
    $icon = 'event_note';
    $colorClass = 'text-blue-700 bg-blue-50 border-blue-200';
    
    if ($jenis === 'sakit') {
        $icon = 'medical_services';
        $colorClass = 'text-red-700 bg-red-50 border-red-200';
    } elseif ($jenis === 'cuti') {
        $icon = 'beach_access';
        $colorClass = 'text-amber-700 bg-amber-50 border-amber-200';
    }
@endphp

{{-- Container Utama --}}
<div class="w-full flex flex-col gap-3">

    {{-- AREA ATAS: Grid 12 Kolom --}}
    {{-- items-stretch memastikan kartu kiri dan kanan tingginya sama --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-3 items-stretch">

        {{-- KIRI (8) - Info Pengajuan --}}
        <div class="lg:col-span-8 flex flex-col">
            {{-- Tambahkan flex flex-col h-full agar isi kartu bisa memanjang ke bawah --}}
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 flex flex-col h-full overflow-hidden">
                
                {{-- Header Card --}}
                <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between bg-slate-50/50 shrink-0">
                    <div class="flex items-center gap-3">
                        <a href="{{ route('hr.pengajuan.index') }}" class="inline-flex items-center justify-center w-7 h-7 rounded-md bg-white border border-slate-200 text-slate-500 hover:text-[#0b5e35] hover:border-[#0b5e35] shadow-sm transition-all" title="Kembali">
                            <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                        </a>
                        <h2 class="font-['Plus_Jakarta_Sans'] font-bold text-slate-800 text-sm">Informasi Pengajuan</h2>
                    </div>
                    <span class="px-2.5 py-0.5 text-[10px] uppercase tracking-wider font-bold rounded-full border {{ $badgeStatus['class'] }}">
                        {{ $badgeStatus['label'] }}
                    </span>
                </div>

                {{-- p-4 flex-1 flex flex-col agar konten mengisi sisa tinggi kartu --}}
                <div class="p-4 flex-1 flex flex-col gap-4">
                    
                    {{-- JENIS PENGAJUAN --}}
                    <div class="flex items-center gap-2 shrink-0">
                        <span class="text-[10px] text-slate-500 font-bold uppercase tracking-wider">Jenis Pengajuan:</span>
                        <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md border {{ $colorClass }}">
                            <span class="material-symbols-outlined text-[14px]">{{ $icon }}</span>
                            <span class="text-xs font-bold capitalize">{{ $pengajuan->jenis }}</span>
                        </div>
                    </div>

                    {{-- Tanggal & Durasi --}}
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 border-t border-slate-100 pt-3 shrink-0">
                        <div>
                            <div class="text-[10px] text-slate-500 font-bold uppercase tracking-wider mb-1">Mulai</div>
                            <div class="text-sm font-bold text-slate-800">{{ $pengajuan->tanggal_mulai->translatedFormat('d M Y') }}</div>
                        </div>
                        <div>
                            <div class="text-[10px] text-slate-500 font-bold uppercase tracking-wider mb-1">Selesai</div>
                            <div class="text-sm font-bold text-slate-800">{{ $pengajuan->tanggal_selesai->translatedFormat('d M Y') }}</div>
                        </div>
                        <div>
                            <div class="text-[10px] text-slate-500 font-bold uppercase tracking-wider mb-1">Durasi</div>
                            <div class="inline-flex items-center gap-1 text-sm font-bold text-slate-800">
                                <span class="material-symbols-outlined text-[16px] text-slate-400">hourglass_empty</span>
                                {{ $pengajuan->durasi_hari }} Hari
                            </div>
                        </div>
                    </div>

                    {{-- BUKTI LAMPIRAN (Hanya muncul jika ada isinya) --}}
                    @if($pengajuan->lampiran_url)
                        <div class="flex items-center gap-3 shrink-0 pt-1">
                            <span class="text-[10px] text-slate-500 font-bold uppercase tracking-wider">Bukti Lampiran:</span>
                            <a href="{{ $pengajuan->lampiran_url }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-50 hover:bg-emerald-50 border border-slate-200 hover:border-emerald-300 text-slate-700 hover:text-[#0b5e35] transition-colors group">
                                <span class="material-symbols-outlined text-[16px] text-slate-400 group-hover:text-[#0b5e35]">attach_file</span>
                                <span class="text-xs font-bold">Lihat Lampiran</span>
                                <span class="material-symbols-outlined text-[14px] text-slate-400 group-hover:text-[#0b5e35]">open_in_new</span>
                            </a>
                        </div>
                    @endif

                    {{-- Alasan Pengajuan (Memanjang ke bawah mengisi ruang kosong) --}}
                    {{-- flex-1 flex flex-col membuat kotak ini mengambil sisa tinggi yang tersedia --}}
                    <div class="mt-1 flex-1 flex flex-col">
                        <div class="text-[10px] text-slate-500 font-bold uppercase tracking-wider mb-2 shrink-0">Alasan Pengajuan</div>
                        <div class="bg-slate-50 border border-slate-200 rounded-lg p-3 text-sm text-slate-700 leading-relaxed whitespace-pre-line flex-1">
                            {{ $pengajuan->alasan }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- KANAN (4) - Info Karyawan --}}
        <div class="lg:col-span-4 flex flex-col">
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 h-full">
                <h3 class="font-bold text-slate-800 text-sm mb-4 border-b border-slate-100 pb-2">Informasi Karyawan</h3>
                
                <div class="flex flex-col items-center text-center gap-3 mb-5">
                    <div class="w-16 h-16 rounded-full bg-emerald-100 flex items-center justify-center text-[#0b5e35] font-bold text-2xl border-2 border-emerald-50 shrink-0">
                        {{ strtoupper(substr($pengajuan->karyawan->nama_lengkap ?? '?', 0, 1)) }}
                    </div>
                    <div>
                        <div class="font-bold text-slate-800 text-base">{{ $pengajuan->karyawan->nama_lengkap ?? '-' }}</div>
                        <div class="text-[11px] font-mono text-slate-500 bg-slate-100 px-2 py-0.5 rounded mt-1 inline-block">{{ $pengajuan->karyawan->nik ?? '-' }}</div>
                    </div>
                </div>

                <div class="flex flex-col gap-3 text-xs">
                    <div class="flex items-start gap-2">
                        <span class="material-symbols-outlined text-slate-400 text-[16px] mt-0.5">corporate_fare</span>
                        <div>
                            <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Unit Kerja</div>
                            <div class="font-medium text-slate-800">{{ $pengajuan->karyawan->unitKerja->nama_unit ?? '-' }}</div>
                        </div>
                    </div>
                    <div class="flex items-start gap-2">
                        <span class="material-symbols-outlined text-slate-400 text-[16px] mt-0.5">work</span>
                        <div>
                            <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Posisi</div>
                            <div class="font-medium text-slate-800">{{ $pengajuan->karyawan->posisi->nama_posisi ?? '-' }}</div>
                        </div>
                    </div>
                    <div class="flex items-start gap-2">
                        <span class="material-symbols-outlined text-slate-400 text-[16px] mt-0.5">mail</span>
                        <div class="min-w-0">
                            <div class="text-[9px] font-bold text-slate-400 uppercase tracking-wider">Email</div>
                            <div class="font-medium text-slate-800 break-all">{{ $pengajuan->karyawan->email ?? '-' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- AREA BAWAH: Keputusan HR (Full Width) --}}
    <div class="bg-white rounded-xl shadow-sm border-2 border-[#0b5e35] overflow-hidden shrink-0">
        <div class="px-4 py-2 border-b border-slate-100 bg-emerald-50/30 flex items-center gap-2">
            <span class="material-symbols-outlined text-[#0b5e35] text-[18px]">gavel</span>
            <h3 class="font-bold text-slate-800 text-sm">Keputusan HR</h3>
        </div>
        
        <div class="p-4">
            @if($pengajuan->status === 'menunggu' && Auth::user()->role === 'hr')
                <div class="flex flex-col sm:flex-row gap-4">
                    
                    {{-- Form Setujui --}}
                    <form method="POST" action="{{ route('hr.pengajuan.approve', $pengajuan->id) }}" 
                        data-confirm="Apakah Anda yakin ingin menyetujui pengajuan ini?"
                        data-confirm-type="success"
                        data-confirm-title="Setujui Pengajuan"
                        data-confirm-text="Ya, Setujui"
                        class="flex-1 flex flex-col gap-1.5 bg-emerald-50/50 p-3 rounded-lg border border-emerald-100">
                        @csrf
                        <label class="block text-[10px] font-bold text-emerald-800">Catatan Persetujuan (Opsional)</label>
                        <div class="flex flex-col sm:flex-row gap-2">
                            <input type="text" name="catatan_hr" maxlength="500" class="w-full min-w-0 flex-1 h-10 sm:h-8 px-2.5 rounded-lg border border-emerald-200 focus:ring-2 focus:ring-emerald-500 outline-none text-xs" placeholder="Contoh: Disetujui, semoga lekas sembuh.">
                            
                            {{-- Tombol submit tanpa onclick --}}
                            <button type="submit" class="w-full sm:w-auto shrink-0 h-10 sm:h-8 px-4 flex items-center justify-center gap-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition-colors shadow-sm">
                                <span class="material-symbols-outlined text-[16px]">check_circle</span> Setujui
                            </button>
                        </div>
                    </form>

                    {{-- Form Tolak --}}
                    <form method="POST" action="{{ route('hr.pengajuan.reject', $pengajuan->id) }}" 
                        data-confirm="Apakah Anda yakin ingin menolak pengajuan ini?"
                        data-confirm-type="danger"
                        data-confirm-title="Tolak Pengajuan"
                        data-confirm-text="Ya, Tolak"
                        class="flex-1 flex flex-col gap-1.5 bg-red-50/50 p-3 rounded-lg border border-red-100">   
                        @csrf
                        <label class="block text-[10px] font-bold text-red-800">Alasan Penolakan <span class="text-red-500">*</span></label>
                        <div class="flex gap-2">
                            <input type="text" name="catatan_hr" maxlength="500" required class="flex-1 h-8 px-2.5 rounded-lg border border-red-200 focus:ring-2 focus:ring-red-500 outline-none text-xs" placeholder="Contoh: Tanggal bentrok dengan shift.">
                            
                            {{-- Tombol submit tanpa onclick --}}
                            <button type="submit" class="shrink-0 h-8 px-4 flex items-center justify-center gap-1.5 rounded-lg bg-white border-2 border-red-500 text-red-600 hover:bg-red-100 font-bold text-xs transition-colors shadow-sm">
                                <span class="material-symbols-outlined text-[16px]">cancel</span> Tolak
                            </button>
                        </div>
                    </form>

                </div>
            @elseif($pengajuan->status === 'menunggu')
                <div class="text-center py-3 flex items-center justify-center gap-2 bg-blue-50 rounded-lg border border-blue-200">
                    <span class="material-symbols-outlined text-xl text-blue-500">visibility</span>
                    <p class="text-sm text-blue-800 font-medium">Pengajuan menunggu keputusan Admin HR. Hanya akun Admin HR yang dapat menyetujui atau menolak.</p>
                </div>
            @else
                <div class="text-center py-3 flex items-center justify-center gap-2 bg-slate-50 rounded-lg border border-slate-200">
                    <span class="material-symbols-outlined text-xl text-slate-400">task_alt</span>
                    <p class="text-sm text-slate-600 font-medium">Pengajuan ini telah selesai diproses pada {{ $pengajuan->approved_at ? $pengajuan->approved_at->translatedFormat('d M Y, H:i') : '-' }}.</p>
                </div>
            @endif
        </div>
    </div>
</div>

@endsection