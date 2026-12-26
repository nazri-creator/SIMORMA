<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Http\Requests\SimpanFolderRequest;
use App\Models\Folder;
use App\Models\Lembaga;
use App\Models\LogAktivitas;
use App\Models\Notifikasi;
use App\Models\Pengguna;
use App\Models\Pengumuman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\NotifikasiKemahasiswaan;
use App\Services\NotifikasiPemantau;

// Dipakai bersama oleh BEM dan DPM untuk membuat dan melihat folder pengumpulan.
class FolderController extends Controller
{
    const JENIS_BERKAS = ['bulanan', 'presentasi', 'lpj', 'proposal', 'lainnya'];

    // Jenis lembaga yang boleh dijadikan tujuan folder, per peran pembuat.
    // BEM hanya ke ormawa. DPM ke ormawa dan BEM.
    const TUJUAN = [
    'bem' => ['HIMA', 'UKM'],
    'dpm' => ['HIMA', 'UKM', 'BEM', 'DPM'],
    'pembina' => ['DPM'],
    'kemahasiswaan' => ['DPM'],
    ];

    // BEM, DPM, Kemahasiswaan, dan pembina yang membina DPM.
    public static function bolehBuat(Pengguna $pengguna): bool
    {
        if ($pengguna->peran === 'pembina') {
            return $pengguna->lembagaBinaan()->where('jenis_lembaga', 'DPM')->exists();
        }
        return $pengguna->punyaPeran('bem', 'dpm', 'kemahasiswaan');
    }

    public function index(Request $request)
    {
        $idLembaga = $request->user()->id_lembaga;

        $folder = Folder::whereHas('pembuat', fn ($p) => $p->where('id_lembaga', $idLembaga))
            ->withCount(['tujuan', 'laporan'])
            ->orderByDesc('batas_pengumpulan')
            ->paginate(10);

        return view('pengelola.folder.index', ['folder' => $folder, 'role' => $request->user()->peran]);
    }

    // Daftar folder untuk DPM, dilihat Kemahasiswaan dan pembina DPM.
    public function dpm(Request $request)
    {
        abort_unless(self::bolehBuat($request->user()), 403);

        $berkasDpm = fn ($l) => $l->whereHas('lembaga', fn ($x) => $x->where('jenis_lembaga', 'DPM'));

        $folder = Folder::whereHas('tujuan', fn ($t) => $t->where('jenis_lembaga', 'DPM'))
            ->withCount([
                'laporan' => $berkasDpm,
                'laporan as menunggu_count' => fn ($l) => $berkasDpm($l)->where('status_verifikasi', 'menunggu'),
            ])
            ->orderByDesc('batas_pengumpulan')
            ->paginate(10);

        return view('pembina.folder', ['folder' => $folder, 'role' => $request->user()->peran]);
    }

    public function create(Request $request)
    {
        abort_unless(self::bolehBuat($request->user()), 403);
        $peran = $request->user()->peran;

        $lembaga = Lembaga::whereIn('jenis_lembaga', self::TUJUAN[$peran])
            ->where('status_aktif', true)
            ->orderBy('jenis_lembaga')->orderBy('nama_lembaga')
            ->get()
            ->groupBy('jenis_lembaga');

        return view('pengelola.folder.create', [
            'lembaga' => $lembaga,
            'jenisBerkas' => self::JENIS_BERKAS,
            'role' => $peran,
        ]);
    }

    public function store(SimpanFolderRequest $request)
    {
        $pengguna = $request->user();
        $data = $request->validated();

        $idTujuan = $request->boolean('semua')
            ? Lembaga::whereIn('jenis_lembaga', self::TUJUAN[$pengguna->peran])
            ->when($pengguna->peran === 'dpm', fn ($q) => $q->where('jenis_lembaga', '!=', 'DPM'))
            ->where('status_aktif', true)->pluck('id_lembaga')->all()
            : array_map('intval', $data['tujuan']);

        $folder = DB::transaction(function () use ($data, $pengguna, $idTujuan) {
            $folder = Folder::create([
                'id_pembuat' => $pengguna->id_pengguna,
                'nama_folder' => $data['nama_folder'],
                'jenis_berkas' => $data['jenis_berkas'],
                'periode' => $data['periode'],
                'tanggal_mulai' => $data['tanggal_mulai'] ?? null,
                'batas_pengumpulan' => $data['batas_pengumpulan'],
                'catatan' => $data['catatan'] ?? null,
            ]);
            $folder->tujuan()->attach($idTujuan);

            // Pengumuman umum + notifikasi ke semua akun aktif di lembaga tujuan.
            $pengumuman = Pengumuman::create([
                'id_pengirim' => $pengguna->id_pengguna,
                'id_folder' => $folder->id_folder,
                'jenis_pengumuman' => 'umum',
                'judul' => 'Folder pengumpulan baru: '.$folder->nama_folder,
                'isi' => 'Batas pengumpulan '.$folder->batas_pengumpulan->locale('id')->translatedFormat('d F Y').'.',
                'tanggal_kirim' => now(),
                'kirim_email' => false,
            ]);

            $sekarang = now();
            $baris = Pengguna::whereIn('id_lembaga', $idTujuan)
                ->where('status_aktif', true)
                ->pluck('id_pengguna')
                ->map(fn ($id) => [
                    'id_pengguna' => $id,
                    'id_pengumuman' => $pengumuman->id_pengumuman,
                    'judul' => $pengumuman->judul,
                    'isi' => $pengumuman->isi,
                    'sudah_dibaca' => false,
                    'created_at' => $sekarang,
                    'updated_at' => $sekarang,
                ])->all();
            Notifikasi::insert($baris);
            NotifikasiPemantau::kirim(collect($idTujuan)->all(), $pengumuman->judul, $pengumuman->isi, $pengumuman->id_pengumuman);

            return $folder;
        });

        LogAktivitas::catat('buat', 'folder', $folder->id_folder, "Membuat folder {$folder->nama_folder}");
        NotifikasiKemahasiswaan::kirim(
            'Folder baru dibuat',
            "{$pengguna->nama_lembaga} membuat folder {$folder->nama_folder} untuk ".count($idTujuan).' lembaga.'
        );

        return redirect()->route($pengguna->peran.(in_array($pengguna->peran, ['bem', 'dpm']) ? '.berkas.index' : '.folder.index'))
            ->with('sukses', "Folder {$folder->nama_folder} diterbitkan.");
    }
}