<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardAdmin
{
    public static function data(): array
    {
        $tahun = now()->year;

        // ---- Statistik ----
        $statistik = [
            ['label' => 'Pengguna aktif', 'ikon' => 'users', 'nilai' => DB::table('pengguna')->whereNull('dihapus_pada')->where('status_aktif', true)->count()],
            ['label' => 'Lembaga aktif', 'ikon' => 'building', 'nilai' => DB::table('lembaga')->where('status_aktif', true)->count()],
            ['label' => 'Proker', 'ikon' => 'target', 'nilai' => DB::table('proker')->whereNull('dihapus_pada')->count()],
            ['label' => 'Berkas masuk', 'ikon' => 'file', 'nilai' => DB::table('laporan')->whereNull('dihapus_pada')->count()],
        ];

        // ---- Berkas masuk per bulan (tahun berjalan) ----
        $perBulan = DB::table('laporan')
            ->whereNull('dihapus_pada')
            ->whereYear('tanggal_unggah_pertama', $tahun)
            ->get(['tanggal_unggah_pertama', 'status_unggah'])
            ->groupBy(fn ($r) => (int) Carbon::parse($r->tanggal_unggah_pertama)->format('n'));

        $tepat = $terlambat = [];
        for ($b = 1; $b <= 12; $b++) {
            $baris = $perBulan->get($b, collect());
            $tepat[] = $baris->where('status_unggah', 'sudah_masuk')->count();
            $terlambat[] = $baris->where('status_unggah', 'terlambat')->count();
        }

        // ---- Status proker ----
        $warna = ['selesai' => '#1f5a4f', 'berjalan' => '#22c55e', 'menunggu' => '#f5b301', 'macet' => '#ef4444', 'draft' => '#d5dedb'];
        $status = DB::table('proker')->whereNull('dihapus_pada')
            ->selectRaw('status, COUNT(*) as jumlah')->groupBy('status')->pluck('jumlah', 'status');

        $statusProker = ['label' => [], 'data' => [], 'warna' => []];
        foreach ($warna as $nama => $kode) {
            if (($status[$nama] ?? 0) > 0) {
                $statusProker['label'][] = ucfirst($nama);
                $statusProker['data'][] = (int) $status[$nama];
                $statusProker['warna'][] = $kode;
            }
        }

        // ---- Pengguna per peran ----
        $peran = DB::table('pengguna')->whereNull('dihapus_pada')
            ->selectRaw('peran, COUNT(*) as jumlah')->groupBy('peran')->orderByDesc('jumlah')->pluck('jumlah', 'peran');
        $total = max($peran->sum(), 1);
        $penggunaPerPeran = $peran->map(fn ($jumlah, $nama) => [
            'label' => ucfirst($nama),
            'jumlah' => $jumlah,
            'persen' => round($jumlah / $total * 100),
        ])->values()->all();

        // ---- Aktivitas terbaru ----
        $aktivitas = DB::table('log_aktivitas')
            ->join('pengguna', 'pengguna.id_pengguna', '=', 'log_aktivitas.id_pengguna')
            ->orderByDesc('log_aktivitas.waktu')
            ->limit(6)
            ->get(['pengguna.nama_pengguna', 'log_aktivitas.aksi', 'log_aktivitas.objek', 'log_aktivitas.keterangan', 'log_aktivitas.waktu'])
            ->map(fn ($a) => [
                'nama' => $a->nama_pengguna,
                'aksi' => ucfirst($a->aksi).' '.$a->objek,
                'keterangan' => $a->keterangan,
                'waktu' => Carbon::parse($a->waktu)->locale('id')->diffForHumans(),
            ])->all();

        return [
            'tahun' => $tahun,
            'statistik' => $statistik,
            'bulan' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
            'tepat' => $tepat,
            'terlambat' => $terlambat,
            'status_proker' => $statusProker,
            'pengguna_per_peran' => $penggunaPerPeran,
            'aktivitas' => $aktivitas,
        ];
    }
}