<?php

namespace App\Http\Controllers;

use App\Http\Requests\SimpanFotoRequest;
use App\Models\LogAktivitas;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

// Satu foto per akun, disimpan sebagai foto/{id_pengguna} di disk local (tanpa kolom database).
class FotoProfilController extends Controller
{
    public function lihat(Pengguna $pengguna)
    {
        $path = 'foto/' . $pengguna->id_pengguna;
        abort_unless(Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->response($path);
    }

    public function simpan(SimpanFotoRequest $request)
    {
        $id = $request->user()->id_pengguna;
        $request->file('foto')->storeAs('foto', (string) $id, 'local');
        LogAktivitas::catat('ubah', 'akun', $id, 'Mengganti foto profil');

        return back()->with('sukses', 'Foto profil berhasil diperbarui.');
    }

    public function hapus(Request $request)
    {
        $id = $request->user()->id_pengguna;
        Storage::disk('local')->delete('foto/' . $id);
        LogAktivitas::catat('ubah', 'akun', $id, 'Menghapus foto profil');

        return back()->with('sukses', 'Foto profil dihapus.');
    }
}