<?php

namespace App\Http\Controllers\Ormawa;

use App\Http\Controllers\Controller;
use App\Models\Folder;
use App\Models\Laporan;
use App\Models\LogAktivitas;
use App\Services\NamaBerkas;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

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
            'status' => $folder->statusLembaga(),
        ]);
    }

    public function store(Request $request, Folder $folder)
    {
        Gate::authorize('view', $folder);

        $request->validate([
            'berkas' => ['required', 'array', 'max:5'],
            'berkas.*' => ['file', 'max:10240', 'mimes:pdf,docx'],
        ], [
            'berkas.required' => 'Pilih minimal satu berkas.',
            'berkas.max' => 'Maksimal 5 berkas sekali unggah.',
            'berkas.*.file' => 'Berkas gagal diunggah.',
            'berkas.*.max' => 'Ukuran tiap berkas maksimal 10 MB.',
            'berkas.*.mimes' => 'Format berkas harus PDF atau DOCX.',
        ]);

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

        return back()->with('sukses', count($request->file('berkas')) . ' berkas diunggah. Menunggu pemeriksaan BEM.');
    }

    // Mengganti file yang ditolak; tanggal unggah pertama dan status tepat waktu/terlambat tetap.
    public function ulang(Request $request, Laporan $laporan)
    {
        Gate::authorize('update', $laporan);
        abort_unless(in_array($laporan->status_verifikasi, ['menunggu', 'ditolak'], true), 403, 'Berkas yang sudah diterima tidak bisa diunggah ulang.');

        $validator = Validator::make($request->all(), [
            'berkas' => ['required', 'file', 'max:10240', 'mimes:pdf,docx'],
        ], [
            'berkas.required' => 'Pilih berkas pengganti.',
            'berkas.file' => 'Berkas gagal diunggah.',
            'berkas.max' => 'Ukuran berkas maksimal 10 MB.',
            'berkas.mimes' => 'Format berkas harus PDF atau DOCX.',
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

        return back()->with('sukses', 'Berkas diunggah ulang. Menunggu pemeriksaan BEM.');
    }

    public function unduh(Laporan $laporan)
    {
        Gate::authorize('view', $laporan);

        return Storage::download($laporan->nama_file_server, basename($laporan->nama_file_server));
    }
}