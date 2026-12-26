@extends('layouts.app')

@section('title', $lembaga->nama_lembaga)

@section('content')
    @php
        $ruteProker = in_array($role, ['bem', 'dpm']) ? $role.'.pantau.proker.show' : $role.'.proker.show';
    @endphp

    <x-ui.page-header :judul="$lembaga->nama_lembaga" :sub="$lembaga->jenis_lembaga">
        <x-ui.badge :status="$lembaga->status_aktif ? 'aktif' : 'nonaktif'" />
        <x-ui.tombol jenis="garis" :href="route($role.'.lembaga.index')">Kembali</x-ui.tombol>
    </x-ui.page-header>

    <div class="mb-4 grid grid-cols-4 gap-4">
        <x-ui.stat-card label="Proker" ikon="target" :nilai="$ringkas['proker']" />
        <x-ui.stat-card label="Proker selesai" ikon="check" :nilai="$ringkas['selesai']" />
        <x-ui.stat-card label="Berkas" ikon="file" :nilai="$ringkas['berkas']" />
        <x-ui.stat-card label="Menunggu periksa" ikon="clock" :nilai="$ringkas['menunggu']" />
    </div>

    <div class="grid grid-cols-12 items-start gap-4">
        <x-ui.card class="col-span-5">
            <h2 class="text-base font-semibold">Ringkasan</h2>
            <x-ui.avatar-lembaga :lembaga="$lembaga" class="mb-4 size-20 text-2xl" />
            <p class="mt-2 text-3xl font-bold">{{ $ringkas['progres'] }}%</p>
            <p class="text-xs text-redup">Rata-rata progres proker</p>
            <div class="mt-3"><x-ui.progress :nilai="$ringkas['progres']" /></div>
            <dl class="mt-4 divide-y divide-garis/60 text-sm">
                <div class="flex justify-between py-2.5"><dt class="text-redup">Jenis</dt><dd class="font-medium">{{ $lembaga->jenis_lembaga }}</dd></div>
                <div class="flex justify-between py-2.5"><dt class="text-redup">Berkas terlambat</dt><dd class="font-medium">{{ $ringkas['terlambat'] }}</dd></div>
            </dl>
        </x-ui.card>

        <div class="col-span-7 space-y-4">
            <x-ui.card>
                <h2 class="text-base font-semibold">Proker Terbaru</h2>
                <ul class="mt-2 divide-y divide-garis/60">
                    @forelse ($proker as $p)
                        <li>
                            <a href="{{ route($ruteProker, $p) }}" class="flex items-center gap-4 py-3 hover:bg-mint/40">
                                <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-mint text-hijau"><x-ui.icon nama="target" class="size-5" /></span>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold">{{ $p->judul_proker }}</p>
                                    <p class="text-xs text-redup">{{ $p->tanggal_pelaksanaan->locale('id')->translatedFormat('d M Y') }} · {{ $p->persentase }}%</p>
                                </div>
                                <x-ui.badge :status="$p->status">{{ \App\Models\Proker::STATUS[$p->status] }}</x-ui.badge>
                            </a>
                        </li>
                    @empty
                        <li class="py-6 text-center text-sm text-redup">Belum ada proker.</li>
                    @endforelse
                </ul>
            </x-ui.card>

            <x-ui.card>
                <h2 class="text-base font-semibold">Berkas Terbaru</h2>
                <ul class="mt-2 divide-y divide-garis/60">
                    @forelse ($berkas as $b)
                        <li class="flex items-center gap-4 py-3">
                            <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-mint text-hijau"><x-ui.icon nama="file" class="size-5" /></span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-semibold">{{ $b->nama_file_asli }}</p>
                                <p class="truncate text-xs text-redup">{{ $b->folder?->nama_folder }} · {{ $b->tanggal_unggah_pertama->locale('id')->translatedFormat('d M Y') }}</p>
                            </div>
                            <x-ui.badge :status="$b->status_verifikasi" />
                            <a href="{{ route($role.'.berkas.unduh', $b) }}" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-hijau hover:bg-mint">Unduh</a>
                        </li>
                    @empty
                        <li class="py-6 text-center text-sm text-redup">Belum ada berkas.</li>
                    @endforelse
                </ul>
            </x-ui.card>
        </div>
    </div>
@endsection