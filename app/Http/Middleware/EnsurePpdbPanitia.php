<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePpdbPanitia
{
    /**
     * Izinkan admin atau guru yang ditunjuk sebagai panitia PPDB aktif.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! $user->canManagePpdb()) {
            abort(403, 'Anda bukan panitia PPDB yang berwenang.');
        }

        return $next($request);
    }
}
