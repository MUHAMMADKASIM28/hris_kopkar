@extends('layouts.karyawan')

@php
    $isMasuk  = $mode === 'masuk';
    $isPulang = $mode === 'pulang';

    $title       = $isMasuk ? 'Rekam Kehadiran (Masuk)' : 'Rekam Kehadiran (Pulang)';
    $subtitle    = $isMasuk ? 'Wajah terlihat jelas, GPS aktif.' : 'Pastikan shift kerja Anda berakhir.';
    $headerBg    = $isMasuk ? 'bg-[#0b5e35]' : 'bg-orange-500';
    $headerText  = $isMasuk ? 'text-emerald-100' : 'text-orange-100';
    $btnActiveBg = $isMasuk ? 'bg-[#0b5e35]' : 'bg-orange-500';
    $iconBtn     = $isMasuk ? 'photo_camera' : 'logout';
    $labelBtn    = $isMasuk ? 'Ambil Foto & Absen Masuk' : 'Ambil Foto & Absen Pulang';
    $formAction  = $isMasuk ? route('karyawan.absen.store') : route('karyawan.absen.pulang.store');
    $formId      = $isMasuk ? 'form-absen' : 'form-pulang';
    $filePrefix  = $isMasuk ? 'absen_' : 'pulang_';
@endphp

@section('title', ($isMasuk ? 'Absen Masuk' : 'Absen Pulang') . ' - Portal Karyawan')
@section('header_title', 'Kehadiran')
@section('header_subtitle', $isMasuk ? 'Kamera Absensi Masuk' : 'Kamera Absensi Pulang')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    #mini-map { z-index: 1; background: #e5e7eb; }
    .leaflet-control-attribution { font-size: 8px !important; background: rgba(255,255,255,0.75) !important; padding: 0 3px !important; line-height: 1 !important; }
    
    /* Pada layar pendek, halaman boleh discroll agar tombol absensi selalu terjangkau. */
    body.absensi-page { overflow-x: hidden; min-height: 100dvh; }
    body.absensi-page main {
        min-height: calc(100dvh - 4rem); height: auto; overflow: visible;
        padding-top: .5rem !important; padding-bottom: 1rem !important;
        display: flex; flex-direction: column;
    }
    body.absensi-page #form-absen, body.absensi-page #form-pulang { flex: none; }
    @media (max-width: 640px) {
        body.absensi-page #btn-absensi { min-height: 3.25rem; height: auto; padding: .65rem .75rem; font-size: .875rem; }
    }
</style>
@endpush

@section('content')
<script>document.body.classList.add('absensi-page');</script>

