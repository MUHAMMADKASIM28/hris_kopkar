@extends('layouts.karyawan')

@section('title', 'Riwayat Pengajuan - Portal Karyawan')
@section('header_title', 'Riwayat Pengajuan')
@section('header_subtitle', 'Pantau status izin, sakit, dan cuti Anda.')

@section('header_actions')
    <a href="{{ route('karyawan.pengajuan.create') }}" class="inline-flex min-h-10 items-center justify-center gap-1.5 rounded-xl bg-[#0b5e35] px-4 py-2 text-sm font-bold text-white shadow-sm transition-colors hover:bg-[#004424]">
        <span class="material-symbols-outlined text-[18px]">add</span> Buat Pengajuan
    </a>
@endsection


@section('content')
<div class="w-full flex flex-col gap-4 pb-10">

    {{-- Filter & Statistik --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4">
        <form method="GET" class="flex flex-wrap items-end gap-3">
            
            <div class="flex-1 min-w-[200px]">
                <label class="block text-[11px] font-bold text-slate-600 mb-1 uppercase tracking-wider">Jenis</label>
                <x-select 
                    name="jenis" 
                    placeholder="Semua Jenis" 
                    :value="$filterJenis" 
                    :options="['izin' => 'Izin', 'sakit' => 'Sakit', 'cuti' => 'Cuti']" 
                />
            </div>

            <div class="flex-1 min-w-[200px]">
                <label class="block text-[11px] font-bold text-slate-600 mb-1 uppercase tracking-wider">Status</label>
                <x-select 
                    name="status" 
                    placeholder="Semua Status" 
                    :value="$filterStatus" 
                    :options="['menunggu' => 'Menunggu', 'disetujui' => 'Disetujui', 'ditolak' => 'Ditolak']" 
                />
            </div>

            <button type="submit" class="h-10 px-5 rounded-lg bg-[#0b5e35] hover:bg-[#063826] text-white text-sm font-bold transition-colors shadow-sm">
                Filter
            </button>

            @if($filterJenis || $filterStatus)
                <a href="{{ route('karyawan.pengajuan.index') }}" class="h-10 px-4 inline-flex items-center gap-1.5 rounded-lg text-sm font-bold text-white bg-red-500 hover:bg-red-600 shadow-sm transition-colors">
                    <span class="material-symbols-outlined text-[16px]">close</span> Reset
                </a>
            @endif
        </form>

        {{-- Statistik Ringkas --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-4 pt-4 border-t border-slate-100">
            <div class="rounded-lg bg-slate-50 border border-slate-200 p-2 text-center">
                <div class="text-[10px] text-slate-500 font-bold uppercase tracking-wider">Total</div>
                <div class="text-lg font-bold text-slate-800">{{ $statistik['total'] }}</div>
            </div>
            <div class="rounded-lg bg-amber-50 border border-amber-200 p-2 text-center">
                <div class="text-[10px] text-amber-600 font-bold uppercase tracking-wider">Menunggu</div>
                <div class="text-lg font-bold text-amber-700">{{ $statistik['menunggu'] }}</div>
            </div>
            <div class="rounded-lg bg-emerald-50 border border-emerald-200 p-2 text-center">
                <div class="text-[10px] text-emerald-600 font-bold uppercase tracking-wider">Disetujui</div>
                <div class="text-lg font-bold text-emerald-700">{{ $statistik['disetujui'] }}</div>
            </div>
            <div class="rounded-lg bg-red-50 border border-red-200 p-2 text-center">
                <div class="text-[10px] text-red-600 font-bold uppercase tracking-wider">Ditolak</div>
                <div class="text-lg font-bold text-red-700">{{ $statistik['ditolak'] }}</div>
            </div>
        </div>
    </div>

    {{-- Daftar Pengajuan --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="px-4 py-3 border-b border-slate-100 bg-slate-50/70 flex items-center justify-between">
            <div>
                <h2 class="text-sm font-bold text-slate-800">Daftar Pengajuan</h2>
                <p class="text-xs text-slate-500 mt-0.5">Riwayat izin, sakit, dan cuti Anda.</p>
            </div>
            <span class="text-xs font-semibold text-slate-500">{{ $pengajuans->total() }} data</span>
        </div>
        @if($pengajuans->count() === 0)
            <div class="py-16 text-center">
                <div class="flex flex-col items-center justify-center text-slate-400">
                    <div class="w-16 h-16 rounded-full bg-slate-50 flex items-center justify-center mb-3 border border-slate-200">
                        <span class="material-symbols-outlined text-3xl text-slate-300">search_off</span>
                    </div>
                    <p class="text-sm font-bold text-slate-700">Tidak ada pengajuan</p>
                    <p class="text-xs mt-1 text-slate-500">Anda belum membuat pengajuan atau filter tidak cocok.</p>
                </div>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[680px] text-left">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr class="text-[10px] uppercase tracking-wider text-slate-500">
                            <th class="px-4 py-3 font-bold">Jenis Pengajuan</th>
                            <th class="px-4 py-3 font-bold">Periode</th>
                            <th class="px-4 py-3 font-bold">Durasi</th>
                            <th class="px-4 py-3 font-bold">Tanggal Diajukan</th>
                            <th class="px-4 py-3 font-bold">Status</th>
                            <th class="px-4 py-3 text-right font-bold">Detail</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($pengajuans as $p)
                            @php($badgeJenis = $p->badge_jenis)
                            @php($badgeStatus = $p->badge_status)
                            <tr class="text-sm hover:bg-slate-50/80 transition-colors">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2.5">
                                        <span class="material-symbols-outlined text-lg text-slate-500">{{ $p->jenis === 'izin' ? 'event_available' : ($p->jenis === 'sakit' ? 'sick' : 'beach_access') }}</span>
                                        <span class="font-semibold text-slate-800">{{ $badgeJenis['label'] }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-slate-700 font-medium">
                                    {{ $p->tanggal_mulai->translatedFormat('d M Y') }}
                                    @if(!$p->tanggal_mulai->equalTo($p->tanggal_selesai))
                                        <span class="text-slate-400 mx-1">—</span>{{ $p->tanggal_selesai->translatedFormat('d M Y') }}
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-slate-600">{{ $p->durasi_hari }} hari</td>
                                <td class="px-4 py-3 text-slate-600">{{ $p->created_at->translatedFormat('d M Y, H:i') }}</td>
                                <td class="px-4 py-3"><span class="inline-flex px-2.5 py-1 text-[10px] uppercase tracking-wider font-bold rounded-full border {{ $badgeStatus['class'] }}">{{ $badgeStatus['label'] }}</span></td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('karyawan.pengajuan.show', $p->id) }}" class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-bold text-slate-700 hover:border-emerald-300 hover:bg-emerald-50 hover:text-[#0b5e35] transition">
                                        Lihat detail <span class="material-symbols-outlined text-sm">chevron_right</span>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                {{ $pengajuans->links() }}
            </div>
        @endif
    </div>
</div>
@endsection