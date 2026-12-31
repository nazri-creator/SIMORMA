<?php

namespace App\Providers;

use App\Models\PushLangganan;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Tampilan proker dipakai bersama ormawa, BEM, dan DPM; prefix route mengikuti peran.
        View::composer(['ormawa.proker.*', 'ormawa.berkas.*'], function ($view) {
            $peran = auth()->user()?->peran ?? 'ormawa';
            $view->with('prefix', $peran);
            // Awalan route berkas: ormawa memakai ormawa.berkas, BEM dan DPM memakai bem.saya / dpm.saya.
            $view->with('berkas', $peran === 'ormawa' ? 'ormawa.berkas' : $peran . '.saya');
        });

        // Perangkat yang logout tidak lagi menerima push akun tersebut.
        Event::listen(Logout::class, function () {
            if ($hash = session('push_hash')) {
                PushLangganan::where('endpoint_hash', $hash)->delete();
            }
        });
    }
}