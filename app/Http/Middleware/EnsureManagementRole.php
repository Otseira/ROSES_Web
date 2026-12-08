<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureManagementRole
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || !$user->canValidasi()) {
            if ($request->expectsJson() || $request->is('api/*') || $request->is('app/api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Akses ditolak. Fitur ini hanya tersedia untuk role manajemen.',
                ], 403);
            }

            return redirect()->route('app.index')
                ->with('error', 'Akses ditolak. Halaman ini khusus untuk manajemen.');
        }

        return $next($request);
    }
}
