@extends('layouts.app')

@section('title', 'Arsip Berkas')

@section('content')
    <div class="space-y-3 pt-3">
        <div class="grid grid-cols-2 gap-3">
            <x-ui.stat-card label="Berkas aktif" ikon="file" :nilai="$ringkasan['aktif']" />
            <x-ui.stat-card label="Terhapus" ikon="clock" :nilai="$ringkasan['terhapus']" />
        </div>
        <p class="text-xs text-redup">Total penyimpanan: {{ $ringkasan['ukuran'] }}</p>

        <x-ui.card>
            <details @if (request()->hasAny(['q', 'folder', 'lembaga', 'status', 'tahun', 'tampil'])) open @endif>
                <summary class="cursor-pointer text-sm font-semibold text-hijau">Filter</summary>
                <form method="GET" class="mt-3 space-y-3">
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Nama berkas" aria-label="Cari nama file"
                        class="w-full rounded-xl border border-garis bg-white px-4 py-2.5 text-base">
                    <x-ui.select label="Folder" name="folder" kosong="Semua folder" :opsi="$daftarFolder" :value="request('folder')" />
                    <x-ui.select label="Lembaga" name="lembaga" kosong="Semua lembaga" :opsi="$daftarLembaga" :value="request('lembaga')" />
                    <x-ui.select label="Status" name="status" kosong="Semua status" :opsi="['menunggu' => 'Menunggu', 'diterima' => 'Diterima', 'ditolak' => 'Ditolak']" :value="request('status')" />
                    <x-ui.select label="Tahun" name="tahun" kosong="Semua" :opsi="$daftarTahun" :value="request('tahun')" />
                    <x-ui.select label="Tampilkan" name="tampil" :opsi="['aktif' => 'Aktif', 'terhapus' => 'Terhapus', 'semua' => 'Semua']" :value="request('tampil', 'aktif')" />
                    <x-ui.tombol type="submit" ikon="search" class="w-full">Terapkan</x-ui.tombol>
                    <x-ui.tombol jenis="garis" :href="route('admin.arsip.index')" class="w-full">Atur ulang</x-ui.tombol>
                </form>
            </details>
        </x-ui.card>

        @forelse ($folder as $f)
            @php $isi = $berkas->get($f->id_folder, collect()); @endphp
            <x-ui.card>
                <h2 class="text-base font-semibold">{{ $f->nama_folder }}</h2>
                <p class="text-xs text-redup">{{ ucfirst($f->jenis_berkas) }} · {{ $f->periode }} · {{ $isi->count() }} berkas</p>
                <ul class="mt-2 divide-y divide-garis/60">
                    @foreach ($isi as $b)
                        <li class="py-3">
                            <p class="break-all text-sm font-semibold">{{ $b->nama_file_asli }}</p>
                            <p class="text-xs text-redup">
                                {{ $b->lembaga->nama_lembaga }} · {{ $b->nama_pengunggah }} ·
                                {{ $b->tanggal_unggah_pertama->locale('id')->translatedFormat('d M Y') }} ·
                                {{ \App\Services\PenyimpananBerkas::ukuranTeks($b->ukuran_file) }}
                            </p>
                            <div class="mt-2 flex flex-wrap gap-1">
                                <x-ui.badge :status="$b->status_verifikasi" />
                                @if ($b->status_unggah === 'terlambat')<x-ui.badge status="terlambat" />@endif
                                @if ($b->trashed())<x-ui.badge status="draf">Terhapus</x-ui.badge>@endif
                            </div>
                            <div class="mt-2 flex gap-2">
                                <x-ui.tombol jenis="garis" :href="route('admin.arsip.unduh', $b)" class="flex-1">Unduh</x-ui.tombol>
                                @if ($b->trashed())
                                    <form method="POST" action="{{ route('admin.arsip.pulihkan', $b) }}" class="flex-1" onsubmit="return confirm('Pulihkan berkas ini?')">
                                        @csrf
                                        <x-ui.tombol type="submit" class="w-full">Pulihkan</x-ui.tombol>
                                    </form>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            </x-ui.card>
        @empty
            <x-ui.empty ikon="folder" judul="Belum ada berkas" sub="Berkas yang diunggah akan tersimpan di sini." />
        @endforelse

        {{ $folder->links() }}
    </div>
@endsection