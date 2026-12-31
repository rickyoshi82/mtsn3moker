<?php

namespace App\Http\Middleware;

use App\Services\SessionTokenService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class ResolveSessionToken
{
    /**
     * Tentukan cookie sesi berdasarkan token UUID di URL.
     *
     * Token tetap dipertahankan di URL agar fitur bawaan framework (pagination,
     * redirect()->back(), signed URL, dsb.) tidak kehilangan konteks sesi.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $segment = $request->segment(1);
        $looksLikeToken = is_string($segment) && Str::isUuid($segment);

        // Saat fitur dimatikan, URL bertoken tidak boleh tetap dapat diakses.
        abort_if($looksLikeToken && ! config('session-token.enabled'), 404);

        $baseCookie = (string) config('session-token.base_cookie');
        $token = $looksLikeToken ? Str::lower($segment) : null;

        config([
            'session-token.current' => $token,
            'session.cookie' => $token ? $baseCookie.'-'.$token : $baseCookie,
        ]);

        if (! $token) {
            return $next($request);
        }

        $request->attributes->set(SessionTokenService::ATTRIBUTE, $token);

        // Cookie "remember me" bersifat host-wide. Di sesi bertoken, cookie itu
        // diabaikan agar tidak memulihkan pengguna dari sesi lain di browser.
        foreach (array_keys($request->cookies->all()) as $cookieName) {
            if (str_starts_with($cookieName, 'remember_')) {
                $request->cookies->remove($cookieName);
            }
        }

        $request->request->remove('remember');

        return $next($request);
    }
}
