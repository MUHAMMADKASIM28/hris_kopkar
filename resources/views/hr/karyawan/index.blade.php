@extends('layouts.hr')

@section('title', 'Master Karyawan - HRIS')
@section('header_title', 'Data Pegawai')
@section('header_subtitle', 'Daftar Karyawan Aktif')

@section('content')
 

  <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white p-6 rounded-xl shadow-sm border border-slate-200">
    <div>
      <h1 class="font-['Plus_Jakarta_Sans'] text-2xl text-slate-900 font-bold">Master Data Karyawan</h1>
      <p class="text-sm text-slate-500 mt-1">Kelola data kepegawaian, jabatan, dan kesejahteraan karyawan.</p>
    </div>
    <a href="{{ route('hr.karyawan.create') }}" class="flex items-center justify-center gap-2 px-5 py-2.5 rounded-lg bg-[#0b5e35] hover:bg-[#063826] text-white transition-colors shadow-md font-bold text-sm">
      <span class="material-symbols-outlined text-[20px]">person_add</span>
      <span>Tambah Pegawai Baru</span>
    </a>
  </div>

  <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-slate-200">
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse whitespace-nowrap">
        <thead>
          <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider border-b border-slate-200">
            <th class="py-4 px-5 font-bold">NIP / NIK</th>
            <th class="py-4 px-5 font-bold">Nama Lengkap</th>
            <th class="py-4 px-5 font-bold">Status</th>
            <th class="py-4 px-5 font-bold">Unit Kerja</th>
            <th class="py-4 px-5 font-bold">Posisi & Jabatan</th>
            <th class="py-4 px-5 font-bold text-center">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-sm">
          @forelse($karyawans as $karyawan)
          <tr class="hover:bg-slate-50/70 transition-colors">
            <td class="py-3 px-5 font-mono font-bold text-slate-600">{{ $karyawan->nik }}</td>
            <td class="py-3 px-5 font-bold text-slate-900">{{ $karyawan->nama_lengkap }}</td>
            
            {{-- KOLOM STATUS --}}
            <td class="py-3 px-5">
              @if($karyawan->status_karyawan === 'Organik')
                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold border border-emerald-100">Organik</span>
              @elseif($karyawan->status_karyawan === 'PKWT')
                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-semibold border border-blue-100">PKWT</span>
              @elseif($karyawan->status_karyawan === 'OS')
                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 text-xs font-semibold border border-amber-100">Outsourcing</span>
              @else
                <span class="text-slate-400 text-xs">-</span>
              @endif
            </td>
            
            {{-- KOLOM UNIT KERJA (dengan badge warna divisi) --}}
            <td class="py-3 px-5">
              @if($karyawan->unitKerja)
                <div class="flex flex-col">
                  <span class="font-semibold text-slate-700">{{ $karyawan->unitKerja->nama_unit }}</span>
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
            
            {{-- KOLOM POSISI --}}
            <td class="py-3 px-5">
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
            
            <td class="py-3 px-5 text-center">
    <div class="flex items-center justify-center gap-3">
        <a href="{{ route('hr.karyawan.show', $karyawan->id) }}" class="text-blue-600 hover:text-blue-800 font-medium hover:underline transition-colors">Detail</a>
        <a href="{{ route('hr.karyawan.edit', $karyawan->id) }}" class="text-amber-600 hover:text-amber-800 font-medium hover:underline transition-colors">Edit</a>
        <button type="button" onclick="toggleModal('modal-hapus-{{ $karyawan->id }}')" class="text-red-600 hover:text-red-800 font-medium hover:underline transition-colors">Hapus</button>
    </div>
</td>
          </tr>
          @empty
          <tr>
              <td colspan="6" class="py-12 text-center">
                <div class="flex flex-col items-center justify-center text-slate-400">
                  <span class="material-symbols-outlined text-5xl mb-2">group_off</span>
                  <p class="font-medium text-slate-500">Belum ada data Karyawan yang terdaftar.</p>
                </div>
              </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection

@push('modals')
  <!-- MODAL HAPUS KARYAWAN -->
  @foreach($karyawans as $karyawan)
    <div class="modal opacity-0 pointer-events-none fixed inset-0 z-[100] flex items-center justify-center bg-black/50 backdrop-blur-sm transition-opacity duration-300" id="modal-hapus-{{ $karyawan->id }}">
      <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm overflow-hidden transform transition-all text-center">
        <div class="p-6">
          <div class="w-16 h-16 rounded-full bg-red-50 flex items-center justify-center mx-auto mb-4 border-[6px] border-red-100">
            <span class="material-symbols-outlined text-red-600 text-3xl">delete_forever</span>
          </div>
          <h3 class="font-['Plus_Jakarta_Sans'] font-bold text-xl text-slate-900 mb-2">Hapus Pegawai?</h3>
          <p class="text-sm text-slate-500 mb-6">Apakah Anda yakin ingin menghapus data pegawai <span class="font-bold text-slate-800">{{ $karyawan->nama_lengkap }}</span> beserta akun login-nya? Tindakan ini tidak dapat dibatalkan.</p>
          
          <div class="flex items-center justify-center gap-3">
            <button type="button" onclick="toggleModal('modal-hapus-{{ $karyawan->id }}')" class="px-4 py-2.5 w-full rounded-lg bg-slate-100 text-slate-700 font-bold hover:bg-slate-200 transition-colors">Batal</button>
            <form action="{{ route('hr.karyawan.destroy', $karyawan->id) }}" method="POST" class="w-full">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2.5 w-full rounded-lg bg-red-600 text-white font-bold hover:bg-red-700 shadow-md transition-colors">Ya, Hapus Data</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  @endforeach
@endpush