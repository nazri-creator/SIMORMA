<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

// Kalau dibuka dari HP, view di resources/views/handphone didahulukan.
// File yang belum ada di sana tetap memakai versi desktop.
class TampilanHandphone
{
    public function handle(Request $request, Closure $next)
    {
        if (preg_match('/Mobile|Android|iPhone/i', (string) $request->userAgent())) {
            /** @var \Illuminate\View\FileViewFinder $finder */
            $finder = View::getFinder();
            $finder->prependLocation(resource_path('views/handphone'));
        }

        return $next($request);
    }
}
