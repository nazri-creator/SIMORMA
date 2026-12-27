<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#1F5A4F">
    <title>@yield('title', 'Beranda') · SIMORMA</title>
    @include('layouts.partials.fonts')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    @php
        $pengguna = auth()->user();
        $role = $pengguna->peran;
        $menu = config("menu.$role");
        if ($role === 'pembina' && \App\Http\Controllers\Pengelola\FolderController::bolehBuat($pengguna)) {
            $menu['tambahan'][] = ['folder', 'Folder DPM', 'folder'];
        }
        $inisial = $pengguna->inisial;
        $tautan = fn(array $m) => [
            'url' => $m[0] === 'beranda' ? url($role) : url("$role/$m[0]"),
            'aktif' => $m[0] === 'beranda' ? request()->is($role) : request()->is("$role/$m[0]*"),
            'label' => $m[1],
            'ikon' => $m[2],
        ];
    @endphp

    {{-- Desktop dulu. Responsif menyusul: sidebar jadi menu bawah di layar kecil (max-lg:...). --}}
    <div class="flex min-h-screen">
        @include('layouts.partials.sidebar')

        <div class="min-w-0 flex-1">
            @include('layouts.partials.topbar')

            <main class="mx-auto w-full max-w-[1400px] px-8 pb-12">
                <x-ui.alert />
                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>

</html>
