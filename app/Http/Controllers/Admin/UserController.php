<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SimpanPenggunaRequest;
use App\Models\Lembaga;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Arr;
use App\Models\LogAktivitas;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $pengguna = Pengguna::with('lembaga')
            ->when($request->q, fn($q, $kata) => $q->where(
                fn($w) => $w->where('nama_pengguna', 'like', "%{$kata}%")->orWhere('email', 'like', "%{$kata}%")
            ))
            ->when($request->peran, fn($q, $peran) => $q->where('peran', $peran))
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
        $sandiAdmin = $request->validated('sandi');
        $sandi = $sandiAdmin ?: Str::password(12, symbols: false);

        $pengguna = Pengguna::create($this->bersihkan(Arr::except($request->validated(), 'sandi')) + [
            'password_hash' => Hash::make($sandi),
            'status_aktif' => true,
        ]);

        $respon = redirect()->route('admin.user.index')
            ->with('sukses', "Akun {$pengguna->nama_pengguna} berhasil dibuat.");
        LogAktivitas::catat('buat', 'akun', $pengguna->id_pengguna, "Membuat akun {$pengguna->nama_pengguna}");

        // Sandi hanya ditampilkan kalau dibuat otomatis; kalau admin yang mengetik, admin sudah tahu.
        return $sandiAdmin
            ? $respon
            : $respon->with('sandi_baru', ['email' => $pengguna->email, 'sandi' => $sandi]);
    }

    public function edit(Pengguna $pengguna)
    {
        return view('admin.user.edit', ['pengguna' => $pengguna, 'lembaga' => $this->lembagaAktif()]);
    }

    public function update(SimpanPenggunaRequest $request, Pengguna $pengguna)
    {
        $data = $this->bersihkan(Arr::except($request->validated(), 'sandi'));

        // Admin tidak boleh mengubah peran akunnya sendiri.
        if ($pengguna->is($request->user())) {
            $data['peran'] = $pengguna->peran;
        }

        $pengguna->update($data);
        LogAktivitas::catat('ubah', 'akun', $pengguna->id_pengguna, "Memperbarui akun {$pengguna->nama_pengguna}");

        return redirect()->route('admin.user.index')->with('sukses', "Akun {$pengguna->nama_pengguna} berhasil diperbarui.");
    }

    public function resetSandi(Request $request, Pengguna $pengguna)
    {
        $data = $request->validate([
            'sandi' => ['required', 'confirmed', Password::min(8)],
        ], [
            'sandi.required' => 'Kata sandi baru wajib diisi.',
            'sandi.confirmed' => 'Konfirmasi kata sandi tidak sama.',
            'sandi.min' => 'Kata sandi minimal 8 karakter.',
        ]);

        $pengguna->update(['password_hash' => Hash::make($data['sandi'])]);
        LogAktivitas::catat('reset', 'akun', $pengguna->id_pengguna, "Mereset kata sandi {$pengguna->nama_pengguna}");
                // Akun yang sandinya direset dikeluarkan dari semua perangkat.
        DB::table('sessions')->where('user_id', $pengguna->id_pengguna)->delete();  

        return redirect()->route('admin.user.index')
            ->with('sukses', "Kata sandi {$pengguna->nama_pengguna} berhasil diganti.");
    }

    public function ubahStatus(Request $request, Pengguna $pengguna)
    {
        abort_if($pengguna->is($request->user()), 403, 'Tidak dapat menonaktifkan akun sendiri.');

        $pengguna->update(['status_aktif' => ! $pengguna->status_aktif]);
        LogAktivitas::catat(
            $pengguna->status_aktif ? 'aktifkan' : 'nonaktifkan',
            'akun',
            $pengguna->id_pengguna,
            ($pengguna->status_aktif ? 'Mengaktifkan' : 'Menonaktifkan') . " akun {$pengguna->nama_pengguna}"
        );

        return back()->with('sukses', $pengguna->nama_pengguna . ($pengguna->status_aktif ? ' diaktifkan.' : ' dinonaktifkan.'));
    }

    public function destroy(Request $request, Pengguna $pengguna)
    {
        abort_if($pengguna->is($request->user()), 403, 'Tidak dapat menghapus akun sendiri.');

        $pengguna->delete(); // soft delete
        LogAktivitas::catat('hapus', 'akun', $pengguna->id_pengguna, "Menghapus akun {$pengguna->nama_pengguna}");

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
