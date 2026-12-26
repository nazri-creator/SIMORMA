@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    @php $ikon = ['buildings', 'target', 'clock', 'file']; @endphp

    <div class="space-y-3 pt-3">
        <x-ui.card>
            <h1 class="text-xl font-bold">Selamat {{ $salam }}, {{ $nama }}</h1>
            <p class="text-xs text-redup">
                {{ now()->locale('id')->translatedFormat('l, d F Y') }} · {{ $semua ? 'Semua lembaga' : 'Lembaga binaan' }}
            </p>
            <x-ui.tombol ikon="chart" :href="route($role.'.laporan.index')" class="mt-3 w-full">Lihat Laporan</x-ui.tombol>
        </x-ui.card>

        <div class="grid grid-cols-2 gap-3">
            @foreach ($statistik as $i => $s)
                <x-ui.stat-card :label="$s['label']" :ikon="$ikon[$i]" :nilai="$s['nilai']" />
            @endforeach
        </div>

        <x-ui.card>
            <div class="mb-2 flex items-center justify-between">
                <h2 class="text-base font-semibold">{{ $semua ? 'Semua Lembaga' : 'Lembaga Binaan' }}</h2>
                <a href="{{ route($role.'.lembaga.index') }}" class="py-2 text-sm font-semibold text-hijau">Lihat semua</a>
            </div>
            <ul class="divide-y divide-garis/60">
                @forelse ($per_lembaga as $l)
                    <li>
                        <a href="{{ route($role.'.lembaga.show', $l['id']) }}" class="block py-3">
                            <div class="flex items-center gap-3">
                                <x-ui.avatar-lembaga :lembaga="\App\Models\Lembaga::find($l['id'])" class="size-10 text-xs" />
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold">{{ $l['nama'] }}</p>
                                    <p class="text-xs text-redup">{{ $l['jenis'] }} · {{ $l['proker'] }} proker</p>
                                </div>
                                <span class="text-sm font-semibold">{{ $l['progres'] }}%</span>
                            </div>
                            <div class="mt-2"><x-ui.progress :nilai="$l['progres']" /></div>
                            <p class="mt-1 text-xs text-redup">{{ $l['diterima'] }}/{{ $l['berkas'] }} berkas diterima · {{ $l['terlambat'] }} terlambat</p>
                        </a>
                    </li>
                @empty
                    <li class="py-6 text-center text-sm text-redup">
                        {{ $semua ? 'Belum ada lembaga aktif.' : 'Belum ada lembaga binaan. Hubungi admin.' }}
                    </li>
                @endforelse
            </ul>
        </x-ui.card>

        <x-ui.card>
            <div class="mb-2 flex items-center justify-between">
                <h2 class="text-base font-semibold">Berkas Terbaru</h2>
                <a href="{{ route($role.'.berkas.index') }}" class="py-2 text-sm font-semibold text-hijau">Lihat semua</a>
            </div>
            <ul class="divide-y divide-garis/60">
                @forelse ($terbaru as $b)
                    <li class="flex items-center gap-3 py-3">
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold">{{ $b->nama_folder }}</p>
                            <p class="truncate text-xs text-redup">
                                {{ $b->nama_lembaga }} · {{ \Illuminate\Support\Carbon::parse($b->tanggal_unggah_pertama)->locale('id')->translatedFormat('d M Y') }}
                                @if ($b->status_unggah === 'terlambat') · <span class="text-merah">Terlambat</span> @endif
                            </p>
                        </div>
                        <x-ui.badge :status="$b->status_verifikasi" />
                    </li>
                @empty
                    <li class="py-6 text-center text-sm text-redup">Belum ada berkas masuk.</li>
                @endforelse
            </ul>
        </x-ui.card>
    </div>
@endsection