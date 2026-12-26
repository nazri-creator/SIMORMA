<?php

use App\Http\Controllers\Admin\ArsipController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\LogController;
use App\Http\Controllers\Admin\OrmawaController;
use App\Http\Controllers\Admin\RelasiPembinaController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\Ormawa\BerkasController;
use App\Http\Controllers\Ormawa\BuktiProkerController;
use App\Http\Controllers\Ormawa\NotifikasiController;
use App\Http\Controllers\Ormawa\ProkerController;
use App\Http\Controllers\Pembina\BinaanController;
use App\Http\Controllers\Pengelola\FolderController;
use App\Http\Controllers\Pengelola\PantauController;
use App\Http\Controllers\Pengelola\PengingatController;
use App\Http\Controllers\Pengelola\PeriksaController;
use App\Http\Controllers\PlaceholderController;
use App\Http\Controllers\ProfilController;
use App\Http\Middleware\CekRole;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Pembina\CatatanController;
use App\Http\Controllers\Pengelola\PeriksaBuktiController;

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
    Route::get('berkas', [ArsipController::class, 'index'])->name('arsip.index');
    Route::get('berkas/{laporan}/unduh', [ArsipController::class, 'unduh'])->withTrashed()->name('arsip.unduh');
    Route::post('berkas/{laporan}/pulihkan', [ArsipController::class, 'pulihkan'])->withTrashed()->name('arsip.pulihkan');
    Route::get('relasi', [RelasiPembinaController::class, 'index'])->name('relasi.index');
    Route::get('relasi/{pengguna}/edit', [RelasiPembinaController::class, 'edit'])->name('relasi.edit');
    Route::put('relasi/{pengguna}', [RelasiPembinaController::class, 'update'])->name('relasi.update');
    Route::get('log', [LogController::class, 'index'])->name('log.index');
    Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('laporan/excel', [LaporanController::class, 'excel'])->name('laporan.excel');
    Route::get('laporan/pdf', [LaporanController::class, 'pdf'])->name('laporan.pdf');
});

// ormawa
Route::prefix('ormawa')->name('ormawa.')->middleware(['auth', CekRole::class . ':ormawa'])->group(function () {
    Route::resource('proker', ProkerController::class)->parameters(['proker' => 'proker'])->except('destroy');
    Route::post('proker/{proker}/bukti', [BuktiProkerController::class, 'store'])->name('proker.bukti');
    Route::get('berkas', [BerkasController::class, 'index'])->name('berkas.index');
    Route::get('berkas/{folder}', [BerkasController::class, 'show'])->name('berkas.show');
    Route::post('berkas/{folder}', [BerkasController::class, 'store'])->name('berkas.store');
    Route::get('berkas/laporan/{laporan}', [BerkasController::class, 'unduh'])->name('berkas.unduh');
    Route::post('berkas/laporan/{laporan}/ulang', [BerkasController::class, 'ulang'])->name('berkas.ulang');
    Route::post('berkas/{folder}/draf/kirim', [BerkasController::class, 'kirimDraf'])->whereNumber('folder')->name('berkas.draf.kirim');
    Route::delete('berkas/draf/{draf}', [BerkasController::class, 'hapusDraf'])->whereNumber('draf')->name('berkas.draf.hapus');
    Route::get('notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');
    Route::post('notifikasi/baca', [NotifikasiController::class, 'bacaSemua'])->name('notifikasi.baca');
});

