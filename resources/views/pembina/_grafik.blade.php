@php
    $baris = collect($per_lembaga);
    $totalProker = $baris->sum('proker');
    $rata = $totalProker ? (int) round($baris->sum(fn ($l) => $l['progres'] * $l['proker']) / $totalProker) : 0;

    $totalBerkas = $baris->sum('berkas');
    $diterima = $baris->sum('diterima');
    $menunggu = (int) $statistik[3]['nilai'];
    $kelengkapan = [
        ['Diterima', $diterima, '#1f5a4f'],
        ['Menunggu', $menunggu, '#f5b301'],
        ['Ditolak', max(0, $totalBerkas - $diterima - $menunggu), '#d5dedb'],
    ];
@endphp

<x-ui.card class="col-span-6">
    <h2 class="text-base font-semibold">Progres {{ $semua ? 'Semua Ormawa' : 'Ormawa Binaan' }}</h2>
    <div class="relative mx-auto mt-4 max-w-72">
        <svg viewBox="0 0 200 112" class="w-full" role="img" aria-label="Rata-rata progres {{ $rata }}%">
            <path d="M 14 104 A 86 86 0 0 1 186 104" fill="none" stroke="#e3efea" stroke-width="22" />
            <path d="M 14 104 A 86 86 0 0 1 186 104" fill="none" stroke="#1f5a4f" stroke-width="22" pathLength="100" stroke-dasharray="{{ $rata }} 100" />
        </svg>
        <div class="absolute inset-x-0 bottom-0 text-center">
            <p class="text-3xl font-bold">{{ $rata }}%</p>
            <p class="text-xs text-redup">Rata-rata progres proker</p>
        </div>
    </div>
</x-ui.card>

<x-ui.card class="col-span-6">
    <h2 class="mb-4 text-base font-semibold">Kelengkapan Berkas</h2>
    @if ($totalBerkas)
        <div class="flex items-center gap-8">
            <div class="relative size-40 shrink-0">
                <canvas id="grafikBerkas" role="img" aria-label="Kelengkapan berkas"></canvas>
                <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center">
                    <span class="text-3xl font-bold">{{ $totalBerkas }}</span>
                    <span class="text-xs text-redup">Total berkas</span>
                </div>
            </div>
            <ul class="flex-1 space-y-3 text-sm">
                @foreach ($kelengkapan as [$label, $jumlah, $warna])
                    <li class="flex items-center gap-2">
                        <span class="size-2.5 shrink-0 rounded-full" style="background: {{ $warna }}"></span>
                        <span class="flex-1">{{ $label }}</span>
                        <span class="font-semibold">{{ round($jumlah / $totalBerkas * 100) }}%</span>
                    </li>
                @endforeach
            </ul>
        </div>
    @else
        <p class="text-sm text-redup">Belum ada berkas.</p>
    @endif
</x-ui.card>

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <script>
        const kanvas = document.getElementById('grafikBerkas');
        if (kanvas) {
            new Chart(kanvas, {
                type: 'doughnut',
                data: {
                    labels: @json(array_column($kelengkapan, 0)),
                    datasets: [{ data: @json(array_column($kelengkapan, 1)), backgroundColor: @json(array_column($kelengkapan, 2)), borderWidth: 0 }],
                },
                options: { cutout: '68%', maintainAspectRatio: false, plugins: { legend: { display: false } } },
            });
        }
    </script>
@endpush