<?php

namespace App\Services;

use App\Models\Notifikasi;
use App\Models\Pengguna;

// Notifikasi ke semua akun Kemahasiswaan (folder baru, berkas masuk, berkas terlambat).
class NotifikasiKemahasiswaan
{
    public static function kirim(string $judul, string $isi, ?int $idLembaga = null): void
    {
        $sekarang = now();

        // Kalau pengunggahnya DPM, pembina DPM juga diberi tahu.
        $baris = Pengguna::where('status_aktif', true)
            ->where(fn ($q) => $q->where('peran', 'kemahasiswaan')
                ->when($idLembaga, fn ($q) => $q->orWhere(fn ($p) => $p->where('peran', 'pembina')
                    ->whereHas('lembagaBinaan', fn ($l) => $l->where('lembaga.id_lembaga', $idLembaga)->where('jenis_lembaga', 'DPM')))))
            ->pluck('id_pengguna')
            ->map(fn ($id) => [
                'id_pengguna' => $id,
                'id_pengumuman' => null,
                'judul' => $judul,
                'isi' => $isi,
                'sudah_dibaca' => false,
                'created_at' => $sekarang,
                'updated_at' => $sekarang,
            ])->all();

        if ($baris) {
            Notifikasi::insert($baris);
        }
    }
}