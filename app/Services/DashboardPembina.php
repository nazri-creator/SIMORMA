<?php

namespace App\Services;

use App\Models\Pengguna;
use Illuminate\Support\Facades\DB;

// Dashboard baca-saja. Pembina: lembaga binaannya. Kemahasiswaan: semua lembaga aktif.
class DashboardPembina
{
    public static function data(Pengguna $pengguna): array
    {
        $semua = $pengguna->peran === 'kemahasiswaan';

        $lembaga = DB::table('lembaga')->where('status_aktif', true)
            ->when(! $semua, fn ($q) => $q->whereIn('id_lembaga',
                DB::table('pembina_lembaga')->where('id_pengguna', $pengguna->id_pengguna)->select('id_lembaga')))
            ->orderBy('nama_lembaga')
            ->get(['id_lembaga', 'nama_lembaga', 'jenis_lembaga']);
        $ids = $lembaga->pluck('id_lembaga')->all();

        $proker = fn () => DB::table('proker')->whereNull('dihapus_pada')->whereIn('id_lembaga', $ids);
        $laporan = fn () => DB::table('laporan')->whereNull('dihapus_pada')->whereIn('id_lembaga', $ids);

        $salam = match (true) {
            now()->hour < 11 => 'Pagi',
            now()->hour < 15 => 'Siang',
            now()->hour < 18 => 'Sore',
            default => 'Malam',
        };

        $statistik = [
            ['label' => $semua ? 'Lembaga aktif' : 'Lembaga binaan', 'nilai' => (string) count($ids)],
            ['label' => 'Proker berjalan', 'nilai' => (string) $proker()->where('status', 'berjalan')->count()],
            ['label' => 'Proker macet', 'nilai' => (string) $proker()->where('status', 'macet')->count()],
            ['label' => 'Berkas menunggu', 'nilai' => (string) $laporan()->where('status_verifikasi', 'menunggu')->count()],
        ];

        $prokerPer = $proker()->selectRaw('id_lembaga, COUNT(*) as total, AVG(persentase) as rata')
            ->groupBy('id_lembaga')->get()->keyBy('id_lembaga');
        $berkasPer = $laporan()
            ->selectRaw("id_lembaga, COUNT(*) as total, SUM(status_verifikasi = 'diterima') as diterima, SUM(status_unggah = 'terlambat') as terlambat")
            ->groupBy('id_lembaga')->get()->keyBy('id_lembaga');

        $perLembaga = $lembaga->map(fn ($l) => [
            'id' => $l->id_lembaga,
            'nama' => $l->nama_lembaga,
            'jenis' => $l->jenis_lembaga,
            'proker' => (int) ($prokerPer[$l->id_lembaga]->total ?? 0),
            'progres' => (int) round($prokerPer[$l->id_lembaga]->rata ?? 0),
            'berkas' => (int) ($berkasPer[$l->id_lembaga]->total ?? 0),
            'diterima' => (int) ($berkasPer[$l->id_lembaga]->diterima ?? 0),
            'terlambat' => (int) ($berkasPer[$l->id_lembaga]->terlambat ?? 0),
        ])->values()->all();

        $terbaru = DB::table('laporan')
            ->join('lembaga', 'lembaga.id_lembaga', '=', 'laporan.id_lembaga')
            ->join('folder', 'folder.id_folder', '=', 'laporan.id_folder')
            ->whereNull('laporan.dihapus_pada')
            ->whereIn('laporan.id_lembaga', $ids)
            ->orderByDesc('laporan.tanggal_unggah_pertama')
            ->limit(8)
            ->get([
                'laporan.id_laporan', 'laporan.nama_file_server', 'laporan.status_verifikasi',
                'laporan.status_unggah', 'laporan.tanggal_unggah_pertama',
                'lembaga.nama_lembaga', 'folder.nama_folder',
            ]);

        return [
            'salam' => $salam,
            'nama' => $pengguna->nama_pengguna,
            'semua' => $semua,
            'statistik' => $statistik,
            'per_lembaga' => $perLembaga,
            'terbaru' => $terbaru,
        ];
    }
}