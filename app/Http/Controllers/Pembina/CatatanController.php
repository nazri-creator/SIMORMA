<?php

namespace App\Http\Controllers\Pembina;

use App\Http\Controllers\Controller;
use App\Models\Catatan;
use App\Models\Laporan;
use App\Models\LogAktivitas;
use App\Models\Notifikasi;
use App\Models\Pengguna;
use App\Models\Proker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

// Catatan dari Kemahasiswaan untuk berkas atau proker lembaga.
class CatatanController extends Controller
{
    public function laporan(Request $request, Laporan $laporan)
    {
        $this->simpan($request, ['id_laporan' => $laporan->id_laporan], $laporan->id_lembaga, 'berkas', $laporan->id_laporan, $laporan->nama_file_asli);

        return back()->with('sukses', 'Catatan terkirim.');
    }

    public function proker(Request $request, Proker $proker)
    {
        $this->simpan($request, ['id_proker' => $proker->id_proker], $proker->id_lembaga, 'proker', $proker->id_proker, $proker->judul_proker);

        return back()->with('sukses', 'Catatan terkirim.');
    }

    private function simpan(Request $request, array $target, int $idLembaga, string $objek, int $idObjek, string $nama): void
    {
        $v = $request->validate(
            ['isi' => ['required', 'string', 'max:1000']],
            ['isi.required' => 'Catatan tidak boleh kosong.', 'isi.max' => 'Catatan maksimal 1000 karakter.']
        );

        DB::transaction(function () use ($request, $target, $idLembaga, $objek, $idObjek, $nama, $v) {
            Catatan::create(['id_pengguna' => $request->user()->id_pengguna, 'isi' => $v['isi']] + $target);

            // Penerima: akun lembaga itu dan pembina binaannya.
            $akunLembaga = Pengguna::where('id_lembaga', $idLembaga)->where('status_aktif', true)->pluck('id_pengguna');
            $pembina = Pengguna::where('peran', 'pembina')->where('status_aktif', true)
                ->whereIn('id_pengguna', DB::table('pembina_lembaga')->where('id_lembaga', $idLembaga)->select('id_pengguna'))
                ->pluck('id_pengguna');

            $sekarang = now();
            $baris = $akunLembaga->merge($pembina)->unique()->map(fn ($id) => [
                'id_pengguna' => $id,
                'id_pengumuman' => null,
                'judul' => 'Catatan dari Kemahasiswaan',
                'isi' => "Untuk {$objek} {$nama}: ".Str::limit($v['isi'], 200),
                'sudah_dibaca' => false,
                'created_at' => $sekarang,
                'updated_at' => $sekarang,
            ])->values()->all();
            Notifikasi::insert($baris);

            LogAktivitas::catat('catatan', $objek, $idObjek, "Catatan untuk {$nama}");
        });
    }
}