<?php

namespace App\Http\Controllers;

use App\Services\DashboardAdmin;
use App\Services\DashboardOrmawa;
use Illuminate\Support\Facades\Auth;
use App\Services\DashboardBem;
use App\Services\DashboardPembina;

class DashboardController extends Controller
{
        public function index(string $role)
    {
        // DPM memakai tampilan BEM. Kemahasiswaan memakai tampilan Pembina.
        $view = match ($role) {
            'dpm' => 'bem.dashboard',
            'kemahasiswaan' => 'pembina.dashboard',
            default => $role . '.dashboard',
        };

        if (! view()->exists($view)) {
            return view('placeholder', ['judul' => 'Dashboard ' . strtoupper($role)]);
        }

        return view($view, match ($role) {
            'ormawa' => DashboardOrmawa::data(Auth::user()),
            'admin' => DashboardAdmin::data(),
            'bem', 'dpm' => DashboardBem::data(Auth::user(), (int) request('tahun', now()->year), request('jenis')) + ['role' => $role],
            'pembina', 'kemahasiswaan' => DashboardPembina::data(Auth::user()) + ['role' => $role],
            default => [],
        });
    }
}
