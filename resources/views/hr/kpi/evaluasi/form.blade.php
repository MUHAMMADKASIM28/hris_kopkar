@extends('layouts.hr')

@section('title', 'Form Penilaian KPI - HRIS')
@section('header_title', 'Kinerja')
@section('header_subtitle', 'Form Penilaian KPI')

@section('content')
  {{-- Tambahkan x-data untuk kontrol modal Alpine --}}
  <div class="w-full max-w-5xl mx-auto flex flex-col gap-4" x-data="{ showConfirmFinal: false }">

      {{-- Header --}}
      <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-200 flex items-center justify-between">
          <a href="{{ route('hr.kpi.evaluasi.index', ['periode' => $periode]) }}" class="inline-flex items-center gap-1 text-sm font-bold text-slate-600 hover:text-[#0b5e35] transition-colors">
              <span class="material-symbols-outlined text-[18px]">arrow_back</span>
              Kembali
          </a>
          <div class="text-sm font-bold text-slate-700">
              Periode: {{ \Carbon\Carbon::createFromFormat('Y-m', $periode)->translatedFormat('F Y') }}
          </div>
      </div>

      {{-- Profil Karyawan --}}
      <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5 flex items-center gap-4">
          <div class="w-14 h-14 rounded-full bg-emerald-100 flex items-center justify-center text-[#0b5e35] font-bold text-xl border-2 border-emerald-200">
              {{ strtoupper(substr($karyawan->nama_lengkap, 0, 1)) }}
          </div>
          <div>
              <h2 class="font-bold text-slate-800 text-lg">{{ $karyawan->nama_lengkap }}</h2>
              <div class="text-sm text-slate-500">
                  NIK: <span class="font-mono">{{ $karyawan->nik }}</span> · Jabatan: <span class="font-bold text-slate-700">{{ $karyawan->posisi->nama_posisi ?? '-' }}</span>
              </div>
          </div>
      </div>

      {{-- Notifikasi status --}}
      @if($evaluation && $evaluation->status === 'final')
          <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-4 flex items-center gap-3">
              <span class="material-symbols-outlined text-emerald-600">verified</span>
              <div class="text-sm text-emerald-800">
                  <strong>Penilaian sudah difinalisasi.</strong> Nilai tidak dapat diubah kecuali dibuka kunci oleh HR.
              </div>
          </div>
      @endif

      {{-- Form Penilaian --}}
      <form id="form-kpi-evaluasi" action="{{ route('hr.kpi.evaluasi.store', $karyawan->id) }}" method="POST" class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
          @csrf
          <input type="hidden" name="periode" value="{{ $periode }}">
          <input type="hidden" name="status" id="status-field" value="draft">

          <div class="ui-table-scroll overflow-x-auto" data-scroll-hint role="region" aria-label="Tabel data. Geser secara horizontal untuk melihat semua kolom." tabindex="0">
              <table class="ui-data-table w-full text-sm text-left">
                  <thead>
                      <tr class="border-b border-slate-200 bg-slate-50/50 text-[11px] uppercase tracking-wider text-slate-500">
                          <th class="h-11 px-4 font-semibold w-1/2">Indikator KPI & Target</th>
                          <th class="h-11 px-4 font-semibold text-center w-16">Bobot</th>
                          <th class="h-11 px-4 font-semibold text-center w-32">Realisasi (0-100)</th>
                          <th class="h-11 px-4 font-semibold text-center w-24">Skor Akhir</th>
                      </tr>
                  </thead>
                  <tbody class="divide-y divide-slate-100" id="kpi-table-body">
                      @foreach($kpiTemplates as $template)
                          @php
                              $detail = $evaluation ? $evaluation->details->where('kpi_template_id', $template->id)->first() : null;
                              $oldRealisasi = $detail ? $detail->realisasi : '';
                              $isLocked = $evaluation && $evaluation->status === 'final';
                          @endphp
                          <tr class="hover:bg-slate-50">
                              <td class="py-3 px-4">
                                  <div class="font-bold text-slate-800 text-sm">{{ $template->nama_kpi }}</div>
                                  <div class="text-[11px] text-slate-500 mt-1">Target: {{ $template->target }}</div>
                              </td>
                              <td class="py-3 px-4 text-center font-bold text-slate-700 bg-slate-50/50">
                                  {{ $template->bobot }}%
                                  <input type="hidden" class="bobot-input" value="{{ $template->bobot }}">
                              </td>
                              <td class="py-3 px-4">
                                  <input type="number" name="realisasi[{{ $template->id }}]"
                                      value="{{ old('realisasi.'.$template->id, $oldRealisasi) }}"
                                      required min="0" max="100" step="0.01"
                                      @if($isLocked) disabled @endif
                                      class="realisasi-input w-full h-10 px-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-[#0b5e35] outline-none text-center font-bold text-lg disabled:bg-slate-100 disabled:cursor-not-allowed"
                                      placeholder="0">
                              </td>
                              <td class="py-3 px-4 text-center font-bold text-blue-700 text-lg skor-cell bg-blue-50/30">
                                  {{ $detail ? number_format($detail->skor_akhir, 2) : '0.00' }}
                              </td>
                          </tr>
                      @endforeach
                  </tbody>
                  <tfoot class="bg-slate-50 border-t-2 border-slate-300">
                      <tr>
                          <td colspan="3" class="py-4 px-4 text-right font-bold text-slate-800 uppercase tracking-wider">Total Skor KPI</td>
                          <td class="py-4 px-4 text-center font-bold text-2xl text-emerald-700 bg-emerald-50" id="total-skor">
                              {{ $evaluation ? number_format($evaluation->total_score, 2) : '0.00' }}
                          </td>
                      </tr>
                  </tfoot>
              </table>
          </div>

          {{-- Tombol Aksi --}}
          <div class="p-4 border-t border-slate-200 bg-slate-50 flex items-center justify-end gap-3">
              @if($evaluation && $evaluation->status === 'final')
                  <div class="text-amber-600 text-sm font-bold mr-auto flex items-center gap-1">
                      <span class="material-symbols-outlined text-[18px]">lock</span>
                      Penilaian sudah difinalisasi.
                  </div>
                  <button type="button" onclick="document.getElementById('form-unfinalize').requestSubmit()"
                      class="px-5 py-2 rounded-lg bg-white border border-amber-300 text-amber-700 font-bold hover:bg-amber-50 text-sm flex items-center gap-1">
                      <span class="material-symbols-outlined text-[18px]">lock_open</span>
                      Buka Kunci untuk Edit
                  </button>
              @else
                  <button type="button" id="btn-draft" onclick="submitEvaluasi('draft')"
                      class="px-5 py-2 rounded-lg bg-white border border-slate-300 text-slate-700 font-bold hover:bg-slate-100 text-sm">
                      Simpan Draft
                  </button>
                  <button type="button" id="btn-final" @click="showConfirmFinal = true"
                      class="px-5 py-2 rounded-lg bg-[#0b5e35] text-white font-bold hover:bg-[#004424] text-sm shadow-sm">
                      Finalisasi Nilai
                  </button>
              @endif
          </div>
      </form>

      {{-- Form unfinalize (hidden) --}}
      @if($evaluation && $evaluation->status === 'final')
      <form id="form-unfinalize" action="{{ route('hr.kpi.evaluasi.unfinalize', $karyawan->id) }}" method="POST"
            data-confirm="Buka kunci penilaian ini? Status akan dikembalikan ke draft dan bisa diedit kembali."
            data-confirm-type="warning" data-confirm-title="Buka Kunci Penilaian" data-confirm-text="Ya, Buka Kunci">
          @csrf
          <input type="hidden" name="periode" value="{{ $periode }}">
      </form>
      @endif

      {{-- MODAL KONFIRMASI FINALISASI (ALPINE JS) --}}
      <div x-show="showConfirmFinal" style="display: none;" class="fixed inset-0 z-[100] flex items-center justify-center bg-black/50 backdrop-blur-sm">
          <div class="bg-white rounded-xl shadow-2xl w-full max-w-md overflow-hidden" @click.outside="showConfirmFinal = false">
              <div class="p-6 text-center">
                  <div class="w-16 h-16 rounded-full bg-amber-100 flex items-center justify-center mx-auto mb-4">
                      <span class="material-symbols-outlined text-3xl text-amber-600">warning</span>
                  </div>
                  <h3 class="text-lg font-bold text-slate-800 mb-2">Finalisasi Penilaian?</h3>
                  <p class="text-sm text-slate-500">Nilai yang sudah final sebaiknya tidak diubah lagi. Pastikan seluruh realisasi sudah terisi dengan benar.</p>
              </div>
              <div class="bg-slate-50 px-6 py-4 flex justify-end gap-3 border-t border-slate-100">
                  <button type="button" @click="showConfirmFinal = false" class="px-4 py-2 rounded-lg bg-white border border-slate-300 text-slate-700 font-bold hover:bg-slate-100 text-sm">
                      Batal
                  </button>
                  <button type="button" @click="showConfirmFinal = false; submitEvaluasi('final')" class="px-4 py-2 rounded-lg bg-[#0b5e35] text-white font-bold hover:bg-[#004424] text-sm shadow-sm">
                      Ya, Finalisasi
                  </button>
              </div>
          </div>
      </div>

  </div>
