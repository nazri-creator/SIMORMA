@extends('layouts.app')

@section('title', 'Berkas')

@section('content')
    <x-ui.page-header judul="Berkas" :sub="$laporan->total().' berkas'" />
    @if (\App\Http\Controllers\Pengelola\FolderController::bolehBuat(auth()->user()))
        <x-ui.tombol jenis="garis" ikon="folder" :href="route($role.'.folder.index')">Folder DPM</x-ui.tombol>
    @endif

    <x-ui.card class="mb-4">
        <form method="GET" class="flex items-end gap-3">
            @if (request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
            <div class="flex-1">
                <label for="q" class="mb-1.5 block text-sm font-medium text-redup">Cari</label>
                <div class="flex items-center gap-3 rounded-xl border border-garis bg-white px-4 py-3 focus-within:border-hijau">
                    <x-ui.icon nama="search" class="size-4 shrink-0 text-redup" />
                    <input id="q" name="q" value="{{ request('q') }}" placeholder="Cari folder atau nama berkas"
                        class="w-full bg-transparent text-sm outline-none placeholder:text-redup/60">
                </div>
            </div>
            <div class="w-64"><x-ui.select label="Lembaga" name="lembaga" kosong="Semua lembaga" :opsi="$lembagaOpsi" :value="request('lembaga')" /></div>
            <x-ui.tombol type="submit" jenis="garis">Terapkan</x-ui.tombol>
        </form>

        <div class="mt-4 flex gap-2">
            @foreach (['' => 'Semua'] + array_combine($opsiStatus, array_map('ucfirst', $opsiStatus)) as $nilai => $label)
                <a href="{{ request()->fullUrlWithQuery(['status' => $nilai ?: null, 'page' => null]) }}" @class([
                    'rounded-full border px-4 py-1.5 text-xs font-semibold transition-colors',
                    'border-hijau bg-mint text-hijau' => request('status', '') === $nilai,
                    'border-garis bg-white text-redup hover:bg-mint' => request('status', '') !== $nilai,
                ])>{{ $label }}</a>
            @endforeach
        </div>
    </x-ui.card>

    <x-ui.card>
        <ul class="divide-y divide-garis/60">
            @forelse ($laporan as $l)
                <li class="py-3">
                    <div class="flex items-center gap-4">
                        <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-mint text-hijau"><x-ui.icon nama="file" class="size-5" /></span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold">{{ $l->nama_file_asli }}</p>
                            <p class="truncate text-xs text-redup">
                                {{ $l->lembaga?->nama_lembaga }} · {{ $l->folder?->nama_folder }} ·
                                {{ $l->tanggal_unggah_pertama->locale('id')->translatedFormat('d M Y') }}
                            </p>
                        </div>
                        @if ($l->status_unggah === 'terlambat')<x-ui.badge status="terlambat" />@endif
                        <x-ui.badge :status="$l->status_verifikasi" />
                        <a href="{{ route($role.'.berkas.unduh', $l) }}" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-hijau hover:bg-mint">Unduh</a>
                    </div>

                    @foreach ($l->catatan->take(2) as $c)
                        <p class="ml-14 mt-1 text-xs text-redup"><span class="font-semibold">{{ $c->pengguna?->nama_pengguna }}:</span> {{ $c->isi }}</p>
                    @endforeach

                    @if ($role === 'kemahasiswaan')
                        <form method="POST" action="{{ route('kemahasiswaan.berkas.catatan', $l) }}" class="ml-14 mt-2 flex gap-2">
                            @csrf
                            <input name="isi" placeholder="Tambah catatan" maxlength="1000" required
                                class="min-w-0 flex-1 rounded-xl border border-garis bg-white px-3 py-2 text-sm outline-none focus:border-hijau">
                            <x-ui.tombol type="submit" jenis="garis">Kirim</x-ui.tombol>
                        </form>
                    @endif
                </li>
            @empty
                <li class="py-12 text-center text-sm text-redup">Belum ada berkas yang cocok.</li>
            @endforelse
        </ul>

        <div class="mt-4">{{ $laporan->links() }}</div>
    </x-ui.card>
@endsection