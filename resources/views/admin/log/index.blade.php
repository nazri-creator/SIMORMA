@extends('layouts.app')

@section('title', 'Log Aktivitas')

@section('content')
    <x-ui.page-header judul="Log Aktivitas" sub="Riwayat tindakan pengguna" />

    <x-ui.card class="mb-4">
        <form method="GET" class="flex items-end gap-3">
            @if (request('kategori'))
                <input type="hidden" name="kategori" value="{{ request('kategori') }}">
            @endif
            <div class="flex-1">
                <label for="q" class="mb-1.5 block text-sm font-medium text-redup">Cari</label>
                <div
                    class="flex items-center gap-3 rounded-xl border border-garis bg-white px-4 py-3 focus-within:border-hijau">
                    <x-ui.icon nama="search" class="size-4 shrink-0 text-redup" />
                    <input id="q" name="q" value="{{ request('q') }}" placeholder="Cari pengguna atau aksi"
                        class="w-full bg-transparent text-sm outline-none placeholder:text-redup/60">
                </div>
            </div>
            <div class="w-56">
                <label for="tanggal" class="mb-1.5 block text-sm font-medium text-redup">Tanggal</label>
                <input id="tanggal" type="date" name="tanggal" value="{{ request('tanggal') }}"
                    class="w-full rounded-xl border border-garis bg-white px-4 py-3 text-sm outline-none focus:border-hijau">
            </div>
            <x-ui.tombol type="submit" jenis="garis">Terapkan</x-ui.tombol>
        </form>

        <div class="mt-4 flex gap-2">
            @foreach (['' => 'Semua', 'login' => 'Login', 'berkas' => 'Berkas', 'akun' => 'Akun'] as $nilai => $label)
                <a href="{{ request()->fullUrlWithQuery(['kategori' => $nilai ?: null, 'page' => null]) }}"
                    @class([
                        'rounded-full border px-4 py-1.5 text-xs font-semibold transition-colors',
                        'border-hijau bg-mint text-hijau' => request('kategori', '') === $nilai,
                        'border-garis bg-white text-redup hover:bg-mint' =>
                            request('kategori', '') !== $nilai,
                    ])>{{ $label }}</a>
            @endforeach
        </div>
    </x-ui.card>

    <x-ui.card>
        <ul class="divide-y divide-garis/60">
            @forelse ($log as $l)
                <li class="flex items-center gap-4 py-3">
                    <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-mint text-hijau"><x-ui.icon
                            :nama="$l->ikon" class="size-5" /></span>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-semibold">{{ $l->pengguna?->nama_pengguna ?? 'Akun dihapus' }}</p>
                        <p class="truncate text-sm text-redup">{{ $l->keterangan ?? ucfirst($l->aksi) . ' ' . $l->objek }}</p>
                        @if ($l->ip_address)
                            <p class="truncate text-xs text-redup/70">IP {{ $l->ip_address }}</p>
                        @endif
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-bold">{{ $l->waktu->format('H:i') }}</p>
                        <p class="text-xs text-redup">{{ $l->waktu->locale('id')->translatedFormat('d M Y') }}</p>
                    </div>
                </li>
            @empty
                <li class="py-12 text-center text-sm text-redup">Belum ada aktivitas yang cocok.</li>
            @endforelse
        </ul>

        <div class="mt-4">{{ $log->links() }}</div>
    </x-ui.card>
@endsection
