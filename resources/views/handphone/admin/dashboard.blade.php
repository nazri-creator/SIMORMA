@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <div class="space-y-3 pt-3">
        <x-ui.card>
            <h1 class="text-xl font-bold">Dashboard Admin</h1>
            <p class="text-xs text-redup">Ringkasan sistem · Tahun {{ $tahun }}</p>
            <div class="mt-3 grid grid-cols-2 gap-2">
                <x-ui.tombol ikon="plus" :href="route('admin.user.create')">Buat Akun</x-ui.tombol>
                <x-ui.tombol jenis="garis" ikon="building" :href="route('admin.ormawa.create')">Lembaga</x-ui.tombol>
            </div>
        </x-ui.card>

        <div class="grid grid-cols-2 gap-3">
            @foreach ($statistik as $s)
                <x-ui.stat-card :label="$s['label']" :ikon="$s['ikon']" :nilai="$s['nilai']" />
            @endforeach
        </div>

        <x-ui.card>
            <h2 class="text-base font-semibold">Berkas Masuk per Bulan</h2>
            <p class="mb-3 text-xs text-redup">Tepat waktu dan terlambat, {{ $tahun }}</p>
            @if (array_sum($tepat) + array_sum($terlambat) === 0)
                <p class="text-sm text-redup">Belum ada berkas masuk.</p>
            @else
                <div class="h-56"><canvas id="grafikBerkas" role="img" aria-label="Berkas masuk per bulan"></canvas></div>
            @endif
        </x-ui.card>

        <x-ui.card>
            <h2 class="mb-3 text-base font-semibold">Status Proker</h2>
            @if ($status_proker['data'])
                <div class="h-56"><canvas id="grafikStatus" role="img" aria-label="Status proker"></canvas></div>
            @else
                <p class="text-sm text-redup">Belum ada proker.</p>
            @endif
        </x-ui.card>

        <x-ui.card>
            <h2 class="mb-3 text-base font-semibold">Pengguna per Peran</h2>
            <div class="space-y-3">
                @forelse ($pengguna_per_peran as $p)
                    <div>
                        <div class="mb-1 flex justify-between text-sm">
                            <span class="font-medium">{{ $p['label'] }}</span>
                            <span class="text-redup">{{ $p['jumlah'] }} akun</span>
                        </div>
                        <x-ui.progress :nilai="$p['persen']" />
                    </div>
                @empty
                    <p class="text-sm text-redup">Belum ada pengguna.</p>
                @endforelse
            </div>
        </x-ui.card>

        <x-ui.card>
            <div class="mb-2 flex items-center justify-between">
                <h2 class="text-base font-semibold">Aktivitas Terbaru</h2>
                <a href="{{ url('admin/log') }}" class="py-2 text-sm font-semibold text-hijau">Lihat log</a>
            </div>
            <ul class="divide-y divide-garis/60">
                @forelse ($aktivitas as $a)
                    <li class="py-3">
                        <p class="text-sm font-semibold">{{ $a['aksi'] }}</p>
                        <p class="text-xs text-redup">{{ $a['nama'] }}@if ($a['keterangan']) · {{ $a['keterangan'] }}@endif</p>
                        <p class="text-xs text-redup">{{ $a['waktu'] }}</p>
                    </li>
                @empty
                    <li class="py-6 text-center text-sm text-redup">Belum ada aktivitas tercatat.</li>
                @endforelse
            </ul>
        </x-ui.card>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <script>
        const kanvasBerkas = document.getElementById('grafikBerkas');
        if (kanvasBerkas) {
            new Chart(kanvasBerkas, {
                type: 'bar',
                data: {
                    labels: @json($bulan),
                    datasets: [
                        { label: 'Tepat waktu', data: @json($tepat), backgroundColor: '#1f5a4f', borderRadius: 4 },
                        { label: 'Terlambat', data: @json($terlambat), backgroundColor: '#ef4444', borderRadius: 4 },
                    ],
                },
                options: {
                    maintainAspectRatio: false,
                    scales: {
                        x: { stacked: true, grid: { display: false }, ticks: { font: { size: 10 } } },
                        y: { stacked: true, beginAtZero: true, ticks: { precision: 0 } },
                    },
                    plugins: { legend: { position: 'bottom' } },
                },
            });
        }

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