<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Models\Lembaga;
use Illuminate\Http\Request;
use App\Models\Proker;
use App\Models\Folder;
use Illuminate\Support\Carbon;
use App\Services\LaporanPantau;
use App\Policies\BuktiProkerPolicy;
use App\Services\DetailLembaga;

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
            'jenis' => ['nullable', 'in:' . implode(',', $dipantau)],
        ]);

        $lembaga = Lembaga::whereIn('jenis_lembaga', $dipantau)
            ->where('status_aktif', true)
            ->withCount([
                'proker',
                'laporan',
                'laporan as menunggu_count' => fn($q) => $q->where('status_verifikasi', 'menunggu'),
            ])
            ->withAvg('proker', 'persentase')
            ->when($request->q, fn($q, $kata) => $q->where('nama_lembaga', 'like', "%{$kata}%"))
            ->when($request->jenis, fn($q, $jenis) => $q->where('jenis_lembaga', $jenis))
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
            'status' => ['nullable', 'in:' . implode(',', array_keys(Proker::STATUS))],
        ]);

        $proker = Proker::with('lembaga')
            ->withCount('bukti')
            ->whereHas('lembaga', fn($l) => $l->whereIn('jenis_lembaga', $dipantau))
            ->when($request->q, fn($q, $kata) => $q->where('judul_proker', 'like', "%{$kata}%"))
            ->when($request->lembaga, fn($q, $id) => $q->where('id_lembaga', $id))
            ->when($request->status, fn($q, $status) => $q->where('status', $status))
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
            'bisaPeriksa' => in_array($proker->lembaga->jenis_lembaga, BuktiProkerPolicy::PERIKSA[$request->user()->peran] ?? [], true),
            'role' => $request->user()->peran,
        ]);
    }
    public function jadwal(Request $request)
    {
        $request->validate(['bulan' => ['nullable', 'date_format:Y-m']]);

        $acuan = $request->bulan
            ? Carbon::createFromFormat('Y-m', $request->bulan)->startOfMonth()
            : now()->startOfMonth();
        $rentang = [$acuan->toDateString(), $acuan->copy()->endOfMonth()->toDateString()];
        $idLembaga = $request->user()->id_lembaga;

        // Folder yang dibuat lembaga ini.
        $dibuat = Folder::whereHas('pembuat', fn($p) => $p->where('id_lembaga', $idLembaga))
            ->withCount('tujuan')
            ->whereBetween('batas_pengumpulan', $rentang)
            ->get()
            ->map(fn($f) => [
                'tipe' => 'dibuat',
                'id_folder' => $f->id_folder,
                'tanggal' => $f->batas_pengumpulan,
                'judul' => $f->nama_folder,
                'jenis' => $f->jenis_berkas,
                'ringkas' => $f->laporan()->distinct()->count('id_lembaga') . ' dari ' . $f->tujuan_count . ' lembaga sudah kumpul',
                'status' => $f->batas_pengumpulan->copy()->endOfDay()->isPast() ? 'selesai' : 'berjalan',
            ]);

        // Folder yang ditujukan kepada lembaga ini.
        $untukSaya = Folder::untukLembaga($idLembaga)
            ->whereBetween('batas_pengumpulan', $rentang)
            ->get()
            ->map(fn($f) => [
                'tipe' => 'untuk_saya',
                'id_folder' => $f->id_folder,
                'tanggal' => $f->batas_pengumpulan,
                'judul' => $f->nama_folder,
                'jenis' => $f->jenis_berkas,
                'ringkas' => 'Perlu diunggah oleh lembaga Anda',
                'status' => $f->statusLembaga(),
            ]);

        $acara = $dibuat->concat($untukSaya)
            ->sortBy(fn($a) => $a['tanggal']->timestamp)
            ->groupBy(fn($a) => $a['tanggal']->toDateString());

        return view('pengelola.pantau.jadwal', [
            'acara' => $acara,
            'bulanLabel' => $acuan->locale('id')->translatedFormat('F Y'),
            'bulanIni' => $acuan->format('Y-m'),
            'sebelumnya' => $acuan->copy()->subMonth()->format('Y-m'),
            'berikutnya' => $acuan->copy()->addMonth()->format('Y-m'),
            'role' => $request->user()->peran,
        ]);
    }
    public function laporan(Request $request)
    {
        $dipantau = $this->dipantau($request);

        $v = $request->validate([
            'periode' => ['nullable', 'in:bulan,semester,tahun'],
            'tahun' => ['nullable', 'integer', 'between:2020,2100'],
            'nomor' => ['nullable', 'integer', 'between:1,12'],
            'lembaga' => ['nullable', 'integer'],
        ]);

        return view('pengelola.pantau.laporan', [
            'd' => LaporanPantau::data(
                $dipantau,
                $v['periode'] ?? 'semester',
                (int) ($v['tahun'] ?? now()->year),
                isset($v['nomor']) ? (int) $v['nomor'] : null,
                isset($v['lembaga']) ? (int) $v['lembaga'] : null,
            ),
            'lembagaOpsi' => Lembaga::whereIn('jenis_lembaga', $dipantau)->where('status_aktif', true)->orderBy('nama_lembaga')->pluck('nama_lembaga', 'id_lembaga'),
            'role' => $request->user()->peran,
        ]);
    }

    public function lembagaDetail(Request $request, Lembaga $lembaga)
    {
        abort_unless(in_array($lembaga->jenis_lembaga, $this->dipantau($request), true), 403);

        return view('pengelola.pantau.lembaga-detail', DetailLembaga::data($lembaga) + ['role' => $request->user()->peran]);
    }
}
