@extends('layouts.app')

@section('title', 'Pencarian')

@section('content')
    @php $peran = auth()->user()->peran; @endphp

    <x-ui.page-header judul="Pencarian" :sub="$q === '' ? 'Ketik kata kunci di kotak cari' : 'Hasil untuk “' . $q . '”'" />

    @if ($lembaga->isEmpty() && $proker->isEmpty() && $berkas->isEmpty())
        <x-ui.empty ikon="search" judul="{{ $q === '' ? 'Belum ada kata kunci' : 'Tidak ditemukan' }}"
            sub="Cari berdasarkan nama lembaga, judul proker, atau nama berkas." />
    @endif

    @if ($lembaga->isNotEmpty())
        <x-ui.card class="mb-4">
            <h2 class="text-base font-semibold">Lembaga</h2>
            <ul class="divide-y divide-garis/60">
                @foreach ($lembaga as $l)
                    <li>
                        <a href="{{ $peran === 'admin' ? route('admin.ormawa.edit', $l) : route($peran . '.lembaga.show', $l->id_lembaga) }}"
                            class="flex justify-between gap-4 py-3 text-sm hover:text-hijau">
                            <span class="font-semibold">{{ $l->nama_lembaga }}</span>
                            <span class="text-redup">{{ $l->jenis_lembaga }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </x-ui.card>
    @endif

    @if ($proker->isNotEmpty())
        <x-ui.card class="mb-4">
            <h2 class="text-base font-semibold">Proker</h2>
            <ul class="divide-y divide-garis/60">
                @foreach ($proker as $p)
                    @php
                        $pantau = in_array($peran, ['bem', 'dpm']) && (int) $p->id_lembaga !== (int) auth()->user()->id_lembaga;
                    @endphp
                    <li>
                        <a href="{{ route($peran . ($pantau ? '.pantau.proker.show' : '.proker.show'), $p->id_proker) }}"
                            class="flex justify-between gap-4 py-3 text-sm hover:text-hijau">
                            <span class="min-w-0 truncate font-semibold">{{ $p->judul_proker }}</span>
                            <span class="shrink-0 text-redup">{{ $p->lembaga?->nama_lembaga }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </x-ui.card>
    @endif

    @if ($berkas->isNotEmpty())
        <x-ui.card>
            <h2 class="text-base font-semibold">Berkas <span class="text-xs font-normal text-redup">(klik untuk unduh)</span></h2>
            <ul class="divide-y divide-garis/60">
                @foreach ($berkas as $b)
                    <li>
                        <a href="{{ route($peran === 'admin' ? 'admin.arsip.unduh' : $peran . '.berkas.unduh', $b->id_laporan) }}"
                            class="flex justify-between gap-4 py-3 text-sm hover:text-hijau">
                            <span class="min-w-0 truncate font-semibold">{{ $b->nama_file_asli }}</span>
                            <span class="shrink-0 text-redup">{{ $b->lembaga?->nama_lembaga }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </x-ui.card>
    @endif
@endsection