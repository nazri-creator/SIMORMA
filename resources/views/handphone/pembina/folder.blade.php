@extends('layouts.app')

@section('title', 'Folder DPM')

@section('content')
    <div class="space-y-3 pt-3">
        <p class="text-sm text-redup">Folder pengumpulan untuk DPM dan perkembangan berkasnya.</p>
        <x-ui.tombol ikon="plus" :href="route($role.'.berkas.create')" class="w-full">Buat Folder</x-ui.tombol>

        @forelse ($folder as $f)
            @php $sisa = $f->sisaHari(); @endphp
            <x-ui.card>
                <div class="flex items-start gap-3">
                    <div class="min-w-0 flex-1">
                        <p class="break-words text-sm font-semibold">{{ $f->nama_folder }}</p>
                        <p class="text-xs text-redup">{{ ucfirst($f->jenis_berkas) }} · {{ $f->periode }}</p>
                    </div>
                    @if ($f->menunggu_count > 0)
                        <x-ui.badge status="menunggu">{{ $f->menunggu_count }} menunggu</x-ui.badge>
                    @endif
                </div>
                <p class="mt-2 text-xs">
                    Batas {{ $f->batas_pengumpulan->locale('id')->translatedFormat('d M Y') }} ·
                    <span @class(['text-merah' => $sisa < 0, 'text-redup' => $sisa >= 0])>{{ $sisa > 0 ? $sisa.' hari lagi' : ($sisa === 0 ? 'Hari ini' : 'Lewat '.abs($sisa).' hari') }}</span>
                </p>
                <p class="text-xs text-redup">{{ $f->laporan_count }} file</p>
                <x-ui.tombol :href="route($role.'.berkas.folder', $f)" class="mt-3 w-full">Periksa</x-ui.tombol>
            </x-ui.card>
        @empty
            <x-ui.empty judul="Belum ada folder untuk DPM" sub="Ketuk “Buat Folder” untuk memulai." />
        @endforelse

        {{ $folder->links() }}
    </div>
@endsection