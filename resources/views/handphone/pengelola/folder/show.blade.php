@extends('layouts.app')

@section('title', $folder->nama_folder)

@section('content')
    <div class="space-y-3 pt-3">
        <a href="{{ route($role.'.berkas.index') }}" class="inline-block py-2 text-sm font-semibold text-hijau">← Kembali</a>
        <p class="text-sm text-redup">{{ ucfirst($folder->jenis_berkas) }} · Periode {{ $folder->periode }} · Batas {{ $folder->batas_pengumpulan->locale('id')->translatedFormat('d F Y') }}</p>

        <x-ui.tombol ikon="bell" :href="route($role.'.pengingat.create', ['folder' => $folder->id_folder])" class="w-full">Kirim Pengingat</x-ui.tombol>

        @error('catatan')
            <p role="alert" class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-600">{{ $message }}</p>
        @enderror

        @if ($folder->catatan)
            <p class="rounded-xl bg-mint px-4 py-3 text-sm text-hijau"><span class="font-semibold">Catatan folder:</span> {{ $folder->catatan }}</p>
        @endif

        <div class="grid grid-cols-2 gap-3">
            <x-ui.stat-card label="Lembaga tujuan" ikon="buildings" :nilai="$baris->count()" />
            <x-ui.stat-card label="Menunggu diperiksa" ikon="clock" :nilai="$baris->where('status', 'menunggu')->count()" />
            <x-ui.stat-card label="Diterima" ikon="check" :nilai="$baris->where('status', 'diterima')->count()" />
            <x-ui.stat-card label="Belum mengumpulkan" ikon="bell" :nilai="$baris->whereIn('status', ['belum', 'terlambat'])->count()" />
        </div>

        @foreach ($baris as $b)
            <x-ui.card>
                <div class="flex items-start gap-3">
                    <div class="min-w-0 flex-1">
                        <h2 class="break-words text-base font-semibold">{{ $b['lembaga']->nama_lembaga }}</h2>
                        <p class="text-xs text-redup">{{ $b['lembaga']->jenis_lembaga }}</p>
                    </div>
                    <x-ui.badge :status="$b['status']" />
                </div>

                <ul class="mt-3 divide-y divide-garis/60">
                    @forelse ($b['laporan'] as $l)
                        <li class="space-y-2 py-3">
                            <p class="break-all text-sm font-semibold">{{ $l->nama_file_asli }}</p>
                            <p class="text-xs text-redup">
                                {{ strtoupper($l->jenis_file) }} · {{ \App\Services\PenyimpananBerkas::ukuranTeks($l->ukuran_file) }} ·
                                {{ $l->nama_pengunggah }} · {{ $l->tanggal_unggah_pertama->locale('id')->translatedFormat('d M Y, H:i') }}
                            </p>
                            <div class="flex flex-wrap items-center gap-2">
                                @if ($l->status_unggah === 'terlambat')<x-ui.badge status="terlambat" />@endif
                                <x-ui.badge :status="$l->status_verifikasi" />
                                <a href="{{ route($role.'.berkas.unduh', $l) }}" class="ml-auto px-3 py-2 text-sm font-semibold text-hijau">Unduh</a>
                            </div>

                            @if ($l->catatan_verifikasi)
                                <p class="rounded-xl bg-latar px-3 py-2 text-sm text-redup"><span class="font-semibold text-teks">Catatan:</span> {{ $l->catatan_verifikasi }}</p>
                            @endif

                            @can('periksa', $l)
                                @if ($l->status_verifikasi === 'menunggu')
                                    <form method="POST" class="space-y-2">
                                        @csrf
                                        <textarea name="catatan" rows="2" placeholder="Catatan (wajib jika menolak)" aria-label="Catatan"
                                            class="w-full rounded-xl border border-garis bg-white px-3 py-2 text-sm outline-none focus:border-hijau"></textarea>
                                        <div class="grid grid-cols-2 gap-2">
                                            <x-ui.tombol type="submit" formaction="{{ route($role.'.berkas.terima', $l) }}" ikon="check">Terima</x-ui.tombol>
                                            <x-ui.tombol type="submit" jenis="bahaya" formaction="{{ route($role.'.berkas.tolak', $l) }}">Tolak</x-ui.tombol>
                                        </div>
                                    </form>
                                @endif
                            @endcan
                        </li>
                    @empty
                        <li class="py-3 text-sm text-redup">Belum ada berkas dari lembaga ini.</li>
                    @endforelse
                </ul>
            </x-ui.card>
        @endforeach
    </div>
@endsection