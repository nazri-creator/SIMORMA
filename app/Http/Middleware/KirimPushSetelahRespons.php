<?php

namespace App\Http\Middleware;

use App\Services\KirimPush;
use Closure;
use Illuminate\Http\Request;
use Throwable;

class KirimPushSetelahRespons
{
    public function handle(Request $request, Closure $next)
    {
        return $next($request);
    }

    public function terminate(): void
    {
        try {
            KirimPush::jalankan();
        } catch (Throwable $e) {
            report($e);
        }
    }
}