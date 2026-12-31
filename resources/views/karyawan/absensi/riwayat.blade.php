@extends('layouts.karyawan')

@section('title', 'Riwayat Absensi - Portal Karyawan')
@section('header_title', 'Riwayat Absensi')
@section('header_subtitle', 'Pantau kehadiran dan rekap absensi bulanan Anda.')

@section('header_actions')
    <form method="GET" action="{{ route('karyawan.absen.riwayat') }}" class="flex items-center">
        <label for="bulan-absensi" class="sr-only">Pilih bulan</label>
        <input id="bulan-absensi" type="month" name="bulan" value="{{ $bulan }}"
            onchange="this.form.submit()"
            class="h-10 px-4 rounded-lg border border-slate-300 bg-white shadow-sm hover:border-[#0b5e35] focus:ring-2 focus:ring-[#0b5e35] focus:border-[#0b5e35] outline-none text-sm font-bold text-slate-700 cursor-pointer transition-colors">
    </form>
@endsection


@push('styles')
<style>
    input[type="month"]::-webkit-calendar-picker-indicator {
        cursor: pointer;
        background-color: #dcfce7; 
        border-radius: 4px;
        padding: 3px;
        transition: all 0.2s;
    }
    input[type="month"]::-webkit-calendar-picker-indicator:hover {
        background-color: #bbf7d0; 
    }
</style>
@endpush

@section('content')

