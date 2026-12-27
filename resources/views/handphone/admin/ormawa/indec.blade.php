@extends('layouts.app')

@section('title', 'Kelola Ormawa')

@section('content')
    <div class="space-y-3 pt-3">
        <x-ui.tombol ikon="plus" :href="route('admin.ormawa.create')" class="w-full">Tambah Lembaga</x-ui.tombol>

        <form method="GET" class="space-y-3">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Nama lembaga" aria-label="Cari nama lembaga"
                class="w-full rounded-xl border border-garis bg-white px-4 py-2.5 text-base outline-none focus:border-hijau">
            <x-ui.select label="Jenis" name="jenis" kosong="Semua jenis" :opsi="['BEM' => 'BEM', 'DPM' => 'DPM', 'HIMA' => 'HIMA', 'UKM' => 'UKM']"
                :value="request('jenis')" onchange="this.form.submit()" />
        </form>

        @forelse ($lembaga as $l)
            <x-ui.card>
                <div class="flex items-start gap-3">
                    <div class="min-w-0 flex-1">
                        <p class="break-words text-sm font-semibold">{{ $l->nama_lembaga }}</p>
                        <p class="text-xs text-redup">{{ $l->jenis_lembaga }} · {{ $l->pengguna_count }} akun</p>
                    </div>
                    <x-ui.badge :status="$l->status_aktif ? 'aktif' : 'nonaktif'" />
                </div>
                <div class="mt-3 grid grid-cols-2 gap-2">
                    <x-ui.tombol jenis="garis" :href="route('admin.ormawa.edit', $l)">Edit</x-ui.tombol>
                    <form method="POST" action="{{ route('admin.ormawa.status', $l) }}">
                        @csrf @method('PATCH')
                        <x-ui.tombol type="submit" :jenis="$l->status_aktif ? 'bahaya' : 'garis'" class="w-full">{{ $l->status_aktif ? 'Nonaktifkan' : 'Aktifkan' }}</x-ui.tombol>
                    </form>
                </div>
            </x-ui.card>
        @empty
            <x-ui.empty ikon="buildings" judul="Belum ada lembaga" sub="Ketuk “Tambah Lembaga” untuk memulai." />
        @endforelse

        {{ $lembaga->links() }}
    </div>
@endsection