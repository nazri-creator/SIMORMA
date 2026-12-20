<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SimpanPenggunaRequest;
use App\Models\Lembaga;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $pengguna = Pengguna::with('lembaga')
            ->when($request->q, fn ($q, $kata) => $q->where(
                fn ($w) => $w->where('nama_pengguna', 'like', "%{$kata}%")->orWhere('email', 'like', "%{$kata}%")
            ))
            ->when($request->peran, fn ($q, $peran) => $q->where('peran', $peran))
            ->orderBy('nama_pengguna')
            ->paginate(10)
            ->withQueryString();

        return view('admin.user.index', compact('pengguna'));
    }

    public function create()
    {
        return view('admin.user.create', ['lembaga' => $this->lembagaAktif()]);
    }

    public function store(SimpanPenggunaRequest $request)
    {
        $sandi = Str::password(12, symbols: false);

        $pengguna = Pengguna::create($this->bersihkan($request->validated()) + [
            'password_hash' => Hash::make($sandi),
            'status_aktif' => true,
        ]);

        return redirect()->route('admin.user.index')
            ->with('sukses', "Akun {$pengguna->nama_pengguna} berhasil dibuat.")
            ->with('sandi_baru', ['email' => $pengguna->email, 'sandi' => $sandi]);
    }

    public function edit(Pengguna $pengguna)
    {
        return view('admin.user.edit', ['pengguna' => $pengguna, 'lembaga' => $this->lembagaAktif()]);
    }

    public function update(SimpanPenggunaRequest $request, Pengguna $pengguna)
    {
        $data = $this->bersihkan($request->validated());

        // Admin tidak boleh mengubah peran akunnya sendiri.
        if ($pengguna->is($request->user())) {
            $data['peran'] = $pengguna->peran;
        }

        $pengguna->update($data);

        return redirect()->route('admin.user.index')->with('sukses', "Akun {$pengguna->nama_pengguna} berhasil diperbarui.");
    }

    public function resetSandi(Pengguna $pengguna)
    {
        $sandi = Str::password(12, symbols: false);
        $pengguna->update(['password_hash' => Hash::make($sandi)]);

        return back()
            ->with('sukses', "Kata sandi {$pengguna->nama_pengguna} direset.")
            ->with('sandi_baru', ['email' => $pengguna->email, 'sandi' => $sandi]);
    }

    public function ubahStatus(Request $request, Pengguna $pengguna)
    {
        abort_if($pengguna->is($request->user()), 403, 'Tidak dapat menonaktifkan akun sendiri.');

        $pengguna->update(['status_aktif' => ! $pengguna->status_aktif]);

        return back()->with('sukses', $pengguna->nama_pengguna.($pengguna->status_aktif ? ' diaktifkan.' : ' dinonaktifkan.'));
    }

    public function destroy(Request $request, Pengguna $pengguna)
    {
        abort_if($pengguna->is($request->user()), 403, 'Tidak dapat menghapus akun sendiri.');

        $pengguna->delete(); // soft delete

        return back()->with('sukses', "Akun {$pengguna->nama_pengguna} dihapus.");
    }

    private function lembagaAktif()
    {
        return Lembaga::where('status_aktif', true)->orderBy('nama_lembaga')->get();
    }

    // Hanya ormawa, bem, dan dpm yang terikat ke satu lembaga.
    private function bersihkan(array $data): array
    {
        if (! in_array($data['peran'], ['ormawa', 'bem', 'dpm'], true)) {
            $data['id_lembaga'] = null;
        }

        return $data;
    }
}