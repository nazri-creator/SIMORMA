<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;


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
            \Illuminate\Support\Facades\Event::listen(\Illuminate\Auth\Events\Logout::class,
             fn () => \App\Models\PushLangganan::where('endpoint_hash', session('push_hash'))->delete());
        });
    }
}
