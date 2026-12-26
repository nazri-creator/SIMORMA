<?php

namespace App\Http\Controllers;

use App\Http\Requests\UbahSandiRequest;
use App\Models\LogAktivitas;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfilController extends Controller
{
    public function show(Request $request)
    {
        /** @var Pengguna $pengguna */
        $pengguna = $request->user();
        $pengguna->load('lembaga.pembina', 'lembagaBinaan');

        return view($pengguna->peran === 'admin' ? 'admin.profil' : 'profil', compact('pengguna'));
    }

    public function ubahSandi(UbahSandiRequest $request)
    {
        $request->user()->update(['password_hash' => Hash::make($request->validated('sandi_baru'))]);
        LogAktivitas::catat('ubah', 'akun', $request->user()->id_pengguna, 'Mengganti kata sandi sendiri');

        return back()->with('sukses', 'Kata sandi berhasil diubah.');
    }

    public function lihat(Request $request, Pengguna $pengguna)
    {
        $saya = $request->user();
        abort_unless($saya->peran === 'admin' || $pengguna->status_aktif, 404);
        // BEM tidak boleh melihat apa pun milik DPM.
        abort_if($saya->peran === 'bem' && $pengguna->peran === 'dpm', 403);

        return view('profil-lihat', ['akun' => $pengguna->load('lembaga')]);
    }
}