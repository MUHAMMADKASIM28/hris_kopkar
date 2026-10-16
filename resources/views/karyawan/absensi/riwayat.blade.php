@extends('layouts.karyawan')

@section('title', 'Riwayat Absensi - Portal Karyawan')
@section('header_title', 'Kehadiran')
@section('header_subtitle', 'Riwayat Absensi')

@section('content')
<div class="w-full flex flex-col gap-5 pb-10">

    {{-- ============================================================ --}}
    {{-- PAGE HEADER                                                   --}}
    {{-- ============================================================ --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="font-['Plus_Jakarta_Sans'] text-xl font-bold text-slate-900">
                    Riwayat Absensi
                </h1>
                <p class="text-sm text-slate-500 mt-1">
                    {{ $karyawan->nama_lengkap ?? Auth::user()->name }} · NIK: <span class="font-mono">{{ $karyawan->nik ?? '-' }}</span>
                </p>
            </div>

            <form method="GET" action="{{ route('karyawan.absen.riwayat') }}" class="flex items-center gap-2">
                <input type="month"
                    name="bulan"
                    value="{{ $bulan }}"
                    class="h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-sm font-medium text-slate-700">
                <button type="submit"
                    class="h-10 px-4 rounded-lg bg-[#0b5e35] hover:bg-[#0a4a2a] text-white text-sm font-bold transition-colors">
                    Filter
                </button>
            </form>
        </div>
    </div>

    {{-- ============================================================ --}}
    {{-- STATISTIK                                                     --}}
    {{-- ============================================================ --}}
    <div class="grid grid-cols-2 md:grid-cols-5 gap-3">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4">
            <div class="flex items-center justify-between">
                <div class="text-[10px] text-slate-500 font-bold uppercase tracking-wider">Total Absen</div>
                <span class="material-symbols-outlined text-slate-400 text-[18px]">event_available</span>
            </div>
            <div class="text-2xl font-bold text-slate-800 mt-1 font-['Plus_Jakarta_Sans']">{{ $statistik['total'] }}</div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-emerald-200 p-4">
            <div class="flex items-center justify-between">
                <div class="text-[10px] text-emerald-600 font-bold uppercase tracking-wider">Valid</div>
                <span class="material-symbols-outlined text-emerald-500 text-[18px]">check_circle</span>
            </div>
            <div class="text-2xl font-bold text-emerald-700 mt-1 font-['Plus_Jakarta_Sans']">{{ $statistik['valid'] }}</div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-amber-200 p-4">
            <div class="flex items-center justify-between">
                <div class="text-[10px] text-amber-600 font-bold uppercase tracking-wider">Luar Radius</div>
                <span class="material-symbols-outlined text-amber-500 text-[18px]">wrong_location</span>
            </div>
            <div class="text-2xl font-bold text-amber-700 mt-1 font-['Plus_Jakarta_Sans']">{{ $statistik['luar_radius'] }}</div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-orange-200 p-4">
            <div class="flex items-center justify-between">
                <div class="text-[10px] text-orange-600 font-bold uppercase tracking-wider">Terlambat</div>
                <span class="material-symbols-outlined text-orange-500 text-[18px]">schedule</span>
            </div>
            <div class="text-2xl font-bold text-orange-700 mt-1 font-['Plus_Jakarta_Sans']">{{ $statistik['telat'] }}</div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-purple-200 p-4">
            <div class="flex items-center justify-between">
                <div class="text-[10px] text-purple-600 font-bold uppercase tracking-wider">Lembur</div>
                <span class="material-symbols-outlined text-purple-500 text-[18px]">more_time</span>
            </div>
            <div class="text-2xl font-bold text-purple-700 mt-1 font-['Plus_Jakarta_Sans']">{{ $statistik['lembur'] }}</div>
        </div>
    </div>

    {{-- ============================================================ --}}
    {{-- TABEL RIWAYAT                                                 --}}
    {{-- ============================================================ --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">

        @if($riwayat->count() === 0)
            <div class="p-16 text-center">
                <span class="material-symbols-outlined text-6xl text-slate-300">event_busy</span>
                <h3 class="mt-4 text-lg font-bold text-slate-700">Belum Ada Absensi</h3>
                <p class="text-sm text-slate-500 mt-1">Tidak ada data absensi di bulan ini.</p>
                <a href="{{ route('karyawan.absen.create') }}"
                    class="inline-flex items-center gap-2 mt-5 px-5 py-2.5 bg-[#0b5e35] hover:bg-[#0a4a2a] text-white text-sm font-bold rounded-lg transition-colors shadow-sm">
                    <span class="material-symbols-outlined text-[18px]">photo_camera</span>
                    Absen Sekarang
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-slate-50 text-slate-500 text-[11px] uppercase tracking-wider border-b border-slate-200">
                            <th class="py-3 px-4 text-left font-bold whitespace-nowrap">Tanggal</th>
                            <th class="py-3 px-4 text-left font-bold whitespace-nowrap">Shift</th>
                            <th class="py-3 px-4 text-left font-bold whitespace-nowrap">Jam Masuk</th>
                            <th class="py-3 px-4 text-left font-bold whitespace-nowrap">Jam Pulang</th>
                            <th class="py-3 px-4 text-left font-bold whitespace-nowrap">Status Masuk</th>
                            <th class="py-3 px-4 text-left font-bold whitespace-nowrap">Status Pulang</th>
                            <th class="py-3 px-4 text-left font-bold whitespace-nowrap">Lokasi</th>
                            <th class="py-3 px-4 text-center font-bold whitespace-nowrap">Foto</th>
                            <th class="py-3 px-4 text-center font-bold whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($riwayat as $absen)
                            <tr class="hover:bg-slate-50/70 transition-colors">

                                {{-- TANGGAL --}}
                                <td class="py-3 px-4 whitespace-nowrap">
                                    <div class="font-bold text-slate-800">
                                        {{ \Carbon\Carbon::parse($absen->tanggal)->translatedFormat('d M Y') }}
                                    </div>
                                    <div class="text-[11px] text-slate-500">
                                        {{ \Carbon\Carbon::parse($absen->tanggal)->translatedFormat('l') }}
                                    </div>
                                </td>

                                {{-- SHIFT --}}
                                <td class="py-3 px-4 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 text-[11px] font-bold border border-slate-200">
                                        {{ $absen->shift_label }}
                                    </span>
                                </td>

                                {{-- JAM MASUK --}}
                                <td class="py-3 px-4 whitespace-nowrap">
                                    <div class="font-bold text-slate-800 font-mono">{{ $absen->jam_masuk ?? '-' }}</div>
                                    @if($absen->lat_masuk && $absen->lng_masuk)
                                        <div class="text-[10px] text-slate-400 mt-0.5 truncate max-w-[120px]">
                                            {{ $absen->lat_masuk }}, {{ $absen->lng_masuk }}
                                        </div>
                                    @endif
                                </td>

                                {{-- JAM PULANG --}}
                                <td class="py-3 px-4 whitespace-nowrap">
                                    <div class="font-bold text-slate-800 font-mono">{{ $absen->jam_pulang ?? '-' }}</div>
                                    @if($absen->jam_pulang && $absen->lat_pulang && $absen->lng_pulang)
                                        <div class="text-[10px] text-slate-400 mt-0.5 truncate max-w-[120px]">
                                            {{ $absen->lat_pulang }}, {{ $absen->lng_pulang }}
                                        </div>
                                    @endif
                                </td>

                                {{-- STATUS MASUK --}}
                                <td class="py-3 px-4 whitespace-nowrap">
                                    @if($absen->status_masuk === 'telat')
                                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-md bg-orange-50 text-orange-700 text-[11px] font-bold border border-orange-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-orange-500"></span>
                                            TELAT {{ $absen->menit_terlambat }} m
                                        </span>
                                    @elseif($absen->status_masuk === 'awal')
                                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-md bg-blue-50 text-blue-700 text-[11px] font-bold border border-blue-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                            AWAL {{ abs($absen->menit_terlambat) }} m
                                        </span>
                                    @elseif($absen->status_masuk === 'tepat')
                                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-md bg-emerald-50 text-emerald-700 text-[11px] font-bold border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            TEPAT
                                        </span>
                                    @else
                                        <span class="text-slate-400 text-xs">-</span>
                                    @endif
                                </td>

                                {{-- STATUS PULANG --}}
                                <td class="py-3 px-4 whitespace-nowrap">
                                    @if(!$absen->jam_pulang)
                                        <span class="text-slate-400 text-xs">-</span>
                                    @elseif($absen->status_pulang === 'lembur')
                                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-md bg-purple-50 text-purple-700 text-[11px] font-bold border border-purple-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-purple-500"></span>
                                            LEMBUR {{ $absen->menit_pulang_selisih }} m
                                        </span>
                                    @elseif($absen->status_pulang === 'pulang_awal')
                                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-md bg-orange-50 text-orange-700 text-[11px] font-bold border border-orange-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-orange-500"></span>
                                            AWAL {{ abs($absen->menit_pulang_selisih) }} m
                                        </span>
                                    @elseif($absen->status_pulang === 'tepat')
                                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-md bg-emerald-50 text-emerald-700 text-[11px] font-bold border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            TEPAT
                                        </span>
                                    @endif
                                </td>

                                {{-- LOKASI --}}
                                <td class="py-3 px-4 whitespace-nowrap">
                                    @if($absen->status_lokasi_masuk === 'valid')
                                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-md bg-emerald-50 text-emerald-700 text-[11px] font-bold border border-emerald-200">
                                            <span class="material-symbols-outlined text-[14px]">verified</span>
                                            Valid · {{ number_format($absen->jarak_masuk ?? 0, 0, ',', '.') }} m
                                        </span>
                                    @elseif($absen->status_lokasi_masuk === 'luar_radius')
                                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-md bg-amber-50 text-amber-700 text-[11px] font-bold border border-amber-200">
                                            <span class="material-symbols-outlined text-[14px]">warning</span>
                                            Luar · {{ number_format($absen->jarak_masuk ?? 0, 0, ',', '.') }} m
                                        </span>
                                    @else
                                        <span class="text-slate-400 text-xs">-</span>
                                    @endif
                                </td>

                                {{-- FOTO --}}
                                <td class="py-3 px-4 text-center">
                                    @if($absen->foto_masuk_url)
                                        <a href="{{ $absen->foto_masuk_url }}" target="_blank"
                                            class="inline-block w-10 h-10 rounded-md overflow-hidden border border-slate-200 hover:border-[#0b5e35] transition-colors">
                                            <img src="{{ $absen->foto_masuk_url }}" class="w-full h-full object-cover">
                                        </a>
                                    @else
                                        <span class="text-xs text-slate-400">-</span>
                                    @endif
                                </td>

                                {{-- AKSI — HANYA DETAIL --}}
                                <td class="py-3 px-4 text-center whitespace-nowrap">
                                    <a href="{{ route('karyawan.absen.show', $absen->id) }}"
                                        class="text-blue-600 hover:text-blue-800 font-bold hover:underline transition-colors text-xs">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            <div class="p-4 border-t border-slate-100 bg-slate-50">
                {{ $riwayat->links() }}
            </div>
        @endif
    </div>

</div>
@endsection