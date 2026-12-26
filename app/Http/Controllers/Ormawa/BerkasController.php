<?php

namespace App\Http\Controllers\Ormawa;

use App\Http\Controllers\Controller;
use App\Models\DrafBerkas;
use App\Models\Folder;
use App\Models\Laporan;
use App\Models\LogAktivitas;
use App\Services\NamaBerkas;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use App\Services\NotifikasiKemahasiswaan;
use App\Services\NotifikasiPemantau;

class BerkasController extends Controller
{
    public function index(Request $request)
    {
        $v = $request->validate([
            'periode' => ['nullable', 'in:minggu,bulan,tahun'],
            'acuan' => ['nullable', 'date'],
        ]);

        $periode = $v['periode'] ?? 'bulan';
        $acuan = isset($v['acuan']) ? Carbon::parse($v['acuan']) : now();
        [$mulai, $akhir] = match ($periode) {
            'minggu' => [$acuan->copy()->startOfWeek(), $acuan->copy()->endOfWeek()],
            'bulan' => [$acuan->copy()->startOfMonth(), $acuan->copy()->endOfMonth()],
            'tahun' => [$acuan->copy()->startOfYear(), $acuan->copy()->endOfYear()],
        };
        $id = $request->user()->id_lembaga;

        $folder = Folder::untukLembaga($id)
            ->whereBetween('batas_pengumpulan', [$mulai->toDateString(), $akhir->toDateString()])
            ->orderBy('batas_pengumpulan')
            ->get();

        $sorotan = Folder::untukLembaga($id)
            ->whereDate('batas_pengumpulan', '>=', today())
            ->whereDoesntHave('laporan', fn($l) => $l->where('id_lembaga', $id))
            ->orderBy('batas_pengumpulan')
            ->first()?->sorotan();

        return view('ormawa.berkas.index', [
            'folder' => $folder,
            'sorotan' => $sorotan,
            'periode' => $periode,
            'acuan' => $acuan,
            'labelPeriode' => match ($periode) {
                'minggu' => $mulai->locale('id')->translatedFormat('d M') . ' – ' . $akhir->locale('id')->translatedFormat('d M Y'),
                'bulan' => $mulai->locale('id')->translatedFormat('F Y'),
                'tahun' => (string) $mulai->year,
            },
        ]);
    }

    public function show(Request $request, Folder $folder)
    {
        Gate::authorize('view', $folder);

        $laporan = Laporan::where('id_folder', $folder->id_folder)
            ->where('id_lembaga', $request->user()->id_lembaga)
            ->orderByDesc('tanggal_unggah_pertama')
            ->get();

        $folder->load('pembuat.lembaga')->setRelation('laporan', $laporan);

        return view('ormawa.berkas.show', [
            'folder' => $folder,
            'laporan' => $laporan,
            'draf' => DrafBerkas::where('id_folder', $folder->id_folder)
                ->where('id_lembaga', $request->user()->id_lembaga)
                ->latest()->get(),
            'status' => $folder->statusLembaga(),
        ]);
    }

