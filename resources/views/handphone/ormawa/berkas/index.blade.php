@extends('layouts.app')

@section('title', 'Berkas')

@section('content')
    <div class="space-y-3 pt-3">
        <div class="grid grid-cols-3 rounded-xl bg-mint p-1">
            @foreach (['minggu' => 'Minggu', 'bulan' => 'Bulan', 'tahun' => 'Tahun'] as $nilai => $nama)
                <a href="{{ request()->fullUrlWithQuery(['periode' => $nilai]) }}" @class([
                    'rounded-lg py-2.5 text-center text-sm font-semibold',
                    'bg-hijau text-white' => $periode === $nilai,
                    'text-hijau' => $periode !== $nilai,
                ])>{{ $nama }}</a>
            @endforeach
        </div>

        <form method="GET" class="flex items-center gap-3">
            <input type="hidden" name="periode" value="{{ $periode }}">
            <input type="date" name="acuan" value="{{ $acuan->toDateString() }}" aria-label="Tanggal acuan"
                onchange="this.form.submit()" class="rounded-xl border border-garis bg-white px-3 py-2 text-base">
            <p class="min-w-0 flex-1 text-sm font-semibold text-hijau">{{ $labelPeriode }}</p>
        </form>

        @if ($sorotan)
            <x-ui.hero-card :judul="$sorotan['judul']" :status="$sorotan['status']" :baris="$sorotan['baris']"
                :besar="$sorotan['besar']" :kecil="$sorotan['kecil']" :persen="$sorotan['persen']" />
        @endif

        @forelse ($folder as $f)
            @php $sisa = $f->sisaHari(); @endphp
            <a href="{{ route($berkas.'.show', $f) }}" class="block">
                <x-ui.card>
                    <div class="flex items-start gap-3">
                        <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-mint text-hijau"><x-ui.icon nama="folder" class="size-5" /></span>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-semibold">{{ $f->nama_folder }}</p>
                            <p class="text-xs text-redup">{{ ucfirst($f->jenis_berkas) }} · {{ $f->periode }} · {{ $f->laporan->count() }} file</p>
                        </div>
                        <x-ui.badge :status="$f->statusLembaga()" />
                    </div>
                    <p @class(['mt-3 text-xs', 'text-merah' => $sisa < 0 && $f->laporan->isEmpty(), 'text-redup' => ! ($sisa < 0 && $f->laporan->isEmpty())])>
                        Batas {{ $f->batas_pengumpulan->locale('id')->translatedFormat('d M Y') }} ·
                        {{ $sisa > 0 ? $sisa.' hari lagi' : ($sisa === 0 ? 'Hari ini' : 'Lewat '.abs($sisa).' hari') }}
                    </p>
                </x-ui.card>
            </a>
        @empty
            <x-ui.empty ikon="folder" judul="Belum ada folder" sub="Tidak ada folder pengumpulan pada periode ini." />
        @endforelse
    </div>
@endsection