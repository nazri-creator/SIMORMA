<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Models\Lembaga;
use Illuminate\Http\Request;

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
}