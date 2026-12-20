<?php

namespace App\Services;

use App\Models\Pengguna;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardOrmawa
{
    public static function data(Pengguna $pengguna): array
    {
        $idLembaga = $pengguna->id_lembaga;
        $tahun = now()->year;

        $proker = fn () => DB::table('proker')->where('id_lembaga', $idLembaga)->whereNull('dihapus_pada');
        $laporan = fn () => DB::table('laporan')->where('id_lembaga', $idLembaga)->whereNull('dihapus_pada');

        // ---- Sapaan ----
        $jam = now()->hour;
        $salam = match (true) {
            $jam < 11 => 'Pagi',
            $jam < 15 => 'Siang',
            $jam < 18 => 'Sore',
            default => 'Malam',
        };

        // ---- Statistik dan insight ----
        $statistik = [
            ['label' => 'Proker aktif', 'ikon' => 'target', 'nilai' => (string) $proker()->where('status', 'berjalan')->count(), 'delta' => null, 'naik' => true],
            ['label' => 'Progres rata-rata', 'ikon' => 'chart', 'nilai' => (int) round($proker()->avg('persentase') ?? 0).'%', 'delta' => null, 'naik' => true],
        ];

        $insight = [
            ['label' => 'Berkas ditolak', 'nilai' => (string) $laporan()->where('status_verifikasi', 'ditolak')->count(), 'catatan' => 'Perlu diunggah ulang', 'warna' => 'text-merah'],
            ['label' => 'Menunggu pemeriksaan', 'nilai' => (string) $laporan()->where('status_verifikasi', 'menunggu')->count(), 'catatan' => 'Sedang diperiksa', 'warna' => 'text-amber-700'],
        ];

        // ---- Deadline terdekat yang belum diunggah ----
        $deadline = DB::table('folder')
            ->join('folder_tujuan', 'folder_tujuan.id_folder', '=', 'folder.id_folder')
            ->where('folder_tujuan.id_lembaga', $idLembaga)
            ->whereDate('folder.batas_pengumpulan', '>=', today())
            ->whereNotExists(fn ($q) => $q->selectRaw('1')->from('laporan')
                ->whereColumn('laporan.id_folder', 'folder.id_folder')
                ->where('laporan.id_lembaga', $idLembaga)
                ->whereNull('laporan.dihapus_pada'))
            ->orderBy('folder.batas_pengumpulan')
            ->first(['folder.nama_folder', 'folder.jenis_berkas', 'folder.periode', 'folder.tanggal_mulai', 'folder.batas_pengumpulan']);

        $sorotan = null;
        if ($deadline) {
            $batas = Carbon::parse($deadline->batas_pengumpulan)->startOfDay();
            $mulai = $deadline->tanggal_mulai ? Carbon::parse($deadline->tanggal_mulai)->startOfDay() : null;
            $persen = ($mulai && $batas->gt($mulai))
                ? (int) round(min(100, max(0, $mulai->diffInDays(today()) / $mulai->diffInDays($batas) * 100)))
                : 0;

            $sorotan = [
                'judul' => $deadline->nama_folder,
                'status' => 'Belum diunggah',
                'baris' => [
                    ['calendar', 'Batas '.$batas->locale('id')->translatedFormat('d F Y')],
                    ['folder', 'Jenis: '.ucfirst($deadline->jenis_berkas)],
                    ['clock', 'Periode '.$deadline->periode],
                ],
                'besar' => (string) (int) today()->diffInDays($batas),
                'kecil' => 'hari lagi',
                'persen' => $persen,
            ];
        }

        // ---- Proker per bulan ----
        $perBulan = $proker()->whereYear('tanggal_pelaksanaan', $tahun)
            ->get(['tanggal_pelaksanaan', 'persentase'])
            ->groupBy(fn ($r) => (int) Carbon::parse($r->tanggal_pelaksanaan)->format('n'));

        $jumlah = $progres = [];
        for ($b = 1; $b <= 12; $b++) {
            $baris = $perBulan->get($b, collect());
            $jumlah[] = $baris->count();
            $progres[] = $baris->isEmpty() ? null : (int) round($baris->avg('persentase'));
        }

        // ---- Status proker ----
        $warna = ['selesai' => '#1f5a4f', 'berjalan' => '#22c55e', 'menunggu' => '#f5b301', 'macet' => '#ef4444', 'draft' => '#d5dedb'];
        $status = $proker()->selectRaw('status, COUNT(*) as jumlah')->groupBy('status')->pluck('jumlah', 'status');
        $statusProker = ['label' => [], 'data' => [], 'warna' => []];
        foreach ($warna as $nama => $kode) {
            if (($status[$nama] ?? 0) > 0) {
                $statusProker['label'][] = ucfirst($nama);
                $statusProker['data'][] = (int) $status[$nama];
                $statusProker['warna'][] = $kode;
            }
        }

        // ---- Berkas terbaru ----
        $berkas = DB::table('laporan')
            ->join('folder', 'folder.id_folder', '=', 'laporan.id_folder')
            ->where('laporan.id_lembaga', $idLembaga)
            ->whereNull('laporan.dihapus_pada')
            ->orderByDesc('laporan.tanggal_unggah_pertama')
            ->limit(5)
            ->get(['laporan.nama_file_asli', 'folder.nama_folder', 'laporan.tanggal_unggah_pertama', 'laporan.status_verifikasi'])
            ->map(fn ($b) => [
                'nama' => $b->nama_file_asli,
                'folder' => $b->nama_folder,
                'tanggal' => Carbon::parse($b->tanggal_unggah_pertama)->locale('id')->translatedFormat('d M Y'),
                'status' => $b->status_verifikasi,
            ])->all();

        return [
            'sapaan' => "Selamat {$salam}, ".($pengguna->lembaga?->nama_lembaga ?? $pengguna->nama_pengguna),
            'tanggal' => now()->locale('id')->translatedFormat('l, d F Y'),
            'statistik' => $statistik,
            'insight' => $insight,
            'sorotan' => $sorotan,
            'bulan' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
            'proker_per_bulan' => $jumlah,
            'progres' => $progres,
            'status_proker' => $statusProker,
            'berkas_terbaru' => $berkas,
        ];
    }
}