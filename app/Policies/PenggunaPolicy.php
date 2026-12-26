<?php

namespace App\Policies;

use App\Models\Lembaga;
use App\Models\Pengguna;

// Siapa boleh membuka profil akun lain. Cakupannya mengikuti halaman pantau dan pencarian.
class PenggunaPolicy
{
    public function lihat(Pengguna $saya, Pengguna $target): bool
    {
        if ($saya->peran === 'admin' || $saya->is($target)) {
            return true;
        }
        if (! $target->status_aktif || $target->peran === 'admin') {
            return false;
        }
        if ($saya->peran === 'kemahasiswaan') {
            return true;
        }
        if ($target->peran === 'kemahasiswaan') {
            return false;
        }

        $terlihat = $this->lembagaTerlihat($saya);

        if ($target->peran === 'pembina') {
            return $target->lembagaBinaan()->whereIn('lembaga.id_lembaga', $terlihat)->exists();
        }

        return $target->id_lembaga !== null && in_array((int) $target->id_lembaga, $terlihat, true);
    }

    // Lembaga yang boleh dilihat: milik sendiri, ditambah lembaga yang dipantau.
    private function lembagaTerlihat(Pengguna $saya): array
    {
        if ($saya->peran === 'pembina') {
            return $saya->lembagaBinaan()->pluck('lembaga.id_lembaga')->map(fn ($i) => (int) $i)->all();
        }

        $jenis = match ($saya->peran) {
            'bem' => ['HIMA', 'UKM'],
            'dpm' => ['HIMA', 'UKM', 'BEM'],
            default => [],
        };

        $ids = $jenis
            ? Lembaga::whereIn('jenis_lembaga', $jenis)->where('status_aktif', true)->pluck('id_lembaga')->all()
            : [];

        if ($saya->id_lembaga) {
            $ids[] = $saya->id_lembaga;
        }

        return array_map('intval', $ids);
    }
}