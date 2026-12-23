@extends('layouts.admin')

@section('title', 'Akun Karyawan - HRIS')
@section('header_title', 'Sistem Akses')
@section('header_subtitle', 'Akun Karyawan')

@section('content')
  {{-- Grup Header & Tab (Dibuat rapat) --}}
  <div class="flex flex-col gap-2 mb-2">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
      <div>
        <h1 class="font-['Plus_Jakarta_Sans'] text-2xl text-slate-900 font-bold">Akun Karyawan</h1>
        <p class="text-sm text-slate-500 mt-1">Akun personal untuk login absensi, pengajuan cuti, dan melihat profil.</p>
      </div>
    </div>

    {{-- Tab Navigasi --}}
    <div class="flex items-center gap-2">
      <a href="{{ route('admin.user.index') }}" class="px-4 py-2 rounded-lg bg-[#0b5e35] text-white font-bold text-sm shadow-sm">
          Akun Karyawan
      </a>
      <a href="{{ route('admin.users.system') }}" class="px-4 py-2 rounded-lg bg-white border border-slate-200 text-slate-600 font-bold text-sm hover:bg-slate-50 transition-colors">
          Akun Fungsional (HR/Admin)
      </a>
    </div>
  </div>

  <x-data-table-client
    :per-page="10"
    search-placeholder="Cari nama pegawai atau NIK..."
    :filters="[
        ['field' => 'akun', 'placeholder' => 'Semua Status Akun', 'options' => ['1' => 'Aktif', '0' => 'Belum Ada']]
    ]"
  >
    <x-slot:header>
      <thead class="[&_tr]:border-b">
        <tr class="border-b border-slate-200 bg-slate-50/50">
          <th class="h-11 px-4 text-left font-medium text-slate-500">NIK</th>
          <th class="h-11 px-4 text-left font-medium text-slate-500">Nama Pegawai</th>
          <th class="h-11 px-4 text-left font-medium text-slate-500">Email Login</th>
          <th class="h-11 px-4 text-left font-medium text-slate-500">Status Akun</th>
          <th class="h-11 px-4 text-center font-medium text-slate-500">Aksi</th>
        </tr>
      </thead>
    </x-slot:header>

    @forelse($karyawans as $pegawai)
      <tr class="border-b border-slate-200 hover:bg-slate-50" data-akun="{{ $pegawai->user ? '1' : '0' }}">
        <td class="p-4 font-mono text-xs text-slate-600">{{ $pegawai->nik }}</td>
        <td class="p-4 font-bold text-slate-800">{{ $pegawai->nama_lengkap }}</td>
        
        <td class="p-4">
          @if($pegawai->user)
            <span class="text-slate-800 font-medium">{{ $pegawai->user->email }}</span>
          @else
            <span class="text-slate-500">{{ $pegawai->email ?? 'Email belum diatur di profil' }}</span>
          @endif
        </td>

        <td class="p-4">
          @if($pegawai->user)
            <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-100 text-[11px] font-bold inline-flex items-center gap-1">
              <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Aktif
            </span>
          @else
            <span class="px-2.5 py-1 rounded-full bg-red-50 text-red-700 border border-red-100 text-[11px] font-bold inline-flex items-center gap-1">
              <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Belum Ada
            </span>
          @endif
        </td>

        <td class="p-4 text-center">
          <div class="flex items-center justify-center gap-3">
            @if($pegawai->user)
              <button type="button" onclick="toggleModal('modal-reset-{{ $pegawai->user->id }}')" class="text-amber-600 hover:text-amber-800 font-medium transition-colors text-xs flex items-center gap-1 bg-amber-50 hover:bg-amber-100 px-3 py-1.5 rounded-md border border-amber-200">
                <span class="material-symbols-outlined text-[14px]">key</span> Reset Sandi
              </button>
            @else
              @if($pegawai->email)
                <button type="button" onclick="toggleModal('modal-buat-{{ $pegawai->id }}')" class="text-blue-600 hover:text-blue-800 font-medium transition-colors text-xs flex items-center gap-1 bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-md border border-blue-200">
                  <span class="material-symbols-outlined text-[14px]">person_add</span> Buat Akun
                </button>
              @else
                <span class="text-[10px] text-red-500 italic font-medium">Isi email di profil dulu</span>
              @endif
            @endif
          </div>
        </td>
      </tr>
    @empty
      <tr data-empty="true">
        <td colspan="5" class="h-24 text-center text-slate-500">Belum ada data Pegawai.</td>
      </tr>
    @endforelse
  </x-data-table-client>
@endsection

