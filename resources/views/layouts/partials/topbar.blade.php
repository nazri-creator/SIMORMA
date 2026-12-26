<header class="mx-auto flex h-20 w-full max-w-[1400px] items-center justify-between px-8">
    <form method="GET" action="{{ route($role . '.cari') }}" role="search" class="relative block w-96">
        <label for="cari" class="sr-only">Cari</label>
        <x-ui.icon nama="search"
            class="pointer-events-none absolute left-3.5 top-1/2 size-4 -translate-y-1/2 text-redup" />
        <input id="cari" type="search" name="q" maxlength="100"
            value="{{ request()->routeIs('*.cari') ? request('q') : '' }}"
            placeholder="Cari proker, berkas, atau lembaga"
            class="w-full rounded-xl border border-garis bg-white py-2.5 pl-10 pr-4 text-sm outline-none transition-colors focus:border-hijau">
    </form>

    <div class="flex items-center gap-3">
        @if (Route::has($role . '.notifikasi.index'))
            @php $belum = $pengguna->notifikasi()->where('sudah_dibaca', false)->count(); @endphp
            <a href="{{ route($role . '.notifikasi.index') }}"
                aria-label="Notifikasi{{ $belum ? ', ' . $belum . ' belum dibaca' : '' }}"
                class="relative grid size-10 place-items-center rounded-full border border-garis bg-white transition-colors hover:bg-mint">
                <x-ui.icon nama="bell" class="size-5" />
                @if ($belum)
                    <span
                        class="absolute -right-1 -top-1 grid h-5 min-w-5 place-items-center rounded-full bg-merah px-1 text-[10px] font-bold text-white">{{ $belum > 99 ? '99+' : $belum }}</span>
                @endif
            </a>
        @endif
        <!-- <button type="button" aria-label="Pesan"
            class="grid size-10 place-items-center rounded-full border border-garis bg-white transition-colors hover:bg-mint">
            <x-ui.icon nama="chat" class="size-5" />
        </button> -->
    </div>
</header>