    public function store(Request $request, Folder $folder)
    {
        Gate::authorize('view', $folder);

        $request->validate([
            'berkas' => ['required', 'array', 'max:5'],
            'berkas.*' => ['file', 'max:20480', 'mimes:pdf,docx,xlsx,pptx'],
        ], [
            'berkas.required' => 'Pilih minimal satu berkas.',
            'berkas.max' => 'Maksimal 5 berkas sekali unggah.',
            'berkas.*.file' => 'Berkas gagal diunggah.',
            'berkas.*.max' => 'Ukuran tiap berkas maksimal 20 MB.',
            'berkas.*.mimes' => 'Format berkas harus PDF, DOCX, XLSX, atau PPTX.',
        ]);

        if ($request->input('aksi') === 'draf') {
            return $this->simpanDraf($request, $folder);
        }

        $pengguna = $request->user();
        $terlambat = $folder->batas_pengumpulan->copy()->endOfDay()->isPast();
        $lembaga = $pengguna->lembaga;
        $urut = Laporan::withTrashed()
            ->where('id_folder', $folder->id_folder)
            ->where('id_lembaga', $pengguna->id_lembaga)
            ->count() + 1;

        foreach ($request->file('berkas') as $file) {
            $ukuran = $file->getSize();
            $path = NamaBerkas::simpan($file, $folder, $lembaga, $urut++);

            Laporan::create([
                'id_folder' => $folder->id_folder,
                'id_lembaga' => $pengguna->id_lembaga,
                'id_pengguna' => $pengguna->id_pengguna,
                'nama_pengunggah' => $pengguna->nama_pengguna,
                'nama_file_asli' => $file->getClientOriginalName(),
                'nama_file_server' => $path,
                'jenis_file' => pathinfo($path, PATHINFO_EXTENSION),
                'ukuran_file' => $ukuran,
                'status_unggah' => $terlambat ? 'terlambat' : 'sudah_masuk',
                'tanggal_unggah_pertama' => now(),
            ]);
        }

        LogAktivitas::catat('unggah', 'berkas', $folder->id_folder, "Mengunggah berkas ke folder {$folder->nama_folder}");
        $lembagaPengunggah = $request->user()->lembaga->nama_lembaga;

        NotifikasiPemantau::kirim(
            [$request->user()->id_lembaga],
            'Berkas baru dari ' . $lembagaPengunggah,
            "{$lembagaPengunggah} mengunggah berkas ke folder {$folder->nama_folder}.",
        );

        if ($terlambat) {
            NotifikasiPemantau::kirim(
                [$request->user()->id_lembaga],
                'Berkas terlambat dari ' . $lembagaPengunggah,
                "Folder {$folder->nama_folder} dikumpulkan setelah batas pengumpulan.",
            );
        }
        $jumlah = count($request->file('berkas'));
        NotifikasiKemahasiswaan::kirim(
            $terlambat ? 'Berkas terlambat masuk' : 'Berkas baru masuk',
            "{$pengguna->nama_lembaga} mengunggah {$jumlah} berkas ke folder {$folder->nama_folder}"
                . ($terlambat ? ' setelah batas pengumpulan.' : '.'),
            $pengguna->id_lembaga
        );

        return back()->with('sukses', count($request->file('berkas')) . ' berkas diunggah. Menunggu pemeriksaan.');
    }

    // Mengganti file yang ditolak; tanggal unggah pertama dan status tepat waktu/terlambat tetap.
    public function ulang(Request $request, Laporan $laporan)
    {
        Gate::authorize('update', $laporan);
        abort_unless(in_array($laporan->status_verifikasi, ['menunggu', 'ditolak'], true), 403, 'Berkas yang sudah diterima tidak bisa diunggah ulang.');

        $validator = Validator::make($request->all(), [
            'berkas' => ['required', 'file', 'max:20480', 'mimes:pdf,docx,xlsx,pptx'],
        ], [
            'berkas.required' => 'Pilih berkas pengganti.',
            'berkas.file' => 'Berkas gagal diunggah.',
            'berkas.max' => 'Ukuran berkas maksimal 20 MB.',
            'berkas.mimes' => 'Format berkas harus PDF, DOCX, XLSX, atau PPTX.',
        ]);

        if ($validator->fails()) {
            return back()->with('galat', $validator->errors()->first());
        }

        $file = $request->file('berkas');
        $ukuran = $file->getSize();
        $fileLama = $laporan->nama_file_server;

        Storage::delete($fileLama);

        preg_match('/_(\d{2})\.[^.]+$/', $fileLama, $m);
        $path = NamaBerkas::simpan($file, $laporan->folder, $laporan->lembaga, isset($m[1]) ? (int) $m[1] : 1);

        $laporan->update([
            'id_pengguna' => $request->user()->id_pengguna,
            'nama_pengunggah' => $request->user()->nama_pengguna,
            'nama_file_asli' => $file->getClientOriginalName(),
            'nama_file_server' => $path,
            'jenis_file' => pathinfo($path, PATHINFO_EXTENSION),
            'ukuran_file' => $ukuran,
            'status_verifikasi' => 'menunggu',
            'id_verifikator' => null,
            'catatan_verifikasi' => null,
            'tanggal_verifikasi' => null,
        ]);

        LogAktivitas::catat('unggah', 'berkas', $laporan->id_folder, "Mengunggah ulang {$laporan->nama_file_asli}");

        return back()->with('sukses', 'Berkas diunggah ulang. Menunggu pemeriksaan.');
    }

    public function unduh(Laporan $laporan)
    {
        Gate::authorize('view', $laporan);

        return Storage::download($laporan->nama_file_server, basename($laporan->nama_file_server));
    }