@push('modals')
  @foreach($karyawans as $pegawai)
    {{-- MODAL BUAT AKUN BARU --}}
    @if(!$pegawai->user && $pegawai->email)
      <div class="modal opacity-0 pointer-events-none fixed inset-0 z-[100] flex items-center justify-center bg-black/50 backdrop-blur-sm" id="modal-buat-{{ $pegawai->id }}">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-md overflow-hidden">
          <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf
            <input type="hidden" name="karyawan_id" value="{{ $pegawai->id }}">
            <div class="bg-[#0b5e35] px-6 py-4 flex items-center justify-between text-white">
              <div class="flex items-center gap-2">
                <span class="material-symbols-outlined">person_add</span>
                <h3 class="font-bold text-lg">Buat Akun Baru</h3>
              </div>
              <button type="button" onclick="toggleModal('modal-buat-{{ $pegawai->id }}')" class="text-emerald-200 hover:text-white"><span class="material-symbols-outlined">close</span></button>
            </div>
            <div class="p-6">
              <p class="text-sm text-slate-600 mb-4">Buat akun akses untuk <b class="text-slate-800">{{ $pegawai->nama_lengkap }}</b>.</p>
              <div class="space-y-4">
                <div>
                  <label class="block text-[13px] font-semibold text-slate-700 mb-1">Email Login *</label>
                  <input type="email" name="email" value="{{ $pegawai->email }}" required readonly class="w-full h-10 px-3 rounded-lg border border-slate-300 bg-slate-50 text-slate-600 outline-none">
                  <p class="text-[11px] text-slate-500 mt-1">Ditarik otomatis dari data HR.</p>
                </div>
                <div>
                  <label class="block text-[13px] font-semibold text-slate-700 mb-1">Password awal *</label>
                  <input type="password" name="password" required minlength="8" autocomplete="new-password" class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none font-mono text-sm">
                  <p class="text-[11px] text-slate-500 mt-1">Gunakan password unik. Pegawai wajib menggantinya saat login pertama.</p>
                </div>
                <div>
                  <label class="block text-[13px] font-semibold text-slate-700 mb-1">Konfirmasi Password *</label>
                  <input type="password" name="password_confirmation" required minlength="8" autocomplete="new-password" class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none font-mono text-sm">
                </div>
              </div>
            </div>
            <div class="p-4 bg-slate-50 border-t border-slate-100 flex justify-end gap-2">
              <button type="button" onclick="toggleModal('modal-buat-{{ $pegawai->id }}')" class="px-4 py-2 rounded-lg bg-white border border-slate-300 text-slate-700 font-medium hover:bg-slate-50">Batal</button>
              <button type="submit" class="px-4 py-2 rounded-lg bg-[#0b5e35] text-white font-medium hover:bg-[#004424]">Simpan Akun</button>
            </div>
          </form>
        </div>
      </div>
    @endif

    {{-- MODAL RESET SANDI --}}
    @if($pegawai->user)
      <div class="modal opacity-0 pointer-events-none fixed inset-0 z-[100] flex items-center justify-center bg-black/50 backdrop-blur-sm" id="modal-reset-{{ $pegawai->user->id }}">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-sm overflow-hidden">
          <form action="{{ route('admin.users.reset-password', $pegawai->user->id) }}" method="POST">
            @csrf
            <div class="bg-amber-500 px-6 py-4 flex items-center justify-between text-white">
              <div class="flex items-center gap-2">
                <span class="material-symbols-outlined">key</span>
                <h3 class="font-bold text-lg">Reset Password</h3>
              </div>
              <button type="button" onclick="toggleModal('modal-reset-{{ $pegawai->user->id }}')" class="text-amber-100 hover:text-white"><span class="material-symbols-outlined">close</span></button>
            </div>
            <div class="p-6">
              <p class="text-sm text-slate-600 mb-4">Masukkan password baru untuk akun <br><b class="text-slate-800">{{ $pegawai->user->email }}</b>.</p>
              <div class="space-y-3">
                <div>
                  <label class="block text-[13px] font-semibold text-slate-700 mb-1">Password Baru *</label>
                  <input type="password" name="password" required minlength="8" autocomplete="new-password" class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-amber-500 outline-none font-mono text-sm">
                </div>
                <div>
                  <label class="block text-[13px] font-semibold text-slate-700 mb-1">Konfirmasi Password Baru *</label>
                  <input type="password" name="password_confirmation" required minlength="8" autocomplete="new-password" class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-amber-500 outline-none font-mono text-sm">
                </div>
              </div>
            </div>
            <div class="p-4 bg-slate-50 border-t border-slate-100 flex justify-end gap-2">
              <button type="button" onclick="toggleModal('modal-reset-{{ $pegawai->user->id }}')" class="px-4 py-2 rounded-lg bg-white border border-slate-300 text-slate-700 font-medium hover:bg-slate-50">Batal</button>
              <button type="submit" class="px-4 py-2 rounded-lg bg-amber-500 text-white font-medium hover:bg-amber-600">Simpan Password</button>
            </div>
          </form>
        </div>
      </div>
    @endif
  @endforeach
@endpush