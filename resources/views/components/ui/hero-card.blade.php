@props(['judul', 'status', 'baris' => [], 'besar' => null, 'kecil' => null, 'persen' => 0, 'href' => null])

@php $keliling = 2 * M_PI * 40; @endphp

<x-ui.card :hijau="true" {{ $attributes }}>
    <div class="flex items-start justify-between">
        <span class="grid size-11 place-items-center rounded-xl bg-white/15"><x-ui.icon nama="folder"
                class="size-5" /></span>
        @if ($href)
            <a href="{{ $href }}" aria-label="Buka {{ $judul }}"
                class="grid size-9 place-items-center rounded-full bg-white text-hijau transition-colors hover:bg-mint"><x-ui.icon
                    nama="arrowUR" class="size-4" /></a>
        @endif
    </div>

    <h2 class="mt-4 text-xl font-semibold">{{ $judul }}</h2>
    <p class="mt-1 flex items-center gap-2 text-sm text-white/80"><span
            class="size-2 rounded-full bg-kuning"></span>{{ $status }}</p>

    <div class="mt-5 flex items-center justify-between gap-6">
        <ul class="space-y-2.5 text-sm text-white/90">
            @foreach ($baris as [$ikon, $teks])
                <li class="flex items-center gap-2.5"><x-ui.icon :nama="$ikon" class="size-4" />{{ $teks }}</li>
            @endforeach
        </ul>

        @if ($besar)
            <div class="relative size-24 shrink-0">
                <svg class="size-24 -rotate-90" viewBox="0 0 96 96" aria-hidden="true">
                    <circle cx="48" cy="48" r="40" fill="none" stroke="white" stroke-opacity="0.18" stroke-width="8" />
                    <circle cx="48" cy="48" r="40" fill="none" stroke="#86efac" stroke-width="8" stroke-linecap="round"
                        stroke-dasharray="{{ round($persen / 100 * $keliling, 1) }} {{ round($keliling, 1) }}" />
                </svg>
                <div class="absolute inset-0 grid place-content-center text-center leading-tight">
                    <span class="text-2xl font-bold">{{ $besar }}</span>
                    <span class="text-xs text-white/75">{{ $kecil }}</span>
                </div>
            </div>
        @endif
    </div>
</x-ui.card>