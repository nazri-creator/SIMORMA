@extends('layouts.guest')

@section('title', $isi['judul'])

@section('content')
    @php
        $terakhir = $nomor >= $total;
        $tujuan = $terakhir ? route('login') : route('onboarding', $nomor + 1);
        $label = $terakhir ? 'Masuk' : 'Lanjut';
    @endphp

    <x-ui.bingkai>
        <div class="mx-auto flex w-full max-w-5xl flex-1 flex-col px-6 pb-6 pt-6 lg:px-10">
            <div class="flex items-center justify-between">
                <div class="hidden items-center gap-3 lg:flex">
                    <img src="{{ asset('assets/img/logo.png') }}" class="grid size-10 place-items-center rounded-xl">
                    <span class="font-bold tracking-wide">SIMORMA</span>
                </div>
                <a href="{{ route('login') }}" class="ml-auto text-sm font-semibold text-hijau">Lewati</a>
            </div>

            <div class="flex flex-1 flex-col items-center justify-center text-center lg:flex-row lg:gap-20 lg:text-left">
                <div class="lg:flex lg:flex-1 lg:justify-center lg:py-10">
                    <div class="lg:scale-125" data-geser>
                        @include('onboarding.ilustrasi.' . $isi['ilustrasi'])
                    </div>
                </div>

                <div class="flex flex-col items-center lg:flex-1 lg:items-start">
                    <div class="mt-10 flex items-center gap-1.5 lg:mt-0" data-titik role="img"
                        aria-label="Langkah {{ $nomor }} dari {{ $total }}">
                        @for ($i = 1; $i <= $total; $i++)
                            <span @class([
                                'h-1.5 rounded-full transition-all duration-500',
                                'w-6 bg-hijau' => $i === $nomor,
                                'w-1.5 bg-mint-tua' => $i !== $nomor,
                            ])></span>
                        @endfor
                    </div>

                    <h1 class="mt-6 text-2xl font-bold lg:text-4xl" data-geser>{{ $isi['judul'] }}</h1>
                    <p class="mt-3 max-w-72 text-sm leading-relaxed text-redup lg:max-w-md lg:text-base" data-geser>
                        {{ $isi['deskripsi'] }}</p>

                    <div class="mt-8 hidden lg:block">
                        <x-ui.tombol :href="$tujuan" class="px-10" data-lanjut>{{ $label }}</x-ui.tombol>
                    </div>
                </div>
            </div>

            <x-ui.tombol :href="$tujuan" class="w-full lg:hidden" data-lanjut>{{ $label }}</x-ui.tombol>
        </div>
    </x-ui.bingkai>
    @include('onboarding.musik')
@endsection
