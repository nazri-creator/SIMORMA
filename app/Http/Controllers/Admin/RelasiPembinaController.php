<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SimpanRelasiPembinaRequest;
use App\Models\Lembaga;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use App\Models\LogAktivitas;

class RelasiPembinaController extends Controller
{
    public function index(Request $request)
    {
        $pembina = Pengguna::where('peran', 'pembina')
            ->with('lembagaBinaan')
            ->when($request->q, fn ($q, $kata) => $q->where(
                fn ($w) => $w->where('nama_pengguna', 'like', "%{$kata}%")->orWhere('email', 'like', "%{$kata}%")
            ))
            ->orderBy('nama_pengguna')
            ->paginate(10)
            ->withQueryString();

        return view('admin.relasi.index', compact('pembina'));
    }

    public function edit(Pengguna $pengguna)
    {
        abort_unless($pengguna->peran === 'pembina', 404);

        return view('admin.relasi.edit', [
            'pembina' => $pengguna,
            'lembaga' => Lembaga::orderBy('jenis_lembaga')->orderBy('nama_lembaga')->get()->groupBy('jenis_lembaga'),
            'terpilih' => $pengguna->lembagaBinaan->modelKeys(),
        ]);
    }

    public function update(SimpanRelasiPembinaRequest $request, Pengguna $pengguna)
    {
        abort_unless($pengguna->peran === 'pembina', 404);

        $pengguna->lembagaBinaan()->sync($request->validated('lembaga', []));
        LogAktivitas::catat('ubah', 'akun', $pengguna->id_pengguna, "Mengubah lembaga binaan {$pengguna->nama_pengguna}");

        return redirect()->route('admin.relasi.index')
            ->with('sukses', "Lembaga binaan {$pengguna->nama_pengguna} diperbarui.");
    }
}