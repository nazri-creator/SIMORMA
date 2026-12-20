<aside class="sticky top-0 flex h-screen w-64 shrink-0 flex-col border-r border-garis bg-white px-4 py-6">
    <a href="{{ url($role) }}" class="mb-8 flex items-center gap-3 px-2">
        <span class="grid size-9 place-items-center rounded-xl bg-hijau text-sm font-bold text-white">SM</span>
        <span class="text-base font-bold tracking-wide">SIMORMAWA</span>
    </a>

    <nav class="flex flex-1 flex-col gap-1 overflow-y-auto" aria-label="Menu utama">
        @foreach ($menu['utama'] as $m)
            @php $t = $tautan($m); @endphp
            <a href="{{ $t['url'] }}" @if ($t['aktif']) aria-current="page" @endif @class([
                'flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-colors',
                'bg-hijau text-white' => $t['aktif'],
                'text-redup hover:bg-mint hover:text-hijau' => !$t['aktif'],
            ])>
                <x-ui.icon :nama="$t['ikon']" class="size-5" />{{ $t['label'] }}
            </a>
        @endforeach

        @if ($menu['tambahan'])
            <p class="mb-1 mt-6 px-3 text-xs font-semibold text-redup">Lainnya</p>
            @foreach ($menu['tambahan'] as $m)
                @php $t = $tautan($m); @endphp
                <a href="{{ $t['url'] }}" @if ($t['aktif']) aria-current="page" @endif @class([
                    'flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-colors',
                    'bg-hijau text-white' => $t['aktif'],
                    'text-redup hover:bg-mint hover:text-hijau' => !$t['aktif'],
                ])>
                    <x-ui.icon :nama="$t['ikon']" class="size-5" />{{ $t['label'] }}
                </a>
            @endforeach
        @endif
    </nav>

    <div class="mt-4 border-t border-garis pt-4">
        <div class="flex items-center gap-3 px-2">
            <span
                class="grid size-10 shrink-0 place-items-center rounded-full bg-hijau text-sm font-bold text-white">{{ $inisial }}</span>
            <div class="min-w-0">
                <p class="truncate text-sm font-semibold">{{ $pengguna->nama_pengguna }}</p>
                <p class="truncate text-xs text-redup">{{ $pengguna->nama_lembaga }}</p>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}" class="mt-3">
            @csrf
            <button type="submit"
                class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-redup transition-colors hover:bg-red-50 hover:text-merah">
                <x-ui.icon nama="logout" class="size-5" />Keluar
            </button>
        </form>
    </div>
</aside>