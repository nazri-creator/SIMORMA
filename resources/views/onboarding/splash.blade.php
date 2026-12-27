    @extends('layouts.guest')

    @section('title', 'Selamat datang')

    @section('content')
        <x-ui.bingkai hijau class="relative overflow-hidden text-white">
            <span class="absolute -left-24 -top-24 size-80 rounded-full bg-white/5 lg:size-[32rem]"></span>
            <span class="absolute -bottom-28 -right-24 size-72 rounded-full bg-white/5 lg:size-[28rem]"></span>

            <div class="relative flex flex-1 flex-col items-center justify-center px-8 text-center">
                <canvas id="partikel" data-gambar="{{ asset('assets/img/logo2.png') }}" class="size-56 touch-none"></canvas>
                <h1 class="mt-6 text-3xl font-bold tracking-wide lg:text-4xl">SIMORMA</h1>
                <p class="mt-2 max-w-60 text-sm text-white/70 lg:max-w-sm lg:text-base">Sistem Monitoring Program Kerja dan
                    Berkas Ormawa</p>
            </div>

            <div class="relative mx-auto w-full max-w-sm px-6 pb-6">
                <x-ui.tombol jenis="putih" :href="route('onboarding', 1)" class="w-full">Mulai</x-ui.tombol>
                <p class="mt-4 text-center text-xs text-white/60">Monitoring Ormawa kampus · Universitas</p>
            </div>
        </x-ui.bingkai>
        @include('onboarding.musik')
    @endsection