<div class="w-full flex flex-col gap-4 pb-10">

    {{-- STATISTIK (5 Kartu) --}}
    <div class="grid grid-cols-2 md:grid-cols-5 gap-3">
        <div class="col-span-2 md:col-span-1 rounded-xl bg-slate-50 border border-slate-200 p-3 shadow-sm text-center">
            <div class="text-[10px] text-slate-500 font-bold uppercase tracking-wider">Total Absen</div>
            <div class="text-xl font-bold text-slate-800 mt-1">{{ $statistik['total'] }}</div>
        </div>
        <div class="rounded-xl bg-emerald-50 border border-emerald-200 p-3 shadow-sm text-center">
            <div class="text-[10px] text-emerald-600 font-bold uppercase tracking-wider">Valid</div>
            <div class="text-xl font-bold text-emerald-700 mt-1">{{ $statistik['valid'] }}</div>
        </div>
        <div class="rounded-xl bg-amber-50 border border-amber-200 p-3 shadow-sm text-center">
            <div class="text-[10px] text-amber-600 font-bold uppercase tracking-wider">Luar Radius</div>
            <div class="text-xl font-bold text-amber-700 mt-1">{{ $statistik['luar_radius'] }}</div>
        </div>
        <div class="rounded-xl bg-orange-50 border border-orange-200 p-3 shadow-sm text-center">
            <div class="text-[10px] text-orange-600 font-bold uppercase tracking-wider">Terlambat</div>
            <div class="text-xl font-bold text-orange-700 mt-1">{{ $statistik['telat'] }}</div>
        </div>
        <div class="rounded-xl bg-purple-50 border border-purple-200 p-3 shadow-sm text-center">
            <div class="text-[10px] text-purple-600 font-bold uppercase tracking-wider">Lembur</div>
            <div class="text-xl font-bold text-purple-700 mt-1">{{ $statistik['lembur'] }}</div>
        </div>
    </div>

    {{-- TABEL RIWAYAT --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        @if($riwayat->count() === 0)
            {{-- Empty State --}}
            <div class="py-16 text-center">
                <div class="flex flex-col items-center justify-center text-slate-400">
                    <div class="w-16 h-16 rounded-full bg-slate-50 flex items-center justify-center mb-3 border border-slate-200">
                        <span class="material-symbols-outlined text-3xl text-slate-300">search_off</span>
                    </div>
                    <p class="text-sm font-bold text-slate-700">Data tidak ditemukan</p>
                    <p class="text-xs mt-1 text-slate-500">Tidak ada absensi pada bulan ini.</p>
                </div>
            </div>
        @else
            <p class="ui-table-hint px-3 pt-3 sm:hidden"><span class="material-symbols-outlined text-base" aria-hidden="true">swipe</span> Geser tabel ke samping untuk melihat semua kolom</p>
            <div class="ui-table-scroll overflow-x-auto" data-scroll-hint role="region" aria-label="Tabel riwayat absensi. Geser secara horizontal untuk melihat semua kolom." tabindex="0">
                <table class="ui-data-table w-full min-w-[900px] text-sm text-left">
                    <thead class="[&_tr]:border-b">
                        <tr class="border-b border-slate-200 bg-slate-50/50">
                            <th class="h-11 px-4 text-left font-medium text-slate-500"><a href="{{ request()->fullUrlWithQuery(['sort' => 'tanggal', 'direction' => request('sort', 'tanggal') === 'tanggal' && request('direction', 'desc') === 'asc' ? 'desc' : 'asc', 'page' => 1]) }}" class="inline-flex items-center gap-1.5 hover:text-slate-800">Tanggal <span class="material-symbols-outlined text-[15px] {{ request('sort', 'tanggal') === 'tanggal' ? 'text-emerald-700' : 'text-slate-300' }}">{{ request('sort', 'tanggal') === 'tanggal' ? (request('direction', 'desc') === 'asc' ? 'arrow_upward' : 'arrow_downward') : 'unfold_more' }}</span></a></th>
                            <th class="h-11 px-4 text-left font-medium text-slate-500"><a href="{{ request()->fullUrlWithQuery(['sort' => 'shift', 'direction' => request('sort') === 'shift' && request('direction', 'desc') === 'asc' ? 'desc' : 'asc', 'page' => 1]) }}" class="inline-flex items-center gap-1.5 hover:text-slate-800">Shift <span class="material-symbols-outlined text-[15px] {{ request('sort') === 'shift' ? 'text-emerald-700' : 'text-slate-300' }}">{{ request('sort') === 'shift' ? (request('direction', 'desc') === 'asc' ? 'arrow_upward' : 'arrow_downward') : 'unfold_more' }}</span></a></th>
                            <th class="h-11 px-4 text-left font-medium text-slate-500"><a href="{{ request()->fullUrlWithQuery(['sort' => 'jam_masuk', 'direction' => request('sort') === 'jam_masuk' && request('direction', 'desc') === 'asc' ? 'desc' : 'asc', 'page' => 1]) }}" class="inline-flex items-center gap-1.5 hover:text-slate-800">Jam Masuk <span class="material-symbols-outlined text-[15px] {{ request('sort') === 'jam_masuk' ? 'text-emerald-700' : 'text-slate-300' }}">{{ request('sort') === 'jam_masuk' ? (request('direction', 'desc') === 'asc' ? 'arrow_upward' : 'arrow_downward') : 'unfold_more' }}</span></a></th>
                            <th class="h-11 px-4 text-left font-medium text-slate-500"><a href="{{ request()->fullUrlWithQuery(['sort' => 'jam_pulang', 'direction' => request('sort') === 'jam_pulang' && request('direction', 'desc') === 'asc' ? 'desc' : 'asc', 'page' => 1]) }}" class="inline-flex items-center gap-1.5 hover:text-slate-800">Jam Pulang <span class="material-symbols-outlined text-[15px] {{ request('sort') === 'jam_pulang' ? 'text-emerald-700' : 'text-slate-300' }}">{{ request('sort') === 'jam_pulang' ? (request('direction', 'desc') === 'asc' ? 'arrow_upward' : 'arrow_downward') : 'unfold_more' }}</span></a></th>
                            <th class="h-11 px-4 text-left font-medium text-slate-500">Status Waktu</th>
                            <th class="h-11 px-4 text-left font-medium text-slate-500">Lokasi</th>
                            <th class="h-11 px-4 text-center font-medium text-slate-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($riwayat as $absen)
                            <tr class="hover:bg-slate-50 transition-colors">
                                {{-- Tanggal --}}
                                <td class="p-4 whitespace-nowrap">
                                    <div class="font-bold text-slate-800">{{ \Carbon\Carbon::parse($absen->tanggal)->translatedFormat('d M Y') }}</div>
                                    <div class="text-[11px] text-slate-500">{{ \Carbon\Carbon::parse($absen->tanggal)->translatedFormat('l') }}</div>
                                </td>

                                {{-- Shift --}}
                                <td class="p-4 whitespace-nowrap">
                                    <span class="px-2.5 py-1 text-[10px] font-bold rounded-md bg-slate-100 text-slate-700 border border-slate-200">
                                        {{ $absen->shift_label }}
                                    </span>
                                </td>

                                {{-- Jam Masuk --}}
                                <td class="p-4 whitespace-nowrap">
                                    <div class="font-bold text-slate-800 font-mono text-base">{{ $absen->jam_masuk ?? '-' }}</div>
                                </td>

                                {{-- Jam Pulang --}}
                                <td class="p-4 whitespace-nowrap">
                                    @if(!$absen->jam_pulang && in_array($absen->status_pulang_laporan, ['Izin', 'Sakit'], true))
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold {{ $absen->status_pulang_laporan === 'Sakit' ? 'bg-red-100 text-red-700 border border-red-200' : 'bg-blue-100 text-blue-700 border border-blue-200' }}">
                                            {{ $absen->status_pulang_laporan }}
                                        </span>
                                    @else
                                        <div class="font-bold text-slate-800 font-mono text-base">{{ $absen->jam_pulang ?? '-' }}</div>
                                    @endif
                                </td>

                                {{-- STATUS WAKTU (Masuk & Pulang) --}}
                                <td class="p-4 whitespace-nowrap">
                                    <div class="flex flex-col gap-1.5 items-start">
                                        {{-- Status Masuk --}}
                                        @if($absen->status_masuk === 'telat')
                                            <div class="flex items-center gap-1.5 text-[10px] font-semibold text-orange-600">
                                                <span class="material-symbols-outlined text-[14px]">schedule</span> Masuk: Telat {{ $absen->menit_terlambat }} m
                                            </div>
                                        @elseif($absen->status_masuk === 'awal')
                                            <div class="flex items-center gap-1.5 text-[10px] font-semibold text-blue-600">
                                                <span class="material-symbols-outlined text-[14px]">bolt</span> Masuk: Awal {{ abs($absen->menit_terlambat) }} m
                                            </div>
                                        @else
                                            <div class="flex items-center gap-1.5 text-[10px] font-semibold text-emerald-600">
                                                <span class="material-symbols-outlined text-[14px]">check_circle</span> Masuk: Tepat
                                            </div>
                                        @endif

                                        {{-- Status Pulang --}}
                                        @if($absen->jam_pulang)
                                            @if($absen->status_pulang === 'lembur')
                                                <div class="flex items-center gap-1.5 text-[10px] font-semibold text-purple-600">
                                                    <span class="material-symbols-outlined text-[14px]">more_time</span> Pulang: Lembur {{ $absen->menit_pulang_selisih }} m
                                                </div>
                                            @elseif($absen->status_pulang === 'pulang_awal')
                                                <div class="flex items-center gap-1.5 text-[10px] font-semibold text-orange-600">
                                                    <span class="material-symbols-outlined text-[14px]">logout</span> Pulang: Awal {{ abs($absen->menit_pulang_selisih) }} m
                                                </div>
                                            @else
                                                <div class="flex items-center gap-1.5 text-[10px] font-semibold text-emerald-600">
                                                    <span class="material-symbols-outlined text-[14px]">check_circle</span> Pulang: Tepat
                                                </div>
                                            @endif
                                        @elseif(in_array($absen->status_pulang_laporan, ['Izin', 'Sakit'], true))
                                            <div class="flex items-center gap-1.5 text-[10px] font-semibold {{ $absen->status_pulang_laporan === 'Sakit' ? 'text-red-600' : 'text-blue-600' }}">
                                                <span class="material-symbols-outlined text-[14px]">event_busy</span> Pulang: {{ $absen->status_pulang_laporan }}
                                            </div>
                                        @endif
                                    </div>
                                </td>

                                {{-- LOKASI (Masuk & Pulang) --}}
                                <td class="p-4 whitespace-nowrap">
                                    <div class="flex flex-col gap-1.5 items-start">
                                        {{-- Lokasi Masuk --}}
                                        @if($absen->status_lokasi_masuk === 'valid')
                                            <div class="flex items-center gap-1 text-[10px] font-medium text-slate-600">
                                                <span class="material-symbols-outlined text-[14px] text-emerald-500">my_location</span> Masuk: {{ number_format($absen->jarak_masuk ?? 0, 0, ',', '.') }} m
                                            </div>
                                        @elseif($absen->status_lokasi_masuk === 'luar_radius')
                                            <div class="flex items-center gap-1 text-[10px] font-medium text-slate-600">
                                                <span class="material-symbols-outlined text-[14px] text-amber-500">wrong_location</span> Masuk: Luar {{ number_format($absen->jarak_masuk ?? 0, 0, ',', '.') }} m
                                            </div>
                                        @endif

                                        {{-- Lokasi Pulang --}}
                                        @if($absen->jam_pulang)
                                            @if($absen->status_lokasi_pulang === 'valid')
                                                <div class="flex items-center gap-1 text-[10px] font-medium text-slate-600">
                                                    <span class="material-symbols-outlined text-[14px] text-emerald-500">my_location</span> Pulang: {{ number_format($absen->jarak_pulang ?? 0, 0, ',', '.') }} m
                                                </div>
                                            @elseif($absen->status_lokasi_pulang === 'luar_radius')
                                                <div class="flex items-center gap-1 text-[10px] font-medium text-slate-600">
                                                    <span class="material-symbols-outlined text-[14px] text-amber-500">wrong_location</span> Pulang: Luar {{ number_format($absen->jarak_pulang ?? 0, 0, ',', '.') }} m
                                                </div>
                                            @endif
                                        @endif
                                    </div>
                                </td>

                                {{-- Aksi --}}
                                <td class="p-4 text-center">
                                    <a href="{{ route('karyawan.absen.show', $absen->id) }}" class="text-blue-600 hover:text-blue-800 font-bold hover:underline transition-colors text-xs">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="px-5 py-4 border-t border-slate-200 bg-slate-50/50 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-xs font-medium text-slate-500">Menampilkan <span class="font-bold text-slate-800">{{ $riwayat->firstItem() ?? 0 }}</span>–<span class="font-bold text-slate-800">{{ $riwayat->lastItem() ?? 0 }}</span> dari <span class="font-bold text-slate-800">{{ $riwayat->total() }}</span> data</p>
                <div>{{ $riwayat->onEachSide(1)->links() }}</div>
            </div>
        @endif
    </div>

</div>
@endsection