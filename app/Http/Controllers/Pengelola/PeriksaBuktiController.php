<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Models\BuktiProker;
use App\Models\LogAktivitas;
use App\Models\Notifikasi;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

// BEM, DPM, dan Kemahasiswaan memeriksa bukti proker (aturan: BuktiProkerPolicy::PERIKSA).
class PeriksaBuktiController extends Controller
{
    public function terima(Request $request, BuktiProker $bukti)
    {
        $request->validate(['catatan' => ['nullable', 'string', 'max:1000']]);

        return $this->putuskan($request, $bukti, 'diterima', $request->input('catatan'));
    }

    public function tolak(Request $request, BuktiProker $bukti)
    {
        $request->validate(
            ['catatan' => ['required', 'string', 'max:1000']],
            ['catatan.required' => 'Catatan wajib diisi saat menolak bukti.']
        );

        return $this->putuskan($request, $bukti, 'ditolak', $request->input('catatan'));
    }

    private function putuskan(Request $request, BuktiProker $bukti, string $hasil, ?string $catatan)
    {
        Gate::authorize('periksa', $bukti);
        abort_unless($bukti->status_verifikasi === 'menunggu', 403, 'Bukti ini sudah diperiksa.');

        $proker = $bukti->proker;
        $diterima = $hasil === 'diterima';

        DB::transaction(function () use ($request, $bukti, $proker, $hasil, $catatan, $diterima) {
            $bukti->update([
                'status_verifikasi' => $hasil,
                'id_verifikator' => $request->user()->id_pengguna,
                'catatan_verifikasi' => $catatan,
                'tanggal_verifikasi' => now(),
            ]);

            // Hitung ulang progres karena status bukti berubah.
            $proker->load('bukti');
            $proker->update(['persentase' => $proker->hitungPersentase()]);

            $sekarang = now();
            $judul = $diterima ? 'Bukti proker diterima' : 'Bukti proker ditolak';
            $isi = "{$bukti->nama_file_asli} pada proker {$proker->judul_proker}".($catatan ? ". Catatan: {$catatan}" : '.');

            $baris = Pengguna::where('id_lembaga', $proker->id_lembaga)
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

            LogAktivitas::catat($diterima ? 'terima' : 'tolak', 'bukti', $bukti->id_bukti, ($diterima ? 'Menerima ' : 'Menolak ')."bukti {$bukti->nama_file_asli}");
        });

        return back()->with('sukses', $diterima ? 'Bukti diterima.' : 'Bukti ditolak dan lembaga diberi tahu.');
    }
}