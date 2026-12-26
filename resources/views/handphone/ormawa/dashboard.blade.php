@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <div class="space-y-4 pt-4">
        <div>
            <h1 class="text-xl font-bold">{{ $sapaan }}</h1>
            <p class="text-sm text-redup">{{ $tanggal }}</p>
        </div>

        <x-ui.tombol ikon="upload" :href="url('ormawa/berkas')" class="w-full">Upload Berkas</x-ui.tombol>

        @if ($sorotan)
            <x-ui.hero-card :href="url('ormawa/berkas')" :judul="$sorotan['judul']" :status="$sorotan['status']"
                :baris="$sorotan['baris']" :besar="$sorotan['besar']" :kecil="$sorotan['kecil']" :persen="$sorotan['persen']" />
        @endif

        <div class="grid grid-cols-2 gap-3">
            @foreach ($statistik as $s)
                <x-ui.stat-card :label="$s['label']" :ikon="$s['ikon']" :nilai="$s['nilai']" :delta="$s['delta']" :naik="$s['naik']" />
            @endforeach
            @foreach ($insight as $i)
                <x-ui.insight :href="url('ormawa/berkas')" :label="$i['label']" :nilai="$i['nilai']" :catatan="$i['catatan']" :warna="$i['warna']" />
            @endforeach
        </div>

        <x-ui.card>
            <h2 class="mb-3 text-base font-semibold">Status Proker</h2>
            @forelse ($status_proker['label'] as $i => $nama)
                <div class="flex items-center gap-2 py-1.5 text-sm">
                    <span class="size-2.5 rounded-full" style="background: {{ $status_proker['warna'][$i] }}"></span>
                    <span class="flex-1">{{ $nama }}</span>
                    <span class="font-semibold">{{ $status_proker['data'][$i] }}</span>
                </div>
            @empty
                <p class="text-sm text-redup">Belum ada proker.</p>
            @endforelse
        </x-ui.card>

        <x-ui.card>
            <div class="mb-2 flex items-center justify-between">
                <h2 class="text-base font-semibold">Berkas Terbaru</h2>
                <a href="{{ url('ormawa/berkas') }}" class="py-2 text-sm font-semibold text-hijau">Lihat semua</a>
            </div>
            <ul class="divide-y divide-garis/60">
                @forelse ($berkas_terbaru as $b)
                    <li class="flex items-center gap-3 py-3">
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold">{{ $b['nama'] }}</p>
                            <p class="truncate text-xs text-redup">{{ $b['folder'] }} · {{ $b['tanggal'] }}</p>
                        </div>
                        <x-ui.badge :status="$b['status']" />
                    </li>
                @empty
                    <li class="py-6 text-center text-sm text-redup">Belum ada berkas diunggah.</li>
                @endforelse
            </ul>
        </x-ui.card>
    </div>
@endsection