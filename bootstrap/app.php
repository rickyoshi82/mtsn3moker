<?php

use App\Http\Middleware\EnsurePermission;
use App\Http\Middleware\EnsurePpdbPanitia;
use App\Http\Middleware\EnsureRole;
use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\NormalizeSessionRouteName;
use App\Http\Middleware\ResolveSessionToken;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\PostTooLargeException;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->prepend(ResolveSessionToken::class);

        $middleware->appendToGroup('web', [
            NormalizeSessionRouteName::class,
            EnsureUserIsActive::class,
        ]);

        $middleware->alias([
            'role' => EnsureRole::class,
            'permission' => EnsurePermission::class,
            'ppdb.panitia' => EnsurePpdbPanitia::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (PostTooLargeException $exception, Request $request) {
            if ($request->is('calon-siswa/daftar-ulang', '*/calon-siswa/daftar-ulang')) {
                return redirect()->to($request->url().'?upload_error=1');
            }

            return null;
        });
    })->create();
