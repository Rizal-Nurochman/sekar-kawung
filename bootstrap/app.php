<?php

use App\Http\Middleware\EnsureAdmin;
use App\Http\Middleware\EnsureSuperadmin;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Di Vercel TLS diterminasi di edge, jadi default tetap '*'.
        // Di VPS set TRUSTED_PROXIES (mis. 127.0.0.1,::1 atau IP Cloudflare).
        $proxies = env('TRUSTED_PROXIES');

        if (is_string($proxies) && $proxies !== '') {
            $middleware->trustProxies(at: array_map('trim', explode(',', $proxies)));
        } elseif ($proxies === null) {
            $middleware->trustProxies(at: '*');
        }

        $middleware->alias([
            'admin' => EnsureAdmin::class,
            'superadmin' => EnsureSuperadmin::class,
        ]);

        $middleware->redirectGuestsTo('/admin/login');
        $middleware->redirectUsersTo(function (): string {
            $user = request()->user();

            if ($user && $user->isSuperadmin()) {
                if (Route::has('superadmin.dashboard')) {
                    return route('superadmin.dashboard');
                }

                return '/superadmin';
            }

            return '/admin';
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
