@extends('layouts.app')

@section('title', 'Kelola User')

@section('content')
    <x-ui.page-header judul="Kelola User" sub="Akun dibuat oleh admin. Tidak ada pendaftaran mandiri.">
        <x-ui.tombol ikon="plus" :href="route('admin.user.create')">Buat Akun</x-ui.tombol>
    </x-ui.page-header>

    @if (session('sandi_baru'))
        <div class="mb-4 rounded-kartu border border-kuning/50 bg-amber-50 p-5">
            <p class="text-sm font-semibold">Kata sandi sementara untuk {{ session('sandi_baru.email') }}</p>
            <div class="mt-2 flex items-center gap-3">
                <code id="sandiBaru"
                    class="rounded-lg bg-white px-3 py-2 text-lg font-bold tracking-wider">{{ session('sandi_baru.sandi') }}</code>
                <x-ui.tombol jenis="garis"
                    onclick="navigator.clipboard.writeText(document.getElementById('sandiBaru').textContent)">Salin</x-ui.tombol>
            </div>
            <p class="mt-2 text-sm text-redup">Sandi ini hanya tampil sekali. Catat dan berikan ke pengguna sekarang.</p>
        </div>
    @endif

    <x-ui.card class="mb-4">
        <form method="GET" class="flex items-end gap-3">
            <div class="flex-1">
                <label for="q" class="mb-1.5 block text-sm font-medium text-redup">Cari</label>
                <input id="q" name="q" value="{{ request('q') }}" placeholder="Nama atau email"
                    class="w-full rounded-xl border border-garis bg-white px-4 py-3 text-sm outline-none focus:border-hijau">
            </div>
            <div class="w-48">
                <x-ui.select label="Peran" name="peran" kosong="Semua peran" :opsi="['admin' => 'Admin', 'ormawa' => 'Ormawa', 'bem' => 'BEM', 'dpm' => 'DPM', 'pembina' => 'Pembina', 'kemahasiswaan' => 'Kemahasiswaan']"
                    :value="request('peran')" />
            </div>
            <x-ui.tombol type="submit" jenis="garis">Terapkan</x-ui.tombol>
        </form>
    </x-ui.card>

    <x-ui.card>
        <table class="w-full text-left text-sm">
            <thead class="bg-latar text-redup">
                <tr>
                    <th class="rounded-l-xl px-4 py-2.5 font-medium">Pengguna</th>
                    <th class="px-4 py-2.5 font-medium">Peran</th>
                    <th class="px-4 py-2.5 font-medium">Lembaga</th>
                    <th class="px-4 py-2.5 font-medium">Status</th>
                    <th class="rounded-r-xl px-4 py-2.5 text-right font-medium">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-garis/60">
                @forelse ($pengguna as $p)
                    <tr>
                        <td class="px-4 py-3">
                            <p class="font-semibold">{{ $p->nama_pengguna }}</p>
                            <p class="text-xs text-redup">{{ $p->email }}</p>
                        </td>
                        <td class="px-4 py-3"><x-ui.badge status="selesai">{{ ucfirst($p->peran) }}</x-ui.badge></td>
                        <td class="px-4 py-3 text-redup">{{ $p->lembaga?->nama_lembaga ?? '–' }}</td>
                        <td class="px-4 py-3"><x-ui.badge :status="$p->status_aktif ? 'aktif' : 'nonaktif'" /></td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-1">
                                <a href="{{ route('admin.user.edit', $p) }}"
                                    class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-hijau hover:bg-mint">Edit</a>

                                <a href="{{ route('admin.user.edit', $p) }}#reset"
                                    class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-hijau hover:bg-mint">Reset
                                    sandi</a>

                                @unless ($p->is(auth()->user()))
                                    <form method="POST" action="{{ route('admin.user.status', $p) }}">
                                        @csrf @method('PATCH')
                                        <button type="submit"
                                            class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-hijau hover:bg-mint">{{ $p->status_aktif ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                    </form>

                                    <form method="POST" action="{{ route('admin.user.destroy', $p) }}"
                                        onsubmit="return confirm(@js('Hapus akun ' . $p->nama_pengguna . '?'))" @csrf @method('DELETE')>
                                        <button type="submit"
                                        class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-merah hover:bg-red-50">
                                        Hapus</button>
                                    </form>
                                @endunless
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-12 text-center text-redup">Tidak ada akun yang cocok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">{{ $pengguna->links() }}</div>
    </x-ui.card>
@endsection