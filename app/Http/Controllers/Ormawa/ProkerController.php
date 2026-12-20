<?php

namespace App\Http\Controllers\Ormawa;

use App\Http\Controllers\Controller;
use App\Http\Requests\SimpanProkerRequest;
use App\Models\LogAktivitas;
use App\Models\Proker;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;

class ProkerController extends Controller
{
    public function index(Request $request)
    {
        $request->validate(['status' => ['nullable', 'in:draft,menunggu,berjalan,macet,selesai']]);
        $idLembaga = $request->user()->id_lembaga;

        $proker = Proker::where('id_lembaga', $idLembaga)->with('bukti')
            ->when($request->q, fn ($q, $kata) => $q->where('judul_proker', 'like', "%{$kata}%"))
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->orderByDesc('tanggal_pelaksanaan')
            ->paginate(9)
            ->withQueryString();

        return view('ormawa.proker.index', [
            'proker' => $proker,
            'total' => Proker::where('id_lembaga', $idLembaga)->count(),
        ]);
    }

    public function create()
    {
        return view('ormawa.proker.create', [
            'proker' => new Proker(['status' => 'draft']),
            'opsiStatus' => Arr::only(Proker::STATUS, ['draft', 'menunggu', 'berjalan']),
        ]);
    }

    public function store(SimpanProkerRequest $request)
    {
        $proker = Proker::create($request->validated() + ['id_lembaga' => $request->user()->id_lembaga]);
        $proker->update(['persentase' => $proker->hitungPersentase()]);
        LogAktivitas::catat('buat', 'proker', $proker->id_proker, "Membuat proker {$proker->judul_proker}");

        return redirect()->route('ormawa.proker.show', $proker)
            ->with('sukses', "{$proker->judul_proker} berhasil ditambahkan.");
    }

    public function show(Proker $proker)
    {
        Gate::authorize('view', $proker);
        $proker->load('bukti');

        return view('ormawa.proker.show', ['proker' => $proker, 'slot' => $proker->slotBukti()]);
    }

    public function edit(Proker $proker)
    {
        Gate::authorize('update', $proker);

        return view('ormawa.proker.edit', ['proker' => $proker, 'opsiStatus' => Proker::STATUS]);
    }

    public function update(SimpanProkerRequest $request, Proker $proker)
    {
        Gate::authorize('update', $proker);

        $proker->fill($request->validated());
        $proker->persentase = $proker->hitungPersentase();
        $proker->save();
        LogAktivitas::catat('ubah', 'proker', $proker->id_proker, "Memperbarui proker {$proker->judul_proker}");

        return redirect()->route('ormawa.proker.show', $proker)
            ->with('sukses', "{$proker->judul_proker} berhasil diperbarui.");
    }
}