<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use RuntimeException;

/**
 * Permanently removes every version and delete marker for a private B2 object.
 */
class B2FilePurger
{
    public static function delete(string $key): void
    {
        self::purge($key, true);
    }

    /**
     * Permanently removes every version when present; returns false only when no version exists.
     */
    public static function deleteIfPresent(string $key): bool
    {
        return self::purge($key, false);
    }

    private static function purge(string $key, bool $throwWhenMissing): bool
    {
        // B2 version listing/deletion can be slower than a normal object upload.
        // Extend this cleanup operation while the HTTP client itself has strict timeouts.
        if (function_exists('set_time_limit')) {
            @set_time_limit(60);
        }

        $key = ltrim(str_replace('\\', '/', trim($key)), '/');

        if ($key === '' || str_contains($key, '../') || $key === '..') {
            throw new RuntimeException('Invalid B2 object key.');
        }

        $disk = Storage::disk('b2');
        $client = $disk->getClient();
        $bucket = config('filesystems.disks.b2.bucket');

        if (!$bucket) {
            throw new RuntimeException('B2 bucket is not configured.');
        }

        $keyMarker = null;
        $versionIdMarker = null;
        $objects = [];

        // Collect every version first; deleting while paginating can shift the listing.
        do {
            $args = ['Bucket' => $bucket, 'Prefix' => $key];
            if ($keyMarker !== null) {
                $args['KeyMarker'] = $keyMarker;
            }
            if ($versionIdMarker !== null) {
                $args['VersionIdMarker'] = $versionIdMarker;
            }

            $result = $client->listObjectVersions($args);

            foreach (array_merge($result['Versions'] ?? [], $result['DeleteMarkers'] ?? []) as $version) {
                if (($version['Key'] ?? null) === $key && isset($version['VersionId'])) {
                    $objects[] = [
                        'Key' => $key,
                        'VersionId' => $version['VersionId'],
                    ];
                }
            }

            $truncated = (bool) ($result['IsTruncated'] ?? false);
            $keyMarker = $result['NextKeyMarker'] ?? null;
            $versionIdMarker = $result['NextVersionIdMarker'] ?? null;
        } while ($truncated);

        if ($objects === []) {
            if ($throwWhenMissing) {
                throw new RuntimeException("B2 object not found; permanent deletion was not confirmed: {$key}");
            }

            return false;
        }

        foreach (array_chunk($objects, 1000) as $chunk) {
            $deleted = $client->deleteObjects([
                'Bucket' => $bucket,
                'Delete' => ['Objects' => $chunk, 'Quiet' => false],
            ]);

            if (!empty($deleted['Errors'])) {
                throw new RuntimeException(
                    'B2 gagal menghapus satu atau lebih versi objek: ' .
                    json_encode($deleted['Errors'])
                );
            }
        }

        // Verify all pages so a remaining older version cannot be missed.
        $checkKeyMarker = null;
        $checkVersionIdMarker = null;

        do {
            $checkArgs = ['Bucket' => $bucket, 'Prefix' => $key];
            if ($checkKeyMarker !== null) {
                $checkArgs['KeyMarker'] = $checkKeyMarker;
            }
            if ($checkVersionIdMarker !== null) {
                $checkArgs['VersionIdMarker'] = $checkVersionIdMarker;
            }

            $check = $client->listObjectVersions($checkArgs);

            foreach (array_merge($check['Versions'] ?? [], $check['DeleteMarkers'] ?? []) as $version) {
                if (($version['Key'] ?? null) === $key) {
                    throw new RuntimeException("B2 object still has a version or delete marker: {$key}");
                }
            }

            $checkTruncated = (bool) ($check['IsTruncated'] ?? false);
            $checkKeyMarker = $check['NextKeyMarker'] ?? null;
            $checkVersionIdMarker = $check['NextVersionIdMarker'] ?? null;
        } while ($checkTruncated);

        return true;
    }
}
