@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    @php
        $total = array_sum($status_proker['data']);
        // Selesai hijau tua, Berjalan kuning, Menunggu mint
        $warnaStatus = array_map(fn ($w) => ['#22c55e' => '#f5b301', '#f5b301' => '#cfe3db'][$w] ?? $w, $status_proker['warna']);
        // Bulan berjalan hijau tua, lainnya mint
        $warnaBatang = array_map(fn ($i) => $i === now()->month - 1 ? '#1f5a4f' : '#cfe3db', array_keys($bulan));
    @endphp

    <div class="space-y-4 pt-4">
        <x-ui.card class="space-y-3">
            <div>
                <h1 class="text-xl font-bold">{{ $sapaan }}</h1>
                <p class="text-sm text-redup">{{ $tanggal }}</p>
            </div>
            <x-ui.tombol ikon="upload" :href="url('ormawa/berkas')" class="w-full">Upload Berkas</x-ui.tombol>
        </x-ui.card>

        <div class="grid grid-cols-2 gap-3">
            @foreach ($statistik as $s)
                <x-ui.stat-card :label="$s['label']" :ikon="$s['ikon']" :nilai="$s['nilai']" :delta="$s['delta']" :naik="$s['naik']" />
            @endforeach
            @foreach ($insight as $i)
                <x-ui.insight :href="url('ormawa/berkas')" :label="$i['label']" :nilai="$i['nilai']" :catatan="$i['catatan']" :warna="$i['warna']" />
            @endforeach
        </div>

        @if ($sorotan)
            <x-ui.hero-card :href="url('ormawa/berkas')" :judul="$sorotan['judul']" :status="$sorotan['status']"
                :baris="$sorotan['baris']" :besar="$sorotan['besar']" :kecil="$sorotan['kecil']" :persen="$sorotan['persen']" />
        @endif

        <x-ui.card>
            <h2 class="mb-3 text-base font-semibold">Progres Proker per Bulan</h2>
            <div class="h-56"><canvas id="grafikProker" aria-label="Grafik proker per bulan" role="img"></canvas></div>
        </x-ui.card>

        <x-ui.card>
            <h2 class="mb-3 text-base font-semibold">Status Proker</h2>
            @if ($total)
                <div class="flex items-center gap-4">
                    <div class="relative size-32 shrink-0">
                        <canvas id="grafikStatus" aria-label="Status proker" role="img"></canvas>
                        <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center">
                            <span class="text-2xl font-bold">{{ $total }}</span>
                            <span class="text-[10px] text-redup">Total proker</span>
                        </div>
                    </div>
                    <ul class="min-w-0 flex-1 space-y-2 text-sm">
                        @foreach ($status_proker['label'] as $i => $nama)
                            <li class="flex items-center gap-2">
                                <span class="size-2.5 shrink-0 rounded-full" style="background: {{ $warnaStatus[$i] }}"></span>
                                <span class="min-w-0 flex-1 truncate">{{ $nama }}</span>
                                <span class="font-semibold">{{ round($status_proker['data'][$i] / $total * 100) }}%</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @else
                <p class="text-sm text-redup">Belum ada proker.</p>
            @endif
        </x-ui.card>

        <x-ui.card>
            <div class="mb-2 flex items-center justify-between">
                <h2 class="text-base font-semibold">Berkas Terbaru</h2>
                <a href="{{ url('ormawa/berkas') }}" class="py-2 text-sm font-semibold text-hijau">Lihat semua</a>
            </div>
            <ul class="divide-y divide-garis/60">
                @forelse ($berkas_terbaru as $b)
                    <li class="flex items-center gap-3 py-3">
                        <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-mint text-hijau"><x-ui.icon nama="folder" class="size-5" /></span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold">{{ $b['nama'] }}</p>
                            <p class="truncate text-xs text-redup">{{ $b['folder'] }} · {{ $b['tanggal'] }}</p>
                        </div>
                        <x-ui.badge :status="$b['status']" />
                    </li>
                @empty
                    <li class="py-6 text-center text-sm text-redup">Belum ada berkas diunggah.</li>
                @endforelse
            </ul>
        </x-ui.card>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <script>
        new Chart(document.getElementById('grafikProker'), {
            data: {
                labels: @json($bulan),
                datasets: [
                    { type: 'bar', label: 'Jumlah proker', data: @json($proker_per_bulan), backgroundColor: @json($warnaBatang), borderRadius: 4, yAxisID: 'y' },
                    { type: 'line', label: 'Progres (%)', data: @json($progres), borderColor: '#22c55e', backgroundColor: '#22c55e', tension: 0.4, pointRadius: 0, yAxisID: 'y1' },
                ],
            },
            options: {
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                scales: {
                    x: { grid: { display: false }, ticks: { font: { size: 10 } } },
                    y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#e8eeec' } },
                    y1: { display: false, min: 0, max: 100 },
                },
                plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8 } } },
            },
        });

        const kanvasStatus = document.getElementById('grafikStatus');
        if (kanvasStatus) {
            new Chart(kanvasStatus, {
                type: 'doughnut',
                data: {
                    labels: @json($status_proker['label']),
                    datasets: [{ data: @json($status_proker['data']), backgroundColor: @json($warnaStatus), borderWidth: 0 }],
                },
                options: { cutout: '68%', maintainAspectRatio: false, plugins: { legend: { display: false } } },
            });
        }
    </script>
@endpush