<?php

namespace App\Policies;

use App\Models\Laporan;
use App\Models\Pengguna;

class LaporanPolicy
{
    // Admin, Kemahasiswaan, DPM: semua. BEM: miliknya dan ormawa, tidak boleh milik DPM.
    // Pembina: hanya lembaga binaannya. Ormawa: hanya miliknya.
    public function view(Pengguna $pengguna, Laporan $laporan): bool
    {
        if ($pengguna->punyaPeran('admin', 'kemahasiswaan', 'dpm')) {
            return true;
        }

        if ($pengguna->punyaPeran('pembina')) {
            return $pengguna->lembagaBinaan()->whereKey($laporan->id_lembaga)->exists();
        }

        if ($pengguna->id_lembaga === null) {
            return false;
        }

        if ((int) $pengguna->id_lembaga === (int) $laporan->id_lembaga) {
            return true;
        }

        return $pengguna->punyaPeran('bem') && $laporan->lembaga?->jenis_lembaga !== 'DPM';
    }

    // Mengubah atau mengunggah ulang hanya oleh lembaga pemilik.
    public function update(Pengguna $pengguna, Laporan $laporan): bool
    {
        return $pengguna->id_lembaga !== null && (int) $pengguna->id_lembaga === (int) $laporan->id_lembaga;
    }

        // Yang memeriksa: BEM atau DPM pembuat folder, bukan untuk berkas lembaganya sendiri.
    public function periksa(Pengguna $pengguna, Laporan $laporan): bool
    {
        // Berkas DPM diperiksa Kemahasiswaan atau pembina DPM.
        if ($laporan->lembaga?->jenis_lembaga === 'DPM') {
            return $pengguna->peran === 'kemahasiswaan'
                || ($pengguna->peran === 'pembina'
                    && $pengguna->lembagaBinaan()->whereKey($laporan->id_lembaga)->exists());
        }
        return $pengguna->punyaPeran('bem', 'dpm')
            && $pengguna->id_lembaga !== null
            && (int) $laporan->folder->pembuat->id_lembaga === (int) $pengguna->id_lembaga
            && (int) $laporan->id_lembaga !== (int) $pengguna->id_lembaga;
    }
}