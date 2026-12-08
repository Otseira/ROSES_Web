<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckModuleAccess
{
    /**
     * Menangani permintaan (request) yang masuk.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  $moduleCode (Parameter kode modul yang diwajibkan)
     */
    public function handle(Request $request, Closure $next, string $moduleCode): Response
    {
        $user = $request->user();

        $punyaAkses = $user && (
            $user->isSuperadmin() ||
            $user->moduls()->where('kode_modul', $moduleCode)->exists()
        );

        if (!$punyaAkses) {
            if ($request->expectsJson() || $request->is('api/*') || $request->is('app/api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Akses ditolak. Akun Anda tidak memiliki otoritas untuk modul: ' . $moduleCode,
                ], 403);
            }

            abort(403, 'Akses ditolak. Akun Anda tidak memiliki otoritas untuk modul: ' . $moduleCode);
        }

        return $next($request);
    }
}