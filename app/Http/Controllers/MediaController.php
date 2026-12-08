<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    public const ALLOWED_PREFIXES = [
        'absensi/',
        'absensi_masuk/',
        'absensi_pulang/',
        'lembur_masuk/',
        'oncall_masuk/',
        'oncall_keluar/',
        'foto-profil/',
    ];

    public function show(Request $request)
    {
        $path = ltrim((string) $request->query('path', ''), '/');

        if (
            $path === '' ||
            str_contains($path, "\0") ||
            str_contains($path, '\\') ||
            str_contains($path, '..')
        ) {
            abort(403, 'Path media tidak valid.');
        }

        $allowed = false;
        foreach (self::ALLOWED_PREFIXES as $prefix) {
            if (str_starts_with($path, $prefix)) {
                $allowed = true;
                break;
            }
        }

        if (!$allowed) {
            abort(403, 'Akses folder media tidak diizinkan.');
        }

        $disk = null;
        if (Storage::disk('local')->exists($path)) {
            $disk = 'local';
        } elseif (Storage::disk('public')->exists($path)) {
            $disk = 'public';
        }

        if ($disk === null) {
            abort(404, 'File media tidak ditemukan.');
        }

        $fullPath = Storage::disk($disk)->path($path);

        return response()->file($fullPath, [
            'Cache-Control'          => 'private, max-age=300',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
