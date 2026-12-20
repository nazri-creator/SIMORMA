@extends('layouts.app')

@section('title', 'Laporan')

@section('content')
    <x-ui.page-header judul="Laporan" sub="Rekap seluruh Ormawa">
        <x-ui.tombol jenis="garis" ikon="chart" :href="route('admin.laporan.excel', request()->query())">Ekspor Excel</x-ui.tombol>
        <x-ui.tombol ikon="file" :href="route('admin.laporan.pdf', request()->query())">Ekspor PDF</x-ui.tombol>
    </x-ui.page-header>

    <x-ui.card class="mb-4">
        <div class="flex items-end gap-4">
            <div class="inline-flex rounded-xl bg-mint p-1">
                @foreach (['bulan' => 'Bulan', 'semester' => 'Semester', 'tahun' => 'Tahun'] as $nilai => $label)
                    <a href="{{ request()->fullUrlWithQuery(['periode' => $nilai, 'nomor' => null]) }}" @class([
                        'rounded-lg px-5 py-2 text-sm font-semibold transition-colors',
                        'bg-hijau text-white' => $d['periode'] === $nilai,
                        'text-hijau hover:bg-mint-tua' => $d['periode'] !== $nilai,
                    ])>{{ $label }}</a>
                @endforeach
            </div>

            <form method="GET" class="flex flex-1 items-end gap-3">
                <input type="hidden" name="periode" value="{{ $d['periode'] }}">
                <div class="w-32">
                    <x-ui.select label="Tahun" name="tahun" :opsi="array_combine(range(now()->year, now()->year - 5), range(now()->year, now()->year - 5))" :value="$d['tahun']" />
                </div>
                @if ($d['periode'] !== 'tahun')
                    <div class="w-44">
                        <x-ui.select :label="$d['periode'] === 'bulan' ? 'Bulan' : 'Semester'" name="nomor" :value="$d['nomor']"
                            :opsi="$d['periode'] === 'bulan'
                                ? array_combine(range(1, 12), ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'])
                                : [1 => 'Semester 1 (Jan–Jun)', 2 => 'Semester 2 (Jul–Des)']" />
                    </div>
                @endif
                <div class="w-64">
                    <x-ui.select label="Ormawa" name="lembaga" kosong="Semua Ormawa" :value="$d['id_lembaga']"
                        :opsi="$lembaga->pluck('nama_lembaga', 'id_lembaga')" />
                </div>
                <x-ui.tombol type="submit" jenis="garis">Terapkan</x-ui.tombol>
            </form>
        </div>
    </x-ui.card>

    <div class="grid grid-cols-12 gap-4">
        <div class="col-span-4 grid content-start gap-4">
            <x-ui.stat-card label="Proker" ikon="target" :nilai="$d['proker']"
                :delta="$d['proker_delta'] === null ? null : ($d['proker_delta'] >= 0 ? '↑ ' : '↓ ').abs($d['proker_delta']).'%'" :naik="($d['proker_delta'] ?? 0) >= 0" />
            <x-ui.stat-card label="Berkas diterima" ikon="check" :nilai="$d['diterima']"
                :delta="$d['diterima_delta'] === null ? null : ($d['diterima_delta'] >= 0 ? '↑ ' : '↓ ').abs($d['diterima_delta']).'%'" :naik="($d['diterima_delta'] ?? 0) >= 0" />
            <p class="px-1 text-xs text-redup">{{ $d['label'] }} · {{ $d['nama_lembaga'] }}. Persentase dibandingkan periode sebelumnya.</p>
        </div>

        <x-ui.card class="col-span-8">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-base font-semibold">Berkas Masuk per Bulan</h2>
                <span class="text-sm font-semibold text-hijau">{{ $d['tahun'] }}</span>
            </div>
            <div class="h-72"><canvas id="grafikBerkas" role="img" aria-label="Grafik berkas masuk per bulan"></canvas></div>
            <p class="mt-3 flex items-center gap-2 text-xs text-redup"><span class="size-2.5 rounded-full bg-hijau"></span>Berkas masuk (bulan periode terpilih lebih tua warnanya)</p>
        </x-ui.card>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <script>
        new Chart(document.getElementById('grafikBerkas'), {
            type: 'bar',
            data: {
                labels: @json($d['bulan']),
                datasets: [{
                    label: 'Berkas masuk',
                    data: @json($d['berkas_per_bulan']),
                    backgroundColor: @json(collect($d['aktif'])->map(fn ($a) => $a ? '#1f5a4f' : '#cfe3db')),
                    borderRadius: 6,
                }],
            },
            options: {
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } }, x: { grid: { display: false } } },
            },
        });
    </script>
@endpush