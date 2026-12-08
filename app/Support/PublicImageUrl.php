<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

class PublicImageUrl
{
    public static function baseUrl(): string
    {
        return rtrim(Storage::disk('public')->url('images'), '/');
    }

    public static function fromStoredPath(?string $path): string
    {
        if (! $path) {
            return '';
        }

        if (str_starts_with($path, '/storage/')) {
            return Storage::disk('public')->url(substr($path, strlen('/storage/')));
        }

        return $path;
    }
}
