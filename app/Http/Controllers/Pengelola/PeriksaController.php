<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Models\Folder;
use App\Models\Laporan;
use App\Models\LogAktivitas;
use App\Models\Notifikasi;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

// BEM dan DPM memeriksa berkas dari folder yang mereka buat sendiri.
class PeriksaController extends Controller
{
    // Detail folder: tiap lembaga tujuan, berkasnya, dan statusnya.
        public function folder(Request $request, Folder $folder)
    {
        $folder->load('pembuat');
        $pengguna = $request->user();
        $pemeriksaDpm = $pengguna->punyaPeran('pembina', 'kemahasiswaan');

        if ($pemeriksaDpm) {
            abort_unless(FolderController::bolehBuat($pengguna)
                && $folder->tujuan()->where('jenis_lembaga', 'DPM')->exists(), 403);
        } else {
            abort_unless((int) $folder->pembuat->id_lembaga === (int) $pengguna->id_lembaga, 403);
        }

        // Pembina dan Kemahasiswaan hanya melihat baris DPM.
        $baris = $folder->tujuan()
            ->when($pemeriksaDpm, fn ($q) => $q->where('jenis_lembaga', 'DPM'))
            ->orderBy('nama_lembaga')
            ->get()
            ->map(function ($lembaga) use ($folder) {
                $laporan = Laporan::where('id_folder', $folder->id_folder)
                    ->where('id_lembaga', $lembaga->id_lembaga)
                    ->orderBy('tanggal_unggah_pertama')
                    ->get();

                $status = match (true) {
                    $laporan->isEmpty() => $folder->batas_pengumpulan->copy()->endOfDay()->isPast() ? 'terlambat' : 'belum',
                    $laporan->contains('status_verifikasi', 'ditolak') => 'ditolak',
                    $laporan->contains('status_verifikasi', 'menunggu') => 'menunggu',
                    default => 'diterima',
                };

                return ['lembaga' => $lembaga, 'laporan' => $laporan, 'status' => $status];
            });

        return view('pengelola.folder.show', [
            'folder' => $folder,
            'baris' => $baris,
            'role' => $request->user()->peran,
        ]);
    }

    public function terima(Request $request, Laporan $laporan)
    {
        $request->validate(['catatan' => ['nullable', 'string', 'max:1000']]);

        return $this->putuskan($request, $laporan, 'diterima', $request->input('catatan'));
    }

    public function tolak(Request $request, Laporan $laporan)
    {
        $request->validate(
            ['catatan' => ['required', 'string', 'max:1000']],
            ['catatan.required' => 'Catatan wajib diisi saat menolak berkas.']
        );

        return $this->putuskan($request, $laporan, 'ditolak', $request->input('catatan'));
    }

    public function unduh(Laporan $laporan)
    {
        Gate::authorize('view', $laporan);

        return Storage::download($laporan->nama_file_server, basename($laporan->nama_file_server));
    }

    private function putuskan(Request $request, Laporan $laporan, string $hasil, ?string $catatan)
    {
        Gate::authorize('periksa', $laporan);
        abort_unless($laporan->status_verifikasi === 'menunggu', 403, 'Berkas ini sudah diperiksa.');

        $laporan->update([
            'status_verifikasi' => $hasil,
            'id_verifikator' => $request->user()->id_pengguna,
            'catatan_verifikasi' => $catatan,
            'tanggal_verifikasi' => now(),
        ]);

        // Notifikasi ke semua akun aktif lembaga pengunggah (tab "Hasil", tanpa pengumuman).
        $laporan->load('folder');
        $diterima = $hasil === 'diterima';
        $judul = $diterima ? 'Berkas diterima' : 'Berkas ditolak';
        $isi = "{$laporan->nama_file_asli} di folder {$laporan->folder->nama_folder}"
            .($catatan ? ". Catatan: {$catatan}" : '.');

        $sekarang = now();
        $baris = Pengguna::where('id_lembaga', $laporan->id_lembaga)
            ->where('status_aktif', true)
            ->pluck('id_pengguna')
            ->map(fn ($id) => [
                'id_pengguna' => $id,
                'id_pengumuman' => null,
                'judul' => $judul,
                'isi' => $isi,
                'sudah_dibaca' => false,
                'created_at' => $sekarang,
                'updated_at' => $sekarang,
            ])->all();
        Notifikasi::insert($baris);

        LogAktivitas::catat(
            $diterima ? 'terima' : 'tolak',
            'berkas',
            $laporan->id_laporan,
            ($diterima ? 'Menerima ' : 'Menolak ')."{$laporan->nama_file_asli}"
        );

        return back()->with('sukses', $diterima ? 'Berkas diterima.' : 'Berkas ditolak dan ormawa diberi tahu.');
    }
}