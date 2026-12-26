@extends('layouts.app')

@section('title', 'Proker')

@section('content')
    <x-ui.page-header judul="Daftar Proker" :sub="$total . ' program kerja · ' . now()->year">
        <x-ui.tombol ikon="plus" :href="route($prefix . '.proker.create')">Tambah Proker</x-ui.tombol>
    </x-ui.page-header>

    <x-ui.card class="mb-4">
        <form method="GET" class="flex items-end gap-3">
            @if (request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
            <div class="flex-1">
                <label for="q" class="mb-1.5 block text-sm font-medium text-redup">Cari</label>
                <div
                    class="flex items-center gap-3 rounded-xl border border-garis bg-white px-4 py-3 focus-within:border-hijau">
                    <x-ui.icon nama="search" class="size-4 shrink-0 text-redup" />
                    <input id="q" name="q" value="{{ request('q') }}" placeholder="Cari program kerja"
                        class="w-full bg-transparent text-sm outline-none placeholder:text-redup/60">
                </div>
            </div>
            <x-ui.tombol type="submit" jenis="garis">Terapkan</x-ui.tombol>
        </form>

        <div class="mt-4 flex gap-2">
            @foreach (['' => 'Semua', 'berjalan' => 'Berjalan', 'menunggu' => 'Menunggu', 'selesai' => 'Selesai'] as $nilai => $label)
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
                $wajib = collect($p->slotBukti())->where('wajib', true);
                $lengkap = $wajib->where('status', 'diterima')->count();
                $warna = ['berjalan' => 'bg-hijau', 'selesai' => 'bg-hijau', 'menunggu' => 'bg-kuning', 'macet' => 'bg-merah', 'draft' => 'bg-garis'][$p->status];
            @endphp
            <a href="{{ route($prefix . '.proker.show', $p) }}" class="block">
                <x-ui.card class="h-full transition-shadow hover:shadow-md">
                    <div class="flex items-start gap-3">
                        <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-mint text-hijau"><x-ui.icon
                                nama="target" class="size-5" /></span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold">{{ $p->judul_proker }}</p>
                            <p class="text-xs text-redup">
                                {{ $p->tanggal_pelaksanaan->locale('id')->translatedFormat('d M Y') }}@if ($p->jumlah_peserta) ·
                                {{ $p->jumlah_peserta }} peserta @endif @if ($p->jenis_proker)· {{ $p->labelJenis() }}@endif</p>
                        </div>
                        <x-ui.badge :status="$p->status">{{ \App\Models\Proker::STATUS[$p->status] }}</x-ui.badge>
                    </div>

                    <div class="mt-4"><x-ui.progress :nilai="$p->persentase" :warna="$warna" /></div>

                    @if (in_array($p->status, ['berjalan', 'macet']))
                        <p class="mt-3 flex items-center gap-1.5 text-xs font-medium text-amber-700">
                            <x-ui.icon nama="upload" class="size-3.5" />Bukti {{ $lengkap }} dari {{ $wajib->count() }} · wajib
                            dilengkapi
                        </p>
                    @elseif ($p->status === 'selesai')
                        <p class="mt-3 flex items-center gap-1.5 text-xs font-medium text-hijau">
                            <x-ui.icon nama="check" class="size-3.5" />Bukti lengkap · terverifikasi BEM
                        </p>
                    @endif
                </x-ui.card>
            </a>
        @empty
            <div class="col-span-3">
                <x-ui.empty judul="Belum ada proker" sub="Klik “Tambah Proker” untuk membuat program kerja pertama."
                    ikon="target" />
            </div>
        @endforelse
    </div>

    <div class="mt-4">{{ $proker->links() }}</div>
@endsection