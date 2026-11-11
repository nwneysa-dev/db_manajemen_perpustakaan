<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Cek apakah user sudah login atau belum
        if (!auth()->check()) {
            return redirect('/login');
        }

        $user = auth()->user();

        // Cek apakah role user yang sedang login sesuai dengan role yang diizinkan
        if (in_array($user->role, $roles)) {
            return $next($request);
        }

        // Jika rolenya tidak sesuai, tampilkan halaman error 403 (Unauthorized)
        abort(403, 'Unauthorized action. Kamu tidak memiliki hak akses ke halaman ini.');
    }
}