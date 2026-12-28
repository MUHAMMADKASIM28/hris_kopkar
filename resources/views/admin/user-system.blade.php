@extends('layouts.admin')

@section('title', 'Akun Fungsional - HRIS')
@section('header_title', 'Sistem Akses')
@section('header_subtitle', 'Akun Sistem')

@section('content')
  {{-- Grup Header & Tab (Dibuat rapat) --}}
  <div class="flex flex-col gap-2 mb-2">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
      <div>
        <h1 class="font-['Plus_Jakarta_Sans'] text-2xl text-slate-900 font-bold">Akun Fungsional (Super Admin, Admin HR & Pengurus)</h1>
        <p class="text-sm text-slate-500 mt-1">Akun khusus untuk akses sistem. Pengurus hanya mendapat akses baca pada ringkasan dan laporan.</p>
      </div>
      <button type="button" onclick="toggleModal('modal-tambah-sistem')" class="flex items-center gap-1.5 px-4 h-9 rounded-md bg-[#0b5e35] hover:bg-[#004424] text-white font-medium text-sm">
        <span class="material-symbols-outlined text-[18px]">person_add</span>
        <span>Buat Akun Fungsional</span>
      </button>
    </div>

    {{-- Tab Navigasi --}}
    <div class="flex items-center gap-2">
      <a href="{{ route('admin.user.index') }}" class="px-4 py-2 rounded-lg bg-white border border-slate-200 text-slate-600 font-bold text-sm hover:bg-slate-50 transition-colors">
          Akun Karyawan
      </a>
      <a href="{{ route('admin.users.system') }}" class="px-4 py-2 rounded-lg bg-[#0b5e35] text-white font-bold text-sm shadow-sm">
          Akun Fungsional (HR/Admin)
      </a>
    </div>
  </div>

  {{-- Tabel DataTable --}}
  <x-data-table-client
    :per-page="10"
    search-placeholder="Cari nama akun atau email..."
    :filters="[
        ['field' => 'role', 'placeholder' => 'Semua Role', 'options' => ['admin' => 'Super Admin', 'hr' => 'Admin HR', 'pengurus' => 'Pengurus']]
    ]"
  >
    <x-slot:header>
      <thead class="[&_tr]:border-b">
        <tr class="border-b border-slate-200 bg-slate-50/50">
          <th class="h-11 px-4 text-left font-medium text-slate-500">Nama Akun</th>
          <th class="h-11 px-4 text-left font-medium text-slate-500">Email Login</th>
          <th class="h-11 px-4 text-left font-medium text-slate-500">Role Akses</th>
          <th class="h-11 px-4 text-center font-medium text-slate-500">Aksi</th>
        </tr>
      </thead>
    </x-slot:header>

    @forelse($users as $user)
      <tr class="border-b border-slate-200 hover:bg-slate-50" data-role="{{ $user->role }}">
        <td class="p-4 font-bold text-slate-800">{{ $user->name }}</td>
        <td class="p-4 text-slate-600">{{ $user->email }}</td>
        <td class="p-4">
          @if($user->role === 'admin')
            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-red-50 text-red-700 text-[11px] font-bold border border-red-200">
              <span class="material-symbols-outlined text-[14px]">shield_person</span> SUPER ADMIN
            </span>
          @elseif($user->role === 'hr')
            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-blue-50 text-blue-700 text-[11px] font-bold border border-blue-200">
              <span class="material-symbols-outlined text-[14px]">support_agent</span> ADMIN HR
            </span>
          @else
            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-amber-50 text-amber-700 text-[11px] font-bold border border-amber-200">
              <span class="material-symbols-outlined text-[14px]">visibility</span> PENGURUS
            </span>
          @endif
        </td>
        <td class="p-4 text-center">
          @if($user->id !== Auth::id())
            <form action="{{ route('admin.users.destroy-system', $user->id) }}" method="POST" class="inline"
                  data-confirm="Yakin ingin menghapus akun fungsional <b>{{ $user->name }}</b>? Pastikan akses HR sudah dialihkan ke akun lain."
                  data-confirm-type="danger"
                  data-confirm-title="Hapus Akun Fungsional"
                  data-confirm-text="Ya, Hapus">
              @csrf @method('DELETE')
              <button type="submit" class="text-red-600 hover:text-red-800 font-bold hover:underline transition-colors text-xs">Hapus</button>
            </form>
          @else
            <span class="text-xs text-slate-400 italic">(Akun Anda)</span>
          @endif
        </td>
      </tr>
    @empty
      <tr data-empty="true">
        <td colspan="4" class="h-24 text-center text-slate-500">Belum ada Akun Fungsional terdaftar.</td>
      </tr>
    @endforelse
  </x-data-table-client>
