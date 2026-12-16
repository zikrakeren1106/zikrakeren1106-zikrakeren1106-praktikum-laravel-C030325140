<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaStorage
{
    /**
     * Get the configured filesystem disk for media uploads.
     */
    public static function disk(): string
    {
        return config('filesystems.default', 'public');
    }

    /**
     * Store an uploaded image on the configured disk.
     */
    public static function store(UploadedFile $file, string $directory): string
    {
        return $file->store($directory, self::disk());
    }

    /**
     * Delete an uploaded image from the configured disk.
     */
    public static function delete(?string $path): void
    {
        if (blank($path) || Str::startsWith($path, ['http://', 'https://', 'images/'])) {
            return;
        }

        $disk = Storage::disk(self::disk());

        if ($disk->exists($path)) {
            $disk->delete($path);
        }
    }

    /**
     * Resolve a public URL for a stored image path.
     */
    public static function url(?string $path): string
    {
        if (blank($path)) {
            return '';
        }

        if (Str::startsWith($path, ['http://', 'https://', '//'])) {
            return $path;
        }

        if (Str::startsWith($path, 'images/')) {
            return asset($path);
        }

        return Storage::disk(self::disk())->url($path);
    }
}
