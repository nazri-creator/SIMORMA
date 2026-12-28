@extends('layouts.app')

@section('title', 'Log Aktivitas')

@section('content')
    <div class="space-y-3 pt-3">
        <form method="GET" class="space-y-2">
            @if (request('kategori'))
                <input type="hidden" name="kategori" value="{{ request('kategori') }}">
            @endif
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari pengguna atau aksi"
                aria-label="Cari" class="w-full rounded-xl border border-garis bg-white px-4 py-2.5 text-base">
            <input type="date" name="tanggal" value="{{ request('tanggal') }}" aria-label="Tanggal"
                onchange="this.form.submit()" class="w-full rounded-xl border border-garis bg-white px-4 py-2.5 text-base">
        </form>

        <div class="flex gap-2 overflow-x-auto">
            @foreach (['' => 'Semua', 'login' => 'Login', 'berkas' => 'Berkas', 'akun' => 'Akun'] as $nilai => $label)
                <a href="{{ request()->fullUrlWithQuery(['kategori' => $nilai ?: null, 'page' => null]) }}"
                    @class([
                        'shrink-0 rounded-full border px-4 py-2 text-xs font-semibold',
                        'border-hijau bg-mint text-hijau' => request('kategori', '') === $nilai,
                        'border-garis bg-white text-redup' => request('kategori', '') !== $nilai,
                    ])>{{ $label }}</a>
            @endforeach
        </div>

        <x-ui.card>
            <ul class="divide-y divide-garis/60">
                @forelse ($log as $l)
                    <li class="py-3">
                        <p class="text-sm font-semibold">{{ $l->pengguna?->nama_pengguna ?? 'Akun dihapus' }}</p>
                        <p class="text-sm text-redup">{{ $l->keterangan ?? ucfirst($l->aksi) . ' ' . $l->objek }}</p>
                        @if ($l->ip_address)
                            <p class="text-xs text-redup/70">IP {{ $l->ip_address }}</p>
                        @endif
                        <p class="text-xs text-redup">{{ $l->waktu->locale('id')->translatedFormat('d M Y') }} ·
                            {{ $l->waktu->format('H:i') }}</p>
                    </li>
                @empty
                    <li class="py-6 text-center text-sm text-redup">Belum ada aktivitas yang cocok.</li>
                @endforelse
            </ul>
        </x-ui.card>

        {{ $log->links() }}
    </div>
@endsection
