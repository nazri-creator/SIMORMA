@props(['label', 'nilai', 'catatan', 'warna' => 'text-redup', 'href' => null])

<x-ui.card {{ $attributes->class(['relative transition-colors hover:border-hijau' => $href]) }}>
    <div class="flex items-center justify-between">
        <span class="text-sm text-redup">{{ $label }}</span>
        @if ($href)
            <a href="{{ $href }}" aria-label="Buka {{ $label }}"
                class="grid size-8 place-items-center rounded-full border border-garis transition-colors after:absolute after:inset-0 hover:bg-mint hover:text-hijau"><x-ui.icon nama="arrowUR" class="size-4" /></a>
        @endif
    </div>
    <p class="mt-2 text-3xl font-bold">{{ $nilai }}</p>
    <p class="mt-1 text-xs font-medium {{ $warna }}">{{ $catatan }}</p>
</x-ui.card>