// bem dan dpm: folder pengumpulan
foreach (['bem', 'dpm'] as $role) {
    Route::prefix($role)->name($role . '.')
        ->middleware(['auth', CekRole::class . ':' . $role])
        ->group(function () use ($role) {
            Route::get('berkas', [FolderController::class, 'index'])->name('berkas.index');
            Route::get('berkas/buat', [FolderController::class, 'create'])->name('berkas.create');
            Route::get('berkas/{folder}', [PeriksaController::class, 'folder'])->whereNumber('folder')->name('berkas.folder');
            Route::get('berkas/laporan/{laporan}/unduh', [PeriksaController::class, 'unduh'])->name('berkas.unduh');
            Route::post('berkas/laporan/{laporan}/terima', [PeriksaController::class, 'terima'])->name('berkas.terima');
            Route::post('berkas/laporan/{laporan}/tolak', [PeriksaController::class, 'tolak'])->name('berkas.tolak');
            Route::post('berkas', [FolderController::class, 'store'])->name('berkas.store');
            Route::get('pengingat', [PengingatController::class, 'create'])->name('pengingat.create');
            Route::post('pengingat', [PengingatController::class, 'store'])->name('pengingat.store');
            Route::get('berkas-saya', [BerkasController::class, 'index'])->name('saya.index');
            Route::get('berkas-saya/{folder}', [BerkasController::class, 'show'])->whereNumber('folder')->name('saya.show');
            Route::post('berkas-saya/{folder}', [BerkasController::class, 'store'])->whereNumber('folder')->name('saya.store');
            Route::get('berkas-saya/laporan/{laporan}', [BerkasController::class, 'unduh'])->name('saya.unduh');
            Route::post('berkas-saya/laporan/{laporan}/ulang', [BerkasController::class, 'ulang'])->name('saya.ulang');
            Route::post('berkas-saya/{folder}/draf/kirim', [BerkasController::class, 'kirimDraf'])->whereNumber('folder')->name('saya.draf.kirim');
            Route::delete('berkas-saya/draf/{draf}', [BerkasController::class, 'hapusDraf'])->whereNumber('draf')->name('saya.draf.hapus');
            Route::resource('proker', ProkerController::class)->parameters(['proker' => 'proker'])->except('destroy');
            Route::post('proker/{proker}/bukti', [BuktiProkerController::class, 'store'])->name('proker.bukti');
            Route::get($role === 'bem' ? 'ormawa' : 'lembaga', [PantauController::class, 'lembaga'])->name('lembaga.index');
            Route::get(($role === 'bem' ? 'ormawa' : 'lembaga') . '/{lembaga}', [PantauController::class, 'lembagaDetail'])->whereNumber('lembaga')->name('lembaga.show');
            Route::get('pantau/proker', [PantauController::class, 'proker'])->name('pantau.proker.index');
            Route::get('pantau/proker/{proker}', [PantauController::class, 'prokerDetail'])->whereNumber('proker')->name('pantau.proker.show');
            Route::get('jadwal', [PantauController::class, 'jadwal'])->name('jadwal.index');
            Route::get('laporan', [PantauController::class, 'laporan'])->name('laporan.index');
        });
}
// pembina/kemahasiswaaan
foreach (['pembina', 'kemahasiswaan'] as $role) {
    Route::prefix($role)->name($role . '.')
        ->middleware(['auth', CekRole::class . ':' . $role])
        ->group(function () {
            Route::get('lembaga', [BinaanController::class, 'lembaga'])->name('lembaga.index');
            Route::get('lembaga/{lembaga}', [BinaanController::class, 'lembagaDetail'])->whereNumber('lembaga')->name('lembaga.show');
            Route::get('proker', [BinaanController::class, 'proker'])->name('proker.index');
            Route::get('proker/{proker}', [BinaanController::class, 'prokerDetail'])->whereNumber('proker')->name('proker.show');
            Route::get('berkas', [BinaanController::class, 'berkas'])->name('berkas.index');
            Route::get('berkas/laporan/{laporan}/unduh', [BinaanController::class, 'unduh'])->name('berkas.unduh');
            Route::get('laporan', [BinaanController::class, 'laporan'])->name('laporan.index');
            Route::get('berkas/buat', [FolderController::class, 'create'])->name('berkas.create');
            Route::post('berkas', [FolderController::class, 'store'])->name('berkas.store');
            Route::get('berkas/{folder}', [PeriksaController::class, 'folder'])->whereNumber('folder')->name('berkas.folder');
            Route::post('berkas/laporan/{laporan}/terima', [PeriksaController::class, 'terima'])->name('berkas.terima');
            Route::post('berkas/laporan/{laporan}/tolak', [PeriksaController::class, 'tolak'])->name('berkas.tolak');
            Route::get('folder', [FolderController::class, 'dpm'])->name('folder.index');
            Route::get('pengingat', [PengingatController::class, 'create'])->name('pengingat.create');
            Route::post('pengingat', [PengingatController::class, 'store'])->name('pengingat.store');
        });
}

