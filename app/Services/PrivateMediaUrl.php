<?php

namespace App\Services;

use Illuminate\Support\Facades\URL;

class PrivateMediaUrl
{
    public const DEFAULT_TTL_MINUTES = 720;

    public static function make(?string $path, int $ttlMinutes = self::DEFAULT_TTL_MINUTES): ?string
    {
        if ($path === null) {
            return null;
        }

        $trimmed = trim($path);
        if ($trimmed === '') {
            return null;
        }

        if (str_starts_with($trimmed, 'http://') || str_starts_with($trimmed, 'https://')) {
            return $trimmed;
        }

        $cleanPath = ltrim($trimmed, '/');
        if (str_starts_with($cleanPath, 'storage/')) {
            $cleanPath = substr($cleanPath, 8);
        }

        if ($cleanPath === '') {
            return null;
        }

        return URL::temporarySignedRoute(
            'media.private',
            now()->addMinutes($ttlMinutes),
            ['path' => $cleanPath]
        );
    }
}
