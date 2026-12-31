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
    <div class="rounded-xl border border-slate-200 bg-white shadow-sm overflow-hidden">
        <div class="px-4 py-3 border-b border-slate-200 bg-slate-50/50 flex items-center justify-between">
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
            <p class="ui-table-hint px-3 pt-3 sm:hidden"><span class="material-symbols-outlined text-base" aria-hidden="true">swipe</span> Geser tabel ke samping untuk melihat semua kolom</p>
            <div class="ui-table-scroll overflow-x-auto" role="region" aria-label="Tabel riwayat pengajuan. Geser secara horizontal untuk melihat semua kolom." tabindex="0">
                <table class="ui-data-table w-full min-w-[780px] text-sm text-left">
                    <thead class="[&_tr]:border-b">
                        <tr class="border-b border-slate-200 bg-slate-50/50">
                            <th class="h-11 px-4 text-left font-medium text-slate-500">
                                <a href="{{ request()->fullUrlWithQuery(['sort' => 'jenis', 'direction' => request('sort') === 'jenis' && request('direction', 'desc') === 'asc' ? 'desc' : 'asc', 'page' => 1]) }}" class="inline-flex items-center gap-1.5 hover:text-slate-800 transition-colors">
                                    Jenis Pengajuan
                                    <span class="material-symbols-outlined text-[15px] {{ request('sort', 'tanggal_mulai') === 'jenis' ? 'text-emerald-700' : 'text-slate-300' }}">{{ request('sort', 'tanggal_mulai') === 'jenis' ? (request('direction', 'desc') === 'asc' ? 'arrow_upward' : 'arrow_downward') : 'unfold_more' }}</span>
                                </a>
                            </th>
                            <th class="h-11 px-4 text-left font-medium text-slate-500">
                                <a href="{{ request()->fullUrlWithQuery(['sort' => 'durasi', 'direction' => request('sort') === 'durasi' && request('direction', 'desc') === 'asc' ? 'desc' : 'asc', 'page' => 1]) }}" class="inline-flex items-center gap-1.5 hover:text-slate-800 transition-colors">
                                    Durasi
                                    <span class="material-symbols-outlined text-[15px] {{ request('sort', 'tanggal_mulai') === 'durasi' ? 'text-emerald-700' : 'text-slate-300' }}">{{ request('sort', 'tanggal_mulai') === 'durasi' ? (request('direction', 'desc') === 'asc' ? 'arrow_upward' : 'arrow_downward') : 'unfold_more' }}</span>
                                </a>
                            </th>
                            <th class="h-11 px-4 text-left font-medium text-slate-500">
                                <a href="{{ request()->fullUrlWithQuery(['sort' => 'tanggal_mulai', 'direction' => request('sort') === 'tanggal_mulai' && request('direction', 'desc') === 'asc' ? 'desc' : 'asc', 'page' => 1]) }}" class="inline-flex items-center gap-1.5 hover:text-slate-800 transition-colors">
                                    Tanggal Mulai
                                    <span class="material-symbols-outlined text-[15px] {{ request('sort', 'tanggal_mulai') === 'tanggal_mulai' ? 'text-emerald-700' : 'text-slate-300' }}">{{ request('sort', 'tanggal_mulai') === 'tanggal_mulai' ? (request('direction', 'desc') === 'asc' ? 'arrow_upward' : 'arrow_downward') : 'unfold_more' }}</span>
                                </a>
                            </th>
                            <th class="h-11 px-4 text-left font-medium text-slate-500">
                                <a href="{{ request()->fullUrlWithQuery(['sort' => 'tanggal_selesai', 'direction' => request('sort') === 'tanggal_selesai' && request('direction', 'desc') === 'asc' ? 'desc' : 'asc', 'page' => 1]) }}" class="inline-flex items-center gap-1.5 hover:text-slate-800 transition-colors">
                                    Tanggal Selesai
                                    <span class="material-symbols-outlined text-[15px] {{ request('sort', 'tanggal_mulai') === 'tanggal_selesai' ? 'text-emerald-700' : 'text-slate-300' }}">{{ request('sort', 'tanggal_mulai') === 'tanggal_selesai' ? (request('direction', 'desc') === 'asc' ? 'arrow_upward' : 'arrow_downward') : 'unfold_more' }}</span>
                                </a>
                            </th>
                            <th class="h-11 px-4 text-left font-medium text-slate-500">
                                <a href="{{ request()->fullUrlWithQuery(['sort' => 'status', 'direction' => request('sort') === 'status' && request('direction', 'desc') === 'asc' ? 'desc' : 'asc', 'page' => 1]) }}" class="inline-flex items-center gap-1.5 hover:text-slate-800 transition-colors">
                                    Status
                                    <span class="material-symbols-outlined text-[15px] {{ request('sort', 'tanggal_mulai') === 'status' ? 'text-emerald-700' : 'text-slate-300' }}">{{ request('sort', 'tanggal_mulai') === 'status' ? (request('direction', 'desc') === 'asc' ? 'arrow_upward' : 'arrow_downward') : 'unfold_more' }}</span>
                                </a>
                            </th>
                            <th class="h-11 px-4 text-center font-medium text-slate-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($pengajuans as $p)
                            @php($badgeJenis = $p->badge_jenis)
                            @php($badgeStatus = $p->badge_status)
                            <tr class="border-b border-slate-200 hover:bg-slate-50 transition-colors">
                                <td class="p-4">
                                    <div class="flex items-center gap-2.5">
                                        <span class="font-semibold text-slate-800">{{ $badgeJenis['label'] }}</span>
                                    </div>
                                </td>
                                <td class="p-4 text-slate-600 font-medium">{{ $p->durasi_hari }} hari</td>
                                <td class="p-4 text-slate-700 font-medium">{{ $p->tanggal_mulai->translatedFormat('d M Y') }}</td>
                                <td class="p-4 text-slate-700 font-medium">{{ $p->tanggal_selesai->translatedFormat('d M Y') }}</td>
                                <td class="p-4"><span class="inline-flex px-2.5 py-1 text-[10px] uppercase tracking-wider font-bold rounded-full border {{ $badgeStatus['class'] }}">{{ $badgeStatus['label'] }}</span></td>
                                <td class="p-4">
                                    <div class="flex items-center justify-center gap-3 whitespace-nowrap">
                                        <a href="{{ route('karyawan.pengajuan.show', $p->id) }}" class="text-blue-600 hover:text-blue-800 font-semibold hover:underline transition-colors text-sm">Detail</a>
                                        @if($p->status === 'menunggu')
                                            <a href="{{ route('karyawan.pengajuan.edit', $p->id) }}" class="text-amber-600 hover:text-amber-800 font-semibold hover:underline transition-colors text-sm">Edit</a>
                                            <form method="POST" action="{{ route('karyawan.pengajuan.destroy', $p->id) }}" data-confirm="Batalkan pengajuan ini? Data pengajuan dan lampirannya akan dihapus." data-confirm-type="danger" data-confirm-title="Batalkan Pengajuan" data-confirm-text="Ya, Batalkan">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-800 font-semibold hover:underline transition-colors text-sm">Batalkan</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-5 py-4 border-t border-slate-200 bg-slate-50/50 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <p class="text-xs text-slate-500 font-medium">Menampilkan <span class="font-bold text-slate-800">{{ $pengajuans->firstItem() ?? 0 }}</span>–<span class="font-bold text-slate-800">{{ $pengajuans->lastItem() ?? 0 }}</span> dari <span class="font-bold text-slate-800">{{ $pengajuans->total() }}</span> data</p>
                <div>{{ $pengajuans->onEachSide(1)->links() }}</div>
            </div>
        @endif
    </div>
</div>
@endsection