<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

// Rekap laporan untuk BEM dan DPM, dibatasi ke jenis lembaga yang mereka pantau.
class LaporanPantau
{
    public static function data(array $jenisDipantau, string $periode, int $tahun, ?int $nomor, ?int $idLembaga, ?array $idBoleh = null): array
    {
        $panjang = ['bulan' => 1, 'semester' => 6, 'tahun' => 12][$periode];

        $nomor = match ($periode) {
            'bulan' => $nomor ?: now()->month,
            'semester' => in_array($nomor, [1, 2], true) ? $nomor : (now()->month <= 6 ? 1 : 2),
            default => null,
        };
        $bulanMulai = match ($periode) {
            'bulan' => $nomor,
            'semester' => ($nomor - 1) * 6 + 1,
            default => 1,
        };

        $mulai = Carbon::create($tahun, $bulanMulai, 1)->startOfDay();
        $akhir = $mulai->copy()->addMonths($panjang)->subSecond();
        $mulaiLalu = $mulai->copy()->subMonths($panjang);
        $akhirLalu = $mulai->copy()->subSecond();

        $daftar = DB::table('lembaga')
            ->whereIn('jenis_lembaga', $jenisDipantau)->where('status_aktif', true)
            ->when($idBoleh !== null, fn ($q) => $q->whereIn('id_lembaga', $idBoleh))
            ->orderBy('nama_lembaga')->get(['id_lembaga', 'nama_lembaga']);
        $ids = $daftar->pluck('id_lembaga')->all();

        // Filter lembaga hanya berlaku kalau lembaga itu memang boleh dipantau.
        if ($idLembaga && in_array($idLembaga, $ids, true)) {
            $ids = [$idLembaga];
        } else {
            $idLembaga = null;
        }

        $proker = fn (Carbon $a, Carbon $b) => DB::table('proker')->whereNull('dihapus_pada')
            ->whereIn('id_lembaga', $ids)
            ->whereBetween('tanggal_pelaksanaan', [$a->toDateString(), $b->toDateString()]);

        $laporan = fn (Carbon $a, Carbon $b) => DB::table('laporan')->whereNull('dihapus_pada')
            ->whereIn('id_lembaga', $ids)
            ->whereBetween('tanggal_unggah_pertama', [$a, $b]);

        $delta = fn (int $sekarang, int $lalu) => $lalu === 0 ? null : (int) round(($sekarang - $lalu) / $lalu * 100);

        $prokerNow = $proker($mulai, $akhir)->count();
        $berkasNow = $laporan($mulai, $akhir)->count();
        $diterimaNow = $laporan($mulai, $akhir)->where('status_verifikasi', 'diterima')->count();

        // Berkas masuk per bulan untuk tahun terpilih.
        $perBulan = DB::table('laporan')->whereNull('dihapus_pada')->whereIn('id_lembaga', $ids)
            ->whereYear('tanggal_unggah_pertama', $tahun)
            ->pluck('tanggal_unggah_pertama')
            ->countBy(fn ($t) => (int) Carbon::parse($t)->format('n'));

        $jumlah = $aktif = [];
        for ($b = 1; $b <= 12; $b++) {
            $jumlah[] = $perBulan->get($b, 0);
            $aktif[] = $b >= $bulanMulai && $b < $bulanMulai + $panjang;
        }

        // Ringkasan status berkas pada periode.
        $status = $laporan($mulai, $akhir)->selectRaw('status_verifikasi, COUNT(*) as jumlah')
            ->groupBy('status_verifikasi')->pluck('jumlah', 'status_verifikasi');

        // Tabel per lembaga pada periode.
        $prokerPer = $proker($mulai, $akhir)->selectRaw('id_lembaga, COUNT(*) as jumlah')
            ->groupBy('id_lembaga')->pluck('jumlah', 'id_lembaga');
        $berkasPer = $laporan($mulai, $akhir)
            ->selectRaw("id_lembaga, COUNT(*) as total, SUM(status_verifikasi = 'diterima') as diterima, SUM(status_unggah = 'terlambat') as terlambat")
            ->groupBy('id_lembaga')->get()->keyBy('id_lembaga');

        $perLembaga = $daftar->whereIn('id_lembaga', $ids)->map(fn ($l) => [
            'nama' => $l->nama_lembaga,
            'proker' => (int) ($prokerPer[$l->id_lembaga] ?? 0),
            'berkas' => (int) ($berkasPer[$l->id_lembaga]->total ?? 0),
            'diterima' => (int) ($berkasPer[$l->id_lembaga]->diterima ?? 0),
            'terlambat' => (int) ($berkasPer[$l->id_lembaga]->terlambat ?? 0),
        ])->values()->all();

        return [
            'periode' => $periode,
            'tahun' => $tahun,
            'nomor' => $nomor,
            'id_lembaga' => $idLembaga,
            'label' => match ($periode) {
                'bulan' => $mulai->locale('id')->translatedFormat('F Y'),
                'semester' => "Semester {$nomor} {$tahun}",
                default => (string) $tahun,
            },
            'proker' => $prokerNow,
            'proker_delta' => $delta($prokerNow, $proker($mulaiLalu, $akhirLalu)->count()),
            'berkas' => $berkasNow,
            'berkas_delta' => $delta($berkasNow, $laporan($mulaiLalu, $akhirLalu)->count()),
            'diterima' => $diterimaNow,
            'status' => [
                'diterima' => (int) ($status['diterima'] ?? 0),
                'menunggu' => (int) ($status['menunggu'] ?? 0),
                'ditolak' => (int) ($status['ditolak'] ?? 0),
            ],
            'bulan' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
            'berkas_per_bulan' => $jumlah,
            'aktif' => $aktif,
            'per_lembaga' => $perLembaga,
        ];
    }
    
}