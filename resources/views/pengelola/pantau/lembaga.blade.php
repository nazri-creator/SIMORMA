@extends('layouts.app')

@section('title', 'Lembaga')

@section('content')
    <x-ui.page-header judul="Lembaga" :sub="$lembaga->total() . ' lembaga'" />

    <x-ui.card class="mb-4">
        <form method="GET" class="flex items-end gap-3">
            @if (request('jenis'))<input type="hidden" name="jenis" value="{{ request('jenis') }}">@endif
            <div class="flex-1">
                <label for="q" class="mb-1.5 block text-sm font-medium text-redup">Cari</label>
                <div
                    class="flex items-center gap-3 rounded-xl border border-garis bg-white px-4 py-3 focus-within:border-hijau">
                    <x-ui.icon nama="search" class="size-4 shrink-0 text-redup" />
                    <input id="q" name="q" value="{{ request('q') }}" placeholder="Cari nama lembaga"
                        class="w-full bg-transparent text-sm outline-none placeholder:text-redup/60">
                </div>
            </div>
            <x-ui.tombol type="submit" jenis="garis">Terapkan</x-ui.tombol>
        </form>

        <div class="mt-4 flex gap-2">
            @foreach (['' => 'Semua'] + array_combine($jenisFilter, $jenisFilter) as $nilai => $label)
                <a href="{{ request()->fullUrlWithQuery(['jenis' => $nilai ?: null, 'page' => null]) }}" @class([
                    'rounded-full border px-4 py-1.5 text-xs font-semibold transition-colors',
                    'border-hijau bg-mint text-hijau' => request('jenis', '') === $nilai,
                    'border-garis bg-white text-redup hover:bg-mint' => request('jenis', '') !== $nilai,
                ])>{{ $label }}</a>
            @endforeach
        </div>
    </x-ui.card>

    <x-ui.card>
        <table class="w-full text-left text-sm">
            <thead class="bg-latar text-redup">
                <tr>
                    <th class="rounded-l-xl px-4 py-2.5 font-medium">Lembaga</th>
                    <th class="px-4 py-2.5 font-medium">Proker</th>
                    <th class="px-4 py-2.5 font-medium">Berkas</th>
                    <th class="px-4 py-2.5 font-medium">Menunggu</th>
                    <th class="rounded-r-xl px-4 py-2.5 font-medium">Rata-rata progres</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-garis/60">
                @forelse ($lembaga as $l)
                    <tr class="cursor-pointer hover:bg-mint/40"
                        onclick="window.location='{{ route($role . '.lembaga.show', $l) }}'">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <x-ui.avatar-lembaga :lembaga="$l" class="size-10 text-xs" />
                                <div>
                                    <a href="{{ route($role . '.lembaga.show', $l) }}"
                                        class="font-semibold hover:text-hijau">{{ $l->nama_lembaga }}</a>
                                    <div><x-ui.badge status="selesai">{{ $l->jenis_lembaga }}</x-ui.badge></div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3">{{ $l->proker_count }}</td>
                        <td class="px-4 py-3">{{ $l->laporan_count }}</td>
                        <td class="px-4 py-3">
                            @if ($l->menunggu_count)
                                <x-ui.badge status="menunggu">{{ $l->menunggu_count }}</x-ui.badge>
                            @else
                                <span class="text-redup">0</span>
                            @endif
                        </td>
                        <td class="w-48 px-4 py-3">
                            <div class="flex items-center gap-2">
                                <div class="flex-1"><x-ui.progress :nilai="round($l->proker_avg_persentase ?? 0)" /></div>
                                <span
                                    class="w-10 text-right text-xs font-semibold">{{ round($l->proker_avg_persentase ?? 0) }}%</span>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-12 text-center text-redup">Tidak ada lembaga yang cocok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">{{ $lembaga->links() }}</div>
    </x-ui.card>
@endsection