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

<nav aria-label="Menu utama"
    class="fixed inset-x-0 bottom-0 z-20 flex border-t border-garis bg-white pb-[env(safe-area-inset-bottom)]">
    @foreach ($utama as [$slug, $label, $ikon])
        <a href="{{ $url($slug) }}" @class([
            'flex flex-1 flex-col items-center gap-1 py-2.5 text-[11px] font-medium',
            'text-hijau' => $aktif($slug),
            'text-redup' => !$aktif($slug),
        ])>
            <x-ui.icon :nama="$ikon" class="size-6" />
            <span>{{ $label }}</span>
        </a>
    @endforeach

    @if ($lainnya)
        <details class="flex-1">
            <summary
                class="flex cursor-pointer list-none flex-col items-center gap-1 py-2.5 text-[11px] font-medium text-redup">
                <x-ui.icon nama="sliders" class="size-6" />
                <span>Lainnya</span>
            </summary>
            <div class="absolute inset-x-3 bottom-full mb-2 rounded-2xl border border-garis bg-white p-2 shadow-lg">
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
