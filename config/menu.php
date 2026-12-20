<?php

// Menu sidebar per role: [slug, label, ikon]. Slug 'beranda' = dashboard role.
// 'utama' = menu inti, 'tambahan' = menu pendukung (tampil di bagian "Lainnya").
return [
    'ormawa' => [
        'utama' => [
            ['beranda', 'Beranda', 'house'],
            ['proker', 'Proker', 'target'],
            ['berkas', 'Berkas', 'folder'],
            ['notifikasi', 'Notifikasi', 'bell'],
            ['profil', 'Profil', 'user'],
        ],
        'tambahan' => [],
    ],
    'bem' => [
        'utama' => [
            ['beranda', 'Beranda', 'house'],
            ['ormawa', 'Ormawa', 'building'],
            ['berkas', 'Berkas', 'folder'],
            ['proker', 'Proker', 'target'],
            ['profil', 'Profil', 'user'],
        ],
        'tambahan' => [
            ['jadwal', 'Jadwal', 'calendar'],
            ['pengingat', 'Pengingat', 'bell'],
            ['laporan', 'Laporan', 'chart'],
        ],
    ],
    'dpm' => [
        'utama' => [
            ['beranda', 'Beranda', 'house'],
            ['lembaga', 'Lembaga', 'buildings'],
            ['berkas', 'Berkas', 'folder'],
            ['proker', 'Proker', 'target'],
            ['profil', 'Profil', 'user'],
        ],
        'tambahan' => [
            ['jadwal', 'Jadwal', 'calendar'],
            ['pengingat', 'Pengingat', 'bell'],
            ['laporan', 'Laporan', 'chart'],
        ],
    ],
    'pembina' => [
        'utama' => [
            ['beranda', 'Beranda', 'house'],
            ['binaan', 'Binaan', 'buildings'],
            ['notifikasi', 'Notifikasi', 'bell'],
            ['profil', 'Profil', 'user'],
        ],
        'tambahan' => [
            ['laporan', 'Laporan', 'chart'],
        ],
    ],
    'admin' => [
        'utama' => [
            ['beranda', 'Beranda', 'house'],
            ['user', 'User', 'users'],
            ['ormawa', 'Ormawa', 'building'],
            ['berkas', 'Arsip Berkas', 'folder'],
            ['profil', 'Profil', 'user'],
        ],
        'tambahan' => [
            ['relasi', 'Relasi Pembina', 'link'],
            ['laporan', 'Laporan', 'chart'],
            ['log', 'Log Aktivitas', 'clock'],
        ],
    ],

    'kemahasiswaan' => [
        'utama' => [
            ['beranda', 'Beranda', 'house'],
            ['ormawa', 'Ormawa', 'buildings'],
            ['notifikasi', 'Notifikasi', 'bell'],
            ['profil', 'Profil', 'user'],
        ],
        'tambahan' => [
            ['laporan', 'Laporan', 'chart'],
        ],
    ],
];
