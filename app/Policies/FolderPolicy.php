<?php

namespace App\Policies;

use App\Models\Folder;
use App\Models\Pengguna;

class FolderPolicy
{
    public function view(Pengguna $pengguna, Folder $folder): bool
    {
        return $pengguna->id_lembaga !== null
            && $folder->tujuan()->whereKey($pengguna->id_lembaga)->exists();
    }
}