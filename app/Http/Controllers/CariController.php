<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\Lembaga;
use App\Models\Proker;
use Illuminate\Http\Request;

// Pencarian dari topbar. Cakupan tiap role mengikuti halaman pantau dan LaporanPolicy.
class CariController extends Controller
{
    public function __invoke(Request $request)
    {
        $v = $request->validate(['q' => ['nullable', 'string', 'max:100']]);
        $q = trim($v['q'] ?? '');
        $data = ['q' => $q, 'lembaga' => collect(), 'proker' => collect(), 'berkas' => collect()];

        if ($q === '') {
            return view('cari', $data);
        }

        $pengguna = $request->user();
        $peran = $pengguna->peran;

        // Lembaga lain yang boleh dilihat.
        $dilihat = Lembaga::query()
            ->when($peran !== 'admin', fn ($l) => $l->where('status_aktif', true))
            ->when($peran === 'ormawa', fn ($l) => $l->whereRaw('1 = 0'))
            ->when($peran === 'bem', fn ($l) => $l->whereIn('jenis_lembaga', ['HIMA', 'UKM']))
            ->when($peran === 'dpm', fn ($l) => $l->whereIn('jenis_lembaga', ['HIMA', 'UKM', 'BEM']))
            ->when($peran === 'pembina', fn ($l) => $l->whereIn('id_lembaga',
                $pengguna->lembagaBinaan()->pluck('lembaga.id_lembaga')));

        // Ditambah milik lembaga sendiri (ormawa, bem, dpm).
        $ids = (clone $dilihat)->pluck('id_lembaga')->push($pengguna->id_lembaga)->filter()->unique();
        $kata = "%{$q}%";

        if ($peran !== 'ormawa') {
            $data['lembaga'] = $dilihat->where('nama_lembaga', 'like', $kata)
                ->orderBy('nama_lembaga')->limit(10)->get();
        }

        // Admin tidak punya halaman detail proker.
        if ($peran !== 'admin') {
            $data['proker'] = Proker::with('lembaga')
                ->whereIn('id_lembaga', $ids)
                ->where('judul_proker', 'like', $kata)
                ->orderByDesc('tanggal_pelaksanaan')->limit(10)->get();
        }

        $data['berkas'] = Laporan::with('lembaga')
            ->whereIn('id_lembaga', $ids)
            ->where('nama_file_asli', 'like', $kata)
            ->orderByDesc('tanggal_unggah_pertama')->limit(10)->get();

        return view('cari', $data);
    }
}