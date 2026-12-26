@extends('layouts.app')

@section('title', 'Folder DPM')

@section('content')
    <x-ui.page-header judul="Folder DPM" sub="Folder pengumpulan untuk DPM dan perkembangan berkasnya.">
        <x-ui.tombol ikon="plus" :href="route($role.'.berkas.create')">Buat Folder</x-ui.tombol>
    </x-ui.page-header>

    <x-ui.card>
        <table class="w-full text-left text-sm">
            <thead class="bg-latar text-redup">
                <tr>
                    <th class="rounded-l-xl px-4 py-2.5 font-medium">Folder</th>
                    <th class="px-4 py-2.5 font-medium">Batas pengumpulan</th>
                    <th class="px-4 py-2.5 font-medium">Berkas DPM</th>
                    <th class="px-4 py-2.5 font-medium">Menunggu</th>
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
                        <td class="px-4 py-3 text-redup">{{ $f->laporan_count }} file</td>
                        <td class="px-4 py-3">
                            @if ($f->menunggu_count > 0)
                                <x-ui.badge status="menunggu">{{ $f->menunggu_count }} menunggu</x-ui.badge>
                            @else
                                <span class="text-redup">–</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route($role.'.berkas.index', ['q' => $f->nama_folder]) }}" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-hijau hover:bg-mint">Lihat berkas</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-12 text-center text-redup">Belum ada folder untuk DPM. Klik “Buat Folder” untuk memulai.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">{{ $folder->links() }}</div>
    </x-ui.card>
@endsection