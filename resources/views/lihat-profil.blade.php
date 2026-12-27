@extends('layouts.app')

@section('title', $akun->nama_pengguna)

@section('content')
    @php $lembaga = $akun->lembaga; @endphp

    <x-ui.page-header judul="Profil" :sub="$akun->nama_pengguna">
        <x-ui.tombol jenis="garis" :href="url()->previous()">Kembali</x-ui.tombol>
    </x-ui.page-header>

    <x-ui.card class="flex max-w-md flex-col items-center text-center">
        <x-ui.avatar :pengguna="$akun" class="size-20 text-2xl" />
        <h2 class="mt-4 text-lg font-bold">{{ $akun->nama_pengguna }}</h2>
        <div class="mt-2 flex items-center gap-1.5">
            <x-ui.badge status="selesai">{{ ucfirst($akun->peran) }}</x-ui.badge>
            @if ($lembaga)
                <x-ui.badge status="selesai">{{ $lembaga->jenis_lembaga }}</x-ui.badge>
            @endif
        </div>
        @if ($lembaga)
            <p class="mt-3 text-sm text-redup">{{ $lembaga->nama_lembaga }}</p>
        @endif
    </x-ui.card>
@endsection