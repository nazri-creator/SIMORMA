<?php

namespace App\Policies;

use App\Models\Pengguna;
use App\Models\Proker;

class ProkerPolicy
{
    public function view(Pengguna $pengguna, Proker $proker): bool
    {
        return $pengguna->id_lembaga !== null && (int) $pengguna->id_lembaga === (int) $proker->id_lembaga;
    }

    public function update(Pengguna $pengguna, Proker $proker): bool
    {
        return $this->view($pengguna, $proker);
    }
}