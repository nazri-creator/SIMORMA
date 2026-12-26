<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

// Menambah header keamanan dasar di semua respons.
// CSP sengaja belum dipasang karena layout memuat Google Fonts dan harus diuji dulu.
class HeaderKeamanan
{
    public function handle(Request $request, Closure $next)
    {
        $respons = $next($request);

        $respons->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $respons->headers->set('X-Content-Type-Options', 'nosniff');
        $respons->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $respons->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');

        // HSTS hanya berarti kalau situs diakses lewat HTTPS.
        if ($request->isSecure()) {
            $respons->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        return $respons;
    }
}