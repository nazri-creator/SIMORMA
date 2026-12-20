<?php

namespace App\Http\Controllers;

use App\Services\DashboardAdmin;
use App\Services\DashboardOrmawa;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(string $role)
    {
        $view = $role.'.dashboard';

        if (! view()->exists($view)) {
            return view('placeholder', ['judul' => 'Dashboard '.strtoupper($role)]);
        }

        return view($view, match ($role) {
            'ormawa' => DashboardOrmawa::data(Auth::user()),
            'admin' => DashboardAdmin::data(),
            default => [],
        });
    }
}