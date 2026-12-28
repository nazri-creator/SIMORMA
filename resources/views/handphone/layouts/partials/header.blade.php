<header class="sticky top-0 z-10 space-y-3 border-b border-garis bg-white px-4 py-3">
    <div class="flex items-center gap-3">
        <a href="{{ url($role . '/profil') }}" aria-label="Profil">
            <x-ui.avatar :pengguna="$pengguna" class="size-10 text-sm" />
        </a>
        <p class="min-w-0 flex-1 truncate text-base font-bold">@yield('title', 'Beranda')</p>

        @if (Route::has($role . '.notifikasi.index'))
            @php $belum = $pengguna->notifikasi()->where('sudah_dibaca', false)->count(); @endphp
            <a href="{{ route($role . '.notifikasi.index') }}" aria-label="Notifikasi" data-belum="{{ $belum }}"
                class="relative grid size-11 place-items-center rounded-full border border-garis">
                <x-ui.icon nama="bell" class="size-5" />
                @if ($belum)
                    <span
                        class="absolute -right-1 -top-1 grid h-5 min-w-5 place-items-center rounded-full bg-merah px-1 text-[10px] font-bold text-white">{{ $belum > 99 ? '99+' : $belum }}</span>
                @endif
            </a>
        @endif
    </div>
</header>
