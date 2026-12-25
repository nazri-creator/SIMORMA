@extends('layouts.app')

@section('title', 'Jadwal')

@section('content')
    <x-ui.page-header judul="Jadwal" sub="Batas pengumpulan folder yang Anda buat dan yang ditujukan ke lembaga Anda">
        <x-ui.tombol jenis="garis" :href="route($role.'.jadwal.index', ['bulan' => $sebelumnya])">‹</x-ui.tombol>
        <span class="px-2 text-sm font-semibold">{{ $bulanLabel }}</span>
        <x-ui.tombol jenis="garis" :href="route($role.'.jadwal.index', ['bulan' => $berikutnya])">›</x-ui.tombol>
    </x-ui.page-header>

    <div class="max-w-3xl space-y-4">
        @forelse ($acara as $tanggal => $daftar)
            <x-ui.card>
                <h2 class="text-sm font-semibold text-redup">{{ \Illuminate\Support\Carbon::parse($tanggal)->locale('id')->translatedFormat('l, d F Y') }}</h2>
                <ul class="mt-2 divide-y divide-garis/60">
                    @foreach ($daftar as $a)
                        <li>
                            <a href="{{ $a['tipe'] === 'dibuat' ? route($role.'.berkas.folder', $a['id_folder']) : route($role.'.saya.show', $a['id_folder']) }}"
                                class="flex items-center gap-4 py-3 hover:bg-mint/40">
                                <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-mint text-hijau"><x-ui.icon nama="folder" class="size-5" /></span>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold">{{ $a['judul'] }}</p>
                                    <p class="truncate text-xs text-redup">{{ $a['tipe'] === 'dibuat' ? 'Folder Anda' : 'Untuk lembaga Anda' }} · {{ $a['ringkas'] }}</p>
                                </div>
                                <x-ui.badge :status="$a['status']" />
                            </a>
                        </li>
                    @endforeach
                </ul>
            </x-ui.card>
        @empty
            <x-ui.empty judul="Tidak ada jadwal" sub="Belum ada batas pengumpulan pada bulan ini." ikon="calendar" />
        @endforelse
    </div>
@endsection