<?php

namespace App\Http\Middleware;

use App\Services\SessionTokenService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class NormalizeSessionRouteName
{
    /**
     * Nama route untuk sesi bertoken diberi prefiks "token." agar unik saat
     * route di-cache. Di dalam request, prefiks itu dilepas kembali supaya
     * request()->routeIs('admin.*') tetap bekerja seperti biasa.
     *
     * Parameter "sessionToken" juga dibuang dari daftar parameter route agar
     * tidak ikut dikirim sebagai argumen pertama ke controller. Tanpa ini,
     * route dengan route model binding (misalnya detail pendaftar PPDB) akan
     * menerima string UUID, bukan instance model.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->attributes->has(SessionTokenService::ATTRIBUTE)) {
            return $next($request);
        }

        $route = $request->route();
        $name = $route?->getName();

        if (is_string($name) && str_starts_with($name, 'token.')) {
            $route->setAction(array_merge($route->getAction(), [
                'as' => substr($name, strlen('token.')),
            ]));
        }

        $route?->forgetParameter('sessionToken');

        return $next($request);
    }
}
