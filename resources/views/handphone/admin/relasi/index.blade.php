@extends('layouts.app')

@section('title', 'Relasi Pembina')

@section('content')
    <div class="space-y-3 pt-3">
        <form method="GET">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Nama atau email pembina" aria-label="Cari pembina"
                class="w-full rounded-xl border border-garis bg-white px-4 py-2.5 text-base outline-none focus:border-hijau">
        </form>

        @forelse ($pembina as $p)
            <x-ui.card>
                <p class="truncate text-sm font-semibold">{{ $p->nama_pengguna }}</p>
                <p class="truncate text-xs text-redup">{{ $p->email }}</p>
                <div class="mt-3 flex flex-wrap gap-1.5">
                    @forelse ($p->lembagaBinaan as $l)
                        <x-ui.badge status="selesai">{{ $l->nama_lembaga }}</x-ui.badge>
                    @empty
                        <span class="text-xs text-redup">Belum ada lembaga binaan</span>
                    @endforelse
                </div>
                <x-ui.tombol jenis="garis" :href="route('admin.relasi.edit', $p)" class="mt-3 w-full">Atur</x-ui.tombol>
            </x-ui.card>
        @empty
            <x-ui.empty ikon="user" judul="Belum ada Pembina" sub="Buat akunnya dulu di menu User." />
        @endforelse

        {{ $pembina->links() }}
    </div>
@endsection