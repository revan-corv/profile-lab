<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Throwable;

class MediaStorage
{
    private static ?string $lastError = null;

    public static function lastError(): ?string
    {
        return self::$lastError;
    }

    /**
     * Store an uploaded file onto the configured disk without crashing on read-only filesystems.
     */
    public static function store(UploadedFile $file, string $directory, string $disk = 'public', ?string $filename = null): ?string
    {
        self::$lastError = null;

        if (! $file->isValid()) {
            self::$lastError = 'Upload PHP error: ' . $file->getErrorMessage();
            Log::warning('Berkas upload tidak valid sebelum disimpan.', [
                'disk'      => $disk,
                'directory' => $directory,
                'error'     => self::$lastError,
            ]);

            return null;
        }

        try {
            $diskConfig = config("filesystems.disks.{$disk}");
            if (is_array($diskConfig)) {
                $diskConfig['throw'] = true;
                $storage = Storage::build($diskConfig);
                $targetName = $filename ?? $file->hashName();
                $path = $storage->putFileAs($directory, $file, $targetName);
            } else {
                $path = $filename !== null
                    ? $file->storeAs($directory, $filename, $disk)
                    : $file->store($directory, $disk);
            }

            if (is_string($path) && $path !== '') {
                return $path;
            }

            self::$lastError = 'Driver storage (' . ($diskConfig['driver'] ?? $disk) . ') mengembalikan hasil kosong.';
            return null;
        } catch (Throwable $e) {
            $raw = $e->getPrevious()?->getMessage() ?: $e->getMessage();
            $driver = (string) config("filesystems.disks.{$disk}.driver", $disk);
            $endpointHost = (string) (parse_url((string) config("filesystems.disks.{$disk}.endpoint", ''), PHP_URL_HOST) ?? '');
            $bucket = (string) config("filesystems.disks.{$disk}.bucket", '');
            $region = (string) config("filesystems.disks.{$disk}.region", '');

            $context = $driver === 'supabase-s3'
                ? "[driver={$driver}, host={$endpointHost}, bucket={$bucket}, region={$region}] "
                : "[driver={$driver}] ";

            self::$lastError = $context . mb_substr(trim($raw), 0, 220);

            Log::warning('Gagal menyimpan berkas ke storage.', [
                'disk'      => $disk,
                'directory' => $directory,
                'detail'    => self::$lastError,
            ]);

            return null;
        }
    }

    /**
     * Delete a stored non-external file path safely.
     */
    public static function delete(?string $path, string $disk = 'public'): void
    {
        if (empty($path) || str_starts_with($path, 'http')) {
            return;
        }

        try {
            $storage = Storage::disk($disk);
            if ($storage->exists($path)) {
                $storage->delete($path);
            }
        } catch (Throwable $e) {
            Log::warning('Gagal menghapus berkas lama dari storage.', [
                'disk'  => $disk,
                'path'  => $path,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Resolve a public URL for either external URLs or storage-relative paths.
     */
    public static function publicUrl(?string $path): ?string
    {
        if (empty($path)) {
            return null;
        }

        if (str_starts_with($path, 'http')) {
            return $path;
        }

        $clean = ltrim(preg_replace('#^storage/#', '', $path) ?? $path, '/');

        return asset('storage/' . $clean);
    }
}
