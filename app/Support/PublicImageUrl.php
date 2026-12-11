<?php

namespace App\Support;

class PublicImageUrl
{
    public static function baseUrl(): string
    {
        $publicUrl = (string) config('filesystems.disks.public.url', '/storage');

        return rtrim($publicUrl, '/').'/images';
    }

    public static function fromStoredPath(?string $path): string
    {
        if (! $path) {
            return '';
        }

        if (str_starts_with($path, '/storage/')) {
            $relativePath = substr($path, strlen('/storage/'));
            $publicUrl = rtrim((string) config('filesystems.disks.public.url', '/storage'), '/');

            return $publicUrl.'/'.$relativePath;
        }

        return $path;
    }
}