@endsection

@push('modals')
  {{-- MODAL TAMBAH AKUN FUNGSIONAL --}}
  <div class="modal opacity-0 pointer-events-none fixed inset-0 z-[100] flex items-center justify-center bg-black/50 backdrop-blur-sm" id="modal-tambah-sistem">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-md overflow-hidden">
      <div class="bg-[#063826] px-6 py-4 border-b border-emerald-950 flex justify-between items-center">
        <div class="flex items-center gap-2 text-white">
          <span class="material-symbols-outlined">admin_panel_settings</span>
          <h3 class="font-bold text-lg">Buat Akun Sistem</h3>
        </div>
        <button type="button" onclick="toggleModal('modal-tambah-sistem')" class="text-emerald-200 hover:text-white"><span class="material-symbols-outlined">close</span></button>
      </div>
      <form action="{{ route('admin.users.system.store') }}" method="POST" class="p-6 space-y-4">
        @csrf
        <div class="bg-blue-50 p-3 rounded-lg border border-blue-200 mb-2">
            <p class="text-[11px] text-blue-800 leading-relaxed">Pilih akses sesuai tugas. Pengurus hanya dapat melihat ringkasan dan laporan, tanpa akses mengubah data atau memproses persetujuan.</p>
        </div>
        
        {{-- Input Nama --}}
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Jabatan / Akun *</label>
          <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: HR Manager Kopkar" class="w-full h-10 px-3 rounded-lg border @error('name') border-red-500 @else border-slate-300 @enderror focus:ring-2 focus:ring-[#0b5e35] outline-none">
          @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        {{-- Input Email --}}
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1">Email Login *</label>
          <input type="email" name="email" value="{{ old('email') }}" required placeholder="Contoh: hr@kopkar.test" class="w-full h-10 px-3 rounded-lg border @error('email') border-red-500 bg-red-50 @else border-slate-300 @enderror focus:ring-2 focus:ring-[#0b5e35] outline-none">
          @error('email')<p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>@enderror
        </div>

        {{-- Input Password --}}
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1">Password awal *</label>
          <input type="password" name="password" required minlength="8" autocomplete="new-password" class="w-full h-10 px-3 rounded-lg border @error('password') border-red-500 @else border-slate-300 @enderror focus:ring-2 focus:ring-[#0b5e35] outline-none font-mono text-sm">
          @error('password')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1">Konfirmasi Password *</label>
          <input type="password" name="password_confirmation" required minlength="8" autocomplete="new-password" class="w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none font-mono text-sm">
        </div>

        {{-- Input Role --}}
                <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1">Role Akses *</label>
          <x-select 
              name="role" 
              required 
              placeholder="-- Pilih Role --" 
              :value="old('role')"
              :options="['admin' => 'Super Admin', 'hr' => 'Admin HR', 'pengurus' => 'Pengurus']" 
              class="font-bold"
          />
          @error('role')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="pt-4 flex justify-end gap-2 border-t border-slate-100 mt-6">
          <button type="button" onclick="toggleModal('modal-tambah-sistem')" class="px-4 py-2 rounded-lg bg-slate-100 text-slate-700 font-medium hover:bg-slate-200">Batal</button>
          <button type="submit" class="px-4 py-2 rounded-lg bg-[#0b5e35] text-white font-medium hover:bg-[#004424]">Simpan Akun</button>
        </div>
      </form>
    </div>
  </div>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        @if($errors->any())
            toggleModal('modal-tambah-sistem');
        @endif
    });
</script>
@endpush