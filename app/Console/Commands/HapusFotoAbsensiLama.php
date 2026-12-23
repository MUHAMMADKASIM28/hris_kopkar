<?php

namespace App\Console\Commands;

use App\Models\Absensi;
use App\Support\B2FilePurger;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Throwable;

class HapusFotoAbsensiLama extends Command
{
    protected $signature = 'absensi:hapus-foto-lama {--hari=30}';

    protected $description = 'Hapus foto absensi di B2 dan salinan lokal yang lebih tua dari N hari (default 30).';

    public function handle(): int
    {
        $hari = max(0, (int) $this->option('hari'));
        $batas = Carbon::now()->subDays($hari)->toDateString();
        $public = Storage::disk('public');

        $this->info("Memproses foto absensi sebelum {$batas} (lebih dari {$hari} hari)...");

        $data = Absensi::where('tanggal', '<', $batas)
            ->where(function ($q) {
                $q->whereNotNull('foto_masuk')->orWhereNotNull('foto_pulang');
            })->get();

        $deleted = 0;
        $missing = 0;
        $failed = 0;

        foreach ($data as $row) {
            $update = [];

            foreach (['foto_masuk', 'foto_pulang'] as $column) {
                $filename = $row->{$column};
                if (!$filename) {
                    continue;
                }

                $path = 'absensi/' . basename($filename);
                if (basename($filename) !== $filename) {
                    $this->error("Nama file tidak valid pada absensi {$row->id}; dilewati.");
                    $failed++;
                    continue;
                }

                try {
                    // Hapus semua versi dan delete marker B2, bukan hanya membuat delete marker baru.
                    $found = B2FilePurger::deleteIfPresent($path);

                    // Bersihkan juga salinan lama di disk public bila masih ada.
                    if ($public->exists($path)) {
                        $public->delete($path);
                        if ($public->exists($path)) {
                            throw new \RuntimeException("Gagal menghapus {$path} dari disk public.");
                        }
                        $found = true;
                    }

                    // Null-kan kolom hanya setelah kedua lokasi dipastikan bersih.
                    if ($public->exists($path)) {
                        throw new \RuntimeException("File masih ada setelah proses hapus: {$path}");
                    }

                    $update[$column] = null;
                    if ($found) {
                        $deleted++;
                    } else {
                        $missing++;
                    }
                } catch (Throwable $e) {
                    $this->error("Gagal memproses {$path}: " . $e->getMessage());
                    $failed++;
                }
            }

            if ($update) {
                $row->update($update);
            }
        }

        $this->newLine();
        $this->info("Foto dihapus dari storage : {$deleted}");
        $this->line("File sudah tidak ada      : {$missing}");
        $this->line("Gagal diproses            : {$failed}");

        return $failed > 0 ? self::FAILURE : self::SUCCESS;
    }
}
