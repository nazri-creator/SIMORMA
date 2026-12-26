<?php

namespace App\Http\Controllers\Ormawa;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use Illuminate\Http\Request;

class NotifikasiController extends Controller
{
    public function index(Request $request)
    {
        $request->validate(['tab' => ['nullable', 'in:pengingat,hasil']]);
        $id = $request->user()->id_pengguna;

        $notifikasi = Notifikasi::where('id_pengguna', $id)
            ->with('pengumuman')
            ->when($request->tab === 'pengingat', fn($q) => $q->whereHas(
                'pengumuman',
                fn($p) => $p->whereIn('jenis_pengumuman', ['pengingat', 'teguran_proker'])
            ))
            ->when($request->tab === 'hasil', fn($q) => $q->whereNull('id_pengumuman'))
            ->orderByDesc('created_at')->orderByDesc('id_notifikasi')
            ->paginate(15)
            ->withQueryString();
        // Yang tampil di halaman ini dianggap sudah dibaca. Label "Baru" masih terlihat sekali.
        Notifikasi::whereKey($notifikasi->getCollection()->where('sudah_dibaca', false)->modelKeys())
            ->update(['sudah_dibaca' => true]);
        return view('ormawa.notifikasi.index', [
            'notifikasi' => $notifikasi,
            'belumDibaca' => Notifikasi::where('id_pengguna', $id)->where('sudah_dibaca', false)->count(),
        ]);
    }

    public function bacaSemua(Request $request)
    {
        Notifikasi::where('id_pengguna', $request->user()->id_pengguna)
            ->where('sudah_dibaca', false)
            ->update(['sudah_dibaca' => true]);

        return back()->with('sukses', 'Semua notifikasi ditandai sudah dibaca.');
    }
}
