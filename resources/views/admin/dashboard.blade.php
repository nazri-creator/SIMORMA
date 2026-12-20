@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <x-ui.page-header judul="Dashboard Admin" :sub="'Ringkasan sistem · Tahun '.$tahun">
        <x-ui.tombol jenis="garis" ikon="building" :href="route('admin.ormawa.create')">Tambah Lembaga</x-ui.tombol>
        <x-ui.tombol ikon="plus" :href="route('admin.user.create')">Buat Akun</x-ui.tombol>
    </x-ui.page-header>

    <div class="grid grid-cols-12 gap-4">

        @foreach ($statistik as $s)
            <x-ui.stat-card class="col-span-3" :label="$s['label']" :ikon="$s['ikon']" :nilai="$s['nilai']" />
        @endforeach

        <x-ui.card class="col-span-8">
            <h2 class="text-base font-semibold">Berkas Masuk per Bulan</h2>
            <p class="mb-4 text-sm text-redup">Berkas tepat waktu dan terlambat, {{ $tahun }}</p>
            @if (array_sum($tepat) + array_sum($terlambat) === 0)
                <x-ui.empty judul="Belum ada berkas masuk" sub="Grafik akan terisi setelah Ormawa mengunggah berkas." ikon="file" />
            @else
                <div class="h-64"><canvas id="grafikBerkas" role="img" aria-label="Berkas masuk per bulan"></canvas></div>
            @endif
        </x-ui.card>

        <x-ui.card class="col-span-4">
            <h2 class="text-base font-semibold">Status Proker</h2>
            <p class="mb-4 text-sm text-redup">{{ array_sum($status_proker['data']) }} proker</p>
            @if ($status_proker['data'])
                <div class="h-56"><canvas id="grafikStatus" role="img" aria-label="Status proker"></canvas></div>
            @else
                <x-ui.empty judul="Belum ada proker" ikon="target" />
            @endif
        </x-ui.card>

        <x-ui.card class="col-span-5">
            <h2 class="mb-4 text-base font-semibold">Pengguna per Peran</h2>
            <div class="space-y-4">
                @forelse ($pengguna_per_peran as $p)
                    <div>
                        <div class="mb-1.5 flex items-center justify-between text-sm">
                            <span class="font-medium">{{ $p['label'] }}</span>
                            <span class="text-redup">{{ $p['jumlah'] }} akun · {{ $p['persen'] }}%</span>
                        </div>
                        <x-ui.progress :nilai="$p['persen']" />
                    </div>
                @empty
                    <p class="py-6 text-center text-sm text-redup">Belum ada pengguna.</p>
                @endforelse
            </div>
        </x-ui.card>

        <x-ui.card class="col-span-7">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-base font-semibold">Aktivitas Terbaru</h2>
                <a href="{{ url('admin/log') }}" class="text-sm font-semibold text-hijau hover:underline">Lihat log</a>
            </div>
            <ul class="divide-y divide-garis/60">
                @forelse ($aktivitas as $a)
                    <li class="flex items-start justify-between gap-4 py-3">
                        <div>
                            <p class="text-sm font-semibold">{{ $a['aksi'] }}</p>
                            <p class="text-xs text-redup">{{ $a['nama'] }}@if ($a['keterangan']) · {{ $a['keterangan'] }}@endif</p>
                        </div>
                        <span class="shrink-0 text-xs text-redup">{{ $a['waktu'] }}</span>
                    </li>
                @empty
                    <li class="py-8 text-center text-sm text-redup">Belum ada aktivitas tercatat.</li>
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
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: { stacked: true, grid: { display: false } },
                        y: { stacked: true, beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#e8eeec' } },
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