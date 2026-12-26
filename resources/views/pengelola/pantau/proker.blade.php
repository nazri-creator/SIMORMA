@extends('layouts.app')

@section('title', 'Proker')

@section('content')
    @php
        $pantau = in_array($role, ['bem', 'dpm']);
        $ruteIndex = $pantau ? $role.'.pantau.proker.index' : $role.'.proker.index';
        $ruteShow = $pantau ? $role.'.pantau.proker.show' : $role.'.proker.show';
    @endphp

    <x-ui.page-header judul="Proker" :sub="$proker->total().' program kerja'" />

    <x-ui.card class="mb-4">
        <form method="GET" class="flex items-end gap-3">
            @if (request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
            <div class="flex-1">
                <label for="q" class="mb-1.5 block text-sm font-medium text-redup">Cari</label>
                <div class="flex items-center gap-3 rounded-xl border border-garis bg-white px-4 py-3 focus-within:border-hijau">
                    <x-ui.icon nama="search" class="size-4 shrink-0 text-redup" />
                    <input id="q" name="q" value="{{ request('q') }}" placeholder="Cari program kerja"
                        class="w-full bg-transparent text-sm outline-none placeholder:text-redup/60">
                </div>
            </div>
            <div class="w-64">
                <x-ui.select label="Lembaga" name="lembaga" kosong="Semua lembaga" :opsi="$lembagaOpsi" :value="request('lembaga')" />
            </div>
            <x-ui.tombol type="submit" jenis="garis">Terapkan</x-ui.tombol>
        </form>

        <div class="mt-4 flex flex-wrap gap-2">
            @foreach (['' => 'Semua'] + $opsiStatus as $nilai => $label)
                <a href="{{ request()->fullUrlWithQuery(['status' => $nilai ?: null, 'page' => null]) }}" @class([
                    'rounded-full border px-4 py-1.5 text-xs font-semibold transition-colors',
                    'border-hijau bg-mint text-hijau' => request('status', '') === $nilai,
                    'border-garis bg-white text-redup hover:bg-mint' => request('status', '') !== $nilai,
                ])>{{ $label }}</a>
            @endforeach
        </div>
    </x-ui.card>

    <div class="grid grid-cols-3 gap-4">
        @forelse ($proker as $p)
            @php
                $warna = ['berjalan' => 'bg-hijau', 'selesai' => 'bg-hijau', 'menunggu' => 'bg-kuning', 'macet' => 'bg-merah', 'draft' => 'bg-garis'][$p->status];
            @endphp
            <a href="{{ route($ruteShow, $p) }}" class="block">
                <x-ui.card class="h-full transition-shadow hover:shadow-md">
                    <div class="flex items-start gap-3">
                        <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-mint text-hijau"><x-ui.icon nama="target" class="size-5" /></span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold">{{ $p->judul_proker }}</p>
                            <p class="truncate text-xs text-redup">{{ $p->lembaga->nama_lembaga }} · {{ $p->tanggal_pelaksanaan->locale('id')->translatedFormat('d M Y') }}@if ($p->jenis_proker) · {{ $p->labelJenis() }}@endif</p>
                        </div>
                        <x-ui.badge :status="$p->status">{{ \App\Models\Proker::STATUS[$p->status] }}</x-ui.badge>
                    </div>
                    <div class="mt-4"><x-ui.progress :nilai="$p->persentase" :warna="$warna" /></div>
                    <p class="mt-3 text-xs text-redup">{{ $p->bukti_count }} bukti terunggah</p>
                </x-ui.card>
            </a>
        @empty
            <div class="col-span-3">
                <x-ui.empty judul="Belum ada proker" sub="Proker dari lembaga yang Anda pantau akan muncul di sini." ikon="target" />
            </div>
        @endforelse
    </div>

    <div class="mt-4">{{ $proker->links() }}</div>
@endsection