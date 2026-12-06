<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware pembatas hak akses berdasarkan peran pengguna (admin atau pelanggan).
 */
class EnsureUserHasRole
{
    /**
     * Memeriksa apakah pengguna yang sedang login memiliki salah satu peran yang diizinkan.
     * - Jika belum login: diarahkan ke halaman /login.
     * - Jika perannya tidak sesuai (misal pelanggan membuka /admin): mengembalikan HTTP 403.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if (! in_array($user->role, $roles, true)) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}
