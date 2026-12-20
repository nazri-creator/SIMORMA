<?php

namespace App\Services;

use App\Models\Pengguna;
use Illuminate\Support\Str;

/**
 * DATA CONTOH untuk membangun tampilan. Tiap bagian bertanda BACKEND-GANTI
 * harus diganti dengan query asli; bentuk array yang dikembalikan jangan diubah
 * supaya view tidak perlu disentuh.
 *
 * Aturan akses (KONTEKS): BEM hanya melihat Ormawa (HIMA/UKM) dan lembaganya sendiri.
 * Jangan pernah menyertakan data DPM di query mana pun di sini.
 */
class DashboardBem
{
    const JENIS = ['' => 'Semua', 'lpj' => 'LPJ', 'proposal' => 'Proposal', 'laporan' => 'Laporan'];

    public static function data(Pengguna $pengguna, int $tahun, ?string $jenis): array
    {
        $tahun = max(2020, min(2100, $tahun));
        $jenis = array_key_exists((string) $jenis, self::JENIS) ? (string) $jenis : '';

        $salam = match (true) {
            now()->hour < 11 => 'Pagi',
            now()->hour < 15 => 'Siang',
            now()->hour < 18 => 'Sore',
            default => 'Malam',
        };

        return [
            'sapaan' => 'Selamat '.$salam.', '.Str::of($pengguna->nama_pengguna)->before(' '),
            'tanggal' => now()->locale('id')->translatedFormat('l, d F Y'),

            // BACKEND-GANTI [1/8] Statistik.
            // Ormawa aktif: lembaga jenis HIMA/UKM dengan status_aktif = true.
            // Proker aktif: proker status 'berjalan', dihapus_pada null, hanya lembaga HIMA/UKM.
            // delta: belum ada tabel riwayat. Tentukan aturannya (mis. dibanding bulan lalu dari created_at) atau isi null.
            'statistik' => [
                ['label' => 'Ormawa aktif', 'ikon' => 'building', 'nilai' => '12', 'delta' => '+6%', 'naik' => true],
                ['label' => 'Proker aktif', 'ikon' => 'target', 'nilai' => '84', 'delta' => '+2%', 'naik' => true],
            ],

            // BACKEND-GANTI [2/8] Sorotan: folder pengumpulan terdekat yang dibuat BEM ini.
            // Sumber: folder (id_pembuat = BEM login, batas_pengumpulan >= hari ini, urut batas terdekat).
            // baris[1] = jumlah lembaga di folder_tujuan yang sudah punya laporan (distinct id_lembaga) dari total folder_tujuan.
            // baris[2] = jumlah laporan folder itu berstatus 'menunggu'.
            // besar/kecil = sisa hari; persen = cincin waktu, rumusnya sama dengan Folder::sorotan().
            // Kalau tidak ada folder aktif, isi null (view menampilkan kartu kosong).
            'sorotan' => [
                'judul' => 'LPJ Semester Genap',
                'status' => 'Pengumpulan berjalan',
                'baris' => [
                    ['calendar', 'Batas 24 Mei 2025'],
                    ['users', '8 dari 12 Ormawa sudah kumpul'],
                    ['file', '3 berkas perlu diperiksa'],
                ],
                'besar' => '3',
                'kecil' => 'hari lagi',
                'persen' => 70,
            ],

            // BACKEND-GANTI [3/8] Insight, diturunkan dari folder pada [2/8].
            // Belum kumpul = total folder_tujuan - yang sudah punya laporan (12 - 8 = 4).
            // Perlu diperiksa = laporan status_verifikasi 'menunggu' (hanya milik Ormawa, bukan BEM sendiri).
            'insight' => [
                ['label' => 'Belum kumpul', 'nilai' => '4', 'catatan' => 'Perlu ditagihkan', 'warna' => 'text-merah'],
                ['label' => 'Perlu diperiksa', 'nilai' => '3', 'catatan' => 'Menunggu keputusan', 'warna' => 'text-amber-700'],
            ],

            // BACKEND-GANTI [4/8] Proker & Berkas Saya: milik lembaga BEM sendiri.
            // Baris berkas: folder yang menuju lembaga BEM ini (dibuat DPM) dan belum diunggah -> badge 'belum'.
            // Baris proker: jumlah proker lembaga BEM, jumlah laporan BEM, persen = rata-rata proker.persentase.
            'milik_saya' => [
                ['ikon' => 'folder', 'judul' => 'Berkas LPJ 2026', 'sub' => 'Deadline 26 Mei · 1 berkas', 'badge' => 'belum', 'persen' => 0],
                ['ikon' => 'target', 'judul' => 'Proker BEM', 'sub' => '2 proker · 3 berkas', 'badge' => null, 'persen' => 68],
            ],

            // BACKEND-GANTI [5/8] Proker per bulan untuk $tahun (hormati filter tahun).
            // Jumlah: count proker per bulan dari tanggal_pelaksanaan; progres: rata-rata persentase per bulan (null jika kosong).
            // Cara hitung sama dengan DashboardOrmawa, tetapi lintas Ormawa (jenis HIMA/UKM).
            'tahun' => $tahun,
            'bulan' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
            'proker_per_bulan' => [4, 6, 8, 10, 16, 12, 9, 11, 7, 8, 5, 3],
            'progres' => [30, 45, 50, 60, 72, 68, 70, 75, 66, 72, 65, 60],

            // BACKEND-GANTI [6/8] Progres Proker: hitung proker per status.
            // Pemetaan usulan: selesai -> Selesai, berjalan -> Berjalan, menunggu -> Belum diperiksa. Tentukan nasib draft/macet.
            // total = jumlah proker yang dihitung. Warna boleh tetap.
            'status_proker' => [
                'label' => ['Selesai', 'Berjalan', 'Belum diperiksa'],
                'data' => [38, 29, 17],
                'warna' => ['#1f5a4f', '#f5b301', '#d5dedb'],
                'total' => 84,
            ],

            // BACKEND-GANTI [7/8] Progres per Ormawa: per lembaga HIMA/UKM.
            // proker = count proker; persen = rata-rata persentase proker lembaga itu; urut persen turun, ambil 5.
            // inisial = 2 huruf pertama dari kata nama lembaga.
            'per_ormawa' => [
                ['nama' => 'HIMA Informatika', 'inisial' => 'HI', 'proker' => 6, 'persen' => 91],
                ['nama' => 'UKM Seni', 'inisial' => 'US', 'proker' => 4, 'persen' => 86],
                ['nama' => 'HIMA Manajemen', 'inisial' => 'HM', 'proker' => 5, 'persen' => 54],
            ],

            // BACKEND-GANTI [8/8] Berkas Terbaru, satu baris per folder.
            // Sumber: laporan join folder join lembaga, kelompokkan per folder, urut unggahan terbaru, ambil 5.
            // status per folder: ditolak > menunggu > diterima (aturan sama dengan Folder::statusLembaga()).
            // Filter $jenis: lpj -> folder.jenis_berkas 'lpj', proposal -> 'proposal', laporan -> 'bulanan'; '' = semua.
            // ringkas = "N dari M berkas perlu ditinjau" (menunggu dari total).
            'jenis' => $jenis,
            'filter_jenis' => self::JENIS,
            'berkas_terbaru' => [
                ['folder' => 'LPJ 2026', 'ormawa' => 'HIMA TI, UKM Seni', 'jumlah' => 3, 'status' => 'menunggu'],
                ['folder' => 'Proposal 2026', 'ormawa' => 'HIMA Manajemen', 'jumlah' => 5, 'status' => 'diterima'],
                ['folder' => 'Laporan Bulanan', 'ormawa' => 'UKM Seni', 'jumlah' => 1, 'status' => 'ditolak'],
            ],
            'ringkas' => '3 dari 8 berkas perlu ditinjau',
        ];
    }
}