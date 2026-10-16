@extends('layouts.admin')

@section('title', 'Manajemen Akun Karyawan - HRIS')
@section('header_title', 'Sistem Akses')
@section('header_subtitle', 'Akun Pengguna & Penautan')

@section('content')
  

  @if($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg flex items-start gap-2 mb-4">
        <span class="material-symbols-outlined mt-0.5">error</span>
        <ul class="list-disc list-inside text-sm">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
  @endif

  <!-- Header Section -->
  <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white p-6 rounded-xl shadow-sm border border-slate-200 mb-6">
    <div>
      <h1 class="font-['Plus_Jakarta_Sans'] text-2xl text-slate-900 font-bold">Manajemen Akun Pegawai</h1>
      <p class="text-sm text-slate-500 mt-1">Daftar seluruh pegawai dan status akun login mereka.</p>
    </div>
  </div>

  <!-- Tabel Data Akun -->
  <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-slate-200">
    <table class="w-full text-left border-collapse">
      <thead>
        <tr class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider border-b border-slate-200">
          <th class="py-3 px-4 font-semibold">NIK</th>
          <th class="py-3 px-4 font-semibold">Nama Pegawai</th>
          <th class="py-3 px-4 font-semibold">Email Login</th>
          <th class="py-3 px-4 font-semibold">Status Akun</th>
          <th class="py-3 px-4 font-semibold text-center">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-100 text-sm">
        @forelse($karyawans as $pegawai)
        <tr class="hover:bg-slate-50 transition-colors">
          <td class="py-3 px-4 text-slate-600 font-mono text-xs">{{ $pegawai->nik }}</td>
          <td class="py-3 px-4 font-bold text-slate-800">{{ $pegawai->nama_lengkap }}</td>
          
          <td class="py-3 px-4">
              @if($pegawai->user)
                  <span class="text-slate-800 font-medium">{{ $pegawai->user->email }}</span>
              @else
                  <!-- Tampilkan Email dari Data HR jika akun belum ada -->
                  <span class="text-slate-500 font-medium">{{ $pegawai->email ?? 'Email belum diatur di profil' }}</span>
              @endif
          </td>

          <td class="py-3 px-4">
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

          <td class="py-3 px-4 text-center">
            <div class="flex items-center justify-center gap-3">
              @if($pegawai->user)
                  <button type="button" onclick="toggleModal('modal-reset-{{ $pegawai->user->id }}')" class="text-amber-600 hover:text-amber-800 font-semibold hover:underline transition-colors text-xs flex items-center gap-1 bg-amber-50 px-3 py-1.5 rounded-lg border border-amber-200">
                      <span class="material-symbols-outlined text-[14px]">key</span> Reset Sandi
                  </button>
              @else
                  <!-- Nonaktifkan tombol jika email di profil HR kosong -->
                  @if($pegawai->email)
                    <button type="button" onclick="toggleModal('modal-buat-{{ $pegawai->id }}')" class="text-blue-600 hover:text-blue-800 font-semibold hover:underline transition-colors text-xs flex items-center gap-1 bg-blue-50 px-3 py-1.5 rounded-lg border border-blue-200">
                        <span class="material-symbols-outlined text-[14px]">person_add</span> Buat Akun
                    </button>
                  @else
                    <span class="text-[10px] text-red-500 italic">Isi email di profil dulu</span>
                  @endif
              @endif
            </div>
          </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="py-8 text-center text-slate-500">Belum ada data Pegawai di sistem.</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
@endsection

@push('modals')
  @foreach($karyawans as $pegawai)
      
      @if(!$pegawai->user && $pegawai->email)
      <!-- MODAL BUAT AKUN -->
      <div class="modal opacity-0 pointer-events-none fixed inset-0 z-[100] flex items-center justify-center bg-black/50 backdrop-blur-sm" id="modal-buat-{{ $pegawai->id }}">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-md overflow-hidden transform transition-all text-left">
          <form action="{{ route('admin.users.store') }}" method="POST">
              @csrf
              <input type="hidden" name="karyawan_id" value="{{ $pegawai->id }}">
              
              <div class="bg-[#0b5e35] px-6 py-4 flex items-center justify-between text-white">
                  <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined">person_add</span>
                    <h3 class="font-['Plus_Jakarta_Sans'] font-bold text-lg">Buat Akun Baru</h3>
                  </div>
                  <button type="button" onclick="toggleModal('modal-buat-{{ $pegawai->id }}')" class="text-emerald-200 hover:text-white"><span class="material-symbols-outlined">close</span></button>
              </div>
              <div class="p-6">
                  <p class="text-sm text-slate-600 mb-4">Buat akun akses untuk <b class="text-slate-800">{{ $pegawai->nama_lengkap }}</b>.</p>
                  
                  <div class="space-y-4">
                      <div>
                        <label class="block text-[13px] font-semibold text-slate-700 mb-1">Email Login *</label>
                        <!-- Otomatis diisi dari data profil HR -->
                        <input type="email" name="email" value="{{ $pegawai->email }}" required class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] focus:outline-none bg-slate-50 text-slate-600" readonly>
                        <p class="text-[11px] text-slate-500 mt-1">Ditarik otomatis dari data HR.</p>
                      </div>
                      <div>
                        <label class="block text-[13px] font-semibold text-slate-700 mb-1">Password *</label>
                        <!-- Default ke password123 -->
                        <input type="text" name="password" required value="password123" class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] focus:outline-none font-mono text-sm">
                        <p class="text-[11px] text-slate-500 mt-1">Pegawai akan diminta mengubah sandi ini nanti.</p>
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

      @if($pegawai->user)
      <!-- MODAL RESET PASSWORD -->
      <div class="modal opacity-0 pointer-events-none fixed inset-0 z-[100] flex items-center justify-center bg-black/50 backdrop-blur-sm" id="modal-reset-{{ $pegawai->user->id }}">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-sm overflow-hidden transform transition-all text-left">
          <form action="{{ route('admin.users.reset-password', $pegawai->user->id) }}" method="POST">
              @csrf
              <div class="bg-amber-500 px-6 py-4 flex items-center justify-between text-white">
                  <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined">key</span>
                    <h3 class="font-['Plus_Jakarta_Sans'] font-bold text-lg">Reset Password</h3>
                  </div>
                  <button type="button" onclick="toggleModal('modal-reset-{{ $pegawai->user->id }}')" class="text-amber-100 hover:text-white"><span class="material-symbols-outlined">close</span></button>
              </div>
              <div class="p-6">
                  <p class="text-sm text-slate-600 mb-4">Masukkan password baru untuk akun <br><b class="text-slate-800">{{ $pegawai->user->email }}</b>.</p>
                  <div>
                    <label class="block text-[13px] font-semibold text-slate-700 mb-1">Password Baru *</label>
                    <!-- Otomatis diisi password123 juga agar praktis -->
                    <input type="text" name="password" required value="password123" class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-amber-500 focus:outline-none font-mono text-sm">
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