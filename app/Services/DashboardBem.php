<?php

namespace App\Services;

use App\Models\Pengguna;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Dashboard BEM. Aturan akses (KONTEKS): BEM hanya melihat Ormawa (HIMA/UKM) dan lembaganya sendiri.
 * Jangan pernah menyertakan data DPM di query mana pun di sini.
 */
class DashboardBem
{
    const JENIS = ['' => 'Semua', 'lpj' => 'LPJ', 'proposal' => 'Proposal', 'laporan' => 'Laporan'];
    const ORMAWA = ['HIMA', 'UKM'];

    public static function data(Pengguna $pengguna, int $tahun, ?string $jenis): array
    {
        $tahun = max(2020, min(2100, $tahun));
        $jenis = array_key_exists((string) $jenis, self::JENIS) ? (string) $jenis : '';
        $idBem = $pengguna->id_lembaga;
        // BEM memantau Ormawa. DPM memantau Ormawa dan BEM.
        $dipantau = $pengguna->peran === 'dpm' ? ['HIMA', 'UKM', 'BEM'] : self::ORMAWA;

        $salam = match (true) {
            now()->hour < 11 => 'Pagi',
            now()->hour < 15 => 'Siang',
            now()->hour < 18 => 'Sore',
            default => 'Malam',
        };

        $ormawa = fn() => DB::table('lembaga')->whereIn('jenis_lembaga', $dipantau)->where('status_aktif', true);
        $prokerOrmawa = fn() => DB::table('proker')
            ->join('lembaga', 'lembaga.id_lembaga', '=', 'proker.id_lembaga')
            ->whereIn('lembaga.jenis_lembaga', $dipantau)
            ->whereNull('proker.dihapus_pada');
        // Folder yang dibuat oleh lembaga BEM ini.
        $folderBem = fn() => DB::table('folder')
            ->join('pengguna', 'pengguna.id_pengguna', '=', 'folder.id_pembuat')
            ->where('pengguna.id_lembaga', $idBem);

        // [1/8] Statistik.
        $statistik = [
            ['label' => 'Ormawa aktif', 'ikon' => 'building', 'nilai' => (string) $ormawa()->count(), 'delta' => null, 'naik' => true],
            ['label' => 'Proker aktif', 'ikon' => 'target', 'nilai' => (string) $prokerOrmawa()->where('proker.status', 'berjalan')->count(), 'delta' => null, 'naik' => true],
        ];

        // [2/8] Sorotan: folder BEM terdekat yang masih berjalan.
        $f = $folderBem()
            ->whereDate('folder.batas_pengumpulan', '>=', today())
            ->orderBy('folder.batas_pengumpulan')
            ->first(['folder.id_folder', 'folder.nama_folder', 'folder.tanggal_mulai', 'folder.batas_pengumpulan']);

        $sorotan = null;
        $total = $sudah = $menunggu = 0;
        if ($f) {
            $tujuan = fn($q) => $q->select('id_lembaga')->from('folder_tujuan')->where('id_folder', $f->id_folder);
            $laporanFolder = fn() => DB::table('laporan')->where('id_folder', $f->id_folder)->whereNull('dihapus_pada');

            $total = DB::table('folder_tujuan')->where('id_folder', $f->id_folder)->count();
            $sudah = $laporanFolder()->whereIn('id_lembaga', $tujuan)->distinct()->count('id_lembaga');
            $menunggu = $laporanFolder()->whereIn('id_lembaga', $tujuan)->where('id_lembaga', '!=', $idBem)->where('status_verifikasi', 'menunggu')->count();
            $batas = Carbon::parse($f->batas_pengumpulan)->startOfDay();
            $mulai = $f->tanggal_mulai ? Carbon::parse($f->tanggal_mulai)->startOfDay() : null;
            $persen = ($mulai && $batas->gt($mulai))
                ? (int) round(min(100, max(0, $mulai->diffInDays(today()) / $mulai->diffInDays($batas) * 100)))
                : 0;

            $sorotan = [
                'judul' => $f->nama_folder,
                'status' => 'Pengumpulan berjalan',
                'baris' => [
                    ['calendar', 'Batas ' . $batas->locale('id')->translatedFormat('d F Y')],
                    ['users', "{$sudah} dari {$total} Ormawa sudah kumpul"],
                    ['file', "{$menunggu} berkas perlu diperiksa"],
                ],
                'besar' => (string) (int) today()->diffInDays($batas),
                'kecil' => 'hari lagi',
                'persen' => $persen,
            ];
        }

        // [3/8] Insight, diturunkan dari folder di atas.
        $insight = [
            ['label' => 'Belum kumpul', 'nilai' => (string) max(0, $total - $sudah), 'catatan' => 'Perlu ditagihkan', 'warna' => 'text-merah'],
            ['label' => 'Perlu diperiksa', 'nilai' => (string) $menunggu, 'catatan' => 'Menunggu keputusan', 'warna' => 'text-amber-700'],
        ];

        // [4/8] Proker dan berkas milik BEM sendiri.
        $milikSaya = DB::table('folder')
            ->join('folder_tujuan', 'folder_tujuan.id_folder', '=', 'folder.id_folder')
            ->where('folder_tujuan.id_lembaga', $idBem)
            ->whereNotExists(fn($q) => $q->selectRaw('1')->from('laporan')
                ->whereColumn('laporan.id_folder', 'folder.id_folder')
                ->where('laporan.id_lembaga', $idBem)
                ->whereNull('laporan.dihapus_pada'))
            ->orderBy('folder.batas_pengumpulan')
            ->limit(2)
            ->get(['folder.nama_folder', 'folder.batas_pengumpulan'])
            ->map(fn($r) => [
                'ikon' => 'folder',
                'judul' => $r->nama_folder,
                'sub' => 'Deadline ' . Carbon::parse($r->batas_pengumpulan)->locale('id')->translatedFormat('d F') . ' · 0 berkas',
                'badge' => 'belum',
                'persen' => 0,
            ])->all();

        $prokerBem = fn() => DB::table('proker')->where('id_lembaga', $idBem)->whereNull('dihapus_pada');
        $jumlahProker = $prokerBem()->count();
        $jumlahBerkas = DB::table('laporan')->where('id_lembaga', $idBem)->whereNull('dihapus_pada')->count();
        $milikSaya[] = [
            'ikon' => 'target',
            'judul' => 'Proker ' . strtoupper($pengguna->peran),
            'sub' => "{$jumlahProker} proker · {$jumlahBerkas} berkas",
            'badge' => null,
            'persen' => (int) round($prokerBem()->avg('persentase') ?? 0),
        ];

        // [5/8] Proker per bulan (lintas Ormawa) untuk tahun terpilih.
        $perBulan = $prokerOrmawa()->whereYear('proker.tanggal_pelaksanaan', $tahun)
            ->get(['proker.tanggal_pelaksanaan', 'proker.persentase'])
            ->groupBy(fn($r) => (int) Carbon::parse($r->tanggal_pelaksanaan)->format('n'));

        $jumlah = $progres = [];
        for ($b = 1; $b <= 12; $b++) {
            $baris = $perBulan->get($b, collect());
            $jumlah[] = $baris->count();
            $progres[] = $baris->isEmpty() ? null : (int) round($baris->avg('persentase'));
        }

        // [6/8] Status proker Ormawa.
        $warna = ['selesai' => '#1f5a4f', 'berjalan' => '#22c55e', 'menunggu' => '#f5b301', 'macet' => '#ef4444', 'draft' => '#d5dedb'];
        $status = $prokerOrmawa()->selectRaw('proker.status, COUNT(*) as jumlah')->groupBy('proker.status')->pluck('jumlah', 'status');
        $statusProker = ['label' => [], 'data' => [], 'warna' => [], 'total' => 0];
        foreach ($warna as $nama => $kode) {
            if (($status[$nama] ?? 0) > 0) {
                $statusProker['label'][] = ucfirst($nama);
                $statusProker['data'][] = (int) $status[$nama];
                $statusProker['warna'][] = $kode;
                $statusProker['total'] += (int) $status[$nama];
            }
        }

        // [7/8] Progres per Ormawa: 5 teratas menurut persentase.
        $perOrmawa = $ormawa()
            ->leftJoin('proker', fn($j) => $j->on('proker.id_lembaga', '=', 'lembaga.id_lembaga')->whereNull('proker.dihapus_pada'))
            ->groupBy('lembaga.id_lembaga', 'lembaga.nama_lembaga')
            ->selectRaw('lembaga.id_lembaga, lembaga.nama_lembaga, COUNT(proker.id_proker) as proker, COALESCE(AVG(proker.persentase), 0) as persen')
            ->orderByDesc('persen')
            ->limit(5)
            ->get()
            ->map(fn($r) => [
                'id' => $r->id_lembaga,
                'nama' => $r->nama_lembaga,
                'inisial' => Str::upper(Str::of($r->nama_lembaga)->explode(' ')->filter()->map(fn($k) => mb_substr($k, 0, 1))->take(2)->join('')),
                'proker' => (int) $r->proker,
                'persen' => (int) round($r->persen),
            ])->all();

        // [8/8] Berkas terbaru: dikelompokkan per folder BEM, filter jenis.
        $jenisFolder = ['lpj' => 'lpj', 'proposal' => 'proposal', 'laporan' => 'bulanan'][$jenis] ?? null;

        $laporan = DB::table('laporan')
            ->join('folder', 'folder.id_folder', '=', 'laporan.id_folder')
            ->join('pengguna', 'pengguna.id_pengguna', '=', 'folder.id_pembuat')
            ->join('lembaga', 'lembaga.id_lembaga', '=', 'laporan.id_lembaga')
            ->where('pengguna.id_lembaga', $idBem)
            ->whereIn('lembaga.jenis_lembaga', $dipantau)
            ->whereNull('laporan.dihapus_pada')
            ->when($jenisFolder, fn($q) => $q->where('folder.jenis_berkas', $jenisFolder))
            ->orderByDesc('laporan.tanggal_unggah_pertama')
            ->limit(200)
            ->get(['folder.id_folder', 'folder.nama_folder', 'lembaga.nama_lembaga', 'laporan.status_verifikasi']);

        $kelompok = $laporan->groupBy('id_folder');
        $berkasTerbaru = $kelompok->take(5)->map(fn($baris) => [
            'folder' => $baris->first()->nama_folder,
            'ormawa' => $baris->pluck('nama_lembaga')->unique()->take(2)->join(', ') . ($baris->pluck('nama_lembaga')->unique()->count() > 2 ? ', dll' : ''),
            'jumlah' => $baris->count(),
            'status' => match (true) {
                $baris->contains('status_verifikasi', 'ditolak') => 'ditolak',
                $baris->contains('status_verifikasi', 'menunggu') => 'menunggu',
                default => 'diterima',
            },
        ])->values()->all();

        $semuaBerkas = $kelompok->take(5)->flatten(1);
        $ringkas = $semuaBerkas->where('status_verifikasi', 'menunggu')->count() . ' dari ' . $semuaBerkas->count() . ' berkas perlu ditinjau';

        return [
            'sapaan' => 'Selamat ' . $salam . ', ' . Str::of($pengguna->nama_pengguna)->before(' '),
            'tanggal' => now()->locale('id')->translatedFormat('l, d F Y'),
            'statistik' => $statistik,
            'sorotan' => $sorotan,
            'insight' => $insight,
            'milik_saya' => $milikSaya,
            'tahun' => $tahun,
            'bulan' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
            'proker_per_bulan' => $jumlah,
            'progres' => $progres,
            'status_proker' => $statusProker,
            'per_ormawa' => $perOrmawa,
            'jenis' => $jenis,
            'filter_jenis' => self::JENIS,
            'berkas_terbaru' => $berkasTerbaru,
            'ringkas' => $ringkas,
        ];
    }
}
