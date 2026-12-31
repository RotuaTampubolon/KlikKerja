<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Routing\Exceptions\InvalidSignatureException;
use Illuminate\Support\Facades\URL;
use App\Http\Middleware\EnsureIdentityVerified;
use App\Http\Middleware\EnsureNotBlocked;
use App\Http\Middleware\EnsureRole;
use App\Http\Middleware\EnsureRoleChosen;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    // Laravel membaca daftar server perantara dari trustedproxy.proxies.
    ->booting(fn () => config(['trustedproxy.proxies' => config('klikkerja.trusted_proxies')]))
    ->withMiddleware(function (Middleware $middleware): void {
        // Nama host dari server perantara sengaja tidak dipercaya, supaya tautan di email tidak bisa dibelokkan.
        $middleware->trustProxies(headers: Request::HEADER_X_FORWARDED_FOR | Request::HEADER_X_FORWARDED_PORT | Request::HEADER_X_FORWARDED_PROTO);

        // Alias = nama pendek yang dipakai di route. Nama-nama ini ditetapkan PRD.
        $middleware->alias([
            'role.chosen' => EnsureRoleChosen::class,
            'role' => EnsureRole::class,
            'identity.verified' => EnsureIdentityVerified::class,
            'not.blocked' => EnsureNotBlocked::class,
        ]);

                // Ke mana TAMU dikirim saat membuka halaman yang butuh login:
        // area Admin -> login Admin, selain itu -> login pengguna.
        $middleware->redirectGuestsTo(
            fn (Request $request) => $request->is('admin', 'admin/*')
                ? route('admin.login')
                : route('login')
        );

        // Ke mana pengguna yang SUDAH login dikirim saat membuka halaman khusus tamu
        // (middleware guest), misalnya halaman login.
        $middleware->redirectUsersTo(
            fn (Request $request) => $request->is('admin', 'admin/*') ? '/admin' : '/'
        );
    })

    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // Tautan verifikasi email yang asli tetapi kedaluwarsa (tautan palsu tetap 403). Tombol kirim ulang muncul di halaman Masuk setelah mencoba masuk.
        $exceptions->render(fn (InvalidSignatureException $e, Request $request) => $request->routeIs('verification.verify') && URL::hasCorrectSignature($request)
            ? redirect()->route('login')->withErrors([
                'email' => 'Tautan verifikasi sudah kedaluwarsa. Masuk dengan email dan kata sandi Anda untuk meminta tautan baru.',
            ])
            : null);
    })->create();
