@extends('layouts.admin')

@section('title', 'Tempat Sampah - HRIS')
@section('header_title', 'Sistem')
@section('header_subtitle', 'Tempat Sampah')

@section('content')
  <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-3">
    <div>
      <h1 class="font-['Plus_Jakarta_Sans'] text-2xl text-slate-900 font-bold">Tempat Sampah (Recycle Bin)</h1>
      <p class="text-sm text-slate-500 mt-1">Data yang dihapus akan masuk ke sini dan bisa dikembalikan.</p>
    </div>
  </div>

  {{-- Tab Kategori --}}
  <div class="flex items-center gap-2 overflow-x-auto pb-2 mb-3">
    @php
        $tabs = [
            'karyawan' => 'Karyawan',
            'divisi' => 'Divisi',
            'unit-kerja' => 'Unit Kerja',
            'posisi' => 'Posisi',
            'golongan' => 'Golongan',
            'shift' => 'Shift',
            'user' => 'Akun Sistem',
        ];
    @endphp
    @foreach($tabs as $key => $label)
        <a href="{{ route('admin.recycle-bin.index', ['tab' => $key]) }}" 
           class="px-4 py-2 rounded-lg text-sm font-bold whitespace-nowrap transition-colors {{ $tab === $key ? 'bg-[#0b5e35] text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">
            {{ $label }}
        </a>
    @endforeach
  </div>

  <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
    @if($data->count() === 0)
        <div class="py-16 text-center">
            <div class="flex flex-col items-center justify-center text-slate-400">
                <div class="w-16 h-16 rounded-full bg-slate-50 flex items-center justify-center mb-3 border border-slate-200">
                    <span class="material-symbols-outlined text-3xl text-slate-300">delete_sweep</span>
                </div>
                <p class="text-sm font-bold text-slate-700">Tempat Sampah Kosong</p>
                <p class="text-xs mt-1 text-slate-500">Tidak ada data terhapus untuk kategori ini.</p>
            </div>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead>
                    <tr class="bg-slate-100 text-slate-600 text-[11px] uppercase tracking-wider border-b border-slate-200">
                        <th class="py-3.5 px-4 font-bold">Informasi Data</th>
                        <th class="py-3.5 px-4 font-bold">Tanggal Dihapus</th>
                        <th class="py-3.5 px-4 text-center font-bold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($data as $item)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="py-3 px-4">
                                {{-- Tampilkan info spesifik berdasarkan tab --}}
                                @if($tab === 'karyawan')
                                    <div class="font-bold text-slate-800">{{ $item->nama_lengkap }} ({{ $item->nik }})</div>
                                    <div class="text-[11px] text-slate-500">{{ $item->unitKerja->nama_unit ?? '-' }}</div>
                                @elseif($tab === 'unit-kerja')
                                    <div class="font-bold text-slate-800">{{ $item->nama_unit }}</div>
                                    <div class="text-[11px] text-slate-500">Divisi: {{ $item->divisi->nama_divisi ?? '-' }}</div>
                                @elseif($tab === 'posisi')
                                    <div class="font-bold text-slate-800">{{ $item->nama_posisi }}</div>
                                    <div class="text-[11px] text-slate-500">Unit: {{ $item->unitKerja->nama_unit ?? '-' }}</div>
                                @elseif($tab === 'user')
                                    <div class="font-bold text-slate-800">{{ $item->name }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $item->email }} · {{ strtoupper($item->role) }}</div>
                                @elseif($tab === 'shift')
                                    <div class="font-bold text-slate-800">{{ $item->nama_shift }}</div>
                                    <div class="text-[11px] text-slate-500">{{ substr($item->jam_masuk, 0, 5) }} - {{ substr($item->jam_pulang, 0, 5) }}</div>
                                @else
                                    <div class="font-bold text-slate-800">{{ $item->nama_divisi ?? $item->nama_golongan }}</div>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-slate-500 text-xs">
                                {{ $item->deleted_at->translatedFormat('d M Y, H:i') }}
                            </td>
                            <td class="py-3 px-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    {{-- Tombol Restore --}}
                                    <form action="{{ route('admin.recycle-bin.restore', [$tab, $item->id]) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 rounded-md bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200 text-xs font-bold transition-colors flex items-center gap-1">
                                            <span class="material-symbols-outlined text-[16px]">restore</span> Pulihkan
                                        </button>
                                    </form>

                                    {{-- Tombol Hapus Permanen --}}
                                    <form action="{{ route('admin.recycle-bin.force-delete', [$tab, $item->id]) }}" method="POST" class="inline"
                                          data-confirm="PERINGATAN! Data yang dihapus permanen tidak dapat dikembalikan. Yakin ingin menghapus <b>{{ $item->nama_lengkap ?? $item->nama_unit ?? $item->nama_shift ?? 'data ini' }}</b> selamanya?"
                                          data-confirm-type="danger"
                                          data-confirm-title="Hapus Permanen"
                                          data-confirm-text="Ya, Hapus Selamanya">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 rounded-md bg-red-50 text-red-700 hover:bg-red-100 border border-red-200 text-xs font-bold transition-colors flex items-center gap-1">
                                            <span class="material-symbols-outlined text-[16px]">delete_forever</span> Hapus Permanen
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
  </div>
@endsection