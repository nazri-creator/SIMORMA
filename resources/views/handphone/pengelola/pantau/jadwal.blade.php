@extends('layouts.app')

@section('title', 'Jadwal')

@section('content')
    <div class="space-y-3 pt-3">
        <div class="flex items-center gap-2">
            <x-ui.tombol jenis="garis" :href="route($role.'.jadwal.index', ['bulan' => $sebelumnya])" aria-label="Bulan sebelumnya">‹</x-ui.tombol>
            <span class="flex-1 text-center text-sm font-semibold">{{ $bulanLabel }}</span>
            <x-ui.tombol jenis="garis" :href="route($role.'.jadwal.index', ['bulan' => $berikutnya])" aria-label="Bulan berikutnya">›</x-ui.tombol>
        </div>

        @forelse ($acara as $tanggal => $daftar)
            <x-ui.card>
                <h2 class="text-sm font-semibold text-redup">{{ \Illuminate\Support\Carbon::parse($tanggal)->locale('id')->translatedFormat('l, d F Y') }}</h2>
                <ul class="mt-2 divide-y divide-garis/60">
                    @foreach ($daftar as $a)
                        <li>
                            <a href="{{ $a['tipe'] === 'dibuat' ? route($role.'.berkas.folder', $a['id_folder']) : route($role.'.saya.show', $a['id_folder']) }}"
                                class="flex items-start gap-3 py-3">
                                <div class="min-w-0 flex-1">
                                    <p class="break-words text-sm font-semibold">{{ $a['judul'] }}</p>
                                    <p class="text-xs text-redup">{{ $a['tipe'] === 'dibuat' ? 'Folder Anda' : 'Untuk lembaga Anda' }} · {{ $a['ringkas'] }}</p>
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