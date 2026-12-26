<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

// Membatasi request yang membawa berkas: maksimal 30 per menit per akun (atau per IP kalau belum login).
class BatasiUnggah
{
    public function handle(Request $request, Closure $next)
    {
        if (! $request->allFiles()) {
            return $next($request);
        }

        $kunci = 'unggah:'.($request->user()?->id_pengguna ?? $request->ip());

        if (RateLimiter::tooManyAttempts($kunci, 30)) {
            abort(429, 'Terlalu banyak unggahan. Coba lagi sebentar.');
        }

        RateLimiter::hit($kunci, 60);

        return $next($request);
    }
}