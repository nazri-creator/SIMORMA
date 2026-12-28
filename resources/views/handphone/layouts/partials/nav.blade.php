@php
    $menu = config("menu.$role");
    if ($role === 'pembina' && \App\Http\Controllers\Pengelola\FolderController::bolehBuat(auth()->user())) {
        $menu['tambahan'][] = ['folder', 'Folder DPM', 'folder'];
    }
    $semua = array_values(
        array_filter(array_merge($menu['utama'], $menu['tambahan']), fn(array $m) => $m[0] !== 'notifikasi'),
    );
    $utama = array_slice($semua, 0, 4);
    $lainnya = array_slice($semua, 4);
    $url = fn(string $slug) => $slug === 'beranda' ? url($role) : url("$role/$slug");
    $aktif = fn(string $slug) => $slug === 'beranda' ? request()->is($role) : request()->is("$role/$slug*");
@endphp

<nav aria-label="Menu utama" class="menu-kaca fixed inset-x-3 z-20 flex items-center gap-1 rounded-full p-1.5">
    @foreach ($utama as [$slug, $label, $ikon])
        <a href="{{ $url($slug) }}" @class([
            'relative flex h-14 flex-1 flex-col items-center justify-center gap-1 rounded-full text-[11px] font-semibold',
            'text-hijau' => $aktif($slug),
            'text-redup' => !$aktif($slug),
        ])>
            <x-ui.icon :nama="$ikon" class="size-5" />
            <span>{{ $label }}</span>
            @if ($aktif($slug))
                <span class="menu-pil absolute bottom-0.5 h-1 w-7 rounded-full bg-hijau"></span>
            @endif
        </a>
    @endforeach

    @if ($lainnya)
        <details class="flex-1">
            <summary aria-label="Lainnya"
                class="flex h-12 cursor-pointer list-none items-center justify-center rounded-full text-redup">
                <x-ui.icon nama="sliders" class="size-5" />
            </summary>
            <div class="absolute inset-x-0 bottom-full mb-2 rounded-2xl border border-garis bg-white p-2 shadow-lg">
                @foreach ($lainnya as [$slug, $label, $ikon])
                    <a href="{{ $url($slug) }}"
                        class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium">
                        <x-ui.icon :nama="$ikon" class="size-5" />{{ $label }}
                    </a>
                @endforeach
            </div>
        </details>
    @endif
</nav>
