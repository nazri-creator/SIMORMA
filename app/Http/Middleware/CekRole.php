<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;



/**
 * Membatasi halaman sesuai role. Sementara membaca role dari session (data contoh);
 * saat database siap, ganti ke $request->user()->role.
 */
class CekRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $pengguna = $request->user();

        if (! $pengguna->status_aktif) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['email' => 'Akun Anda dinonaktifkan. Hubungi admin.']);
        }

        abort_unless($pengguna->peran === $role, 403, 'Anda tidak memiliki akses ke halaman ini.');

        return $next($request);
    }
}
