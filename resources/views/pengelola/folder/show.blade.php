@extends('layouts.app')

@section('title', $folder->nama_folder)

@section('content')
    <x-ui.page-header :judul="$folder->nama_folder"
        :sub="ucfirst($folder->jenis_berkas).' · Periode '.$folder->periode.' · Batas '.$folder->batas_pengumpulan->locale('id')->translatedFormat('d F Y')">
        <x-ui.tombol jenis="garis" :href="route($role.'.berkas.index')">Kembali</x-ui.tombol>
        @if (in_array($role, ['bem', 'dpm']))
        <x-ui.tombol ikon="bell" :href="route($role.'.pengingat.create', ['folder' => $folder->id_folder])">Kirim Pengingat</x-ui.tombol>
        @endif
    </x-ui.page-header>

    @if ($errors->has('catatan'))
        <div role="alert" class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-600">{{ $errors->first('catatan') }}</div>
    @endif

    @if ($folder->catatan)
        <div class="mb-4 rounded-xl bg-mint px-4 py-3 text-sm text-hijau"><span class="font-semibold">Catatan folder:</span> {{ $folder->catatan }}</div>
    @endif

    <div class="mb-4 grid grid-cols-4 gap-4">
        <x-ui.stat-card label="Lembaga tujuan" ikon="buildings" :nilai="$baris->count()" />
        <x-ui.stat-card label="Menunggu diperiksa" ikon="clock" :nilai="$baris->where('status', 'menunggu')->count()" />
        <x-ui.stat-card label="Diterima" ikon="check" :nilai="$baris->where('status', 'diterima')->count()" />
        <x-ui.stat-card label="Belum mengumpulkan" ikon="bell" :nilai="$baris->whereIn('status', ['belum', 'terlambat'])->count()" />
    </div>

    @foreach ($baris as $b)
        <x-ui.card class="mb-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <span class="grid size-10 place-items-center rounded-xl bg-mint text-hijau"><x-ui.icon nama="building" /></span>
                    <div>
                        <h2 class="text-base font-semibold">{{ $b['lembaga']->nama_lembaga }}</h2>
                        <p class="text-xs text-redup">{{ $b['lembaga']->jenis_lembaga }}</p>
                    </div>
                </div>
                <x-ui.badge :status="$b['status']" />
            </div>

            @if ($b['laporan']->isEmpty())
                <p class="mt-4 rounded-xl bg-latar px-4 py-3 text-sm text-redup">Belum ada berkas dari lembaga ini.</p>
            @else
                <ul class="mt-4 divide-y divide-garis/60">
                    @foreach ($b['laporan'] as $l)
                        <li class="py-4">
                            <div class="flex items-start justify-between gap-4">
                                <div class="flex items-start gap-3">
                                    <span class="grid size-9 shrink-0 place-items-center rounded-xl bg-mint text-hijau"><x-ui.icon nama="file" class="size-4" /></span>
                                    <div>
                                        <p class="text-sm font-semibold">{{ $l->nama_file_asli }}</p>
                                        <p class="text-xs text-redup">
                                            {{ strtoupper($l->jenis_file) }} · {{ \App\Services\PenyimpananBerkas::ukuranTeks($l->ukuran_file) }} ·
                                            {{ $l->nama_pengunggah }} · {{ $l->tanggal_unggah_pertama->locale('id')->translatedFormat('d M Y, H:i') }}
                                        </p>
                                    </div>
                                </div>
                                <div class="flex shrink-0 items-center gap-2">
                                    @if ($l->status_unggah === 'terlambat')<x-ui.badge status="terlambat" />@endif
                                    <x-ui.badge :status="$l->status_verifikasi" />
                                    <a href="{{ route($role.'.berkas.unduh', $l) }}" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-hijau hover:bg-mint">Unduh</a>
                                </div>
                            </div>

                            @if ($l->catatan_verifikasi)
                                <p class="mt-3 rounded-xl bg-latar px-4 py-2.5 text-sm text-redup"><span class="font-semibold text-teks">Catatan:</span> {{ $l->catatan_verifikasi }}</p>
                            @endif

                            @can('periksa', $l)
                                @if ($l->status_verifikasi === 'menunggu')
                                    <form method="POST" class="mt-3 flex items-start gap-3">
                                        @csrf
                                        <textarea name="catatan" rows="2" placeholder="Catatan (wajib jika menolak)"
                                            class="w-full rounded-xl border border-garis bg-white px-4 py-2.5 text-sm outline-none focus:border-hijau"></textarea>
                                        <x-ui.tombol type="submit" formaction="{{ route($role.'.berkas.terima', $l) }}" ikon="check">Terima</x-ui.tombol>
                                        <x-ui.tombol type="submit" jenis="bahaya" formaction="{{ route($role.'.berkas.tolak', $l) }}">Tolak</x-ui.tombol>
                                    </form>
                                @endif
                            @endcan
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-ui.card>
    @endforeach
@endsection