@endsection

@push('scripts')
<script>
    let evaluasiSubmitting = false;

    function submitEvaluasi(status) {
        const form = document.getElementById('form-kpi-evaluasi');
        if (!form || evaluasiSubmitting) return;

        // Validasi lebih dulu agar tombol tidak terkunci jika form belum valid.
        if (!form.reportValidity()) return;

        evaluasiSubmitting = true;

        // Set status ke hidden input
        document.getElementById('status-field').value = status;

        // Manual Loading State agar terlihat responsif
        const btnDraft = document.getElementById('btn-draft');
        const btnFinal = document.getElementById('btn-final');
        
        if (btnDraft) { btnDraft.disabled = true; btnDraft.classList.add('opacity-50'); }
        if (btnFinal) { 
            btnFinal.disabled = true; 
            btnFinal.innerHTML = `
                <div class="flex items-center justify-center gap-2">
                    <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    <span>Memproses...</span>
                </div>`;
        }

        form.requestSubmit();
    }

    document.addEventListener('DOMContentLoaded', function() {
        const inputs = document.querySelectorAll('.realisasi-input');
        const totalCell = document.getElementById('total-skor');

        function calculateTotal() {
            let total = 0;
            inputs.forEach(input => {
                const row = input.closest('tr');
                const bobot = parseFloat(row.querySelector('.bobot-input').value) || 0;
                const realisasi = parseFloat(input.value) || 0;
                const skorCell = row.querySelector('.skor-cell');

                let skor = (realisasi * bobot) / 100;
                if (skor > bobot) skor = bobot;

                skorCell.textContent = skor.toFixed(2);
                total += skor;
            });
            totalCell.textContent = total.toFixed(2);
        }

        inputs.forEach(input => {
            input.addEventListener('input', calculateTotal);
        });

        calculateTotal();
    });
</script>
@endpush