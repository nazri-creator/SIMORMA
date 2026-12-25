@extends('layouts.app')

@section('title', 'Laporan')

@section('content')
    @php
        $fmt = fn ($v) => $v === null ? null : ($v >= 0 ? '↑ ' : '↓ ').abs($v).'%';
        $tahun = range(now()->year, now()->year - 5);
    @endphp

    <x-ui.page-header judul="Laporan" sub="Rekap lembaga yang Anda pantau" />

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
                <div class="w-32"><x-ui.select label="Tahun" name="tahun" :opsi="array_combine($tahun, $tahun)" :value="$d['tahun']" /></div>
                @if ($d['periode'] !== 'tahun')
                    <div class="w-44">
                        <x-ui.select :label="$d['periode'] === 'bulan' ? 'Bulan' : 'Semester'" name="nomor" :value="$d['nomor']"
                            :opsi="$d['periode'] === 'bulan'
                                ? array_combine(range(1, 12), ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'])
                                : [1 => 'Semester 1 (Jan–Jun)', 2 => 'Semester 2 (Jul–Des)']" />
                    </div>
                @endif
                <div class="w-64"><x-ui.select label="Lembaga" name="lembaga" kosong="Semua lembaga" :opsi="$lembagaOpsi" :value="$d['id_lembaga']" /></div>
                <x-ui.tombol type="submit" jenis="garis">Terapkan</x-ui.tombol>
            </form>
        </div>
    </x-ui.card>

    <div class="grid grid-cols-12 gap-4">
        <div class="col-span-4 grid content-start gap-4">
            <x-ui.stat-card label="Proker" ikon="target" :nilai="$d['proker']" :delta="$fmt($d['proker_delta'])" :naik="($d['proker_delta'] ?? 0) >= 0" />
            <x-ui.stat-card label="Berkas masuk" ikon="file" :nilai="$d['berkas']" :delta="$fmt($d['berkas_delta'])" :naik="($d['berkas_delta'] ?? 0) >= 0" />
            <x-ui.stat-card label="Berkas diterima" ikon="check" :nilai="$d['diterima']" />
            <x-ui.card>
                <h2 class="text-sm font-semibold">Status berkas · {{ $d['label'] }}</h2>
                <div class="mt-3 flex gap-2">
                    @foreach ($d['status'] as $st => $n)
                        <x-ui.badge :status="$st">{{ ucfirst($st) }} {{ $n }}</x-ui.badge>
                    @endforeach
                </div>
            </x-ui.card>
        </div>

        <x-ui.card class="col-span-8">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-base font-semibold">Berkas Masuk per Bulan</h2>
                <span class="text-sm font-semibold text-hijau">{{ $d['tahun'] }}</span>
            </div>
            <div class="h-72"><canvas id="grafikBerkas" role="img" aria-label="Grafik berkas masuk per bulan"></canvas></div>
        </x-ui.card>

        <x-ui.card class="col-span-12">
            <h2 class="mb-3 text-base font-semibold">Per Lembaga · {{ $d['label'] }}</h2>
            <table class="w-full text-left text-sm">
                <thead class="bg-latar text-redup">
                    <tr>
                        <th class="rounded-l-xl px-4 py-2.5 font-medium">Lembaga</th>
                        <th class="px-4 py-2.5 font-medium">Proker</th>
                        <th class="px-4 py-2.5 font-medium">Berkas</th>
                        <th class="px-4 py-2.5 font-medium">Diterima</th>
                        <th class="rounded-r-xl px-4 py-2.5 font-medium">Terlambat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-garis/60">
                    @forelse ($d['per_lembaga'] as $r)
                        <tr>
                            <td class="px-4 py-3 font-semibold">{{ $r['nama'] }}</td>
                            <td class="px-4 py-3">{{ $r['proker'] }}</td>
                            <td class="px-4 py-3">{{ $r['berkas'] }}</td>
                            <td class="px-4 py-3">{{ $r['diterima'] }}</td>
                            <td class="px-4 py-3">{{ $r['terlambat'] }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-10 text-center text-redup">Belum ada data pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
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