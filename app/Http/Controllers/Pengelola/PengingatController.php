<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Mail\PengingatMail;
use App\Models\Folder;
use App\Models\LogAktivitas;
use App\Models\Notifikasi;
use App\Models\Pengguna;
use App\Models\Pengumuman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

// BEM dan DPM mengirim pengingat ke lembaga yang belum mengumpulkan di folder mereka.
class PengingatController extends Controller
{
    public function create(Request $request)
    {
        $idLembaga = $request->user()->id_lembaga;

        $folder = Folder::whereHas('pembuat', fn ($p) => $p->where('id_lembaga', $idLembaga))
            ->orderByDesc('batas_pengumpulan')
            ->get();

        $terpilih = $request->filled('folder') ? $folder->firstWhere('id_folder', (int) $request->folder) : null;

        return view('pengelola.pengingat.create', [
            'folder' => $folder,
            'terpilih' => $terpilih,
            'belum' => $terpilih ? $this->belumMengumpulkan($terpilih) : collect(),
            'role' => $request->user()->peran,
        ]);
    }

    public function store(Request $request)
    {
        $pengguna = $request->user();

        $data = $request->validate([
            'folder' => ['required', 'integer', Rule::exists('folder', 'id_folder')],
            'judul' => ['required', 'string', 'max:150'],
            'isi' => ['required', 'string', 'max:1000'],
            'tujuan' => ['required', 'array', 'min:1'],
            'tujuan.*' => ['integer', 'distinct'],
            'kirim_email' => ['nullable', 'boolean'],
        ], [
            'folder.required' => 'Pilih folder.',
            'judul.required' => 'Judul pengingat wajib diisi.',
            'isi.required' => 'Pesan wajib diisi.',
            'tujuan.required' => 'Pilih minimal satu lembaga.',
        ]);

        $folder = Folder::with('pembuat')->findOrFail($data['folder']);
        abort_unless((int) $folder->pembuat->id_lembaga === (int) $pengguna->id_lembaga, 403);

        // Hanya lembaga yang memang belum mengumpulkan di folder ini.
        $idBelum = $this->belumMengumpulkan($folder)->pluck('id_lembaga')->all();
        $idTujuan = array_values(array_intersect(array_map('intval', $data['tujuan']), $idBelum));
        if (! $idTujuan) {
            return back()->withInput()->with('galat', 'Lembaga yang dipilih sudah mengumpulkan atau bukan tujuan folder ini.');
        }

        $pengumuman = DB::transaction(function () use ($data, $folder, $pengguna, $idTujuan, $request) {
            $pengumuman = Pengumuman::create([
                'id_pengirim' => $pengguna->id_pengguna,
                'id_folder' => $folder->id_folder,
                'jenis_pengumuman' => 'pengingat',
                'judul' => $data['judul'],
                'isi' => $data['isi'],
                'tanggal_kirim' => now(),
                'kirim_email' => $request->boolean('kirim_email'),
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

            LogAktivitas::catat('kirim', 'pengumuman', $pengumuman->id_pengumuman, "Mengirim pengingat folder {$folder->nama_folder} ke ".count($idTujuan).' lembaga');

            return $pengumuman;
        });

        $gagal = $request->boolean('kirim_email')
            ? $this->kirimEmail($pengumuman, $folder, $idTujuan, $pengguna)
            : 0;

        return redirect()->route($pengguna->peran.'.pengingat.create', ['folder' => $folder->id_folder])
            ->with('sukses', 'Pengingat dikirim ke '.count($idTujuan).' lembaga.'
                .($gagal ? " {$gagal} email gagal terkirim." : ''));
    }

    // Lembaga tujuan yang belum punya satu pun berkas di folder ini.
    private function belumMengumpulkan(Folder $folder)
    {
        return $folder->tujuan()
            ->whereDoesntHave('laporan', fn ($l) => $l->where('id_folder', $folder->id_folder))
            ->orderBy('nama_lembaga')
            ->get();
    }

    // Mengirim email ke tiap akun aktif lembaga tujuan. Mengembalikan jumlah email yang gagal.
    private function kirimEmail(Pengumuman $pengumuman, Folder $folder, array $idTujuan, Pengguna $pengirim): int
    {
        $gagal = 0;
        $akun = Pengguna::whereIn('id_lembaga', $idTujuan)->where('status_aktif', true)->get();

        foreach ($akun as $a) {
            try {
                Mail::to($a->email)->send(new PengingatMail(
                    $pengumuman->judul,
                    $pengumuman->isi,
                    $folder->nama_folder,
                    $folder->batas_pengumpulan->locale('id')->translatedFormat('j F Y'),
                    $a->nama_lembaga,
                    $pengirim->nama_lembaga,
                    url('/'),
                ));
            } catch (\Throwable $e) {
                report($e);
                $gagal++;
            }
        }

        return $gagal;
    }
}
