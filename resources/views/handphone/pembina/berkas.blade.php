@extends('layouts.app')

@section('title', 'Berkas')

@section('content')
    <div class="space-y-3 pt-3">
        @if (\App\Http\Controllers\Pengelola\FolderController::bolehBuat(auth()->user()))
            <x-ui.tombol jenis="garis" ikon="folder" :href="route($role.'.folder.index')" class="w-full">Folder DPM</x-ui.tombol>
        @endif

        <form method="GET" class="space-y-3">
            @if (request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari folder atau nama berkas" aria-label="Cari folder atau nama berkas"
                class="w-full rounded-xl border border-garis bg-white px-4 py-2.5 text-base outline-none focus:border-hijau">
            <x-ui.select label="Lembaga" name="lembaga" kosong="Semua lembaga" :opsi="$lembagaOpsi" :value="request('lembaga')" onchange="this.form.submit()" />
        </form>

        <div class="flex gap-2 overflow-x-auto">
            @foreach (['' => 'Semua'] + array_combine($opsiStatus, array_map('ucfirst', $opsiStatus)) as $nilai => $label)
                <a href="{{ request()->fullUrlWithQuery(['status' => $nilai ?: null, 'page' => null]) }}" @class([
                    'shrink-0 rounded-full border px-4 py-2 text-xs font-semibold',
                    'border-hijau bg-mint text-hijau' => request('status', '') === $nilai,
                    'border-garis bg-white text-redup' => request('status', '') !== $nilai,
                ])>{{ $label }}</a>
            @endforeach
        </div>

        <p class="text-xs text-redup">{{ $laporan->total() }} berkas</p>

        @forelse ($laporan as $l)
            <x-ui.card>
                <p class="break-all text-sm font-semibold">{{ $l->nama_file_asli }}</p>
                <p class="text-xs text-redup">{{ $l->lembaga?->nama_lembaga }} · {{ $l->folder?->nama_folder }} · {{ $l->tanggal_unggah_pertama->locale('id')->translatedFormat('d M Y') }}</p>
                <div class="mt-2 flex flex-wrap items-center gap-2">
                    @if ($l->status_unggah === 'terlambat')<x-ui.badge status="terlambat" />@endif
                    <x-ui.badge :status="$l->status_verifikasi" />
                    <a href="{{ route($role.'.berkas.unduh', $l) }}" class="ml-auto px-3 py-2 text-sm font-semibold text-hijau">Unduh</a>
                </div>

                @foreach ($l->catatan->take(2) as $c)
                    <p class="mt-1 break-words text-xs text-redup"><span class="font-semibold">{{ $c->pengguna?->nama_pengguna }}:</span> {{ $c->isi }}</p>
                @endforeach

                @if ($role === 'kemahasiswaan')
                    <form method="POST" action="{{ route('kemahasiswaan.berkas.catatan', $l) }}" class="mt-3 flex gap-2">
                        @csrf
                        <input name="isi" placeholder="Tambah catatan" maxlength="1000" required aria-label="Catatan"
                            class="min-w-0 flex-1 rounded-xl border border-garis bg-white px-3 py-2 text-base outline-none focus:border-hijau">
                        <x-ui.tombol type="submit" jenis="garis">Kirim</x-ui.tombol>
                    </form>
                @endif
            </x-ui.card>
        @empty
            <x-ui.empty judul="Belum ada berkas yang cocok" ikon="file" />
        @endforelse

        {{ $laporan->links() }}
    </div>
@endsection