Route::prefix('kemahasiswaan')->name('kemahasiswaan.')
    ->middleware(['auth', CekRole::class . ':kemahasiswaan'])
    ->group(function () {
        Route::post('berkas/laporan/{laporan}/catatan', [CatatanController::class, 'laporan'])->whereNumber('laporan')->name('berkas.catatan');
        Route::post('proker/{proker}/catatan', [CatatanController::class, 'proker'])->whereNumber('proker')->name('proker.catatan');
    });

foreach (['ormawa', 'bem', 'dpm', 'pembina', 'kemahasiswaan'] as $role) {
    Route::prefix($role)->name($role . '.')
        ->middleware(['auth', CekRole::class . ':' . $role])
        ->group(function () {
            Route::get('bukti/{bukti}/unduh', [BuktiProkerController::class, 'unduh'])->whereNumber('bukti')->name('bukti.unduh');
        });
}

foreach (['bem', 'dpm', 'kemahasiswaan'] as $role) {
    Route::prefix($role)->name($role . '.')
        ->middleware(['auth', CekRole::class . ':' . $role])
        ->group(function () {
            Route::post('bukti/{bukti}/terima', [PeriksaBuktiController::class, 'terima'])->whereNumber('bukti')->name('bukti.terima');
            Route::post('bukti/{bukti}/tolak', [PeriksaBuktiController::class, 'tolak'])->whereNumber('bukti')->name('bukti.tolak');
        });
}

foreach (['bem', 'dpm', 'pembina', 'kemahasiswaan'] as $role) {
    Route::prefix($role)->name($role . '.')
        ->middleware(['auth', CekRole::class . ':' . $role])
        ->group(function () {
            Route::get('notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');
            Route::post('notifikasi/baca', [NotifikasiController::class, 'bacaSemua'])->name('notifikasi.baca');
        });
}
//lihat profil
Route::get('foto/{pengguna}', [\App\Http\Controllers\FotoProfilController::class, 'lihat'])
    ->whereNumber('pengguna')->middleware('auth')->name('foto.lihat');

// pencarian topbar (harus sebelum /{halaman})
foreach (['ormawa', 'bem', 'dpm', 'pembina', 'admin', 'kemahasiswaan'] as $role) {
    Route::get($role . '/cari', \App\Http\Controllers\CariController::class)
        ->middleware(['auth', CekRole::class . ':' . $role])
        ->name($role . '.cari');
    //profile
    Route::get($role . '/profil/{pengguna}', [ProfilController::class, 'lihat'])
        ->whereNumber('pengguna')
        ->middleware(['auth', CekRole::class . ':' . $role])
        ->name($role . '.profil.lihat');
    Route::prefix($role)->name($role . '.')
        ->middleware(['auth', CekRole::class . ':' . $role])
        ->group(function () {
            Route::post('foto', [\App\Http\Controllers\FotoProfilController::class, 'simpan'])->name('foto.simpan');
            Route::delete('foto', [\App\Http\Controllers\FotoProfilController::class, 'hapus'])->name('foto.hapus');
        });
}


// Satu grup per role. Halaman yang belum dibuat otomatis memakai halaman sementara.
foreach (['ormawa', 'bem', 'dpm', 'pembina', 'admin', 'kemahasiswaan'] as $role) {
    Route::prefix($role)->name($role . '.')
        ->middleware(['auth', CekRole::class . ':' . $role])
        ->group(function () use ($role) {
            Route::get('/', [DashboardController::class, 'index'])->defaults('role', $role)->name('dashboard');
            if ($role !== 'admin') {
                Route::get('/profil', [ProfilController::class, 'show'])->name('profil');
            }            if ($role !== 'admin') {
                Route::get('/profil', [ProfilController::class, 'show'])->name('profil');
                Route::put('/profil/sandi', [ProfilController::class, 'ubahSandi'])->name('profil.sandi');
            }
            Route::get('/{halaman}', PlaceholderController::class)->defaults('role', $role)->name('halaman');
        });
}
