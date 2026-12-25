<?php

namespace App\Services;

use App\Models\Notifikasi;
use App\Models\Pengguna;

// Notifikasi ke semua akun Kemahasiswaan (folder baru, berkas masuk, berkas terlambat).
class NotifikasiKemahasiswaan
{
    public static function kirim(string $judul, string $isi): void
    {
        $sekarang = now();

        $baris = Pengguna::where('peran', 'kemahasiswaan')
            ->where('status_aktif', true)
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