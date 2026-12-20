<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Folder;
use App\Models\Laporan;
use App\Models\Lembaga;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Services\PenyimpananBerkas;

class ArsipController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'tampil' => ['nullable', 'in:aktif,terhapus,semua'],
            'folder' => ['nullable', 'integer', 'exists:folder,id_folder'],
            'lembaga' => ['nullable', 'integer', 'exists:lembaga,id_lembaga'],
            'status' => ['nullable', 'in:menunggu,diterima,ditolak'],
            'tahun' => ['nullable', 'integer', 'between:2020,2100'],
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $tampil = $request->input('tampil', 'aktif');

        $folder = Folder::query()
            ->when($request->folder, fn ($q, $id) => $q->whereKey($id))
            ->whereHas('laporan', fn ($l) => $this->saring($l, $request, $tampil))
            ->orderByDesc('batas_pengumpulan')
            ->paginate(5)
            ->withQueryString();

        $berkas = $this->saring(Laporan::query()->with('lembaga'), $request, $tampil)
            ->whereIn('id_folder', $folder->pluck('id_folder'))
            ->orderByDesc('tanggal_unggah_pertama')
            ->get()
            ->sortBy(fn ($b) => $b->lembaga->nama_lembaga)
            ->groupBy('id_folder');

        return view('admin.arsip.index', [
            'folder' => $folder,
            'berkas' => $berkas,
            'ringkasan' => [
                'aktif' => Laporan::count(),
                'terhapus' => Laporan::onlyTrashed()->count(),
                'ukuran' => PenyimpananBerkas::ukuranTeks((int) Laporan::withTrashed()->sum('ukuran_file')),
            ],
            'daftarFolder' => Folder::orderByDesc('batas_pengumpulan')->pluck('nama_folder', 'id_folder'),
            'daftarLembaga' => Lembaga::orderBy('nama_lembaga')->pluck('nama_lembaga', 'id_lembaga'),
            'daftarTahun' => collect(range(now()->year, now()->year - 3))->mapWithKeys(fn ($t) => [$t => $t]),
        ]);
    }

    public function unduh(Laporan $laporan)
    {
        if (! Storage::exists($laporan->nama_file_server)) {
            return back()->with('galat', 'File tidak ditemukan di penyimpanan server.');
        }

        LogAktivitas::catat('unduh', 'berkas', $laporan->id_laporan, "Mengunduh arsip {$laporan->nama_file_asli}");

        return Storage::download($laporan->nama_file_server, $laporan->nama_file_asli);
    }

    public function pulihkan(Laporan $laporan)
    {
        abort_unless($laporan->trashed(), 404);

        $laporan->restore();

        LogAktivitas::catat('pulihkan', 'berkas', $laporan->id_laporan, "Memulihkan {$laporan->nama_file_asli}");

        if (! Storage::exists($laporan->nama_file_server)) {
            return back()->with('galat', "{$laporan->nama_file_asli} dipulihkan, tetapi file fisiknya tidak ditemukan di server.");
        }

        return back()->with('sukses', "{$laporan->nama_file_asli} berhasil dipulihkan.");
    }

    // Filter yang sama dipakai untuk memilih folder dan mengambil berkasnya.
    private function saring($query, Request $request, string $tampil)
    {
        $query = match ($tampil) {
            'terhapus' => $query->onlyTrashed(),
            'semua' => $query->withTrashed(),
            default => $query,
        };

        return $query
            ->when($request->lembaga, fn ($w, $v) => $w->where('id_lembaga', $v))
            ->when($request->status, fn ($w, $v) => $w->where('status_verifikasi', $v))
            ->when($request->tahun, fn ($w, $v) => $w->whereYear('tanggal_unggah_pertama', $v))
            ->when($request->q, fn ($w, $v) => $w->where('nama_file_asli', 'like', "%{$v}%"));
    }
}