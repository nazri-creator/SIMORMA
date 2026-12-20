<?php

namespace App\Policies;

use App\Models\Laporan;
use App\Models\Pengguna;

class LaporanPolicy
{
    public function view(Pengguna $pengguna, Laporan $laporan): bool
    {
        return $pengguna->id_lembaga !== null && (int) $pengguna->id_lembaga === (int) $laporan->id_lembaga;
    }

    public function update(Pengguna $pengguna, Laporan $laporan): bool
    {
        return $this->view($pengguna, $laporan);
    }
}