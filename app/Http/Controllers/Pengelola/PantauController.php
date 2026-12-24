<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Models\Lembaga;
use Illuminate\Http\Request;
use App\Models\Proker;

// BEM dan DPM memantau lembaga lain. BEM: HIMA dan UKM. DPM: HIMA, UKM, dan BEM.
class PantauController extends Controller
{
    private function dipantau(Request $request): array
    {
        return $request->user()->peran === 'dpm' ? ['HIMA', 'UKM', 'BEM'] : ['HIMA', 'UKM'];
    }

    public function lembaga(Request $request)
    {
        $dipantau = $this->dipantau($request);

        $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'jenis' => ['nullable', 'in:'.implode(',', $dipantau)],
        ]);

        $lembaga = Lembaga::whereIn('jenis_lembaga', $dipantau)
            ->where('status_aktif', true)
            ->withCount([
                'proker',
                'laporan',
                'laporan as menunggu_count' => fn ($q) => $q->where('status_verifikasi', 'menunggu'),
            ])
            ->withAvg('proker', 'persentase')
            ->when($request->q, fn ($q, $kata) => $q->where('nama_lembaga', 'like', "%{$kata}%"))
            ->when($request->jenis, fn ($q, $jenis) => $q->where('jenis_lembaga', $jenis))
            ->orderBy('jenis_lembaga')
            ->orderBy('nama_lembaga')
            ->paginate(10)
            ->withQueryString();

        return view('pengelola.pantau.lembaga', [
            'lembaga' => $lembaga,
            'jenisFilter' => $dipantau,
            'role' => $request->user()->peran,
        ]);
    }
    public function proker(Request $request)
    {
        $dipantau = $this->dipantau($request);

        $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'lembaga' => ['nullable', 'integer'],
            'status' => ['nullable', 'in:'.implode(',', array_keys(Proker::STATUS))],
        ]);

        $proker = Proker::with('lembaga')
            ->withCount('bukti')
            ->whereHas('lembaga', fn ($l) => $l->whereIn('jenis_lembaga', $dipantau))
            ->when($request->q, fn ($q, $kata) => $q->where('judul_proker', 'like', "%{$kata}%"))
            ->when($request->lembaga, fn ($q, $id) => $q->where('id_lembaga', $id))
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->orderByDesc('tanggal_pelaksanaan')
            ->paginate(9)
            ->withQueryString();

        return view('pengelola.pantau.proker', [
            'proker' => $proker,
            'lembagaOpsi' => Lembaga::whereIn('jenis_lembaga', $dipantau)->where('status_aktif', true)->orderBy('nama_lembaga')->pluck('nama_lembaga', 'id_lembaga'),
            'opsiStatus' => Proker::STATUS,
            'role' => $request->user()->peran,
        ]);
    }

    public function prokerDetail(Request $request, Proker $proker)
    {
        $proker->load(['lembaga', 'bukti']);
        abort_unless(in_array($proker->lembaga->jenis_lembaga, $this->dipantau($request), true), 403);

        return view('pengelola.pantau.proker-detail', [
            'proker' => $proker,
            'slot' => $proker->slotBukti(),
            'role' => $request->user()->peran,
        ]);
    }
}