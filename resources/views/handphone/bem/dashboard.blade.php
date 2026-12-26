@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    @php
        $tujuan = url($role.'/berkas');
        $daftar = url($role === 'dpm' ? 'dpm/lembaga' : 'bem/ormawa');
    @endphp

    <div class="space-y-3 pt-3">
        <x-ui.card>
            <h1 class="text-xl font-bold">{{ $sapaan }}</h1>
            <p class="text-xs text-redup">{{ $tanggal }}</p>
            <x-ui.tombol ikon="chart" :href="url($role.'/laporan')" class="mt-3 w-full">Lihat Laporan</x-ui.tombol>
        </x-ui.card>

        <div class="grid grid-cols-2 gap-3">
            @foreach ($statistik as $s)
                <x-ui.stat-card :label="$s['label']" :ikon="$s['ikon']" :nilai="$s['nilai']" :delta="$s['delta']" :naik="$s['naik']" />
            @endforeach
        </div>

        @if ($sorotan)
            <x-ui.hero-card :href="$tujuan" :judul="$sorotan['judul']" :status="$sorotan['status']"
                :baris="$sorotan['baris']" :besar="$sorotan['besar']" :kecil="$sorotan['kecil']" :persen="$sorotan['persen']" />
        @endif

        <div class="grid grid-cols-2 gap-3">
            @foreach ($insight as $i)
                <x-ui.insight :href="$tujuan" :label="$i['label']" :nilai="$i['nilai']" :catatan="$i['catatan']" :warna="$i['warna']" />
            @endforeach
        </div>

        <x-ui.card>
            <div class="mb-3 flex items-center justify-between">
                <h2 class="text-base font-semibold">Proker & Berkas Saya</h2>
                <a href="{{ $tujuan }}" class="py-2 text-sm font-semibold text-hijau">Lihat</a>
            </div>
            <ul class="space-y-4">
                @foreach ($milik_saya as $m)
                    <li>
                        <div class="flex items-center gap-3">
                            <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-mint text-hijau"><x-ui.icon :nama="$m['ikon']" class="size-5" /></span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-semibold">{{ $m['judul'] }}</p>
                                <p class="text-xs text-redup">{{ $m['sub'] }}</p>
                            </div>
                            @if ($m['badge'])
                                <x-ui.badge :status="$m['badge']" />
                            @else
                                <span class="text-sm font-semibold text-hijau">{{ $m['persen'] }}%</span>
                            @endif
                        </div>
                        <div class="mt-2"><x-ui.progress :nilai="$m['persen']" /></div>
                    </li>
                @endforeach
            </ul>
        </x-ui.card>

        <x-ui.card>
            <div class="mb-3 flex items-start justify-between gap-2">
                <div>
                    <h2 class="text-base font-semibold">Proker per Bulan</h2>
                    <p class="text-xs text-redup">Jumlah proker dan progres rata-rata</p>
                </div>
                <form method="GET">
                    @if ($jenis)<input type="hidden" name="jenis" value="{{ $jenis }}">@endif
                    <select name="tahun" aria-label="Tahun" onchange="this.form.submit()"
                        class="rounded-xl border border-garis bg-white px-3 py-2 text-base">
                        @foreach (range(now()->year, now()->year - 5) as $t)
                            <option value="{{ $t }}" @selected($t === $tahun)>{{ $t }}</option>
                        @endforeach
                    </select>
                </form>
            </div>
            <div class="h-56"><canvas id="grafikProker" aria-label="Grafik proker per bulan" role="img"></canvas></div>
        </x-ui.card>

        <x-ui.card>
            <h2 class="mb-3 text-base font-semibold">Progres Proker</h2>
            @if ($status_proker['total'])
                <div class="flex items-center gap-4">
                    <div class="relative size-32 shrink-0">
                        <canvas id="grafikStatus" aria-label="Progres proker" role="img"></canvas>
                        <div class="pointer-events-none absolute inset-0 grid place-content-center text-center leading-tight">
                            <span class="text-2xl font-bold">{{ $status_proker['total'] }}</span>
                            <span class="text-[10px] text-redup">Total proker</span>
                        </div>
                    </div>
                    <ul class="min-w-0 flex-1 space-y-2 text-sm">
                        @foreach ($status_proker['label'] as $i => $nama)
                            <li class="flex items-center gap-2">
                                <span class="size-2.5 shrink-0 rounded-full" style="background: {{ $status_proker['warna'][$i] }}"></span>
                                <span class="flex-1 truncate">{{ $nama }}</span>
                                <span class="font-semibold">{{ round($status_proker['data'][$i] / $status_proker['total'] * 100) }}%</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @else
                <p class="text-sm text-redup">Belum ada proker.</p>
            @endif
        </x-ui.card>

        <x-ui.card>
            <div class="mb-3 flex items-center justify-between">
                <h2 class="text-base font-semibold">Progres per Ormawa</h2>
                <a href="{{ $daftar }}" class="py-2 text-sm font-semibold text-hijau">Lihat semua</a>
            </div>
            <ul class="space-y-4">
                @forelse ($per_ormawa as $o)
                    <li>
                        <div class="flex items-center gap-3">
                            <x-ui.avatar-lembaga :lembaga="\App\Models\Lembaga::find($o['id'])" class="size-10 text-xs" />
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-semibold">{{ $o['nama'] }}</p>
                                <p class="text-xs text-redup">{{ $o['proker'] }} proker</p>
                            </div>
                            <span class="text-sm font-semibold">{{ $o['persen'] }}%</span>
                        </div>
                        <div class="mt-2"><x-ui.progress :nilai="$o['persen']" /></div>
                    </li>
                @empty
                    <li class="text-sm text-redup">Belum ada Ormawa.</li>
                @endforelse
            </ul>
        </x-ui.card>

        <x-ui.card>
            <div class="mb-2 flex items-center justify-between">
                <h2 class="text-base font-semibold">Berkas Terbaru</h2>
                <a href="{{ $tujuan }}" class="py-2 text-sm font-semibold text-hijau">Lihat semua</a>
            </div>
            <div class="mb-2 flex gap-2 overflow-x-auto">
                @foreach ($filter_jenis as $nilai => $label)
                    <a href="{{ request()->fullUrlWithQuery(['jenis' => $nilai ?: null]) }}" @class([
                        'shrink-0 rounded-full border px-4 py-2 text-xs font-semibold',
                        'border-hijau bg-mint text-hijau' => $jenis === (string) $nilai,
                        'border-garis bg-white text-redup' => $jenis !== (string) $nilai,
                    ])>{{ $label }}</a>
                @endforeach
            </div>
            <ul class="divide-y divide-garis/60">
                @forelse ($berkas_terbaru as $b)
                    <li class="flex items-center gap-3 py-3">
                        <span class="grid size-9 shrink-0 place-items-center rounded-xl bg-mint text-hijau"><x-ui.icon nama="folder" class="size-4" /></span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold">{{ $b['folder'] }}</p>
                            <p class="truncate text-xs text-redup">{{ $b['jumlah'] }} berkas · {{ $b['ormawa'] }}</p>
                        </div>
                        <x-ui.badge :status="$b['status']" />
                    </li>
                @empty
                    <li class="py-6 text-center text-sm text-redup">Belum ada berkas masuk.</li>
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
                    { type: 'bar', label: 'Jumlah proker', data: @json($proker_per_bulan), backgroundColor: '#cfe3db', borderRadius: 6, yAxisID: 'y' },
                    { type: 'line', label: 'Progres (%)', data: @json($progres), borderColor: '#22c55e', tension: 0.4, pointRadius: 2, yAxisID: 'y1' },
                ],
            },
            options: {
                maintainAspectRatio: false,
                scales: {
                    x: { grid: { display: false }, ticks: { font: { size: 10 } } },
                    y: { beginAtZero: true, ticks: { precision: 0 } },
                    y1: { display: false, min: 0, max: 100 },
                },
                plugins: { legend: { position: 'bottom', labels: { boxWidth: 10 } } },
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
                options: { cutout: '72%', maintainAspectRatio: false, plugins: { legend: { display: false } } },
            });
        }
    </script>
@endpush