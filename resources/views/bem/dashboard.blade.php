@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="grid grid-cols-12 gap-4">

        <x-ui.card class="col-span-12 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold">{{ $sapaan }}</h1>
                <p class="mt-1 text-sm text-redup">{{ $tanggal }} · {{ $role === 'dpm' ? 'Ringkasan Ormawa dan BEM' : 'Ringkasan Ormawa' }}</p>
            </div>
            <x-ui.tombol ikon="chart" :href="url($role.'/laporan')">Lihat Laporan</x-ui.tombol>
        </x-ui.card>

        <div class="col-span-6 grid grid-cols-2 gap-4">
            @foreach ($statistik as $s)
                <x-ui.stat-card :label="$s['label']" :ikon="$s['ikon']" :nilai="$s['nilai']" :delta="$s['delta']" :naik="$s['naik']" />
            @endforeach
            @foreach ($insight as $i)
                <x-ui.insight :href="url($role.'/berkas')" :label="$i['label']" :nilai="$i['nilai']" :catatan="$i['catatan']" :warna="$i['warna']" />
            @endforeach
        </div>

        @if ($sorotan)
            <x-ui.hero-card :href="url($role.'/berkas')" class="col-span-6" :judul="$sorotan['judul']" :status="$sorotan['status']"
                :baris="$sorotan['baris']" :besar="$sorotan['besar']" :kecil="$sorotan['kecil']" :persen="$sorotan['persen']" />
        @else
            <x-ui.card class="col-span-6 flex flex-col items-center justify-center text-center">
                <span class="grid size-12 place-items-center rounded-full bg-mint text-hijau"><x-ui.icon nama="check" class="size-6" /></span>
                <h2 class="mt-3 text-base font-semibold">Tidak ada pengumpulan berjalan</h2>
                <p class="mt-1 text-sm text-redup">Semua folder pengumpulan sudah lewat batas.</p>
            </x-ui.card>
        @endif

        <x-ui.card class="col-span-8">
            <div class="mb-4 flex items-start justify-between">
                <div>
                    <h2 class="text-base font-semibold">Proker per Bulan</h2>
                    <p class="text-sm text-redup">Jumlah proker dan progres rata-rata</p>
                </div>
                <form method="GET">
                    @if ($jenis)<input type="hidden" name="jenis" value="{{ $jenis }}">@endif
                    <select name="tahun" aria-label="Tahun" onchange="this.form.submit()"
                        class="rounded-xl border border-garis bg-white px-3 py-2 text-sm outline-none focus:border-hijau">
                        @foreach (range(now()->year, now()->year - 5) as $t)
                            <option value="{{ $t }}" @selected($t === $tahun)>{{ $t }}</option>
                        @endforeach
                    </select>
                </form>
            </div>
            <div class="h-64"><canvas id="grafikProker" aria-label="Grafik proker per bulan" role="img"></canvas></div>
        </x-ui.card>

        <x-ui.card class="col-span-4">
            <h2 class="mb-4 text-base font-semibold">Progres Proker</h2>
            @if ($status_proker['total'])
                <div class="flex items-center gap-5">
                    <div class="relative size-36 shrink-0">
                        <canvas id="grafikStatus" aria-label="Progres proker" role="img"></canvas>
                        <div class="pointer-events-none absolute inset-0 grid place-content-center text-center leading-tight">
                            <span class="text-3xl font-bold">{{ $status_proker['total'] }}</span>
                            <span class="text-xs text-redup">Total proker</span>
                        </div>
                    </div>
                    <ul class="flex-1 space-y-3 text-sm">
                        @foreach ($status_proker['label'] as $i => $nama)
                            <li class="flex items-center justify-between gap-2">
                                <span class="flex items-center gap-2">
                                    <span class="size-2.5 rounded-full" style="background: {{ $status_proker['warna'][$i] }}"></span>{{ $nama }}
                                </span>
                                <span class="font-semibold">{{ round($status_proker['data'][$i] / $status_proker['total'] * 100) }}%</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @else
                <x-ui.empty judul="Belum ada proker" ikon="target" />
            @endif
        </x-ui.card>

        <x-ui.card class="col-span-5">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-base font-semibold">Proker & Berkas Saya</h2>
                <a href="{{ url($role.'/berkas') }}" class="text-sm font-semibold text-hijau hover:underline">Lihat</a>
            </div>
            <ul class="space-y-5">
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

        <x-ui.card class="col-span-7">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-base font-semibold">Progres per Ormawa</h2>
                <a href="{{ url($role === 'dpm' ? 'dpm/lembaga' : 'bem/ormawa') }}" class="text-sm font-semibold text-hijau hover:underline">Lihat semua</a>
            </div>
            <ul class="space-y-4">
                @forelse ($per_ormawa as $o)
                    @php
                        $warnaAvatar = ['bg-biru', 'bg-oranye', 'bg-ungu', 'bg-hijau', 'bg-kuning'][$loop->index % 5];
                        $warnaBar = $o['persen'] >= 80 ? 'bg-hijau' : ($o['persen'] >= 50 ? 'bg-kuning' : 'bg-merah');
                    @endphp
                    <li>
                        <div class="flex items-center gap-3">
                            <x-ui.avatar-lembaga :lembaga="\App\Models\Lembaga::find($o['id'])" class="size-10 text-xs" />
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center justify-between">
                                    <p class="truncate text-sm font-semibold">{{ $o['nama'] }}</p>
                                    <span class="text-sm font-semibold">{{ $o['persen'] }}%</span>
                                </div>
                                <p class="text-xs text-redup">{{ $o['proker'] }} proker</p>
                            </div>
                        </div>
                        <div class="mt-2"><x-ui.progress :nilai="$o['persen']" :warna="$warnaBar" /></div>
                    </li>
                @empty
                    <li><x-ui.empty judul="Belum ada Ormawa" ikon="building" /></li>
                @endforelse
            </ul>
        </x-ui.card>

        <x-ui.card class="col-span-12">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-base font-semibold">Berkas Terbaru</h2>
                <a href="{{ url($role.'/berkas') }}" class="text-sm font-semibold text-hijau hover:underline">Lihat semua</a>
            </div>

            <div class="mb-4 flex gap-2">
                @foreach ($filter_jenis as $nilai => $label)
                    <a href="{{ request()->fullUrlWithQuery(['jenis' => $nilai ?: null]) }}" @class([
                        'rounded-full border px-4 py-1.5 text-xs font-semibold transition-colors',
                        'border-hijau bg-mint text-hijau' => $jenis === (string) $nilai,
                        'border-garis bg-white text-redup hover:bg-mint' => $jenis !== (string) $nilai,
                    ])>{{ $label }}</a>
                @endforeach
            </div>

            <table class="w-full text-left text-sm">
                <thead class="bg-latar text-redup">
                    <tr>
                        <th class="rounded-l-xl px-4 py-2.5 font-medium">Folder</th>
                        <th class="px-4 py-2.5 font-medium">Ormawa</th>
                        <th class="px-4 py-2.5 font-medium">Berkas</th>
                        <th class="rounded-r-xl px-4 py-2.5 font-medium">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-garis/60">
                    @forelse ($berkas_terbaru as $b)
                        <tr>
                            <td class="px-4 py-3">
                                <span class="flex items-center gap-3 font-semibold">
                                    <span class="grid size-9 place-items-center rounded-xl bg-mint text-hijau"><x-ui.icon nama="folder" class="size-4" /></span>{{ $b['folder'] }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-redup">{{ $b['ormawa'] }}</td>
                            <td class="px-4 py-3 text-redup">{{ $b['jumlah'] }} berkas</td>
                            <td class="px-4 py-3"><x-ui.badge :status="$b['status']" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-10 text-center text-redup">Belum ada berkas masuk.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <p class="mt-3 text-xs text-redup">{{ $ringkas }}</p>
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
                options: { cutout: '72%', maintainAspectRatio: false, plugins: { legend: { display: false } } },
            });
        }
    </script>
@endpush