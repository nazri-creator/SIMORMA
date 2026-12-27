@extends('layouts.app')

@section('title', 'Laporan')

@section('content')
    @php
        $fmt = fn ($v) => $v === null ? null : ($v >= 0 ? '↑ ' : '↓ ').abs($v).'%';
        $tahun = range(now()->year, now()->year - 5);
        $sorot = $d['periode'] === 'bulan' ? $d['nomor'] : ($d['tahun'] === now()->year ? now()->month : null);
        $warnaBatang = collect(range(1, 12))->map(fn ($b) => $b === $sorot ? '#1f5a4f' : '#cfe3db')->all();
        $warnaAvatar = ['bg-biru', 'bg-oranye', 'bg-ungu', 'bg-hijau'];
    @endphp

    <div class="space-y-3 pt-3">
        <p class="text-sm text-redup">Rekap proker dan berkas</p>

        <div class="flex rounded-xl bg-mint p-1 text-center text-sm font-semibold">
            @foreach (['bulan' => 'Bulan', 'semester' => 'Semester', 'tahun' => 'Tahun'] as $nilai => $label)
                <a href="{{ request()->fullUrlWithQuery(['periode' => $nilai, 'nomor' => null]) }}" @class([
                    'flex-1 rounded-lg py-2',
                    'bg-hijau text-white' => $d['periode'] === $nilai,
                    'text-hijau' => $d['periode'] !== $nilai,
                ])>{{ $label }}</a>
            @endforeach
        </div>

        <form method="GET" class="space-y-3">
            <input type="hidden" name="periode" value="{{ $d['periode'] }}">
            <x-ui.select label="Ormawa" name="lembaga" kosong="Semua Ormawa" :opsi="$lembagaOpsi" :value="$d['id_lembaga']" onchange="this.form.submit()" />
            <div class="grid grid-cols-2 gap-3">
                <x-ui.select label="Tahun" name="tahun" :opsi="array_combine($tahun, $tahun)" :value="$d['tahun']" onchange="this.form.submit()" />
                @if ($d['periode'] !== 'tahun')
                    <x-ui.select :label="$d['periode'] === 'bulan' ? 'Bulan' : 'Semester'" name="nomor" :value="$d['nomor']" onchange="this.form.submit()"
                        :opsi="$d['periode'] === 'bulan'
                            ? array_combine(range(1, 12), ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'])
                            : [1 => 'Semester 1', 2 => 'Semester 2']" />
                @endif
            </div>
        </form>

        <div class="grid grid-cols-2 gap-3">
            <x-ui.stat-card label="Proker" ikon="target" :nilai="$d['proker']" :delta="$fmt($d['proker_delta'])" :naik="($d['proker_delta'] ?? 0) >= 0" />
            <x-ui.stat-card label="Berkas diterima" ikon="check" :nilai="$d['diterima']" />
        </div>

        <x-ui.card>
            <div class="flex items-center justify-between">
                <h2 class="text-base font-semibold">Berkas Masuk per Bulan</h2>
                <span class="text-sm font-semibold text-hijau">{{ $d['tahun'] }}</span>
            </div>
            <p class="mb-3 text-xs text-redup">{{ $d['berkas'] }} berkas · {{ $d['label'] }} {{ $fmt($d['berkas_delta']) }}</p>
            <div class="h-52"><canvas id="grafikBerkas" role="img" aria-label="Grafik berkas masuk per bulan"></canvas></div>
        </x-ui.card>

        <x-ui.card>
            <h2 class="text-base font-semibold">Rekap per Ormawa</h2>
            <ul class="mt-2 divide-y divide-garis/60">
                @forelse ($d['per_lembaga'] as $r)
                    <li class="flex items-center gap-3 py-3">
                        <span class="grid size-10 shrink-0 place-items-center rounded-full text-xs font-bold text-white {{ $warnaAvatar[$loop->index % 4] }}">{{ mb_strtoupper(mb_substr($r['nama'], 0, 2)) }}</span>
                        <div class="min-w-0 flex-1">
                            <p class="break-words text-sm font-semibold">{{ $r['nama'] }}</p>
                            <p class="text-xs text-redup">{{ $r['proker'] }} proker · {{ $r['terlambat'] }} terlambat</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-bold">{{ $r['diterima'] }}/{{ $r['berkas'] }}</p>
                            <p class="text-[10px] text-redup">diterima</p>
                        </div>
                    </li>
                @empty
                    <li class="py-6 text-center text-sm text-redup">Belum ada data pada periode ini.</li>
                @endforelse
            </ul>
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
                datasets: [{ label: 'Berkas masuk', data: @json($d['berkas_per_bulan']), backgroundColor: @json($warnaBatang), borderRadius: 4 }],
            },
            options: {
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: false }, ticks: { font: { size: 10 } } },
                    y: { beginAtZero: true, ticks: { precision: 0 } },
                },
            },
        });
    </script>
@endpush