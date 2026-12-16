@extends('layouts.hr')

@section('title', 'Master Karyawan - HRIS')
@section('header_title', 'Data Pegawai')
@section('header_subtitle', 'Daftar Karyawan Aktif')

@section('content')
  
  {{-- Header & Tombol Aksi (Dibuat Rapat) --}}
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-4">
    <div>
      <h1 class="font-['Plus_Jakarta_Sans'] text-2xl text-slate-900 font-bold">Master Data Karyawan</h1>
      <p class="text-sm text-slate-500 mt-1">Kelola data kepegawaian, jabatan, dan kesejahteraan karyawan.</p>
    </div>
    
    {{-- Grup Tombol Kanan: Export & Tambah --}}
    <div class="flex items-center gap-2">
        <x-export-buttons 
            :excelRoute="route('hr.karyawan.export-excel')"
            :pdfRoute="route('hr.karyawan.export-pdf')"
        />

        <a href="{{ route('hr.karyawan.create') }}" class="flex items-center justify-center gap-1.5 px-4 h-10 rounded-lg bg-[#0b5e35] hover:bg-[#004424] text-white font-bold text-sm transition-colors shadow-sm whitespace-nowrap">
          <span class="material-symbols-outlined text-[18px]">person_add</span>
          <span>Tambah Karyawan</span>
        </a>
    </div>
  </div>

  {{-- Tabel Data Karyawan --}}
  <x-data-table-client
    :per-page="10"
    search-placeholder="Cari nama, NIK, atau posisi..."
    :filters="[
        ['field' => 'status', 'placeholder' => 'Semua Status', 'options' => [
            'Organik' => 'Organik', 
            'PKWT' => 'PKWT', 
            'OS' => 'Outsourcing'
        ]]
    ]"
  >
    <x-slot:header>
      <thead class="[&_tr]:border-b">
        <tr class="border-b border-slate-200 bg-slate-50/50">
          <th class="h-11 px-4 text-left font-medium text-slate-500">NIP / NIK</th>
          <th class="h-11 px-4 text-left font-medium text-slate-500">Nama Lengkap</th>
          <th class="h-11 px-4 text-left font-medium text-slate-500">Status</th>
          <th class="h-11 px-4 text-left font-medium text-slate-500">Unit Kerja</th>
          <th class="h-11 px-4 text-left font-medium text-slate-500">Posisi & Jabatan</th>
          <th class="h-11 px-4 text-center font-medium text-slate-500">Aksi</th>
        </tr>
      </thead>
    </x-slot:header>

    @forelse($karyawans as $karyawan)
      <tr class="border-b border-slate-200 hover:bg-slate-50" data-status="{{ $karyawan->status_karyawan }}">
        <td class="p-4 font-mono text-xs font-bold text-slate-600">{{ $karyawan->nik }}</td>
        <td class="p-4 font-bold text-slate-900">{{ $karyawan->nama_lengkap }}</td>
        
        <td class="p-4">
          @if($karyawan->status_karyawan === 'Organik')
            <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-bold border border-emerald-100">Organik</span>
          @elseif($karyawan->status_karyawan === 'PKWT')
            <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 text-[11px] font-bold border border-blue-100">PKWT</span>
          @elseif($karyawan->status_karyawan === 'OS')
            <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 text-[11px] font-bold border border-amber-100">Outsourcing</span>
          @else
            <span class="text-slate-400 text-xs">-</span>
          @endif
        </td>
        
        <td class="p-4">
          @if($karyawan->unitKerja)
            <div class="flex flex-col">
              <span class="text-sm font-semibold text-slate-700">{{ $karyawan->unitKerja->nama_unit }}</span>
              @if($karyawan->unitKerja->divisi)
                <span @class([
                    'text-[11px] font-semibold mt-0.5',
                    'text-purple-600' => $karyawan->unitKerja->divisi->nama_divisi === 'Bisnis',
                    'text-blue-600'   => $karyawan->unitKerja->divisi->nama_divisi === 'Non Bisnis',
                    'text-slate-600'  => !in_array($karyawan->unitKerja->divisi->nama_divisi, ['Bisnis', 'Non Bisnis']),
                ])>
                  {{ $karyawan->unitKerja->divisi->nama_divisi }}
                </span>
              @endif
            </div>
          @else
            <span class="text-slate-400">-</span>
          @endif
        </td>
        
        <td class="p-4">
          @if($karyawan->posisi)
            <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-blue-50 text-blue-700 font-bold text-xs border border-blue-100">
              {{ $karyawan->posisi->nama_posisi }}
            </span>
          @elseif($karyawan->direktorat)
            <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-purple-50 text-purple-700 font-bold text-xs border border-purple-100">
              {{ $karyawan->direktorat }}
            </span>
          @else
            <span class="text-slate-400">-</span>
          @endif
        </td>
        
        <td class="p-4 text-center">
          <div class="flex items-center justify-center gap-3">
            <a href="{{ route('hr.karyawan.show', $karyawan->id) }}" class="text-blue-600 hover:text-blue-800 font-medium hover:underline transition-colors text-sm">Detail</a>
            <a href="{{ route('hr.karyawan.edit', $karyawan->id) }}" class="text-amber-600 hover:text-amber-800 font-medium hover:underline transition-colors text-sm">Edit</a>
            
            {{-- TOMBOL HAPUS MENGGUNAKAN CONFIRM DIALOG --}}
            <form action="{{ route('hr.karyawan.destroy', $karyawan->id) }}" method="POST" class="inline"
                  data-confirm="Apakah Anda yakin ingin menghapus data pegawai <b>{{ $karyawan->nama_lengkap }}</b> beserta akun login-nya? Tindakan ini tidak dapat dibatalkan."
                  data-confirm-type="danger"
                  data-confirm-title="Hapus Pegawai"
                  data-confirm-text="Ya, Hapus Data">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-red-600 hover:text-red-800 font-medium hover:underline transition-colors text-sm">Hapus</button>
            </form>
            
          </div>
        </td>
      </tr>
    @empty
      <tr data-empty="true">
        <td colspan="6" class="h-24 text-center text-slate-500">Belum ada data Karyawan.</td>
      </tr>
    @endforelse
  </x-data-table-client>
@endsection