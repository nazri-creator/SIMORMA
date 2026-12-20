<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PlaceholderController;
use App\Http\Middleware\CekRole;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\Admin\OrmawaController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\Admin\RelasiPembinaController;
use App\Http\Controllers\Admin\LogController;
use App\Http\Controllers\Admin\LaporanController;


Route::get('/', fn() => redirect()->route('splash'));
Route::get('/mulai', [OnboardingController::class, 'splash'])->name('splash');
Route::get('/onboarding/{nomor}', [OnboardingController::class, 'langkah'])->whereNumber('nomor')->name('onboarding');

Route::get('/login', [AuthController::class, 'form'])->name('login');
Route::post('/login', [AuthController::class, 'proses'])->middleware('throttle:10,1')->name('proseslogin');
Route::post('/logout', [AuthController::class, 'keluar'])->name('logout');

// admin
Route::prefix('admin')->name('admin.')->middleware(['auth', CekRole::class . ':admin'])->group(function () {
    Route::resource('ormawa', OrmawaController::class)->parameters(['ormawa' => 'lembaga'])->except(['show', 'destroy']);
    Route::patch('ormawa/{lembaga}/status', [OrmawaController::class, 'ubahStatus'])->name('ormawa.status');
    Route::get('/profil', [ProfilController::class, 'show'])->name('profil');
    Route::put('/profil/sandi', [ProfilController::class, 'ubahSandi'])->name('profil.sandi');
    Route::resource('user', UserController::class)->parameters(['user' => 'pengguna'])->except('show');
    Route::patch('user/{pengguna}/status', [UserController::class, 'ubahStatus'])->name('user.status');
    Route::post('user/{pengguna}/reset-sandi', [UserController::class, 'resetSandi'])->name('user.reset');
    Route::get('relasi', [RelasiPembinaController::class, 'index'])->name('relasi.index');
    Route::get('relasi/{pengguna}/edit', [RelasiPembinaController::class, 'edit'])->name('relasi.edit');
    Route::put('relasi/{pengguna}', [RelasiPembinaController::class, 'update'])->name('relasi.update');
    Route::get('log', [LogController::class, 'index'])->name('log.index');
    Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('laporan/excel', [LaporanController::class, 'excel'])->name('laporan.excel');
    Route::get('laporan/pdf', [LaporanController::class, 'pdf'])->name('laporan.pdf');
});

// Satu grup per role. Halaman yang belum dibuat otomatis memakai halaman sementara.
foreach (['ormawa', 'bem', 'dpm', 'pembina', 'admin', 'kemahasiswaan'] as $role) {
    Route::prefix($role)->name($role . '.')
        ->middleware(['auth', CekRole::class . ':' . $role])
        ->group(function () use ($role) {
            Route::get('/', [DashboardController::class, 'index'])->defaults('role', $role)->name('dashboard');
            Route::get('/{halaman}', PlaceholderController::class)->defaults('role', $role)->name('halaman');
        });
}
