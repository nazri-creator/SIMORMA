<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;

class LogController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'kategori' => ['nullable', 'in:login,berkas,akun'],
            'tanggal' => ['nullable', 'date'],
        ]);

        $log = LogAktivitas::with('pengguna')
            ->when($request->q, fn ($q, $kata) => $q->where(fn ($w) => $w
                ->where('aksi', 'like', "%{$kata}%")
                ->orWhere('keterangan', 'like', "%{$kata}%")
                ->orWhereHas('pengguna', fn ($p) => $p->withTrashed()->where('nama_pengguna', 'like', "%{$kata}%"))))
            ->when($request->kategori, fn ($q, $kategori) => match ($kategori) {
                'login' => $q->whereIn('aksi', ['login', 'logout']),
                'berkas' => $q->whereIn('objek', ['berkas', 'folder']),
                'akun' => $q->where('objek', 'akun'),
            })
            ->when($request->tanggal, fn ($q, $tanggal) => $q->whereDate('waktu', $tanggal))
            ->orderByDesc('waktu')->orderByDesc('id_log')
            ->paginate(20)
            ->withQueryString();

        return view('admin.log.index', compact('log'));
    }
}