<?php

namespace App\Policies;

use App\Models\BuktiProker;
use App\Models\Pengguna;

class BuktiProkerPolicy
{
    // Jenis lembaga yang buktinya boleh diperiksa oleh tiap peran.
    public const PERIKSA = [
        'bem' => ['HIMA', 'UKM'],
        'dpm' => ['BEM'],
        'kemahasiswaan' => ['DPM'],
    ];

    // Melihat atau mengunduh bukti. Aturannya sama seperti berkas (LaporanPolicy).
    public function view(Pengguna $pengguna, BuktiProker $bukti): bool
    {
        $lembaga = $bukti->proker?->lembaga;

        if (! $lembaga) {
            return false;
        }

        if ($pengguna->punyaPeran('admin', 'kemahasiswaan', 'dpm')) {
            return true;
        }

        if ($pengguna->punyaPeran('pembina')) {
            return $pengguna->lembagaBinaan()->whereKey($lembaga->id_lembaga)->exists();
        }

        if ($pengguna->id_lembaga === null) {
            return false;
        }

        if ((int) $pengguna->id_lembaga === (int) $lembaga->id_lembaga) {
            return true;
        }

        return $pengguna->punyaPeran('bem') && $lembaga->jenis_lembaga !== 'DPM';
    }

    // Menerima atau menolak bukti. Tidak pernah untuk lembaga sendiri.
    public function periksa(Pengguna $pengguna, BuktiProker $bukti): bool
    {
        $jenis = self::PERIKSA[$pengguna->peran] ?? null;
        $lembaga = $bukti->proker?->lembaga;

        return $jenis !== null && $lembaga !== null && in_array($lembaga->jenis_lembaga, $jenis, true);
    }
}