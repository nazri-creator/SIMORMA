@extends('layouts.app')

@section('title', 'Proker')

@section('content')
    @php $ruteShow = in_array($role, ['bem', 'dpm']) ? $role.'.pantau.proker.show' : $role.'.proker.show'; @endphp

    <div class="space-y-3 pt-3">
        <form method="GET" class="space-y-3">
            @if (request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari program kerja" aria-label="Cari program kerja"
                class="w-full rounded-xl border border-garis bg-white px-4 py-2.5 text-base outline-none focus:border-hijau">
            <x-ui.select label="Lembaga" name="lembaga" kosong="Semua lembaga" :opsi="$lembagaOpsi" :value="request('lembaga')" onchange="this.form.submit()" />
        </form>

        <div class="flex gap-2 overflow-x-auto">
            @foreach (['' => 'Semua'] + $opsiStatus as $nilai => $label)
                <a href="{{ request()->fullUrlWithQuery(['status' => $nilai ?: null, 'page' => null]) }}" @class([
                    'shrink-0 rounded-full border px-4 py-2 text-xs font-semibold',
                    'border-hijau bg-mint text-hijau' => request('status', '') === $nilai,
                    'border-garis bg-white text-redup' => request('status', '') !== $nilai,
                ])>{{ $label }}</a>
            @endforeach
        </div>

        <p class="text-xs text-redup">{{ $proker->total() }} program kerja</p>

        @forelse ($proker as $p)
            @php $warna = ['berjalan' => 'bg-hijau', 'selesai' => 'bg-hijau', 'menunggu' => 'bg-kuning', 'macet' => 'bg-merah', 'draft' => 'bg-garis'][$p->status]; @endphp
            <a href="{{ route($ruteShow, $p) }}" class="block">
                <x-ui.card>
                    <div class="flex items-start gap-3">
                        <div class="min-w-0 flex-1">
                            <p class="break-words text-sm font-semibold">{{ $p->judul_proker }}</p>
                            <p class="text-xs text-redup">{{ $p->lembaga->nama_lembaga }} · {{ $p->tanggal_pelaksanaan->locale('id')->translatedFormat('d M Y') }}@if ($p->jenis_proker) · {{ $p->labelJenis() }}@endif</p>
                        </div>
                        <x-ui.badge :status="$p->status">{{ \App\Models\Proker::STATUS[$p->status] }}</x-ui.badge>
                    </div>
                    <div class="mt-3"><x-ui.progress :nilai="$p->persentase" :warna="$warna" /></div>
                    <p class="mt-2 text-xs text-redup">{{ $p->persentase }}% · {{ $p->bukti_count }} bukti terunggah</p>
                </x-ui.card>
            </a>
        @empty
            <x-ui.empty judul="Belum ada proker" sub="Proker dari lembaga yang Anda pantau akan muncul di sini." ikon="target" />
        @endforelse

        {{ $proker->links() }}
    </div>
@endsection