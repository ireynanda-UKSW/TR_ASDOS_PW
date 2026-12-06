<?php

use App\Http\Middleware\EnsureUserHasRole;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

/**
 * Konfigurasi bootstrap utama aplikasi Laravel 13 simakomputer.
 * Mengatur file rute, middleware peran (admin/pelanggan), pengalihan tamu, dan respons error.
 */
return Application::configure(basePath: dirname(__DIR__))
    // Mendaftarkan rute web, perintah artisan console, dan endpoint health check (/up)
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Alias middleware "role" agar rute dapat membatasi akses berdasarkan peran (role:admin / role:pelanggan)
        $middleware->alias([
            'role' => EnsureUserHasRole::class,
        ]);

        // Mengarahkan pengunjung yang belum login ke /login beserta flash toast pengingat
        $middleware->redirectGuestsTo(function (Request $request): string {
            if ($request->hasSession()) {
                $request->session()->flash(
                    'error',
                    'Silakan masuk ke akun Anda terlebih dahulu untuk mengakses keranjang dan fitur transaksi.'
                );
            }

            return route('login');
        });

        // Mengarahkan pengguna yang sudah login bila membuka rute tamu (/login atau /register)
        $middleware->redirectUsersTo(function (Request $request): string {
            $user = $request->user();

            if (! $user) {
                return '/';
            }

            return $user->isAdmin() ? route('admin.dashboard') : route('home');
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Merender error dalam format JSON hanya untuk permintaan API atau klien yang meminta JSON
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
