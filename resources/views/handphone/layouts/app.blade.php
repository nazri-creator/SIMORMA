<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#1F5A4F">
    <title>@yield('title', 'Beranda') · SIMORMA</title>
    @include('layouts.partials.fonts')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="manifest" href="/manifest.webmanifest">
    <link rel="apple-touch-icon" href="/assets/img/logo.png">
</head>
<script type="speculationrules">
    {"prefetch": [{"where": {"and": [{"href_matches": "/*"}, {"not": {"href_matches": "/*/notifikasi*"}}, {"not": {"href_matches": "/*/unduh*"}}]}, "eagerness": "moderate"}]}
</script>

<body>
    @php
        $pengguna = auth()->user();
        $role = $pengguna->peran;
    @endphp

    @include('layouts.partials.header')

    <main class="w-full overflow-x-auto px-4 pb-28">
        <x-ui.alert />
        @yield('content')
        @if (request()->is($role . '/profil'))
            @include('layouts.partials.pasang')
        @endif
        @include('layouts.partials.push')
        @if (request()->is($role . '/profil'))
            <form method="POST" action="{{ route('logout') }}" class="mt-4">
                @csrf
                <x-ui.tombol type="submit" jenis="bahaya" ikon="logout" class="w-full py-4">Keluar</x-ui.tombol>
            </form>
        @endif
    </main>

    @include('layouts.partials.nav')

    @stack('scripts')

    <script>
        if ('serviceWorker' in navigator) navigator.serviceWorker.register('/sw.js');
    </script>
    @include('layouts.partials.wajib-pasang')
</body>

</html>
