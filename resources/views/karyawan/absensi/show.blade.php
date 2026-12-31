@extends('layouts.karyawan')

@section('title', 'Detail Absensi - Portal Karyawan')
@section('header_title', 'Kehadiran')
@section('header_subtitle', 'Detail Absensi')
@section('header_actions')
    <a href="{{ route('karyawan.absen.riwayat', ['bulan' => $absensi->tanggal->format('Y-m')]) }}" class="inline-flex min-h-10 w-full items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-emerald-200 hover:bg-emerald-50 hover:text-emerald-800 sm:w-auto"><span class="material-symbols-outlined text-lg">arrow_back</span>Kembali ke riwayat absensi</a>
@endsection

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    #map-masuk, #map-pulang { z-index: 1; background: #e5e7eb; }
    .leaflet-control-attribution { font-size: 8px !important; }
</style>
@endpush

@section('content')

<div class="w-full max-w-7xl mx-auto flex flex-col gap-4">

    <p class="text-sm font-semibold text-slate-500">{{ $absensi->tanggal->translatedFormat('l, d F Y') }}</p>

    @if($pengajuanHariIni)
        <div class="rounded-xl border {{ $pengajuanHariIni->jenis === 'sakit' ? 'border-red-200 bg-red-50' : 'border-blue-200 bg-blue-50' }} p-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider {{ $pengajuanHariIni->jenis === 'sakit' ? 'text-red-700' : 'text-blue-700' }}">Pengajuan {{ ucfirst($pengajuanHariIni->jenis) }}</p>
                    <p class="mt-1 text-sm font-semibold text-slate-800">Disetujui untuk tanggal {{ $pengajuanHariIni->tanggal_mulai->translatedFormat('d M Y') }}{{ $pengajuanHariIni->tanggal_selesai->ne($pengajuanHariIni->tanggal_mulai) ? ' – ' . $pengajuanHariIni->tanggal_selesai->translatedFormat('d M Y') : '' }}</p>
                </div>
                <span class="inline-flex items-center rounded-md border border-emerald-200 bg-emerald-100 px-2.5 py-1 text-xs font-bold text-emerald-700">Disetujui</span>
            </div>
            @if($pengajuanHariIni->alasan)
                <p class="mt-3 text-xs leading-relaxed text-slate-700"><span class="font-semibold">Alasan:</span> {{ $pengajuanHariIni->alasan }}</p>
            @endif
            @if($pengajuanHariIni->catatan_hr)
                <p class="mt-1 text-xs leading-relaxed text-slate-700"><span class="font-semibold">Catatan HR:</span> {{ $pengajuanHariIni->catatan_hr }}</p>
            @endif
        </div>
    @endif

    {{-- 3 KOLOM SEJAJAR --}}
    <div class="grid grid-cols-1 lg:grid-cols-10 gap-4">

        {{-- ============================================ --}}
        {{-- KOLOM 1: INFO SHIFT + STATUS --}}
        {{-- ============================================ --}}
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden flex flex-col">
            <div class="px-4 py-3 border-b border-slate-200 bg-slate-50">
                <h3 class="font-bold text-slate-800 text-sm flex items-center gap-2">
                    <span class="material-symbols-outlined text-slate-600 text-[18px]">schedule</span>
                    Shift
                </h3>
            </div>

            <div class="p-4 flex flex-col flex-1">
                <div class="flex flex-col items-center text-center gap-2">
                    <div class="w-16 h-16 rounded-full bg-emerald-100 flex items-center justify-center text-[#0b5e35] border-2 border-emerald-200">
                        <span class="material-symbols-outlined text-3xl">schedule</span>
                    </div>
                    <div>
                        <div class="font-bold text-slate-800 text-sm leading-tight">{{ $absensi->shift_label }}</div>
                        <div class="text-[11px] text-slate-500 mt-0.5">
                            {{ $absensi->tanggal->translatedFormat('d M Y') }}
                        </div>
                    </div>
                </div>

                <div class="border-t border-slate-100 mt-4 pt-3 space-y-2.5 text-xs flex-1">
                    <div>
                        <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Jam Masuk Shift</div>
                        <div class="font-semibold text-slate-800 mt-0.5 font-mono">
                            {{ $absensi->shift ? substr($absensi->shift->jam_masuk, 0, 5) : '-' }}
                        </div>
                    </div>
                    <div>
                        <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Jam Pulang Shift</div>
                        <div class="font-semibold text-slate-800 mt-0.5 font-mono">
                            {{ $absensi->shift ? substr($absensi->shift->jam_pulang, 0, 5) : '-' }}
                        </div>
                    </div>
                    <div>
                        <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Status</div>
                        <span class="inline-flex items-center gap-1 mt-1 px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 text-[10px] font-bold border border-emerald-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            {{ $absensi->status ?? '-' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- ============================================ --}}
        {{-- KOLOM 2: ABSEN MASUK --}}
        {{-- ============================================ --}}
        <div class="lg:col-span-4">
            @if($absensi->jam_masuk)
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden h-full flex flex-col">
                    <div class="px-4 py-3 border-b border-slate-200 bg-emerald-50/60 flex items-center justify-between gap-2">
                        <h3 class="font-bold text-slate-800 text-sm flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-emerald-600 text-[18px]">login</span>
                            Absen Masuk
                        </h3>
                        @if($absensi->status_lokasi_masuk === 'valid')
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 text-[10px] font-bold rounded-md bg-emerald-100 text-emerald-700 border border-emerald-200 whitespace-nowrap">
                                <span class="material-symbols-outlined text-[14px]">my_location</span> Valid · {{ number_format($absensi->jarak_masuk ?? 0, 0, ',', '.') }} m
                            </span>
                        @elseif($absensi->status_lokasi_masuk === 'luar_radius')
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 text-[10px] font-bold rounded-md bg-amber-100 text-amber-700 border border-amber-200 whitespace-nowrap">
                                <span class="material-symbols-outlined text-[14px]">wrong_location</span> Luar · {{ number_format($absensi->jarak_masuk ?? 0, 0, ',', '.') }} m
                            </span>
                        @else
                            <span class="px-2 py-0.5 text-[10px] font-bold rounded-md bg-slate-100 text-slate-600 border border-slate-200 whitespace-nowrap">Tanpa Validasi</span>
                        @endif
                    </div>

                    <div class="p-3 flex-1 flex flex-col gap-3">
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <div class="text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Foto</div>
                                @if($absensi->foto_masuk_url)
                                    <a href="{{ $absensi->foto_masuk_url }}" target="_blank"
                                       class="block w-full aspect-[4/3] sm:aspect-square min-h-[180px] sm:min-h-0 rounded-lg overflow-hidden border-2 border-slate-200 hover:border-[#0b5e35] transition-colors">
                                        <img src="{{ $absensi->foto_masuk_url }}" class="w-full h-full object-cover">
                                    </a>
                                @else
                                    <div class="w-full aspect-[4/3] sm:aspect-square min-h-[180px] sm:min-h-0 rounded-lg bg-slate-100 flex items-center justify-center border-2 border-dashed border-slate-200">
                                        <span class="material-symbols-outlined text-3xl text-slate-300">image_not_supported</span>
                                    </div>
                                @endif
                            </div>
                            <div>
                                <div class="text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Lokasi</div>
                                @if($absensi->lat_masuk && $absensi->lng_masuk)
                                    <div id="map-masuk" class="aspect-square rounded-lg overflow-hidden border-2 border-slate-200"></div>
                                @else
                                    <div class="aspect-square rounded-lg bg-slate-100 flex items-center justify-center border-2 border-dashed border-slate-200">
                                        <span class="material-symbols-outlined text-3xl text-slate-300">location_off</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="mt-auto pt-3 border-t border-slate-100 flex items-end justify-between gap-2">
                            <div>
                                <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Jam Masuk</div>
                                <div class="text-3xl font-bold text-emerald-700 font-['Plus_Jakarta_Sans'] leading-none mt-1">{{ $absensi->jam_masuk }}</div>

                                <div class="mt-2">
                                    @if($absensi->status_masuk === 'telat')
                                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md bg-orange-50 text-orange-700 text-[10px] font-bold border border-orange-200">
                                            <span class="material-symbols-outlined text-[14px]">schedule</span> TELAT {{ $absensi->menit_terlambat }} menit
                                        </span>
                                    @elseif($absensi->status_masuk === 'awal')
                                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md bg-blue-50 text-blue-700 text-[10px] font-bold border border-blue-200">
                                            <span class="material-symbols-outlined text-[14px]">bolt</span> AWAL {{ abs($absensi->menit_terlambat) }} menit
                                        </span>
                                    @elseif($absensi->status_masuk === 'tepat')
                                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 text-[10px] font-bold border border-emerald-200">
                                            <span class="material-symbols-outlined text-[14px]">check_circle</span> TEPAT WAKTU
                                        </span>
                                    @endif
                                </div>
                            </div>
                            @if($absensi->lat_masuk && $absensi->lng_masuk)
                                <div class="text-right">
                                    <div class="text-[9px] font-bold text-slate-400 uppercase">Koordinat</div>
                                    <div class="text-[10px] font-mono text-slate-500 leading-tight">{{ $absensi->lat_masuk }},<br>{{ $absensi->lng_masuk }}</div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @else
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden h-full flex flex-col opacity-60">
                    <div class="px-4 py-3 border-b border-slate-200 bg-slate-50">
                        <h3 class="font-bold text-slate-500 text-sm flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-slate-400 text-[18px]">login</span>
                            Absen Masuk
                        </h3>
                    </div>
                    <div class="flex-1 flex items-center justify-center p-6">
                        <div class="text-center">
                            <span class="material-symbols-outlined text-4xl text-slate-300">event_busy</span>
                            <p class="mt-2 text-sm font-medium text-slate-400">Belum absen masuk</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        {{-- ============================================ --}}
        {{-- KOLOM 3: ABSEN PULANG --}}
        {{-- ============================================ --}}
        <div class="lg:col-span-4">
            @if($absensi->jam_pulang)
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden h-full flex flex-col">
                    <div class="px-4 py-3 border-b border-slate-200 bg-red-50/60 flex items-center justify-between gap-2">
                        <h3 class="font-bold text-slate-800 text-sm flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-red-500 text-[18px]">logout</span>
                            Absen Pulang
                        </h3>
                        @if($absensi->status_lokasi_pulang === 'valid')
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 text-[10px] font-bold rounded-md bg-emerald-100 text-emerald-700 border border-emerald-200 whitespace-nowrap">
                                <span class="material-symbols-outlined text-[14px]">my_location</span> Valid · {{ number_format($absensi->jarak_pulang ?? 0, 0, ',', '.') }} m
                            </span>
                        @elseif($absensi->status_lokasi_pulang === 'luar_radius')
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 text-[10px] font-bold rounded-md bg-amber-100 text-amber-700 border border-amber-200 whitespace-nowrap">
                                <span class="material-symbols-outlined text-[14px]">wrong_location</span> Luar · {{ number_format($absensi->jarak_pulang ?? 0, 0, ',', '.') }} m
                            </span>
                        @else
                            <span class="px-2 py-0.5 text-[10px] font-bold rounded-md bg-slate-100 text-slate-600 border border-slate-200 whitespace-nowrap">Tanpa Validasi</span>
                        @endif
                    </div>

                    <div class="p-3 flex-1 flex flex-col gap-3">
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <div class="text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Foto</div>
                                @if($absensi->foto_pulang_url)
                                    <a href="{{ $absensi->foto_pulang_url }}" target="_blank"
                                       class="block aspect-square rounded-lg overflow-hidden border-2 border-slate-200 hover:border-[#0b5e35] transition-colors">
                                        <img src="{{ $absensi->foto_pulang_url }}" class="w-full h-full object-cover">
                                    </a>
                                @else
                                    <div class="aspect-square rounded-lg bg-slate-100 flex items-center justify-center border-2 border-dashed border-slate-200">
                                        <span class="material-symbols-outlined text-3xl text-slate-300">image_not_supported</span>
                                    </div>
                                @endif
                            </div>
                            <div>
                                <div class="text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Lokasi</div>
                                @if($absensi->lat_pulang && $absensi->lng_pulang)
                                    <div id="map-pulang" class="aspect-square rounded-lg overflow-hidden border-2 border-slate-200"></div>
                                @else
                                    <div class="aspect-square rounded-lg bg-slate-100 flex items-center justify-center border-2 border-dashed border-slate-200">
                                        <span class="material-symbols-outlined text-3xl text-slate-300">location_off</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="mt-auto pt-3 border-t border-slate-100 flex items-end justify-between gap-2">
                            <div>
                                <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Jam Pulang</div>
                                <div class="text-3xl font-bold text-red-700 font-['Plus_Jakarta_Sans'] leading-none mt-1">{{ $absensi->jam_pulang }}</div>

                                <div class="mt-2">
                                    @if($absensi->status_pulang === 'lembur')
                                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md bg-orange-50 text-orange-700 text-[10px] font-bold border border-orange-200">
                                            <span class="material-symbols-outlined text-[14px]">more_time</span> LEMBUR {{ $absensi->menit_pulang_selisih }} menit
                                        </span>
                                    @elseif($absensi->status_pulang === 'pulang_awal')
                                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md bg-orange-50 text-orange-700 text-[10px] font-bold border border-orange-200">
                                            <span class="material-symbols-outlined text-[14px]">logout</span> Pulang Awal {{ abs($absensi->menit_pulang_selisih) }} menit
                                        </span>
                                    @elseif($absensi->status_pulang === 'tepat')
                                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 text-[10px] font-bold border border-emerald-200">
                                            <span class="material-symbols-outlined text-[14px]">check_circle</span> TEPAT WAKTU
                                        </span>
                                    @endif
                                </div>
                            </div>
                            @if($absensi->lat_pulang && $absensi->lng_pulang)
                                <div class="text-right">
                                    <div class="text-[9px] font-bold text-slate-400 uppercase">Koordinat</div>
                                    <div class="text-[10px] font-mono text-slate-500 leading-tight">{{ $absensi->lat_pulang }},<br>{{ $absensi->lng_pulang }}</div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @else
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden h-full flex flex-col">
                    <div class="px-4 py-3 border-b border-slate-200 bg-slate-50">
                        <h3 class="font-bold text-slate-800 text-sm flex items-center gap-1.5">
                            <span class="material-symbols-outlined {{ $pengajuanHariIni ? ($pengajuanHariIni->jenis === 'sakit' ? 'text-red-500' : 'text-blue-500') : 'text-slate-400' }} text-[18px]">logout</span>
                            Absen Pulang
                        </h3>
                    </div>
                    <div class="flex-1 flex items-center justify-center p-6">
                        <div class="text-center">
                            @if($pengajuanHariIni)
                                <span class="material-symbols-outlined text-4xl {{ $pengajuanHariIni->jenis === 'sakit' ? 'text-red-400' : 'text-blue-400' }}">event_busy</span>
                                <p class="mt-2 text-lg font-bold {{ $pengajuanHariIni->jenis === 'sakit' ? 'text-red-700' : 'text-blue-700' }}">{{ ucfirst($pengajuanHariIni->jenis) }}</p>
                                <p class="mt-1 text-xs font-medium text-slate-500">Status pulang mengikuti pengajuan yang disetujui.</p>
                            @else
                                <span class="material-symbols-outlined text-4xl text-slate-300">event_busy</span>
                                <p class="mt-2 text-sm font-medium text-slate-400">Belum absen pulang</p>
                            @endif
                        </div>
                    </div>
                </div>
            @endif
        </div>

    </div>
