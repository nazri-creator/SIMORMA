@php
    $acuan = \Illuminate\Support\Carbon::createFromFormat('Y-m-d', $sebelumnya.'-01')->addMonth()->startOfDay();
    $hariIni = today();
    $daftar = $acara->flatten(1);
@endphp

<div class="grid gap-3 lg:grid-cols-2 lg:items-start">
    <x-ui.card>
        <div class="flex items-center justify-between">
            <h2 class="text-base font-semibold">{{ $bulanLabel }}</h2>
            <div class="flex text-xl text-hijau">
                <a href="{{ route($role.'.jadwal.index', ['bulan' => $sebelumnya]) }}" aria-label="Bulan sebelumnya" class="grid size-10 place-items-center rounded-xl hover:bg-mint">‹</a>
                <a href="{{ route($role.'.jadwal.index', ['bulan' => $berikutnya]) }}" aria-label="Bulan berikutnya" class="grid size-10 place-items-center rounded-xl hover:bg-mint">›</a>
            </div>
        </div>

        <div class="mt-3 grid grid-cols-7 gap-y-2 text-center text-sm">
            @foreach (['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $h)
                <span class="text-xs font-medium text-redup">{{ $h }}</span>
            @endforeach

            @for ($i = 1; $i < $acuan->dayOfWeekIso; $i++)
                <span></span>
            @endfor

            @for ($t = 1; $t <= $acuan->daysInMonth; $t++)
                @php
                    $tgl = $acuan->copy()->day($t);
                    $ada = $acara->has($tgl->toDateString());
                    $lewat = $tgl->lt($hariIni);
                @endphp
                <span @class([
                    'mx-auto grid size-10 place-items-center rounded-xl border',
                    'border-transparent' => ! $tgl->isSameDay($hariIni),
                    'border-hijau' => $tgl->isSameDay($hariIni),
                    'bg-kuning font-semibold text-white' => $ada && $lewat,
                    'bg-hijau font-semibold text-white' => $ada && ! $lewat,
                ])>{{ $t }}</span>
            @endfor
        </div>

        <div class="mt-3 flex gap-4 text-xs text-redup">
            <span class="flex items-center gap-1.5"><span class="size-2 rounded-full bg-hijau"></span>Deadline</span>
            <span class="flex items-center gap-1.5"><span class="size-2 rounded-full bg-kuning"></span>Terlewat</span>
        </div>
    </x-ui.card>

    <x-ui.card>
        <div class="flex items-center justify-between">
            <h2 class="text-base font-semibold">Daftar Deadline</h2>
            @if (Route::has($role.'.berkas.create'))
                <a href="{{ route($role.'.berkas.create') }}" class="py-2 text-sm font-semibold text-hijau">Buat jadwal</a>
            @endif
        </div>

        <ul class="mt-1 divide-y divide-garis/60">
            @forelse ($daftar as $a)
                @php
                    $sisa = (int) $hariIni->diffInDays($a['tanggal']->copy()->startOfDay(), false);
                    $milikSaya = $a['tipe'] === 'untuk_saya';
                @endphp
                <li>
                    <a href="{{ $milikSaya ? route($role.'.saya.show', $a['id_folder']) : route($role.'.berkas.folder', $a['id_folder']) }}" class="flex items-center gap-3 py-3">
                        <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-mint text-hijau"><x-ui.icon nama="calendar" class="size-5" /></span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold">{{ $a['judul'] }}</p>
                            <p class="text-xs text-redup">{{ $a['tanggal']->locale('id')->translatedFormat('d M') }} · {{ $a['ringkas'] }}</p>
                        </div>
                        @if ($milikSaya && ! in_array($a['status'], ['belum', 'terlambat']))
                            <x-ui.badge :status="$a['status']" />
                        @elseif ($sisa < 0)
                            @if ($milikSaya)
                                <x-ui.badge status="terlambat" />
                            @else
                                <span class="text-xs font-semibold text-redup">Lewat</span>
                            @endif
                        @else
                            <span class="shrink-0 text-sm font-bold">{{ $sisa === 0 ? 'Hari ini' : $sisa.' hari' }}</span>
                        @endif
                    </a>
                </li>
            @empty
                <li class="py-6 text-center text-sm text-redup">Belum ada deadline pada bulan ini.</li>
            @endforelse
        </ul>
    </x-ui.card>
</div>