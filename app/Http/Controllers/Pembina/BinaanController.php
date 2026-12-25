<?php

namespace App\Http\Controllers\Pembina;

use App\Http\Controllers\Controller;
use App\Models\Lembaga;
use App\Models\Proker;
use Illuminate\Http\Request;
use App\Models\Laporan;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use App\Policies\BuktiProkerPolicy;
use App\Services\DetailLembaga;
use App\Services\LaporanPantau;

// Halaman baca-saja untuk Pembina (lembaga binaan) dan Kemahasiswaan (semua lembaga).
class BinaanController extends Controller
{
    private const STATUS_PROKER = ['draft', 'berjalan', 'menunggu', 'macet', 'selesai'];

    // Lembaga yang boleh dilihat oleh pengguna ini.
    private function lembagaBoleh(Request $request)
    {
        $q = Lembaga::where('status_aktif', true);

        if ($request->user()->peran === 'pembina') {
            $q->whereIn('id_lembaga', $request->user()->lembagaBinaan()->pluck('lembaga.id_lembaga'));
        }

        return $q;
    }

    public function lembaga(Request $request)
    {
        $v = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'jenis' => ['nullable', 'in:BEM,DPM,HIMA,UKM'],
        ]);

        $lembaga = $this->lembagaBoleh($request)
            ->when($v['q'] ?? null, fn($q, $s) => $q->where('nama_lembaga', 'like', "%{$s}%"))
            ->when($v['jenis'] ?? null, fn($q, $j) => $q->where('jenis_lembaga', $j))
            ->withCount([
                'proker',
                'laporan',
                'laporan as menunggu_count' => fn($q) => $q->where('status_verifikasi', 'menunggu'),
            ])
            ->withAvg('proker', 'persentase')
            ->orderBy('nama_lembaga')
            ->paginate(10)
            ->withQueryString();

        return view('pembina.lembaga', [
            'lembaga' => $lembaga,
            'jenisFilter' => ['BEM', 'DPM', 'HIMA', 'UKM'],
            'role' => $request->user()->peran,
        ]);
    }

    public function proker(Request $request)
    {
        $boleh = $this->lembagaBoleh($request)->orderBy('nama_lembaga')->pluck('nama_lembaga', 'id_lembaga');

        $v = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'lembaga' => ['nullable', 'integer'],
            'status' => ['nullable', 'in:' . implode(',', array_keys(Proker::STATUS))],
        ]);

        $proker = Proker::with('lembaga')->withCount('bukti')
            ->whereIn('id_lembaga', $boleh->keys())
            ->when($v['q'] ?? null, fn($q, $s) => $q->where('judul_proker', 'like', "%{$s}%"))
            ->when($v['lembaga'] ?? null, fn($q, $id) => $q->where('id_lembaga', $id))
            ->when($v['status'] ?? null, fn($q, $st) => $q->where('status', $st))
            ->orderByDesc('tanggal_pelaksanaan')
            ->paginate(9)
            ->withQueryString();

        return view('pembina.proker', [
            'proker' => $proker,
            'lembagaOpsi' => $boleh,
            'opsiStatus' => Proker::STATUS,
            'role' => $request->user()->peran,
        ]);
    }

    public function prokerDetail(Request $request, Proker $proker)
    {
        abort_unless($this->lembagaBoleh($request)->whereKey($proker->id_lembaga)->exists(), 403);

        return view('pembina.proker-detail', [
            'proker' => $proker->load(['lembaga', 'catatan' => fn($q) => $q->latest()->with('pengguna')]),
            'bisaPeriksa' => in_array($proker->lembaga->jenis_lembaga, BuktiProkerPolicy::PERIKSA[$request->user()->peran] ?? [], true),
            'slot' => $proker->slotBukti(),
            'role' => $request->user()->peran,
        ]);
    }
    public function berkas(Request $request)
    {
        $boleh = $this->lembagaBoleh($request)->orderBy('nama_lembaga')->pluck('nama_lembaga', 'id_lembaga');

        $v = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'lembaga' => ['nullable', 'integer'],
            'status' => ['nullable', 'in:menunggu,diterima,ditolak'],
        ]);

        $laporan = Laporan::with(['lembaga', 'folder', 'catatan' => fn($q) => $q->latest()->with('pengguna')])
            ->whereIn('id_lembaga', $boleh->keys())
            ->when($v['q'] ?? null, fn($q, $s) => $q->where(fn($w) => $w
                ->where('nama_file_server', 'like', "%{$s}%")
                ->orWhereHas('folder', fn($f) => $f->where('nama_folder', 'like', "%{$s}%"))))
            ->when($v['lembaga'] ?? null, fn($q, $id) => $q->where('id_lembaga', $id))
            ->when($v['status'] ?? null, fn($q, $st) => $q->where('status_verifikasi', $st))
            ->orderByDesc('tanggal_unggah_pertama')
            ->paginate(10)
            ->withQueryString();

        return view('pembina.berkas', [
            'laporan' => $laporan,
            'lembagaOpsi' => $boleh,
            'opsiStatus' => ['menunggu', 'diterima', 'ditolak'],
            'role' => $request->user()->peran,
        ]);
    }

    public function unduh(Laporan $laporan)
    {
        Gate::authorize('view', $laporan);

        return Storage::download($laporan->nama_file_server, basename($laporan->nama_file_server));
    }

    public function lembagaDetail(Request $request, Lembaga $lembaga)
    {
        abort_unless($this->lembagaBoleh($request)->whereKey($lembaga->id_lembaga)->exists(), 403);

        return view('pembina.lembaga-detail', DetailLembaga::data($lembaga) + ['role' => $request->user()->peran]);
    }
    public function laporan(Request $request)
{
    $v = $request->validate([
        'periode' => ['nullable', 'in:bulan,semester,tahun'],
        'tahun' => ['nullable', 'integer', 'between:2020,2100'],
        'nomor' => ['nullable', 'integer', 'between:1,12'],
        'lembaga' => ['nullable', 'integer'],
    ]);

    $boleh = $this->lembagaBoleh($request)->orderBy('nama_lembaga')->pluck('nama_lembaga', 'id_lembaga');

    return view('pengelola.pantau.laporan', [
        'd' => LaporanPantau::data(
            ['BEM', 'DPM', 'HIMA', 'UKM'],
            $v['periode'] ?? 'semester',
            (int) ($v['tahun'] ?? now()->year),
            isset($v['nomor']) ? (int) $v['nomor'] : null,
            isset($v['lembaga']) ? (int) $v['lembaga'] : null,
            $boleh->keys()->all(),
        ),
        'lembagaOpsi' => $boleh,
        'role' => $request->user()->peran,
    ]);
}
}
