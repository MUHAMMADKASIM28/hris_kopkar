<?php

namespace App\Console\Commands;

use App\Models\Absensi;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class HapusFotoAbsensiLama extends Command
{
    /**
     * Nama command yang dipanggil di terminal.
     * Contoh: php artisan absensi:hapus-foto-lama --hari=30
     */
    protected $signature = 'absensi:hapus-foto-lama {--hari=30}';

    /**
     * Deskripsi command (muncul di php artisan list).
     */
    protected $description = 'Hapus file foto absensi yang lebih tua dari N hari (default 30)';

    public function handle(): int
    {
        $hari  = (int) $this->option('hari');
        $batas = Carbon::now()->subDays($hari);
        $disk  = Storage::disk('public');

        $this->info("Mencari absensi sebelum {$batas->format('Y-m-d')} (lebih dari {$hari} hari)...");

        // Ambil absensi yang lebih tua dari N hari & masih punya nama file
        $data = Absensi::where('tanggal', '<', $batas->toDateString())
            ->where(function ($q) {
                $q->whereNotNull('foto_masuk')
                  ->orWhereNotNull('foto_pulang');
            })
            ->get();

        if ($data->isEmpty()) {
            $this->info('Tidak ada absensi lama yang perlu diproses.');
            return self::SUCCESS;
        }

        $this->info("Ditemukan {$data->count()} baris absensi lama. Memproses...");

        $hapusMasuk   = 0;
        $hapusPulang  = 0;
        $fileNotFound = 0;

        foreach ($data as $row) {
            $update = [];

            // Proses foto masuk
            if ($row->foto_masuk) {
                $path = 'absensi/' . $row->foto_masuk;
                if ($disk->exists($path)) {
                    $disk->delete($path);
                    $update['foto_masuk'] = null;
                    $hapusMasuk++;
                } else {
                    // File sudah tidak ada, tetap null-kan kolomnya
                    $update['foto_masuk'] = null;
                    $fileNotFound++;
                }
            }

            // Proses foto pulang
            if ($row->foto_pulang) {
                $path = 'absensi/' . $row->foto_pulang;
                if ($disk->exists($path)) {
                    $disk->delete($path);
                    $update['foto_pulang'] = null;
                    $hapusPulang++;
                } else {
                    $update['foto_pulang'] = null;
                    $fileNotFound++;
                }
            }

            // Update DB kalau ada perubahan
            if (!empty($update)) {
                $row->update($update);
            }
        }

        // Laporan
        $this->newLine();
        $this->info('=== Ringkasan ===');
        $this->line("Foto masuk dihapus   : {$hapusMasuk}");
        $this->line("Foto pulang dihapus  : {$hapusPulang}");
        if ($fileNotFound > 0) {
            $this->warn("File tidak ditemukan : {$fileNotFound} (kolom DB tetap di-null-kan)");
        }
        $this->info('Selesai.');

        return self::SUCCESS;
    }
}