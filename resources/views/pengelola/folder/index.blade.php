@extends('layouts.app')

@section('title', 'Berkas')

@section('content')
    <x-ui.page-header judul="Berkas" sub="Folder pengumpulan yang kamu buat dan perkembangannya.">
        <x-ui.tombol ikon="plus" :href="route($role.'.berkas.create')">Buat Folder</x-ui.tombol>
    </x-ui.page-header>

    <div class="mb-4 inline-flex rounded-xl bg-mint p-1">
        <a href="{{ route($role.'.berkas.index') }}" class="rounded-lg bg-hijau px-5 py-2 text-sm font-semibold text-white">Folder dibuat</a>
        <a href="{{ route($role.'.saya.index') }}" class="rounded-lg px-5 py-2 text-sm font-semibold text-hijau transition-colors hover:bg-mint-tua">Berkas saya</a>
    </div>

    <x-ui.card>
        <table class="w-full text-left text-sm">
            <thead class="bg-latar text-redup">
                <tr>
                    <th class="rounded-l-xl px-4 py-2.5 font-medium">Folder</th>
                    <th class="px-4 py-2.5 font-medium">Batas pengumpulan</th>
                    <th class="px-4 py-2.5 font-medium">Lembaga tujuan</th>
                    <th class="px-4 py-2.5 font-medium">Berkas masuk</th>
                    <th class="rounded-r-xl px-4 py-2.5 text-right font-medium">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-garis/60">
                @forelse ($folder as $f)
                    @php $sisa = $f->sisaHari(); @endphp
                    <tr>
                        <td class="px-4 py-3">
                            <span class="flex items-center gap-3 font-semibold">
                                <span class="grid size-9 shrink-0 place-items-center rounded-xl bg-mint text-hijau"><x-ui.icon nama="folder" class="size-4" /></span>
                                <span>{{ $f->nama_folder }}
                                    <span class="block text-xs font-normal text-redup">{{ ucfirst($f->jenis_berkas) }} · {{ $f->periode }}</span>
                                </span>
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            {{ $f->batas_pengumpulan->locale('id')->translatedFormat('d M Y') }}
                            <span @class(['block text-xs', 'text-merah' => $sisa < 0, 'text-redup' => $sisa >= 0])>
                                {{ $sisa > 0 ? $sisa.' hari lagi' : ($sisa === 0 ? 'Hari ini' : 'Lewat '.abs($sisa).' hari') }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-redup">{{ $f->tujuan_count }} lembaga</td>
                        <td class="px-4 py-3 text-redup">{{ $f->laporan_count }} file</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-1">
                                <a href="{{ route($role.'.berkas.folder', $f) }}" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-hijau hover:bg-mint">Periksa</a>
                                <a href="{{ route($role.'.pengingat.create', ['folder' => $f->id_folder]) }}" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-hijau hover:bg-mint">Ingatkan</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-12 text-center text-redup">Belum ada folder. Klik “Buat Folder” untuk memulai pengumpulan.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">{{ $folder->links() }}</div>
    </x-ui.card>
@endsection