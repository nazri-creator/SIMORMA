@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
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
        $warnaAvatar = ['bg-biru', 'bg-oranye', 'bg-ungu', 'bg-hijau'];
    @endphp

    <div class="space-y-3 pt-3">
        <x-ui.card>
            <h1 class="text-xl font-bold">Selamat {{ $salam }}, {{ $nama }}</h1>
            <p class="text-xs text-redup">{{ $semua ? 'Kemahasiswaan · '.$baris->count().' lembaga' : 'Dosen pembina · '.$baris->count().' lembaga binaan' }}</p>
        </x-ui.card>

        <x-ui.tombol ikon="file" :href="route($role.'.laporan.index')" class="w-full">Lihat Laporan</x-ui.tombol>

        @unless ($semua)
            <p class="rounded-xl bg-mint px-4 py-3 text-xs font-medium text-hijau">Hanya dapat melihat · tanpa tambah, ubah, atau hapus</p>
        @endunless

        <div class="grid grid-cols-2 gap-3">
            <x-ui.stat-card :label="$statistik[0]['label']" ikon="buildings" :nilai="$statistik[0]['nilai']" />
            <x-ui.stat-card label="Progres rata-rata" ikon="chart" :nilai="$rata.'%'" />
        </div>

        <x-ui.card>
            <h2 class="text-base font-semibold">Progres {{ $semua ? 'Semua Ormawa' : 'Ormawa Binaan' }}</h2>
            <div class="relative mx-auto mt-3 max-w-64">
                <svg viewBox="0 0 200 112" class="w-full" role="img" aria-label="Rata-rata progres {{ $rata }}%">
                    <path d="M 14 104 A 86 86 0 0 1 186 104" fill="none" stroke="#e3efea" stroke-width="22" />
                    <path d="M 14 104 A 86 86 0 0 1 186 104" fill="none" stroke="#1f5a4f" stroke-width="22" pathLength="100" stroke-dasharray="{{ $rata }} 100" />
                </svg>
                <div class="absolute inset-x-0 bottom-0 text-center">
                    <p class="text-3xl font-bold">{{ $rata }}%</p>
                    <p class="text-[10px] text-redup">Rata-rata progres proker</p>
                </div>
            </div>
        </x-ui.card>

        <x-ui.card>
            <h2 class="mb-3 text-base font-semibold">Kelengkapan Berkas</h2>
            @if ($totalBerkas)
                <div class="flex items-center gap-4">
                    <div class="relative size-32 shrink-0">
                        <canvas id="grafikBerkas" role="img" aria-label="Kelengkapan berkas"></canvas>
                        <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center">
                            <span class="text-2xl font-bold">{{ $totalBerkas }}</span>
                            <span class="text-[10px] text-redup">Total berkas</span>
                        </div>
                    </div>
                    <ul class="min-w-0 flex-1 space-y-2 text-sm">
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

        <x-ui.card>
            <div class="mb-2 flex items-center justify-between">
                <h2 class="text-base font-semibold">{{ $semua ? 'Semua Lembaga' : 'Lembaga Binaan' }}</h2>
                <a href="{{ route($role.'.lembaga.index') }}" class="py-2 text-sm font-semibold text-hijau">Lihat semua</a>
            </div>
            <ul class="divide-y divide-garis/60">
                @forelse ($per_lembaga as $l)
                    <li>
                        <a href="{{ route($role.'.lembaga.show', $l['id']) }}" class="block py-3">
                            <div class="flex items-center gap-3">
                                <span class="grid size-10 shrink-0 place-items-center rounded-full text-xs font-bold text-white {{ $warnaAvatar[$loop->index % 4] }}">{{ mb_strtoupper(mb_substr($l['nama'], 0, 2)) }}</span>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold">{{ $l['nama'] }}</p>
                                    <p class="text-xs text-redup">{{ $l['proker'] }} proker</p>
                                </div>
                                <span class="text-sm font-bold">{{ $l['progres'] }}%</span>
                            </div>
                            <div class="mt-2"><x-ui.progress :nilai="$l['progres']" /></div>
                        </a>
                    </li>
                @empty
                    <li class="py-6 text-center text-sm text-redup">{{ $semua ? 'Belum ada lembaga aktif.' : 'Belum ada lembaga binaan. Hubungi admin.' }}</li>
                @endforelse
            </ul>
        </x-ui.card>

        <x-ui.card>
            <div class="mb-2 flex items-center justify-between">
                <h2 class="text-base font-semibold">Berkas Terbaru</h2>
                <a href="{{ route($role.'.berkas.index') }}" class="py-2 text-sm font-semibold text-hijau">Lihat semua</a>
            </div>
            <ul class="divide-y divide-garis/60">
                @forelse ($terbaru as $b)
                    <li class="flex items-center gap-3 py-3">
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold">{{ $b->nama_folder }}</p>
                            <p class="truncate text-xs text-redup">
                                {{ $b->nama_lembaga }} · {{ \Illuminate\Support\Carbon::parse($b->tanggal_unggah_pertama)->locale('id')->translatedFormat('d M Y') }}
                                @if ($b->status_unggah === 'terlambat') · <span class="text-merah">Terlambat</span> @endif
                            </p>
                        </div>
                        <x-ui.badge :status="$b->status_verifikasi" />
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