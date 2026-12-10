<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Throwable;

class MediaStorage
{
    /**
     * Store an uploaded file onto the configured disk without crashing on read-only filesystems.
     */
    public static function store(UploadedFile $file, string $directory, string $disk = 'public', ?string $filename = null): ?string
    {
        try {
            $path = $filename !== null
                ? $file->storeAs($directory, $filename, $disk)
                : $file->store($directory, $disk);

            return is_string($path) && $path !== '' ? $path : null;
        } catch (Throwable $e) {
            Log::warning('Gagal menyimpan berkas ke storage.', [
                'disk'      => $disk,
                'directory' => $directory,
                'error'     => $e->getMessage(),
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
