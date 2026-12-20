@extends('layouts.app')

@section('title', 'Kelola Ormawa')

@section('content')
    <x-ui.page-header judul="Kelola Ormawa" sub="Daftar lembaga: BEM, DPM, HIMA, dan UKM.">
        <x-ui.tombol ikon="plus" :href="route('admin.ormawa.create')">Tambah Lembaga</x-ui.tombol>
    </x-ui.page-header>

    <x-ui.card class="mb-4">
        <form method="GET" class="flex items-end gap-3">
            <div class="flex-1">
                <label for="q" class="mb-1.5 block text-sm font-medium text-redup">Cari</label>
                <input id="q" name="q" value="{{ request('q') }}" placeholder="Nama lembaga"
                    class="w-full rounded-xl border border-garis bg-white px-4 py-3 text-sm outline-none focus:border-hijau">
            </div>
            <div class="w-48">
                <x-ui.select label="Jenis" name="jenis" kosong="Semua jenis" :opsi="['BEM' => 'BEM', 'DPM' => 'DPM', 'HIMA' => 'HIMA', 'UKM' => 'UKM']" :value="request('jenis')" />
            </div>
            <x-ui.tombol type="submit" jenis="garis">Terapkan</x-ui.tombol>
        </form>
    </x-ui.card>

    <x-ui.card>
        <table class="w-full text-left text-sm">
            <thead class="bg-latar text-redup">
                <tr>
                    <th class="rounded-l-xl px-4 py-2.5 font-medium">Lembaga</th>
                    <th class="px-4 py-2.5 font-medium">Jenis</th>
                    <th class="px-4 py-2.5 font-medium">Akun</th>
                    <th class="px-4 py-2.5 font-medium">Status</th>
                    <th class="rounded-r-xl px-4 py-2.5 text-right font-medium">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-garis/60">
                @forelse ($lembaga as $l)
                    <tr>
                        <td class="px-4 py-3 font-semibold">{{ $l->nama_lembaga }}</td>
                        <td class="px-4 py-3"><x-ui.badge status="selesai">{{ $l->jenis_lembaga }}</x-ui.badge></td>
                        <td class="px-4 py-3 text-redup">{{ $l->pengguna_count }} akun</td>
                        <td class="px-4 py-3"><x-ui.badge :status="$l->status_aktif ? 'aktif' : 'nonaktif'" /></td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-1">
                                <a href="{{ route('admin.ormawa.edit', $l) }}" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-hijau hover:bg-mint">Edit</a>
                                <form method="POST" action="{{ route('admin.ormawa.status', $l) }}">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold {{ $l->status_aktif ? 'text-merah hover:bg-red-50' : 'text-hijau hover:bg-mint' }}">
                                        {{ $l->status_aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-12 text-center text-redup">Belum ada lembaga. Klik “Tambah Lembaga” untuk memulai.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">{{ $lembaga->links() }}</div>
    </x-ui.card>
@endsection