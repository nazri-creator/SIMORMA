<?php

namespace App\Services;

use App\Models\Notifikasi;
use App\Models\Pengguna;
use Illuminate\Support\Facades\DB;

class NotifikasiPemantau
{
    /**
     * Kirim ke Pembina yang membina salah satu lembaga di $idLembaga,
     * dan ke semua akun Kemahasiswaan yang aktif.
     */
    public static function kirim(array $idLembaga, string $judul, string $isi, ?int $idPengumuman = null, ?int $kecuali = null): void
    {
        $idPembina = DB::table('pembina_lembaga')->whereIn('id_lembaga', $idLembaga)->pluck('id_pengguna');

        $penerima = Pengguna::where('status_aktif', true)
        ->when($kecuali, fn ($q) => $q->where('id_pengguna', '!=', $kecuali))
            ->where(fn ($q) => $q->where('peran', 'kemahasiswaan')
                ->orWhere(fn ($w) => $w->where('peran', 'pembina')->whereIn('id_pengguna', $idPembina)))
            ->pluck('id_pengguna');

        $sekarang = now();

        Notifikasi::insert($penerima->map(fn ($id) => [
            'id_pengguna' => $id,
            'id_pengumuman' => $idPengumuman,
            'judul' => $judul,
            'isi' => $isi,
            'sudah_dibaca' => false,
            'created_at' => $sekarang,
            'updated_at' => $sekarang,
        ])->all());
    }
}