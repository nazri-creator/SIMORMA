@extends('layouts.app')

@section('title', 'Arsip Berkas')

@section('content')
    <x-ui.page-header judul="Arsip Berkas" sub="Cadangan seluruh berkas Ormawa, BEM, dan DPM. Berkas yang terhapus dapat dipulihkan." />

    <div class="mb-4 grid grid-cols-3 gap-4">
        <x-ui.stat-card label="Berkas aktif" ikon="file" :nilai="$ringkasan['aktif']" />
        <x-ui.stat-card label="Terhapus (bisa dipulihkan)" ikon="clock" :nilai="$ringkasan['terhapus']" />
        <x-ui.stat-card label="Total penyimpanan" ikon="folder" :nilai="$ringkasan['ukuran']" />
    </div>

    <x-ui.card class="mb-4">
        <form method="GET" class="grid grid-cols-12 items-end gap-3">
            <div class="col-span-3">
                <label for="q" class="mb-1.5 block text-sm font-medium text-redup">Cari nama file</label>
                <input id="q" name="q" value="{{ request('q') }}" placeholder="Nama berkas"
                    class="w-full rounded-xl border border-garis bg-white px-4 py-3 text-sm outline-none focus:border-hijau">
            </div>
            <div class="col-span-2"><x-ui.select label="Folder" name="folder" kosong="Semua folder" :opsi="$daftarFolder" :value="request('folder')" /></div>
            <div class="col-span-2"><x-ui.select label="Lembaga" name="lembaga" kosong="Semua lembaga" :opsi="$daftarLembaga" :value="request('lembaga')" /></div>
            <div class="col-span-2"><x-ui.select label="Status" name="status" kosong="Semua status" :opsi="['menunggu' => 'Menunggu', 'diterima' => 'Diterima', 'ditolak' => 'Ditolak']" :value="request('status')" /></div>
            <div class="col-span-1"><x-ui.select label="Tahun" name="tahun" kosong="Semua" :opsi="$daftarTahun" :value="request('tahun')" /></div>
            <div class="col-span-2"><x-ui.select label="Tampilkan" name="tampil" :opsi="['aktif' => 'Aktif', 'terhapus' => 'Terhapus', 'semua' => 'Semua']" :value="request('tampil', 'aktif')" /></div>
            <div class="col-span-12 flex gap-3">
                <x-ui.tombol type="submit" ikon="search">Terapkan</x-ui.tombol>
                <x-ui.tombol jenis="garis" :href="route('admin.arsip.index')">Atur ulang</x-ui.tombol>
            </div>
        </form>
    </x-ui.card>

    @forelse ($folder as $f)
        @php $isi = $berkas->get($f->id_folder, collect()); @endphp

        <x-ui.card class="mb-4">
            <div class="mb-4 flex items-start justify-between">
                <div>
                    <h2 class="text-base font-semibold">{{ $f->nama_folder }}</h2>
                    <p class="text-sm text-redup">
                        {{ ucfirst($f->jenis_berkas) }} · Periode {{ $f->periode }} ·
                        Batas {{ $f->batas_pengumpulan->locale('id')->translatedFormat('d M Y') }}
                    </p>
                </div>
                <x-ui.badge status="selesai">{{ $isi->count() }} berkas</x-ui.badge>
            </div>

            <table class="w-full text-left text-sm">
                <thead class="bg-latar text-redup">
                    <tr>
                        <th class="rounded-l-xl px-4 py-2.5 font-medium">Lembaga</th>
                        <th class="px-4 py-2.5 font-medium">Berkas</th>
                        <th class="px-4 py-2.5 font-medium">Pengunggah</th>
                        <th class="px-4 py-2.5 font-medium">Tanggal unggah</th>
                        <th class="px-4 py-2.5 font-medium">Status</th>
                        <th class="rounded-r-xl px-4 py-2.5 text-right font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-garis/60">
                    @foreach ($isi as $b)
                        <tr @class(['opacity-70' => $b->trashed()])>
                            <td class="px-4 py-3 font-medium">{{ $b->lembaga->nama_lembaga }}</td>
                            <td class="px-4 py-3">
                                <span class="flex items-center gap-3">
                                    <span class="grid size-9 place-items-center rounded-xl bg-mint text-hijau"><x-ui.icon nama="file" class="size-4" /></span>
                                    <span>
                                        <span class="block font-semibold">{{ $b->nama_file_asli }}</span>
                                        <span class="block text-xs text-redup">{{ strtoupper($b->jenis_file) }} · {{ \Illuminate\Support\Number::fileSize($b->ukuran_file, 1) }}</span>
                                    </span>
                                </span>
                            </td>
                            <td class="px-4 py-3 text-redup">{{ $b->nama_pengunggah }}</td>
                            <td class="px-4 py-3 text-redup">{{ $b->tanggal_unggah_pertama->locale('id')->translatedFormat('d M Y') }}</td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap gap-1">
                                    <x-ui.badge :status="$b->status_verifikasi" />
                                    @if ($b->status_unggah === 'terlambat')<x-ui.badge status="terlambat" />@endif
                                    @if ($b->trashed())<x-ui.badge status="draf">Terhapus</x-ui.badge>@endif
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('admin.arsip.unduh', $b) }}" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-hijau hover:bg-mint">Unduh</a>
                                    @if ($b->trashed())
                                        <form method="POST" action="{{ route('admin.arsip.pulihkan', $b) }}" onsubmit="return confirm('Pulihkan berkas ini?')">
                                            @csrf
                                            <button type="submit" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-hijau hover:bg-mint">Pulihkan</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </x-ui.card>
    @empty
        <x-ui.empty judul="Belum ada berkas" sub="Berkas yang diunggah Ormawa, BEM, dan DPM akan tersimpan di sini sebagai arsip." ikon="folder" />
    @endforelse

    <div class="mt-4">{{ $folder->links() }}</div>
@endsection