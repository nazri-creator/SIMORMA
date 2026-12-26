@extends('layouts.app')

@section('title', 'Proker')

@section('content')
    <div class="space-y-3 pt-3">
        <x-ui.tombol ikon="plus" :href="route($prefix.'.proker.create')" class="w-full">Tambah Proker</x-ui.tombol>

        <form method="GET">
            @if (request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari program kerja" aria-label="Cari program kerja"
                class="w-full rounded-xl border border-garis bg-white px-4 py-2.5 text-base outline-none focus:border-hijau">
        </form>

        <div class="flex gap-2 overflow-x-auto">
            @foreach (['' => 'Semua', 'berjalan' => 'Berjalan', 'menunggu' => 'Menunggu', 'selesai' => 'Selesai'] as $nilai => $label)
                <a href="{{ request()->fullUrlWithQuery(['status' => $nilai ?: null, 'page' => null]) }}" @class([
                    'shrink-0 rounded-full border px-4 py-2 text-xs font-semibold',
                    'border-hijau bg-mint text-hijau' => request('status', '') === $nilai,
                    'border-garis bg-white text-redup' => request('status', '') !== $nilai,
                ])>{{ $label }}</a>
            @endforeach
        </div>

        @forelse ($proker as $p)
            <a href="{{ route($prefix.'.proker.show', $p) }}" class="block">
                <x-ui.card>
                    <div class="flex items-start gap-3">
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-semibold">{{ $p->judul_proker }}</p>
                            <p class="text-xs text-redup">{{ $p->tanggal_pelaksanaan->locale('id')->translatedFormat('d M Y') }}</p>
                        </div>
                        <x-ui.badge :status="$p->status">{{ \App\Models\Proker::STATUS[$p->status] }}</x-ui.badge>
                    </div>
                    <div class="mt-3 flex items-center gap-2">
                        <div class="flex-1"><x-ui.progress :nilai="$p->persentase" /></div>
                        <span class="text-xs font-semibold">{{ $p->persentase }}%</span>
                    </div>
                </x-ui.card>
            </a>
        @empty
            <x-ui.empty ikon="target" judul="Belum ada proker" sub="Ketuk “Tambah Proker” untuk membuat yang pertama." />
        @endforelse

        {{ $proker->links() }}
    </div>
@endsection