<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lembaga;
use App\Services\LaporanAdmin;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        return view('admin.laporan.index', [
            'd' => $this->ambil($request),
            'lembaga' => Lembaga::orderBy('nama_lembaga')->get(),
        ]);
    }

    public function excel(Request $request)
    {
        $d = $this->ambil($request);

        // CSV dengan pemisah titik koma dan BOM, supaya langsung terbaca benar di Excel Indonesia.
        return response()->streamDownload(function () use ($d) {
            $f = fopen('php://output', 'w');
            fwrite($f, "\xEF\xBB\xBF");
            fputcsv($f, ['Laporan SIMORMAWA', $d['label']], ';');
            fputcsv($f, ['Lembaga', $d['nama_lembaga']], ';');
            fputcsv($f, ['Proker', $d['proker']], ';');
            fputcsv($f, ['Berkas diterima', $d['diterima']], ';');
            fwrite($f, "\n");
            fputcsv($f, ['Bulan', 'Berkas masuk '.$d['tahun']], ';');
            foreach ($d['bulan'] as $i => $bulan) {
                fputcsv($f, [$bulan, $d['berkas_per_bulan'][$i]], ';');
            }
            fclose($f);
        }, 'laporan-simormawa.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function pdf(Request $request)
    {
        return Pdf::loadView('admin.laporan.pdf', ['d' => $this->ambil($request)])
            ->download('laporan-simormawa.pdf');
    }

    private function ambil(Request $request): array
    {
        $v = $request->validate([
            'periode' => ['nullable', 'in:bulan,semester,tahun'],
            'tahun' => ['nullable', 'integer', 'between:2020,2100'],
            'nomor' => ['nullable', 'integer', 'between:1,12'],
            'lembaga' => ['nullable', 'integer', 'exists:lembaga,id_lembaga'],
        ]);

        return LaporanAdmin::data(
            $v['periode'] ?? 'semester',
            (int) ($v['tahun'] ?? now()->year),
            isset($v['nomor']) ? (int) $v['nomor'] : null,
            isset($v['lembaga']) ? (int) $v['lembaga'] : null,
        );
    }
}