{{-- Container Utama: Ganti h-full menjadi flex-1 min-h-0 --}}
<div class="w-full max-w-xl mx-auto flex flex-col gap-2 flex-1 min-h-0">

    {{-- HEADER --}}
    <div class="{{ $headerBg }} rounded-xl px-4 py-2 text-white text-center shrink-0 shadow-sm">
        <h1 class="font-['Plus_Jakarta_Sans'] text-base font-bold leading-tight">{{ $title }}</h1>
        <p class="{{ $headerText }} text-[11px] leading-tight mt-0.5">{{ $subtitle }}</p>
    </div>

    {{-- Akses cepat ke riwayat absensi --}}
    <a href="{{ route('karyawan.absen.riwayat') }}" class="flex min-h-11 shrink-0 items-center justify-between gap-3 rounded-xl border border-emerald-200 bg-white px-3.5 py-2.5 text-sm font-semibold text-emerald-800 shadow-sm transition hover:bg-emerald-50 focus:outline-none focus:ring-4 focus:ring-emerald-600/10">
        <span class="flex items-center gap-2"><span class="material-symbols-outlined text-lg">history</span>Lihat Riwayat Absensi</span>
        <span class="material-symbols-outlined text-lg">arrow_forward</span>
    </a>

    {{-- INFO ABSEN MASUK (khusus mode pulang) --}}
    @if($isPulang && isset($absenHariIni))
        <div class="bg-blue-50 border border-blue-200 rounded-xl px-3 py-1.5 shrink-0">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-blue-600 text-[16px]">info</span>
                <div class="text-[11px]">
                    <span class="text-slate-600">Masuk:</span>
                    <span class="font-bold text-slate-800">{{ $absenHariIni->jam_masuk }}</span>
                    <span class="text-slate-500">({{ $absenHariIni->shift_label }})</span>
                </div>
            </div>
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-50 text-red-700 px-3 py-1.5 rounded-xl text-[11px] font-bold border border-red-200 text-center shrink-0">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- GPS INDICATOR --}}
    <div class="flex items-center gap-2 px-3 py-1.5 rounded-xl bg-slate-50 border border-slate-200 shrink-0">
        <div id="gps-status-icon" class="w-3 h-3 rounded-full bg-amber-400 animate-pulse shrink-0"></div>
        <div class="text-[11px] font-bold text-slate-700 leading-tight" id="gps-status-text">Mencari titik koordinat...</div>
    </div>

    {{-- FORM UTAMA --}}
    <form action="{{ $formAction }}" method="POST" id="{{ $formId }}" enctype="multipart/form-data" class="flex-1 flex flex-col gap-2 min-h-0">
        @csrf

        <input type="file" name="foto" id="foto-file" accept="image/*" hidden>
        <input type="hidden" name="latitude" id="input-lat">
        <input type="hidden" name="longitude" id="input-lng">

        {{-- DROPDOWN SHIFT --}}
        @if($isMasuk)
            <div class="shrink-0">
                <x-select 
                    name="shift_id" 
                    id="pilih-shift" 
                    required 
                    placeholder="-- Pilih Shift Kehadiran --" 
                    :value="old('shift_id')" 
                    :options="$shifts->pluck('label', 'id')->toArray()" 
                    class="font-bold"
                />
            </div>
        @endif

        {{-- KAMERA PREVIEW: Pastikan wrapper flex-1 min-h-0, dan video absolute --}}
        <div class="relative h-[min(42dvh,360px)] min-h-[180px] w-full flex-none bg-slate-900 rounded-xl overflow-hidden border-2 border-slate-100 shadow-inner">
            <video id="video-preview" autoplay playsinline class="absolute inset-0 w-full h-full object-cover transform scale-x-[-1]"></video>

            {{-- MAP OVERLAY --}}
            <div class="absolute bottom-2 right-2 w-28 h-20 sm:w-44 sm:h-32 rounded-lg overflow-hidden border-2 border-white shadow-lg z-10">
                <div id="jarak-info" class="absolute top-0 left-0 right-0 z-20 px-1.5 py-0.5 text-[10px] font-bold text-center bg-white/95 backdrop-blur-sm text-slate-600 border-b border-slate-100">
                    Mencari jarak...
                </div>
                <div id="mini-map" class="w-full h-full pt-5"></div>
            </div>
        </div>

        {{-- TOMBOL ABSEN --}}
        <button type="button" id="btn-absensi" disabled
            class="w-full min-h-12 h-auto py-2 bg-slate-300 text-slate-500 font-bold rounded-xl transition-all shadow-sm flex items-center justify-center gap-2 text-base shrink-0">
            <span class="material-symbols-outlined text-[22px]">location_searching</span>
            Menunggu GPS...
        </button>
    </form>

    <canvas id="canvas-capture" class="hidden"></canvas>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    const IS_MASUK    = @json($isMasuk);
    const BTN_ACTIVE  = @json($btnActiveBg);
    const BTN_LABEL   = @json($labelBtn);
    const BTN_ICON    = @json($iconBtn);
    const FILE_PREFIX = @json($filePrefix);

    const KANTOR_LAT    = {{ ($kantor && $kantor->latitude)  ? $kantor->latitude  : 'null' }};
    const KANTOR_LNG    = {{ ($kantor && $kantor->longitude) ? $kantor->longitude : 'null' }};
    const RADIUS_KANTOR = {{ ($kantor && $kantor->radius_toleransi) ? $kantor->radius_toleransi : 50 }};

    const video       = document.getElementById('video-preview');
    const canvas      = document.getElementById('canvas-capture');
    const btnAbsensi  = document.getElementById('btn-absensi');
    const formAbsensi = document.getElementById('{{ $formId }}');
    const fotoFile    = document.getElementById('foto-file');
    const jarakInfo   = document.getElementById('jarak-info');

    let cameraReady = false;
    let gpsReady    = false;
    let absensiSubmitting = false;
    let map, userMarker, kantorMarker, radiusCircle;

    function initMap(lat, lng) {
        if (map) { userMarker.setLatLng([lat, lng]); return; }
        map = L.map('mini-map', {
            zoomControl: false, attributionControl: true, dragging: false, touchZoom: false,
            scrollWheelZoom: false, doubleClickZoom: false, boxZoom: false, keyboard: false,
        }).setView([lat, lng], 17);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '© OSM' }).addTo(map);
        userMarker = L.circleMarker([lat, lng], { radius: 6, color: '#2563eb', fillColor: '#3b82f6', fillOpacity: 1, weight: 2.5 }).addTo(map);

        if (KANTOR_LAT && KANTOR_LNG) {
            radiusCircle = L.circle([KANTOR_LAT, KANTOR_LNG], { radius: RADIUS_KANTOR, color: '#0b5e35', fillColor: '#10b981', fillOpacity: 0.15, weight: 2, dashArray: '4 4' }).addTo(map);
            kantorMarker = L.circleMarker([KANTOR_LAT, KANTOR_LNG], { radius: 4, color: '#0b5e35', fillColor: '#10b981', fillOpacity: 1, weight: 2 }).addTo(map);
            const bounds = L.latLngBounds([[lat, lng], [KANTOR_LAT, KANTOR_LNG]]);
            map.fitBounds(bounds, { padding: [20, 20], maxZoom: 17 });
        }
    }

    function hitungJarak(lat1, lon1, lat2, lon2) {
        const R = 6371000;
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLon = (lon2 - lon1) * Math.PI / 180;
        const a = Math.sin(dLat/2)**2 + Math.cos(lat1*Math.PI/180) * Math.cos(lat2*Math.PI/180) * Math.sin(dLon/2)**2;
        return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
    }

    function enableButtonIfReady() {
        if (cameraReady && gpsReady) {
            btnAbsensi.disabled = false;
            btnAbsensi.classList.replace('bg-slate-300', BTN_ACTIVE);
            btnAbsensi.classList.replace('text-slate-500', 'text-white');
            btnAbsensi.innerHTML = `<span class="material-symbols-outlined text-[22px]">${BTN_ICON}</span> ${BTN_LABEL}`;
        }
    }

    // 1. KAMERA
    if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
        navigator.mediaDevices.getUserMedia({ video: { facingMode: "user" } })
        .then(function(stream) {
            video.srcObject = stream;
            cameraReady = true;
            enableButtonIfReady();
        })
        .catch(function(error) {
            alert("Kamera tidak diizinkan atau tidak ditemukan.");
            document.getElementById('gps-status-text').innerText = "Kamera bermasalah.";
            document.getElementById('gps-status-icon').classList.replace('bg-amber-400', 'bg-red-500');
        });
    }

    // 2. GPS
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            function(position) {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
                document.getElementById('input-lat').value = lat;
                document.getElementById('input-lng').value = lng;
                initMap(lat, lng);

                if (KANTOR_LAT && KANTOR_LNG) {
                    const jarak = Math.round(hitungJarak(lat, lng, KANTOR_LAT, KANTOR_LNG));
                    if (jarak <= RADIUS_KANTOR) {
                        jarakInfo.innerHTML = `<span class="text-emerald-700">✓ Valid · ${jarak} m</span>`;
                    } else {
                        jarakInfo.innerHTML = `<span class="text-amber-700">⚠ Luar · ${jarak.toLocaleString('id-ID')} m</span>`;
                    }
                } else {
                    jarakInfo.innerHTML = `<span class="text-slate-500">Kantor: no GPS</span>`;
                }

                document.getElementById('gps-status-icon').classList.replace('bg-amber-400', 'bg-emerald-500');
                document.getElementById('gps-status-icon').classList.remove('animate-pulse');
                document.getElementById('gps-status-text').innerText = "Lokasi ditemukan. Siap absen!";
                gpsReady = true;
                enableButtonIfReady();
            },
            function(error) {
                document.getElementById('gps-status-icon').classList.replace('bg-amber-400', 'bg-red-500');
                document.getElementById('gps-status-icon').classList.remove('animate-pulse');
                document.getElementById('gps-status-text').innerText = "GPS ditolak. Izinkan lokasi!";
                jarakInfo.innerHTML = `<span class="text-red-500">GPS ditolak</span>`;
            },
            { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
        );
    }

    // 3. TOMBOL ABSEN
    btnAbsensi.addEventListener('click', function() {
        // Guard tambahan agar satu proses absensi hanya dapat dimulai sekali.
        if (absensiSubmitting) return;

        if (IS_MASUK) {
            const shiftEl = document.querySelector('select[name="shift_id"]');
            if (shiftEl && shiftEl.value === "") {
                alert('Silakan pilih Shift Kehadiran Anda terlebih dahulu!');
                return;
            }
        }
        if (!video.videoWidth || !video.videoHeight) {
            alert('Kamera belum siap. Tunggu sebentar lalu coba lagi.');
            return;
        }

        absensiSubmitting = true;
        btnAbsensi.innerText = "Memproses...";
        btnAbsensi.disabled = true;
        btnAbsensi.classList.add('opacity-75', 'cursor-not-allowed');

        const MAX_WIDTH = 720;
        const scale = Math.min(1, MAX_WIDTH / video.videoWidth);
        canvas.width  = video.videoWidth  * scale;
        canvas.height = video.videoHeight * scale;

        const context = canvas.getContext('2d');
        context.translate(canvas.width, 0);
        context.scale(-1, 1);
        context.drawImage(video, 0, 0, canvas.width, canvas.height);

        canvas.toBlob(function(blob) {
            if (!blob) {
                alert('Gagal mengambil gambar. Coba lagi.');
                absensiSubmitting = false;
                btnAbsensi.disabled = false;
                btnAbsensi.classList.remove('opacity-75', 'cursor-not-allowed');
                btnAbsensi.innerHTML = `<span class="material-symbols-outlined text-[22px]">${BTN_ICON}</span> ${BTN_LABEL}`;
                return;
            }
            const file = new File([blob], FILE_PREFIX + Date.now() + '.jpg', { type: 'image/jpeg' });
            const dt = new DataTransfer();
            dt.items.add(file);
            fotoFile.files = dt.files;
            formAbsensi.submit();
        }, 'image/jpeg', 0.8);
    });
</script>
@endpush