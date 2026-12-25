<?php

namespace App\Services;

use App\Models\Laporan;
use App\Models\Lembaga;

class DetailLembaga
{
    public static function data(Lembaga $lembaga): array
    {
        return [
            'lembaga' => $lembaga,
            'proker' => $lembaga->proker()->orderByDesc('tanggal_pelaksanaan')->limit(6)->get(),
            'berkas' => Laporan::with('folder')->where('id_lembaga', $lembaga->id_lembaga)
                ->orderByDesc('tanggal_unggah_pertama')->limit(6)->get(),
            'ringkas' => [
                'proker' => $lembaga->proker()->count(),
                'selesai' => $lembaga->proker()->where('status', 'selesai')->count(),
                'berkas' => $lembaga->laporan()->count(),
                'menunggu' => $lembaga->laporan()->where('status_verifikasi', 'menunggu')->count(),
                'terlambat' => $lembaga->laporan()->where('status_unggah', 'terlambat')->count(),
                'progres' => (int) round($lembaga->proker()->avg('persentase') ?? 0),
            ],
        ];
    }
}