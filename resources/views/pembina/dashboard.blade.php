@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    @php $ikon = ['buildings', 'target', 'clock', 'file']; @endphp

    <div class="grid grid-cols-12 gap-4">
        <x-ui.card class="col-span-12 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold">Selamat {{ $salam }}, {{ $nama }}</h1>
                <p class="mt-1 text-sm text-redup">
                    {{ now()->locale('id')->translatedFormat('l, d F Y') }} · {{ $semua ? 'Semua lembaga' : 'Lembaga binaan' }}
                </p>
            </div>
            <x-ui.tombol ikon="chart" :href="route($role.'.laporan.index')">Lihat Laporan</x-ui.tombol>
        </x-ui.card>

        <div class="col-span-12 grid grid-cols-4 gap-4">
            @foreach ($statistik as $i => $s)
                <x-ui.stat-card :label="$s['label']" :ikon="$ikon[$i]" :nilai="$s['nilai']" />
            @endforeach
        </div>
        
        @include('pembina._grafik')
        <x-ui.card class="col-span-7">
            <div class="mb-3 flex items-center justify-between">
                <h2 class="text-base font-semibold">{{ $semua ? 'Semua Lembaga' : 'Lembaga Binaan' }}</h2>
                <a href="{{ route($role.'.lembaga.index') }}" class="text-sm font-semibold text-hijau hover:underline">Lihat semua</a>
            </div>
            <table class="w-full text-left text-sm">
                <thead class="bg-latar text-redup">
                    <tr>
                        <th class="rounded-l-xl px-4 py-2.5 font-medium">Lembaga</th>
                        <th class="px-4 py-2.5 font-medium">Proker</th>
                        <th class="px-4 py-2.5 font-medium">Progres</th>
                        <th class="px-4 py-2.5 font-medium">Diterima</th>
                        <th class="rounded-r-xl px-4 py-2.5 font-medium">Terlambat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-garis/60">
                    @forelse ($per_lembaga as $l)
                        <tr>
                            <td class="px-4 py-3">
                                <a href="{{ route($role.'.lembaga.show', $l['id']) }}" class="font-semibold hover:text-hijau">{{ $l['nama'] }}</a>
                                <div><x-ui.badge status="selesai">{{ $l['jenis'] }}</x-ui.badge></div>
                            </td>
                            <td class="px-4 py-3">{{ $l['proker'] }}</td>
                            <td class="w-36 px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <div class="flex-1"><x-ui.progress :nilai="$l['progres']" /></div>
                                    <span class="w-9 text-right text-xs font-semibold">{{ $l['progres'] }}%</span>
                                </div>
                            </td>
                            <td class="px-4 py-3">{{ $l['diterima'] }}/{{ $l['berkas'] }}</td>
                            <td class="px-4 py-3">{{ $l['terlambat'] }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-redup">
                                {{ $semua ? 'Belum ada lembaga aktif.' : 'Belum ada lembaga binaan. Hubungi admin.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </x-ui.card>

        <x-ui.card class="col-span-5">
            <div class="mb-3 flex items-center justify-between">
                <h2 class="text-base font-semibold">Berkas Terbaru</h2>
                <a href="{{ route($role.'.berkas.index') }}" class="text-sm font-semibold text-hijau hover:underline">Lihat semua</a>
            </div>
            <ul class="divide-y divide-garis/60">
                @forelse ($terbaru as $b)
                    <li class="flex items-center gap-3 py-3">
                        <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-mint text-hijau"><x-ui.icon nama="file" class="size-5" /></span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold">{{ $b->nama_folder }}</p>
                            <p class="truncate text-xs text-redup">
                                {{ $b->nama_lembaga }} · {{ \Illuminate\Support\Carbon::parse($b->tanggal_unggah_pertama)->locale('id')->translatedFormat('d M Y') }}
                            </p>
                        </div>
                        @if ($b->status_unggah === 'terlambat')<x-ui.badge status="terlambat" />@endif
                        <x-ui.badge :status="$b->status_verifikasi" />
                    </li>
                @empty
                    <li class="py-8 text-center text-sm text-redup">Belum ada berkas masuk.</li>
                @endforelse
            </ul>
        </x-ui.card>
    </div>
@endsection