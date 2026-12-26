@extends('layouts.app')

@section('title', 'Notifikasi')

@section('content')
    <div class="space-y-3 pt-3">
        @if ($belumDibaca)
            <form method="POST" action="{{ route(auth()->user()->peran.'.notifikasi.baca') }}">
                @csrf
                <x-ui.tombol type="submit" jenis="garis" ikon="check" class="w-full">Tandai semua dibaca</x-ui.tombol>
            </form>
        @endif

        <div class="flex gap-2 overflow-x-auto">
            @foreach (['' => 'Semua', 'pengingat' => 'Pengingat', 'hasil' => 'Hasil'] as $nilai => $label)
                <a href="{{ request()->fullUrlWithQuery(['tab' => $nilai ?: null, 'page' => null]) }}" @class([
                    'shrink-0 rounded-full border px-4 py-2 text-xs font-semibold',
                    'border-hijau bg-mint text-hijau' => request('tab', '') === $nilai,
                    'border-garis bg-white text-redup' => request('tab', '') !== $nilai,
                ])>{{ $label }}</a>
            @endforeach
        </div>

        @forelse ($notifikasi as $n)
            @php
                $ikon = match (true) {
                    $n->id_pengumuman === null => 'check',
                    in_array($n->pengumuman?->jenis_pengumuman, ['pengingat', 'teguran_proker'], true) => 'bell',
                    default => 'chat',
                };
            @endphp
            <x-ui.card>
                <div class="flex items-start gap-3">
                    <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-mint text-hijau"><x-ui.icon :nama="$ikon" class="size-5" /></span>
                    <div class="min-w-0 flex-1">
                        <p @class(['break-words text-sm', 'font-bold' => ! $n->sudah_dibaca, 'font-semibold' => $n->sudah_dibaca])>{{ $n->judul }}</p>
                        <p class="mt-1 break-words text-sm text-redup">{{ $n->isi }}</p>
                        <div class="mt-2 flex items-center gap-2">
                            @unless ($n->sudah_dibaca)<x-ui.badge status="ditolak">Baru</x-ui.badge>@endunless
                            <span class="text-xs text-redup">{{ $n->created_at->locale('id')->diffForHumans() }}</span>
                        </div>
                    </div>
                </div>
            </x-ui.card>
        @empty
            <x-ui.empty ikon="bell" judul="Belum ada notifikasi" />
        @endforelse

        {{ $notifikasi->links() }}
    </div>
@endsection