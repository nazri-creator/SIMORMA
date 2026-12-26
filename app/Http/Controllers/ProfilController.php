<?php

namespace App\Http\Controllers;

use App\Http\Requests\UbahSandiRequest;
use App\Models\LogAktivitas;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;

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

        // Keluarkan perangkat lain; sesi yang sedang dipakai tetap hidup.
        DB::table('sessions')
            ->where('user_id', $request->user()->id_pengguna)
            ->where('id', '!=', $request->session()->getId())
            ->delete();

        return back()->with('sukses', 'Kata sandi berhasil diubah.');
    }

    public function lihat(Request $request, Pengguna $pengguna)
    {
        // Tidak boleh dan tidak ada sama-sama 404, supaya ID akun tidak bisa ditebak.
        abort_unless(Gate::allows('lihat', $pengguna), 404);

        return view('profil-lihat', ['akun' => $pengguna->load('lembaga')]);
    }
}
