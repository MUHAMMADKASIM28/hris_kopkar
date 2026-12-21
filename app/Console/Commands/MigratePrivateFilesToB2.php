<?php

namespace App\Console\Commands;

use App\Models\Absensi;
use App\Models\Pengajuan;
use App\Models\Posisi;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class MigratePrivateFilesToB2 extends Command
{
    protected $signature = 'files:migrate-to-b2 {--delete-local : Hapus salinan lokal hanya setelah salinan B2 terverifikasi}';

    protected $description = 'Salin file HRIS yang masih berada di disk public ke bucket Backblaze B2 privat.';

    private int $migrated = 0;
    private int $alreadyPresent = 0;
    private int $missing = 0;
    private int $failed = 0;
    private int $localDeleted = 0;

    public function handle(): int
    {
        $this->warn('Mode aman: file lokal tidak dihapus kecuali opsi --delete-local digunakan.');
        $this->migrateRecords(Posisi::query()->whereNotNull('utj_file')->select(['id', 'utj_file'])->cursor(), 'utj');
        $this->migrateRecords(Absensi::query()->where(function ($q) {
            $q->whereNotNull('foto_masuk')->orWhereNotNull('foto_pulang');
        })->select(['id', 'foto_masuk', 'foto_pulang'])->cursor(), 'absensi', ['foto_masuk', 'foto_pulang']);
        $this->migrateRecords(Pengajuan::query()->whereNotNull('lampiran')->select(['id', 'lampiran'])->cursor(), 'pengajuan');

        // Pindai juga file yatim yang tidak lagi memiliki referensi database.
        $public = Storage::disk('public');
        foreach (['utj', 'absensi', 'pengajuan'] as $directory) {
            foreach ($public->allFiles($directory) as $localPath) {
                $this->migrateOne($directory, basename($localPath));
            }
        }

        $this->newLine();
        $this->info('Ringkasan migrasi file ke B2');
        $this->line("Disalin dan diverifikasi : {$this->migrated}");
        $this->line("Sudah ada di B2          : {$this->alreadyPresent}");
        $this->line("File lokal tidak ada     : {$this->missing}");
        $this->line("Gagal / konflik          : {$this->failed}");
        $this->line("File lokal dihapus       : {$this->localDeleted}");

        return ($this->failed > 0 || $this->missing > 0) ? self::FAILURE : self::SUCCESS;
    }

    private function migrateRecords(iterable $records, string $directory, array $columns = []): void
    {
        foreach ($records as $record) {
            $filenames = $columns
                ? array_map(fn ($column) => $record->{$column}, $columns)
                : [$directory === 'utj' ? $record->utj_file : ($directory === 'pengajuan' ? $record->lampiran : null)];

            foreach (array_unique(array_filter($filenames)) as $filename) {
                $this->migrateOne($directory, (string) $filename);
            }
        }
    }

    private function sameContents($sourceDisk, $targetDisk, string $path): bool
    {
        $source = $sourceDisk->readStream($path);
        $target = $targetDisk->readStream($path);

        if (!is_resource($source) || !is_resource($target)) {
            if (is_resource($source)) fclose($source);
            if (is_resource($target)) fclose($target);
            return false;
        }

        try {
            $sourceHash = hash_init('sha256');
            $targetHash = hash_init('sha256');
            hash_update_stream($sourceHash, $source);
            hash_update_stream($targetHash, $target);
            return hash_equals(hash_final($sourceHash), hash_final($targetHash));
        } finally {
            fclose($source);
            fclose($target);
        }
    }

    private function migrateOne(string $directory, string $filename): void
    {
        if (basename($filename) !== $filename) {
            $this->error("Nama file tidak valid, dilewati: {$directory}/{$filename}");
            $this->failed++;
            return;
        }

        $path = $directory . '/' . $filename;
        $public = Storage::disk('public');
        $b2 = Storage::disk('b2');

        try {
            $localExists = $public->exists($path);
            $b2Exists = $b2->exists($path);

            if (!$localExists && !$b2Exists) {
                $this->warn("Tidak ditemukan di lokal maupun B2: {$path}");
                $this->missing++;
                return;
            }

            if ($b2Exists) {
                if ($localExists && !$this->sameContents($public, $b2, $path)) {
                    $this->error("Konflik ukuran; tidak diubah/dihapus: {$path}");
                    $this->failed++;
                    return;
                }
                $this->alreadyPresent++;
                if ($localExists && $this->option('delete-local')) {
                    $public->delete($path);
                    if ($public->exists($path)) {
                        $this->error("Gagal menghapus salinan lokal: {$path}");
                        $this->failed++;
                        return;
                    }
                    $this->localDeleted++;
                }
                return;
            }

            $stream = $public->readStream($path);
            if (!is_resource($stream)) {
                throw new RuntimeException("Tidak dapat membaca file lokal: {$path}");
            }

            try {
                $written = $b2->writeStream($path, $stream);
            } finally {
                if (is_resource($stream)) {
                    fclose($stream);
                }
            }

            if (!$written || !$b2->exists($path) || !$this->sameContents($public, $b2, $path)) {
                throw new RuntimeException("Verifikasi B2 gagal: {$path}");
            }

            $this->migrated++;
            $this->info("Terverifikasi: {$path}");

            if ($this->option('delete-local')) {
                $public->delete($path);
                if ($public->exists($path)) {
                    throw new RuntimeException("Salinan B2 aman, tetapi file lokal gagal dihapus: {$path}");
                }
                $this->localDeleted++;
            }
        } catch (Throwable $e) {
            $this->error("Gagal {$path}: " . $e->getMessage());
            $this->failed++;
        }
    }
}
