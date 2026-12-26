@extends('layouts.app')

@section('title', $lembaga->nama_lembaga)

@section('content')
    @php $ruteProker = in_array($role, ['bem', 'dpm']) ? $role.'.pantau.proker.show' : $role.'.proker.show'; @endphp

    <div class="space-y-3 pt-3">
        <a href="{{ route($role.'.lembaga.index') }}" class="inline-block py-2 text-sm font-semibold text-hijau">← Kembali</a>

        <x-ui.card>
            <div class="flex items-center gap-3">
                <x-ui.avatar-lembaga :lembaga="$lembaga" class="size-14 text-lg" />
                <div class="min-w-0 flex-1">
                    <p class="break-words text-base font-semibold">{{ $lembaga->nama_lembaga }}</p>
                    <p class="text-xs text-redup">{{ $lembaga->jenis_lembaga }} · {{ $ringkas['terlambat'] }} berkas terlambat</p>
                </div>
                <x-ui.badge :status="$lembaga->status_aktif ? 'aktif' : 'nonaktif'" />
            </div>
            <p class="mt-4 text-3xl font-bold">{{ $ringkas['progres'] }}%</p>
            <p class="mb-2 text-xs text-redup">Rata-rata progres proker</p>
            <x-ui.progress :nilai="$ringkas['progres']" />
        </x-ui.card>

        <div class="grid grid-cols-2 gap-3">
            <x-ui.stat-card label="Proker" ikon="target" :nilai="$ringkas['proker']" />
            <x-ui.stat-card label="Proker selesai" ikon="check" :nilai="$ringkas['selesai']" />
            <x-ui.stat-card label="Berkas" ikon="file" :nilai="$ringkas['berkas']" />
            <x-ui.stat-card label="Menunggu periksa" ikon="clock" :nilai="$ringkas['menunggu']" />
        </div>

        <x-ui.card>
            <h2 class="text-base font-semibold">Proker Terbaru</h2>
            <ul class="mt-2 divide-y divide-garis/60">
                @forelse ($proker as $p)
                    <li>
                        <a href="{{ route($ruteProker, $p) }}" class="flex items-start gap-3 py-3">
                            <div class="min-w-0 flex-1">
                                <p class="break-words text-sm font-semibold">{{ $p->judul_proker }}</p>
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
                    <li class="py-3">
                        <p class="break-all text-sm font-semibold">{{ $b->nama_file_asli }}</p>
                        <p class="text-xs text-redup">{{ $b->folder?->nama_folder }} · {{ $b->tanggal_unggah_pertama->locale('id')->translatedFormat('d M Y') }}</p>
                        <div class="mt-1 flex items-center justify-between">
                            <x-ui.badge :status="$b->status_verifikasi" />
                            <a href="{{ route($role.'.berkas.unduh', $b) }}" class="px-3 py-2 text-sm font-semibold text-hijau">Unduh</a>
                        </div>
                    </li>
                @empty
                    <li class="py-6 text-center text-sm text-redup">Belum ada berkas.</li>
                @endforelse
            </ul>
        </x-ui.card>
    </div>
@endsection