@extends('layouts.app')

@section('title', 'Relasi Pembina')

@section('content')
    <x-ui.page-header judul="Relasi Pembina" sub="Atur lembaga yang dibina tiap pembina. Pembina hanya melihat lembaga binaannya." />

    <x-ui.card class="mb-4">
        <form method="GET" class="flex items-end gap-3">
            <div class="flex-1">
                <label for="q" class="mb-1.5 block text-sm font-medium text-redup">Cari</label>
                <input id="q" name="q" value="{{ request('q') }}" placeholder="Nama atau email pembina"
                    class="w-full rounded-xl border border-garis bg-white px-4 py-3 text-sm outline-none focus:border-hijau">
            </div>
            <x-ui.tombol type="submit" jenis="garis">Terapkan</x-ui.tombol>
        </form>
    </x-ui.card>

    <x-ui.card>
        <table class="w-full text-left text-sm">
            <thead class="bg-latar text-redup">
                <tr>
                    <th class="rounded-l-xl px-4 py-2.5 font-medium">Pembina</th>
                    <th class="px-4 py-2.5 font-medium">Lembaga binaan</th>
                    <th class="rounded-r-xl px-4 py-2.5 text-right font-medium">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-garis/60">
                @forelse ($pembina as $p)
                    <tr>
                        <td class="px-4 py-3">
                            <p class="font-semibold">{{ $p->nama_pengguna }}</p>
                            <p class="text-xs text-redup">{{ $p->email }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap gap-1.5">
                                @forelse ($p->lembagaBinaan as $l)
                                    <x-ui.badge status="selesai">{{ $l->nama_lembaga }}</x-ui.badge>
                                @empty
                                    <span class="text-redup">Belum ada</span>
                                @endforelse
                            </div>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.relasi.edit', $p) }}" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-hijau hover:bg-mint">Atur</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="px-4 py-12 text-center text-redup">Belum ada akun Pembina. Buat dulu di menu User.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">{{ $pembina->links() }}</div>
    </x-ui.card>
@endsection