@extends('layouts.app')

@section('title', 'Kelola User')

@section('content')
    @php $opsiPeran = ['admin' => 'Admin', 'ormawa' => 'Ormawa', 'bem' => 'BEM', 'dpm' => 'DPM', 'pembina' => 'Pembina', 'kemahasiswaan' => 'Kemahasiswaan']; @endphp

    <div class="space-y-3 pt-3">
        <x-ui.tombol ikon="plus" :href="route('admin.user.create')" class="w-full">Buat Akun</x-ui.tombol>

        @if (session('sandi_baru'))
            <div class="rounded-kartu border border-kuning/50 bg-amber-50 p-4">
                <p class="break-all text-sm font-semibold">Kata sandi sementara untuk {{ session('sandi_baru.email') }}</p>
                <code id="sandiBaru" class="mt-2 block break-all rounded-lg bg-white px-3 py-2 text-lg font-bold">{{ session('sandi_baru.sandi') }}</code>
                <x-ui.tombol jenis="garis" class="mt-2 w-full" onclick="navigator.clipboard.writeText(document.getElementById('sandiBaru').textContent)">Salin</x-ui.tombol>
                <p class="mt-2 text-xs text-redup">Hanya tampil sekali. Catat sekarang.</p>
            </div>
        @endif

        <form method="GET" class="space-y-2">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Nama atau email" aria-label="Cari akun"
                class="w-full rounded-xl border border-garis bg-white px-4 py-2.5 text-base outline-none focus:border-hijau">
            <select name="peran" aria-label="Peran" onchange="this.form.submit()"
                class="w-full rounded-xl border border-garis bg-white px-4 py-2.5 text-base">
                <option value="">Semua peran</option>
                @foreach ($opsiPeran as $nilai => $nama)
                    <option value="{{ $nilai }}" @selected(request('peran') === $nilai)>{{ $nama }}</option>
                @endforeach
            </select>
        </form>

        @forelse ($pengguna as $p)
            <x-ui.card>
                <div class="flex items-start gap-3">
                    <x-ui.avatar :pengguna="$p" class="size-10 text-xs" />
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-semibold">{{ $p->nama_pengguna }}</p>
                        <p class="truncate text-xs text-redup">{{ $p->email }}</p>
                        <p class="truncate text-xs text-redup">{{ ucfirst($p->peran) }}{{ $p->lembaga ? ' · '.$p->lembaga->nama_lembaga : '' }}</p>
                    </div>
                    <x-ui.badge :status="$p->status_aktif ? 'aktif' : 'nonaktif'" />
                </div>

                <div class="mt-3 flex gap-2">
                    <x-ui.tombol jenis="garis" :href="route('admin.user.edit', $p)" class="flex-1">Edit</x-ui.tombol>
                    @unless ($p->is(auth()->user()))
                        <form method="POST" action="{{ route('admin.user.status', $p) }}" class="flex-1">
                            @csrf @method('PATCH')
                            <x-ui.tombol type="submit" jenis="garis" class="w-full">{{ $p->status_aktif ? 'Nonaktifkan' : 'Aktifkan' }}</x-ui.tombol>
                        </form>
                        <form method="POST" action="{{ route('admin.user.destroy', $p) }}" class="flex-1"
                            onsubmit="return confirm(@js('Hapus akun '.$p->nama_pengguna.'?'))">
                            @csrf @method('DELETE')
                            <x-ui.tombol type="submit" jenis="bahaya" class="w-full">Hapus</x-ui.tombol>
                        </form>
                    @endunless
                </div>
            </x-ui.card>
        @empty
            <x-ui.empty ikon="user" judul="Tidak ada akun yang cocok" sub="Ubah kata kunci atau peran." />
        @endforelse

        {{ $pengguna->links() }}
    </div>
@endsection