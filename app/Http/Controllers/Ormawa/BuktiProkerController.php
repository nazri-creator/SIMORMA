<?php

namespace App\Http\Controllers\Ormawa;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use App\Models\Proker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use App\Models\BuktiProker;
use Illuminate\Support\Facades\Storage;

class BuktiProkerController extends Controller
{
    public function store(Request $request, Proker $proker)
    {
        Gate::authorize('update', $proker);
        abort_unless(in_array($proker->status, ['berjalan', 'macet'], true), 403, 'Bukti hanya bisa diunggah saat proker berjalan.');

        $data = $request->validate([
            'jenis_bukti' => ['required', Rule::in(array_keys(Proker::SLOT_BUKTI))],
            'berkas' => ['required', 'array', 'max:10'],
            'berkas.*' => ['file', 'max:10240', 'mimes:jpg,jpeg,png,pdf,doc,docx,xls,xlsx,mp4'],
        ], [
            'jenis_bukti.required' => 'Pilih jenis bukti.',
            'berkas.required' => 'Pilih minimal satu berkas.',
            'berkas.max' => 'Maksimal 10 berkas sekali unggah.',
            'berkas.*.file' => 'Berkas gagal diunggah.',
            'berkas.*.max' => 'Ukuran tiap berkas maksimal 10 MB.',
            'berkas.*.mimes' => 'Format berkas tidak didukung.',
        ]);

        foreach ($request->file('berkas') as $file) {
            $proker->bukti()->create([
                'jenis_bukti' => $data['jenis_bukti'],
                'wajib' => Proker::SLOT_BUKTI[$data['jenis_bukti']][3],
                'nama_file_asli' => $file->getClientOriginalName(),
                'nama_file_server' => $file->store("bukti/{$proker->id_proker}"),
                'waktu_unggah' => now(),
            ]);
        }

        $proker->load('bukti');
        $proker->update(['persentase' => $proker->hitungPersentase()]);
        LogAktivitas::catat('unggah', 'berkas', $proker->id_proker, "Mengunggah bukti proker {$proker->judul_proker}");

        return back()->with('sukses', count($request->file('berkas')).' berkas diunggah. Menunggu pemeriksaan BEM.');
    }
    
        public function unduh(BuktiProker $bukti)
    {
        Gate::authorize('view', $bukti);

        return Storage::download($bukti->nama_file_server, $bukti->nama_file_asli);
    }
}