@extends('layouts.app')

@section('title', 'Berkas')

@section('content')
    <div class="space-y-3 pt-3">
        <div class="flex rounded-xl bg-mint p-1 text-center text-sm font-semibold">
            <a href="{{ route($role.'.berkas.index') }}" class="flex-1 rounded-lg bg-hijau py-2 text-white">Folder dibuat</a>
            <a href="{{ route($role.'.saya.index') }}" class="flex-1 rounded-lg py-2 text-hijau">Berkas saya</a>
        </div>

        <x-ui.tombol ikon="plus" :href="route($role.'.berkas.create')" class="w-full">Buat Folder</x-ui.tombol>

        @forelse ($folder as $f)
            @php $sisa = $f->sisaHari(); @endphp
            <x-ui.card>
                <p class="break-words text-sm font-semibold">{{ $f->nama_folder }}</p>
                <p class="text-xs text-redup">{{ ucfirst($f->jenis_berkas) }} · {{ $f->periode }}</p>
                <p class="mt-2 text-xs">
                    Batas {{ $f->batas_pengumpulan->locale('id')->translatedFormat('d M Y') }} ·
                    <span @class(['text-merah' => $sisa < 0, 'text-redup' => $sisa >= 0])>{{ $sisa > 0 ? $sisa.' hari lagi' : ($sisa === 0 ? 'Hari ini' : 'Lewat '.abs($sisa).' hari') }}</span>
                </p>
                <p class="text-xs text-redup">{{ $f->tujuan_count }} lembaga · {{ $f->laporan_count }} file</p>
                <div class="mt-3 grid grid-cols-2 gap-2">
                    <x-ui.tombol :href="route($role.'.berkas.folder', $f)">Periksa</x-ui.tombol>
                    <x-ui.tombol jenis="garis" ikon="bell" :href="route($role.'.pengingat.create', ['folder' => $f->id_folder])">Ingatkan</x-ui.tombol>
                </div>
            </x-ui.card>
        @empty
            <x-ui.empty judul="Belum ada folder" sub="Ketuk “Buat Folder” untuk memulai pengumpulan." />
        @endforelse

        {{ $folder->links() }}
    </div>
@endsection