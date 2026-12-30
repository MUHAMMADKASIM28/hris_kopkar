<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\LegalKetenagakerjaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LegalDocumentController extends Controller
{
    private const PERSONAL_TYPES = ['KTP', 'Kartu Keluarga', 'BPJS Ketenagakerjaan', 'BPJS Kesehatan', 'NPWP', 'Ijazah', 'Sertifikat', 'Lainnya'];
    private const HR_TYPES = ['Kontrak Kerja', 'Perjanjian Kerja', 'SK Pengangkatan', 'Surat Mutasi', 'Surat Peringatan', 'Dokumen Kepegawaian Lainnya'];

    public function employeeIndex()
    {
        $karyawan = auth()->user()->karyawan;
        abort_unless($karyawan, 404);
        $documents = LegalKetenagakerjaan::where('karyawan_id', $karyawan->id)->where('status', 'Aktif')->latest()->get();
        return view('dokumen.index', ['karyawan' => $karyawan, 'documents' => $documents, 'layout' => 'layouts.karyawan', 'isHr' => false]);
    }

    public function hrIndex(string $id)
    {
        $karyawan = Karyawan::findOrFail($id);
        $documents = LegalKetenagakerjaan::where('karyawan_id', $karyawan->id)->where('status', 'Aktif')->latest()->get();
        return view('dokumen.index', ['karyawan' => $karyawan, 'documents' => $documents, 'layout' => 'layouts.hr', 'isHr' => true]);
    }

    public function employeeStore(Request $request)
    {
        $karyawan = $request->user()->karyawan;
        abort_unless($karyawan, 404);
        return $this->saveDocument($request, $karyawan, false);
    }

    public function hrStore(Request $request, string $id)
    {
        return $this->saveDocument($request, Karyawan::findOrFail($id), true);
    }

    private function saveDocument(Request $request, Karyawan $karyawan, bool $isHr)
    {
        // Cloud storage transfers can exceed PHP's default 30-second execution limit.
        // Keep the longer limit scoped to document uploads only.
        set_time_limit(120);

        $allowedTypes = $isHr ? array_merge(self::PERSONAL_TYPES, self::HR_TYPES) : self::PERSONAL_TYPES;
        $data = $request->validate([
            'jenis_dokumen' => ['required', 'string', 'in:' . implode(',', $allowedTypes)],
            'nomor_dokumen' => ['nullable', 'string', 'max:100'],
            'tanggal_dokumen' => ['nullable', 'date'],
            'keterangan' => ['nullable', 'string', 'max:2000'],
            'document_id' => ['nullable', 'uuid'],
            'file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        $kategori = in_array($data['jenis_dokumen'], self::HR_TYPES, true) ? 'Kepegawaian' : 'Pribadi';
        if (!empty($data['document_id'])) {
            $previous = LegalKetenagakerjaan::where('id', $data['document_id'])
                ->where('karyawan_id', $karyawan->id)->firstOrFail();
            abort_unless($previous->kategori === 'Pribadi' || $isHr, 403);
            abort_unless($previous->jenis_dokumen === $data['jenis_dokumen'], 422);
            abort_unless($previous->status === 'Aktif', 422, 'Dokumen ini sudah digantikan. Unggah sebagai dokumen baru.');
        }

        $file = $request->file('file');
        $replacedFilePaths = LegalKetenagakerjaan::where('karyawan_id', $karyawan->id)
            ->where('kategori', $kategori)
            ->where('jenis_dokumen', $data['jenis_dokumen'])
            ->where('status', 'Aktif')
            ->whereNotNull('file_path')
            ->pluck('file_path');
        $extension = strtolower($file->getClientOriginalExtension());
        $storedName = Str::uuid() . '.' . $extension;
        $directory = 'legal/' . $karyawan->id;
        $path = $directory . '/' . $storedName;
        Storage::disk('b2')->putFileAs($directory, $file, $storedName, ['visibility' => 'private']);

        try {
            DB::transaction(function () use ($data, $file, $path, $karyawan, $request, $kategori) {
                LegalKetenagakerjaan::where('karyawan_id', $karyawan->id)
                    ->where('kategori', $kategori)
                    ->where('jenis_dokumen', $data['jenis_dokumen'])
                    ->where('status', 'Aktif')
                    ->update(['status' => 'Digantikan', 'updated_at' => now()]);

                LegalKetenagakerjaan::create([
                    'kategori' => $kategori,
                    'jenis_dokumen' => $data['jenis_dokumen'],
                    'nomor_dokumen' => $data['nomor_dokumen'] ?? null,
                    'karyawan_id' => $karyawan->id,
                    'jabatan' => $karyawan->posisi->nama_posisi ?? null,
                    'tanggal_dokumen' => $data['tanggal_dokumen'] ?? null,
                    'status' => 'Aktif',
                    'file_path' => $path,
                    'file_name' => $file->getClientOriginalName(),
                    'file_size' => $file->getSize(),
                    'file_mime' => $file->getMimeType(),
                    'keterangan' => $data['keterangan'] ?? null,
                    'uploaded_by' => $request->user()->id,
                ]);
            });
        } catch (\Throwable $exception) {
            Storage::disk('b2')->delete($path);
            throw $exception;
        }

        // Remove superseded objects only after the new file and database record are saved.
        $cleanupFailed = false;
        foreach ($replacedFilePaths->unique() as $oldPath) {
            if (!str_starts_with($oldPath, 'legal/' . $karyawan->id . '/')) {
                continue;
            }

            try {
                $this->deleteB2ObjectCompletely($oldPath);
            } catch (\Throwable $exception) {
                $cleanupFailed = true;
                report($exception);
            }
        }

        if ($cleanupFailed) {
            return redirect()->back()->with('warning', 'Dokumen baru berhasil disimpan, tetapi file versi lama gagal dibersihkan dari bucket. Periksa log aplikasi.');
        }

        return redirect()->back()->with('success', 'Dokumen berhasil disimpan dan file versi sebelumnya telah dihapus dari bucket.');
    }


    public function employeeUpdate(Request $request, string $document)
    {
        $karyawan = $request->user()->karyawan;
        abort_unless($karyawan, 404);
        return $this->updateDocument($request, $karyawan, $document, false);
    }

    public function hrUpdate(Request $request, string $id, string $document)
    {
        return $this->updateDocument($request, Karyawan::findOrFail($id), $document, true);
    }

    private function updateDocument(Request $request, Karyawan $karyawan, string $documentId, bool $isHr)
    {
        set_time_limit(120);
        $document = LegalKetenagakerjaan::where('karyawan_id', $karyawan->id)->findOrFail($documentId);
        abort_unless($document->status === 'Aktif', 422, 'Dokumen ini sudah tidak aktif.');
        abort_unless($isHr || $document->kategori === 'Pribadi', 403);

        $data = $request->validate([
            'nomor_dokumen' => ['nullable', 'string', 'max:100'],
            'tanggal_dokumen' => ['nullable', 'date'],
            'keterangan' => ['nullable', 'string', 'max:2000'],
            'file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        if (!$request->hasFile('file')) {
            $document->update([
                'nomor_dokumen' => $data['nomor_dokumen'] ?? null,
                'tanggal_dokumen' => $data['tanggal_dokumen'] ?? null,
                'keterangan' => $data['keterangan'] ?? null,
            ]);

            return redirect()->back()->with('success', 'Detail dokumen berhasil diperbarui.');
        }

        $file = $request->file('file');
        $extension = strtolower($file->getClientOriginalExtension());
        $newPath = 'legal/' . $karyawan->id . '/' . Str::uuid() . '.' . $extension;
        Storage::disk('b2')->putFileAs('legal/' . $karyawan->id, $file, basename($newPath), ['visibility' => 'private']);

        try {
            DB::transaction(function () use ($document, $data, $file, $newPath, $request) {
                $document->update(['status' => 'Digantikan', 'updated_at' => now()]);
                LegalKetenagakerjaan::create([
                    'kategori' => $document->kategori,
                    'jenis_dokumen' => $document->jenis_dokumen,
                    'nomor_dokumen' => $data['nomor_dokumen'] ?? null,
                    'karyawan_id' => $document->karyawan_id,
                    'jabatan' => $document->jabatan,
                    'tanggal_dokumen' => $data['tanggal_dokumen'] ?? null,
                    'status' => 'Aktif',
                    'file_path' => $newPath,
                    'file_name' => $file->getClientOriginalName(),
                    'file_size' => $file->getSize(),
                    'file_mime' => $file->getMimeType(),
                    'keterangan' => $data['keterangan'] ?? null,
                    'uploaded_by' => $request->user()->id,
                ]);
            });
        } catch (\Throwable $exception) {
            Storage::disk('b2')->delete($newPath);
            throw $exception;
        }

        $oldPath = $document->file_path;
        if ($oldPath && str_starts_with($oldPath, 'legal/' . $karyawan->id . '/')) {
            try {
                Storage::disk('b2')->delete($oldPath);
            } catch (\Throwable $exception) {
                report($exception);
            }
        }

        return redirect()->back()->with('success', 'Dokumen berhasil diperbarui. File versi sebelumnya telah dihapus.');
    }

    public function employeeDestroy(Request $request, string $document)
    {
        $karyawan = $request->user()->karyawan;
        abort_unless($karyawan, 404);
        return $this->deleteDocument($karyawan, $document, false);
    }

    public function hrDestroy(string $id, string $document)
    {
        return $this->deleteDocument(Karyawan::findOrFail($id), $document, true);
    }

    private function deleteDocument(Karyawan $karyawan, string $documentId, bool $isHr)
    {
        $document = LegalKetenagakerjaan::where('karyawan_id', $karyawan->id)->findOrFail($documentId);
        abort_unless($document->status === 'Aktif', 422, 'Dokumen ini sudah tidak aktif.');
        abort_unless($isHr || $document->kategori === 'Pribadi', 403);

        $path = $document->file_path;
        if ($path) {
            abort_unless(str_starts_with($path, 'legal/' . $karyawan->id . '/'), 422, 'Lokasi file dokumen tidak valid.');
            $this->deleteB2ObjectCompletely($path);
        }

        $document->delete();
        return redirect()->back()->with('success', 'Dokumen berhasil dihapus.');
    }

    /**
     * Permanently remove every B2 object version for one exact document key.
     * A normal S3 DeleteObject can only create a hide marker on versioned B2 buckets.
     */
    private function deleteB2ObjectCompletely(string $path): void
    {
        $disk = Storage::disk('b2');
        $client = $disk->getClient();
        $bucket = config('filesystems.disks.b2.bucket');
        abort_unless($bucket, 500, 'Konfigurasi bucket B2 belum tersedia.');

        $keyMarker = null;
        $versionIdMarker = null;
        do {
            $arguments = ['Bucket' => $bucket, 'Prefix' => $path, 'MaxKeys' => 1000];
            if ($keyMarker !== null) $arguments['KeyMarker'] = $keyMarker;
            if ($versionIdMarker !== null) $arguments['VersionIdMarker'] = $versionIdMarker;

            $result = $client->listObjectVersions($arguments);
            $objects = [];
            foreach (array_merge($result['Versions'] ?? [], $result['DeleteMarkers'] ?? []) as $item) {
                if (($item['Key'] ?? null) === $path && isset($item['VersionId'])) {
                    $objects[] = ['Key' => $path, 'VersionId' => $item['VersionId']];
                }
            }

            if ($objects) {
                $deleted = $client->deleteObjects([
                    'Bucket' => $bucket,
                    'Delete' => ['Objects' => $objects, 'Quiet' => false],
                ]);
                if (!empty($deleted['Errors'])) {
                    throw new \RuntimeException('B2 menolak penghapusan satu atau lebih versi file: ' . json_encode($deleted['Errors']));
                }
            }

            $keyMarker = $result['NextKeyMarker'] ?? null;
            $versionIdMarker = $result['NextVersionIdMarker'] ?? null;
            $truncated = (bool) ($result['IsTruncated'] ?? false);
        } while ($truncated);

        // Also issue a plain delete for buckets/providers that do not expose version records.
        if (empty($objects) && $disk->exists($path)) {
            if (!$disk->delete($path) && $disk->exists($path)) {
                throw new \RuntimeException('File gagal dihapus dari bucket B2.');
            }
        }
    }

    public function viewer(string $document)
    {
        $record = LegalKetenagakerjaan::findOrFail($document);
        $user = auth()->user();
        if (!in_array($user->role, ['admin', 'hr'], true)) {
            abort_unless($user->role === 'karyawan' && $user->karyawan
                && (string) $user->karyawan->id === (string) $record->karyawan_id, 403);
        }

        abort_unless($record->file_path && strtolower(pathinfo($record->file_path, PATHINFO_EXTENSION)) === 'pdf', 404);
        abort_unless(Storage::disk('b2')->exists($record->file_path), 404, 'File tidak ditemukan.');

        return redirect()->route('files.legal', [$record->id, 'preview']);
    }

    public function download(Request $request, string $document, string $mode)
    {
        abort_unless(in_array($mode, ['preview', 'download'], true), 404);
        $record = LegalKetenagakerjaan::findOrFail($document);
        $user = auth()->user();
        if (!in_array($user->role, ['admin', 'hr'], true)) {
            abort_unless($user->role === 'karyawan' && $user->karyawan
                && (string) $user->karyawan->id === (string) $record->karyawan_id, 403);
        }

        $disk = Storage::disk('b2');
        abort_unless($record->file_path, 404);
        $name = preg_replace('/[^A-Za-z0-9._ -]/', '_', $record->file_name ?: 'dokumen') ?: 'dokumen';
        $headers = [
            'Content-Type' => in_array($record->file_mime, ['application/pdf', 'image/jpeg', 'image/png'], true) ? $record->file_mime : 'application/octet-stream',
            'Content-Disposition' => ($mode === 'preview' ? 'inline' : 'attachment') . '; filename="' . $name . '"',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => $mode === 'preview' ? 'private, max-age=0, must-revalidate' : 'private, no-store, max-age=0',
            'Vary' => 'Cookie',
        ];

        if ($mode === 'preview') {
            $response = response()->stream(function () use ($disk, $record) {
                $stream = $disk->readStream($record->file_path);
                if (is_resource($stream)) {
                    fpassthru($stream);
                    fclose($stream);
                }
            }, 200, $headers);
            $response->setEtag(hash('sha256', $record->file_path . '|' . $record->file_size . '|' . $record->created_at?->timestamp));
            if ($response->isNotModified($request)) return $response;
        }

        abort_unless($disk->exists($record->file_path), 404);
        $stream = $disk->readStream($record->file_path);
        abort_unless(is_resource($stream), 404);
        return response()->stream(function () use ($stream) {
            fpassthru($stream);
            if (is_resource($stream)) fclose($stream);
        }, 200, $headers);
    }
}
