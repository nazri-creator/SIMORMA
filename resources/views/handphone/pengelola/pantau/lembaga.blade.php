@extends('layouts.app')

@section('title', 'Lembaga')

@section('content')
    <div class="space-y-3 pt-3">
        <form method="GET">
            @if (request('jenis'))<input type="hidden" name="jenis" value="{{ request('jenis') }}">@endif
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama lembaga" aria-label="Cari nama lembaga"
                class="w-full rounded-xl border border-garis bg-white px-4 py-2.5 text-base outline-none focus:border-hijau">
        </form>

        <div class="flex gap-2 overflow-x-auto">
            @foreach (['' => 'Semua'] + array_combine($jenisFilter, $jenisFilter) as $nilai => $label)
                <a href="{{ request()->fullUrlWithQuery(['jenis' => $nilai ?: null, 'page' => null]) }}" @class([
                    'shrink-0 rounded-full border px-4 py-2 text-xs font-semibold',
                    'border-hijau bg-mint text-hijau' => request('jenis', '') === $nilai,
                    'border-garis bg-white text-redup' => request('jenis', '') !== $nilai,
                ])>{{ $label }}</a>
            @endforeach
        </div>

        <p class="text-xs text-redup">{{ $lembaga->total() }} lembaga</p>

        @forelse ($lembaga as $l)
            <a href="{{ route($role.'.lembaga.show', $l) }}" class="block">
                <x-ui.card>
                    <div class="flex items-center gap-3">
                        <x-ui.avatar-lembaga :lembaga="$l" class="size-10 text-xs" />
                        <div class="min-w-0 flex-1">
                            <p class="break-words text-sm font-semibold">{{ $l->nama_lembaga }}</p>
                            <p class="text-xs text-redup">{{ $l->jenis_lembaga }} · {{ $l->proker_count }} proker · {{ $l->laporan_count }} berkas</p>
                        </div>
                        @if ($l->menunggu_count)<x-ui.badge status="menunggu">{{ $l->menunggu_count }} menunggu</x-ui.badge>@endif
                    </div>
                    <div class="mt-3 flex items-center gap-2">
                        <div class="flex-1"><x-ui.progress :nilai="round($l->proker_avg_persentase ?? 0)" /></div>
                        <span class="text-xs font-semibold">{{ round($l->proker_avg_persentase ?? 0) }}%</span>
                    </div>
                </x-ui.card>
            </a>
        @empty
            <x-ui.empty ikon="buildings" judul="Tidak ada lembaga yang cocok" />
        @endforelse

        {{ $lembaga->links() }}
    </div>
@endsection