    private function simpanDraf(Request $request, Folder $folder)
    {
        $pengguna = $request->user();

        foreach ($request->file('berkas') as $file) {
            $ukuran = $file->getSize();
            $path = NamaBerkas::simpanDraf($file, $folder);

            DrafBerkas::create([
                'id_folder' => $folder->id_folder,
                'id_lembaga' => $pengguna->id_lembaga,
                'id_pengguna' => $pengguna->id_pengguna,
                'nama_pengunggah' => $pengguna->nama_pengguna,
                'nama_file_asli' => $file->getClientOriginalName(),
                'nama_file_server' => $path,
                'jenis_file' => pathinfo($path, PATHINFO_EXTENSION),
                'ukuran_file' => $ukuran,
            ]);
        }

        LogAktivitas::catat('draf', 'berkas', $folder->id_folder, "Menyimpan draf berkas di folder {$folder->nama_folder}");

        return back()->with('sukses', count($request->file('berkas')) . ' berkas disimpan sebagai draf. Belum dikirim ke pemeriksa.');
    }

    // Mengirim semua draf lembaga di folder ini menjadi berkas berstatus Menunggu.
    public function kirimDraf(Request $request, Folder $folder)
    {
        Gate::authorize('view', $folder);

        $pengguna = $request->user();
        $draf = DrafBerkas::where('id_folder', $folder->id_folder)
            ->where('id_lembaga', $pengguna->id_lembaga)
            ->oldest()->get();

        if ($draf->isEmpty()) {
            return back()->with('galat', 'Tidak ada draf untuk dikirim.');
        }

        $terlambat = $folder->batas_pengumpulan->copy()->endOfDay()->isPast();
        $lembaga = $pengguna->lembaga;
        $urut = Laporan::withTrashed()
            ->where('id_folder', $folder->id_folder)
            ->where('id_lembaga', $pengguna->id_lembaga)
            ->count() + 1;

        foreach ($draf as $d) {
            $path = NamaBerkas::pindahkan($d->nama_file_server, $folder, $lembaga, $urut++);

            Laporan::create([
                'id_folder' => $folder->id_folder,
                'id_lembaga' => $pengguna->id_lembaga,
                'id_pengguna' => $d->id_pengguna,
                'nama_pengunggah' => $d->nama_pengunggah,
                'nama_file_asli' => $d->nama_file_asli,
                'nama_file_server' => $path,
                'jenis_file' => pathinfo($path, PATHINFO_EXTENSION),
                'ukuran_file' => $d->ukuran_file,
                'status_unggah' => $terlambat ? 'terlambat' : 'sudah_masuk',
                'tanggal_unggah_pertama' => now(),
            ]);

            $d->delete();
        }

        LogAktivitas::catat('unggah', 'berkas', $folder->id_folder, "Mengirim {$draf->count()} draf ke folder {$folder->nama_folder}");
        $lembagaPengunggah = $request->user()->lembaga->nama_lembaga;

        NotifikasiPemantau::kirim(
            [$request->user()->id_lembaga],
            'Berkas baru dari ' . $lembagaPengunggah,
            "{$lembagaPengunggah} mengunggah berkas ke folder {$folder->nama_folder}.",
        );

        if ($terlambat) {
            NotifikasiPemantau::kirim(
                [$request->user()->id_lembaga],
                'Berkas terlambat dari ' . $lembagaPengunggah,
                "Folder {$folder->nama_folder} dikumpulkan setelah batas pengumpulan.",
            );
        }
        NotifikasiKemahasiswaan::kirim(
            $terlambat ? 'Berkas terlambat masuk' : 'Berkas baru masuk',
            "{$pengguna->nama_lembaga} mengirim {$draf->count()} berkas ke folder {$folder->nama_folder}"
                . ($terlambat ? ' setelah batas pengumpulan.' : '.'),
            $pengguna->id_lembaga
        );

        return back()->with('sukses', $draf->count() . ' draf dikirim. Menunggu pemeriksaan.');
    }

    public function hapusDraf(Request $request, DrafBerkas $draf)
    {
        abort_unless((int) $draf->id_lembaga === (int) $request->user()->id_lembaga, 403);

        Storage::delete($draf->nama_file_server);
        $draf->delete();

        return back()->with('sukses', 'Draf dihapus.');
    }
}
