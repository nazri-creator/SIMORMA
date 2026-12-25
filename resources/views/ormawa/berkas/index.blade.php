@extends('layouts.app')

@section('title', 'Berkas')

@section('content')
    <x-ui.page-header judul="Berkas" sub="Folder pengumpulan dari BEM" />

    <x-ui.card class="mb-4">
        <div class="flex items-end gap-4">
            <div class="inline-flex rounded-xl bg-mint p-1">
                @foreach (['minggu' => 'Minggu', 'bulan' => 'Bulan', 'tahun' => 'Tahun'] as $nilai => $nama)
                    <a href="{{ request()->fullUrlWithQuery(['periode' => $nilai]) }}" @class([
                        'rounded-lg px-5 py-2 text-sm font-semibold transition-colors',
                        'bg-hijau text-white' => $periode === $nilai,
                        'text-hijau hover:bg-mint-tua' => $periode !== $nilai,
                    ])>{{ $nama }}</a>
                @endforeach
            </div>

            <form method="GET" class="flex flex-1 items-end gap-3">
                <input type="hidden" name="periode" value="{{ $periode }}">
                <div class="w-56">
                    <label for="acuan" class="mb-1.5 block text-sm font-medium text-redup">Tanggal acuan</label>
                    <input id="acuan" type="date" name="acuan" value="{{ $acuan->toDateString() }}"
                        class="w-full rounded-xl border border-garis bg-white px-4 py-3 text-sm outline-none focus:border-hijau">
                </div>
                <x-ui.tombol type="submit" jenis="garis">Terapkan</x-ui.tombol>
                <p class="pb-3 text-sm font-semibold text-hijau">{{ $labelPeriode }}</p>
            </form>
        </div>
    </x-ui.card>

    <div class="grid grid-cols-12 items-start gap-4">
        @if ($sorotan)
            <x-ui.hero-card class="col-span-5" :judul="$sorotan['judul']" :status="$sorotan['status']"
                :baris="$sorotan['baris']" :besar="$sorotan['besar']" :kecil="$sorotan['kecil']" :persen="$sorotan['persen']" />
        @endif

        <x-ui.card :class="$sorotan ? 'col-span-7' : 'col-span-12'">
            <table class="w-full text-left text-sm">
                <thead class="bg-latar text-redup">
                    <tr>
                        <th class="rounded-l-xl px-4 py-2.5 font-medium">Folder</th>
                        <th class="px-4 py-2.5 font-medium">Batas</th>
                        <th class="px-4 py-2.5 font-medium">File</th>
                        <th class="px-4 py-2.5 font-medium">Status</th>
                        <th class="rounded-r-xl px-4 py-2.5 text-right font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-garis/60">
                    @forelse ($folder as $f)
                        @php
                            $sisa = $f->sisaHari();
                            $status = $f->statusLembaga();
                        @endphp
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
                                <span @class(['block text-xs', 'text-merah' => $sisa < 0 && $f->laporan->isEmpty(), 'text-redup' => ! ($sisa < 0 && $f->laporan->isEmpty())])>
                                    {{ $sisa > 0 ? $sisa.' hari lagi' : ($sisa === 0 ? 'Hari ini' : 'Lewat '.abs($sisa).' hari') }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-redup">{{ $f->laporan->count() }} file</td>
                            <td class="px-4 py-3"><x-ui.badge :status="$status" /></td>
                            <td class="px-4 py-3 text-right ">
                                <a href="{{ route($berkas.'.show', $f) }}" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-hijau hover:bg-mint bg-green-300">Buka</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-12 text-center text-redup">Belum ada folder pengumpulan pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </x-ui.card>
    </div>
@endsection