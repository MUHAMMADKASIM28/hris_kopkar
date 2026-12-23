<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Pengajuan;
use App\Models\Posisi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PrivateFileController extends Controller
{
    private function authorizeRecord($record): void
    {
        $user = Auth::user();
        abort_unless($user, 401);
        if (in_array($user->role, ['admin', 'hr'], true)) return;
        abort_unless($user->role === 'karyawan' && $user->karyawan, 403);
        abort_unless((string) $record->karyawan_id === (string) $user->karyawan->id, 403);
    }

    private function respond(string $directory, ?string $filename, string $downloadName, string $mode, string $mime): StreamedResponse
    {
        abort_unless(in_array($mode, ['preview', 'download'], true), 404);
        abort_unless($filename && basename($filename) === $filename, 404);
        $path = trim($directory, '/') . '/' . $filename;
        // Dokumen HRIS hanya boleh diambil dari bucket B2 privat.
        // Tidak ada fallback ke disk public agar file lama tidak terekspos melalui /storage.
        $disk = Storage::disk('b2');
        abort_unless($disk->exists($path), 404, 'File tidak ditemukan.');
        // Jangan percaya Content-Type metadata dari object storage; tentukan dari tipe yang diizinkan aplikasi.
        $stream = $disk->readStream($path);
        abort_unless(is_resource($stream), 404, 'File tidak dapat dibaca.');
        $safeName = preg_replace('/[^A-Za-z0-9._ -]/', '_', $downloadName) ?: 'document';
        $disposition = $mode === 'preview' ? 'inline' : 'attachment';
        return response()->stream(function () use ($stream) {
            fpassthru($stream);
            if (is_resource($stream)) fclose($stream);
        }, 200, [
            'Content-Type' => $mime,
            'Content-Disposition' => $disposition . '; filename="' . $safeName . '"',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store, max-age=0',
            'Pragma' => 'no-cache',
        ]);
    }

    public function utj(string $posisiId, string $mode): StreamedResponse
    {
        $posisi = Posisi::findOrFail($posisiId);
        $user = Auth::user();
        abort_unless(in_array($user->role, ['admin', 'hr'], true)
            || ($user->role === 'karyawan' && $user->karyawan
                && (string) $user->karyawan->posisi_id === (string) $posisi->id), 403);
        return $this->respond('utj', $posisi->utj_file,
            $posisi->utj_file_name ?: ($posisi->utj_file ?: 'utj.pdf'), $mode, 'application/pdf');
    }

    public function absensi(string $absensiId, string $jenis, string $mode): StreamedResponse
    {
        abort_unless(in_array($jenis, ['masuk', 'pulang'], true), 404);
        $absensi = Absensi::findOrFail($absensiId);
        $this->authorizeRecord($absensi);
        $filename = $jenis === 'masuk' ? $absensi->foto_masuk : $absensi->foto_pulang;
        $extension = strtolower(pathinfo((string) $filename, PATHINFO_EXTENSION));
        $mime = match ($extension) {
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            default => 'application/octet-stream',
        };
        return $this->respond('absensi', $filename, $filename ?: 'foto-absensi.jpg', $mode, $mime);
    }

    public function pengajuan(string $pengajuanId, string $mode): StreamedResponse
    {
        $pengajuan = Pengajuan::findOrFail($pengajuanId);
        $this->authorizeRecord($pengajuan);
        $filename = $pengajuan->lampiran;
        $extension = strtolower(pathinfo((string) $filename, PATHINFO_EXTENSION));
        $mime = match ($extension) {
            'pdf' => 'application/pdf',
            'png' => 'image/png',
            'jpg', 'jpeg' => 'image/jpeg',
            default => 'application/octet-stream',
        };
        return $this->respond('pengajuan', $filename, $filename ?: 'lampiran', $mode, $mime);
    }
}
