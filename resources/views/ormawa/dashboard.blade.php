@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    @php
        $warnaStatus = array_map(fn($w) => ['#22c55e' => '#f5b301', '#f5b301' => '#cfe3db'][$w] ?? $w, $status_proker['warna']);
        $warnaBatang = array_map(fn($i) => $i === now()->month - 1 ? '#1f5a4f' : '#cfe3db', array_keys($bulan));
    @endphp
    {{-- Susunan desktop: grid 12 kolom. Responsif menyusul: tiap blok jadi satu kolom di layar kecil. --}}
    <div class="grid grid-cols-12 gap-4">

        <x-ui.card class="col-span-12 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold">{{ $sapaan }}</h1>
                <p class="mt-1 text-sm text-redup">{{ $tanggal }}</p>
            </div>
            <x-ui.tombol ikon="upload" :href="url('ormawa/berkas')">Upload Berkas</x-ui.tombol>
        </x-ui.card>

        <div class="col-span-6 grid grid-cols-2 gap-4">
            @foreach ($statistik as $s)
                <x-ui.stat-card :label="$s['label']" :ikon="$s['ikon']" :nilai="$s['nilai']" :delta="$s['delta']"
                    :naik="$s['naik']" />
            @endforeach
            @foreach ($insight as $i)
                <x-ui.insight :href="url('ormawa/berkas')" :label="$i['label']" :nilai="$i['nilai']" :catatan="$i['catatan']"
                    :warna="$i['warna']" />
            @endforeach
        </div>

        @if ($sorotan)
            <x-ui.hero-card :href="url('ormawa/berkas')" class="col-span-6" :judul="$sorotan['judul']"
                :status="$sorotan['status']" :baris="$sorotan['baris']" :besar="$sorotan['besar']" :kecil="$sorotan['kecil']"
                :persen="$sorotan['persen']" />
        @else
            <x-ui.card class="col-span-6 flex flex-col items-center justify-center text-center">
                <span class="grid size-12 place-items-center rounded-full bg-mint text-hijau"><x-ui.icon nama="check"
                        class="size-6" /></span>
                <h2 class="mt-3 text-base font-semibold">Tidak ada deadline terdekat</h2>
                <p class="mt-1 text-sm text-redup">Semua folder pengumpulan sudah terkirim.</p>
            </x-ui.card>
        @endif

        <x-ui.card class="col-span-8">
            <div class="mb-4">
                <h2 class="text-base font-semibold">Proker per Bulan</h2>
                <p class="text-sm text-redup">Jumlah proker dan progres rata-rata 2025</p>
            </div>
            <div class="h-64"><canvas id="grafikProker" aria-label="Grafik proker per bulan" role="img"></canvas></div>
        </x-ui.card>

        <x-ui.card class="col-span-4">
            <h2 class="text-base font-semibold">Status Proker</h2>
            <p class="mb-4 text-sm text-redup">{{ array_sum($status_proker['data']) }} proker periode ini</p>
            @if ($status_proker['data'])
                <div class="h-56"><canvas id="grafikStatus" aria-label="Status proker" role="img"></canvas></div>
            @else
                <x-ui.empty judul="Belum ada proker" ikon="target" />
            @endif
        </x-ui.card>

        <x-ui.card class="col-span-12">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-base font-semibold">Berkas Terbaru</h2>
                <a href="{{ url('ormawa/berkas') }}" class="text-sm font-semibold text-hijau hover:underline">Lihat
                    semua</a>
            </div>
            <table class="w-full text-left text-sm">
                <thead class="bg-latar text-redup">
                    <tr>
                        <th class="rounded-l-xl px-4 py-2.5 font-medium">Berkas</th>
                        <th class="px-4 py-2.5 font-medium">Folder</th>
                        <th class="px-4 py-2.5 font-medium">Tanggal unggah</th>
                        <th class="rounded-r-xl px-4 py-2.5 font-medium">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-garis/60">
                    @forelse ($berkas_terbaru as $b)
                        <tr>
                            <td class="px-4 py-3">
                                <span class="flex items-center gap-3 font-semibold">
                                    <span class="grid size-9 place-items-center rounded-xl bg-mint text-hijau"><x-ui.icon
                                            nama="file" class="size-4" /></span>{{ $b['nama'] }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-redup">{{ $b['folder'] }}</td>
                            <td class="px-4 py-3 text-redup">{{ $b['tanggal'] }}</td>
                            <td class="px-4 py-3"><x-ui.badge :status="$b['status']" /></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-10 text-center text-redup">Belum ada berkas diunggah.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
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
                    { type: 'bar', label: 'Jumlah proker', data: @json($proker_per_bulan), backgroundColor: '#cfe3db', borderRadius: 6, yAxisID: 'y' },
                    { type: 'line', label: 'Progres (%)', data: @json($progres), borderColor: '#22c55e', tension: 0.4, pointRadius: 0, yAxisID: 'y1' },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: '#e8eeec' } },
                    y1: { position: 'right', min: 0, max: 100, grid: { drawOnChartArea: false } },
                },
                plugins: { legend: { position: 'bottom' } },
            },
        });

        const kanvasStatus = document.getElementById('grafikStatus');
        if (kanvasStatus) {
            new Chart(kanvasStatus, {
                type: 'doughnut',
                data: {
                    labels: @json($status_proker['label']),
                    datasets: [{ data: @json($status_proker['data']), backgroundColor: @json($status_proker['warna']), borderWidth: 0 }],
                },
                options: { cutout: '68%', maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } },
            });
        }
    </script>
@endpush