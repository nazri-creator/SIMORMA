@extends('layouts.app')

@section('title', 'Notifikasi')

@section('content')
    <x-ui.page-header judul="Notifikasi" sub="Pengingat dan hasil pemeriksaan">
        @if ($belumDibaca)
            <form method="POST" action="{{ route(auth()->user()->peran . '.notifikasi.baca') }}">
                @csrf
                <x-ui.tombol type="submit" jenis="garis" ikon="check">Tandai semua dibaca</x-ui.tombol>
            </form>
        @endif
    </x-ui.page-header>

    <x-ui.card class="mb-4">
        <div class="flex gap-2">
            @foreach (['' => 'Semua', 'pengingat' => 'Pengingat', 'hasil' => 'Hasil'] as $nilai => $label)
                <a href="{{ request()->fullUrlWithQuery(['tab' => $nilai ?: null, 'page' => null]) }}" @class([
                    'rounded-full border px-4 py-1.5 text-xs font-semibold transition-colors',
                    'border-hijau bg-mint text-hijau' => request('tab', '') === $nilai,
                    'border-garis bg-white text-redup hover:bg-mint' => request('tab', '') !== $nilai,
                ])>{{ $label }}</a>
            @endforeach
        </div>
    </x-ui.card>

    <x-ui.card>
        <ul class="divide-y divide-garis/60">
            @forelse ($notifikasi as $n)
                @php
                    $ikon = match (true) {
                        $n->id_pengumuman === null => 'check',
                        in_array($n->pengumuman?->jenis_pengumuman, ['pengingat', 'teguran_proker'], true) => 'bell',
                        default => 'chat',
                    };
                @endphp
                <li class="flex items-center gap-4 py-3">
                    <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-mint text-hijau"><x-ui.icon
                            :nama="$ikon" class="size-5" /></span>
                    <div class="min-w-0 flex-1">
                        <p @class(['truncate text-sm', 'font-bold' => !$n->sudah_dibaca, 'font-semibold' => $n->sudah_dibaca])>
                            {{ $n->judul }}</p>
                        <p class="truncate text-sm text-redup">{{ $n->isi }}</p>
                    </div>
                    <div class="text-right">
                        @unless ($n->sudah_dibaca)<x-ui.badge status="ditolak">Baru</x-ui.badge>@endunless
                        <p class="mt-1 text-xs text-redup">{{ $n->created_at->locale('id')->diffForHumans() }}</p>
                    </div>
                </li>
            @empty
                <li class="py-12 text-center text-sm text-redup">Belum ada notifikasi.</li>
            @endforelse
        </ul>

        <div class="mt-4">{{ $notifikasi->links() }}</div>
    </x-ui.card>
@endsection