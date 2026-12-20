<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class LaporanAdmin
{
    public static function data(string $periode, int $tahun, ?int $nomor, ?int $idLembaga): array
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

        $proker = fn (Carbon $a, Carbon $b) => DB::table('proker')->whereNull('dihapus_pada')
            ->when($idLembaga, fn ($q) => $q->where('id_lembaga', $idLembaga))
            ->whereBetween('tanggal_pelaksanaan', [$a->toDateString(), $b->toDateString()])
            ->count();

        $diterima = fn (Carbon $a, Carbon $b) => DB::table('laporan')->whereNull('dihapus_pada')
            ->where('status_verifikasi', 'diterima')
            ->when($idLembaga, fn ($q) => $q->where('id_lembaga', $idLembaga))
            ->whereBetween('tanggal_unggah_pertama', [$a, $b])
            ->count();

        $delta = fn (int $sekarang, int $lalu) => $lalu === 0 ? null : (int) round(($sekarang - $lalu) / $lalu * 100);

        $perBulan = DB::table('laporan')->whereNull('dihapus_pada')
            ->when($idLembaga, fn ($q) => $q->where('id_lembaga', $idLembaga))
            ->whereYear('tanggal_unggah_pertama', $tahun)
            ->pluck('tanggal_unggah_pertama')
            ->countBy(fn ($t) => (int) Carbon::parse($t)->format('n'));

        $jumlah = $aktif = [];
        for ($b = 1; $b <= 12; $b++) {
            $jumlah[] = $perBulan->get($b, 0);
            $aktif[] = $b >= $bulanMulai && $b < $bulanMulai + $panjang;
        }

        $prokerNow = $proker($mulai, $akhir);
        $diterimaNow = $diterima($mulai, $akhir);

        return [
            'periode' => $periode,
            'tahun' => $tahun,
            'nomor' => $nomor,
            'id_lembaga' => $idLembaga,
            'nama_lembaga' => $idLembaga ? DB::table('lembaga')->where('id_lembaga', $idLembaga)->value('nama_lembaga') : 'Semua Ormawa',
            'label' => match ($periode) {
                'bulan' => $mulai->locale('id')->translatedFormat('F Y'),
                'semester' => "Semester {$nomor} {$tahun}",
                default => (string) $tahun,
            },
            'proker' => $prokerNow,
            'proker_delta' => $delta($prokerNow, $proker($mulaiLalu, $akhirLalu)),
            'diterima' => $diterimaNow,
            'diterima_delta' => $delta($diterimaNow, $diterima($mulaiLalu, $akhirLalu)),
            'bulan' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
            'berkas_per_bulan' => $jumlah,
            'aktif' => $aktif,
        ];
    }
}