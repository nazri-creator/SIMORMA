<?php

namespace App\Http\Controllers;

use App\Http\Requests\UbahSandiRequest;
use Illuminate\Support\Facades\Hash;
use App\Models\LogAktivitas;

class ProfilController extends Controller
{
    public function show()
    {
        return view('admin.profil', ['pengguna' => auth()->user()]);
    }

    public function ubahSandi(UbahSandiRequest $request)
    {
        $request->user()->update(['password_hash' => Hash::make($request->validated('sandi_baru'))]);
        LogAktivitas::catat('ubah', 'akun', $request->user()->id_pengguna, 'Mengganti kata sandi sendiri');

        return back()->with('sukses', 'Kata sandi berhasil diubah.');
    }
}