</div>

@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    @php
        $kantor = $absensi->karyawan->unitKerja ?? null;
    @endphp

    const KANTOR_LAT = {{ ($kantor && $kantor->latitude) ? $kantor->latitude : 'null' }};
    const KANTOR_LNG = {{ ($kantor && $kantor->longitude) ? $kantor->longitude : 'null' }};
    const RADIUS_KANTOR = {{ ($kantor && $kantor->radius_toleransi) ? $kantor->radius_toleransi : 50 }};

    function initDetailMap(elementId, lat, lng) {
        if (!lat || !lng) return;
        if (!document.getElementById(elementId)) return;

        const map = L.map(elementId, {
            zoomControl: false,
            attributionControl: false,
            dragging: true,
            scrollWheelZoom: false,
        }).setView([lat, lng], 17);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
        }).addTo(map);

        L.circleMarker([lat, lng], {
            radius: 7, color: '#2563eb', fillColor: '#3b82f6',
            fillOpacity: 1, weight: 3,
        }).addTo(map);

        if (KANTOR_LAT && KANTOR_LNG) {
            L.circle([KANTOR_LAT, KANTOR_LNG], {
                radius: RADIUS_KANTOR,
                color: '#0b5e35', fillColor: '#10b981',
                fillOpacity: 0.15, weight: 2, dashArray: '4 4',
            }).addTo(map);

            L.circleMarker([KANTOR_LAT, KANTOR_LNG], {
                radius: 5, color: '#0b5e35', fillColor: '#10b981',
                fillOpacity: 1, weight: 3,
            }).addTo(map);

            const bounds = L.latLngBounds([[lat, lng], [KANTOR_LAT, KANTOR_LNG]]);
            map.fitBounds(bounds, { padding: [20, 20], maxZoom: 17 });
        }
    }

    @if($absensi->jam_masuk && $absensi->lat_masuk && $absensi->lng_masuk)
        initDetailMap('map-masuk', {{ $absensi->lat_masuk }}, {{ $absensi->lng_masuk }});
    @endif

    @if($absensi->jam_pulang && $absensi->lat_pulang && $absensi->lng_pulang)
        initDetailMap('map-pulang', {{ $absensi->lat_pulang }}, {{ $absensi->lng_pulang }});
    @endif
</script>
@endpush