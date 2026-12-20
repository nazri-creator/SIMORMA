<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SimpanLembagaRequest;
use App\Models\Lembaga;
use Illuminate\Http\Request;
use App\Models\LogAktivitas;

class OrmawaController extends Controller
{
    public function index(Request $request)
    {
        $lembaga = Lembaga::query()
            ->withCount('pengguna')
            ->when($request->q, fn($q, $kata) => $q->where('nama_lembaga', 'like', "%{$kata}%"))
            ->when($request->jenis, fn($q, $jenis) => $q->where('jenis_lembaga', $jenis))
            ->orderBy('jenis_lembaga')
            ->orderBy('nama_lembaga')
            ->paginate(10)
            ->withQueryString();

        return view('admin.ormawa.index', compact('lembaga'));
    }

    public function create()
    {
        return view('admin.ormawa.create');
    }

    public function store(SimpanLembagaRequest $request)
    {
        $lembaga = Lembaga::create($request->validated() + ['status_aktif' => true]);
        LogAktivitas::catat('buat', 'lembaga', $lembaga->id_lembaga, "Menambah lembaga {$lembaga->nama_lembaga}");

        return redirect()->route('admin.ormawa.index')
            ->with('sukses', "{$lembaga->nama_lembaga} berhasil ditambahkan.");
    }

    public function edit(Lembaga $lembaga)
    {
        return view('admin.ormawa.edit', compact('lembaga'));
    }

    public function update(SimpanLembagaRequest $request, Lembaga $lembaga)
    {
        $lembaga->update($request->validated());
        LogAktivitas::catat('ubah', 'lembaga', $lembaga->id_lembaga, "Memperbarui lembaga {$lembaga->nama_lembaga}");

        return redirect()->route('admin.ormawa.index')
            ->with('sukses', "{$lembaga->nama_lembaga} berhasil diperbarui.");
    }

    public function ubahStatus(Lembaga $lembaga)
    {
        $lembaga->update(['status_aktif' => ! $lembaga->status_aktif]);
        LogAktivitas::catat(
            $lembaga->status_aktif ? 'aktifkan' : 'nonaktifkan',
            'lembaga',
            $lembaga->id_lembaga,
            ($lembaga->status_aktif ? 'Mengaktifkan' : 'Menonaktifkan') . " lembaga {$lembaga->nama_lembaga}"
        );

        return back()->with('sukses', $lembaga->nama_lembaga . ($lembaga->status_aktif ? ' diaktifkan.' : ' dinonaktifkan.'));
    }
}
