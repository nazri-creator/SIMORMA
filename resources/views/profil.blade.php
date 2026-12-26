@extends('layouts.app')

@section('title', 'Profil')

@section('content')
    @php
        $lembaga = $pengguna->lembaga;
        $nama = $lembaga?->nama_lembaga ?? $pengguna->nama_pengguna;
        $inisial = mb_strtoupper(collect(explode(' ', $nama))->map(fn($k) => mb_substr($k, 0, 1))->take(2)->join(''));
    @endphp

    <x-ui.page-header judul="Profil" sub="Data akun dikelola admin." />

    <div class="grid max-w-4xl grid-cols-12 items-start gap-4">
        <x-ui.card class="col-span-5 flex flex-col items-center text-center">
            <x-ui.avatar :pengguna="$pengguna" class="size-20 text-2xl" />
            @include('foto-form')
            <h2 class="mt-4 text-lg font-bold">{{ $nama }}</h2>
            <div class="mt-2 flex items-center gap-1.5">
                @if ($lembaga)
                    <x-ui.badge status="selesai">{{ $lembaga->jenis_lembaga }}</x-ui.badge>
                    <x-ui.badge :status="$lembaga->status_aktif ? 'aktif' : 'nonaktif'" />
                @else
                    <x-ui.badge status="selesai">{{ ucfirst($pengguna->peran) }}</x-ui.badge>
                @endif
            </div>

        </x-ui.card>


        <div class="col-span-7 space-y-4">
            <x-ui.card>
                <h2 class="text-base font-semibold">Informasi Akun</h2>
                <dl class="mt-2 divide-y divide-garis/60 text-sm">
                    <div class="flex items-center gap-4 py-3">
                        <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-mint text-hijau"><x-ui.icon
                                nama="user" class="size-5" /></span>
                        <div class="min-w-0">
                            <dt class="text-xs text-redup">Ketua Ormawa</dt>
                            <dd class="truncate font-semibold">{{ $pengguna->nama_pengguna }}</dd>
                        </div>
                    </div>
                    <div class="flex items-center gap-4 py-3">
                        <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-mint text-hijau"><x-ui.icon
                                nama="mail" class="size-5" /></span>
                        <div class="min-w-0">
                            <dt class="text-xs text-redup">Email</dt>
                            <dd class="truncate font-semibold">{{ $pengguna->email }}</dd>
                        </div>
                    </div>

                    @if ($lembaga)
                        <div class="flex items-center gap-4 py-3">
                            <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-mint text-hijau"><x-ui.icon
                                    nama="users" class="size-5" /></span>
                            <div class="min-w-0">
                                <dt class="text-xs text-redup">Pembina</dt>
                                <dd class="font-semibold">
                                    {{ $lembaga->pembina->pluck('nama_pengguna')->join(', ') ?: 'Belum ditentukan' }}
                                </dd>
                            </div>
                        </div>
                    @endif

                    @if ($pengguna->peran === 'pembina')
                        <div class="py-3">
                            <dt class="text-xs text-redup">Lembaga binaan</dt>
                            <dd class="mt-2 flex flex-wrap gap-1.5">
                                @forelse ($pengguna->lembagaBinaan as $l)
                                    <x-ui.badge status="selesai">{{ $l->nama_lembaga }}</x-ui.badge>
                                @empty
                                    <span class="text-redup">Belum ada. Hubungi admin.</span>
                                @endforelse
                            </dd>
                        </div>
                    @endif
                </dl>
            </x-ui.card>

            <x-ui.card>
                <h2 class="text-base font-semibold">Ubah kata sandi</h2>
                <form method="POST" action="{{ route($pengguna->peran . '.profil.sandi') }}" class="mt-4 space-y-4">
                    @csrf @method('PUT')
                    <x-ui.field label="Kata sandi saat ini" name="sandi_lama" type="password" ikon="lock" />
                    <x-ui.field label="Kata sandi baru" name="sandi_baru" type="password" ikon="lock"
                        placeholder="Minimal 8 karakter" />
                    <x-ui.field label="Ulangi kata sandi baru" name="sandi_baru_confirmation" type="password"
                        ikon="lock" />
                    <x-ui.tombol type="submit" ikon="check">Simpan</x-ui.tombol>
                </form>
            </x-ui.card>
            <p class="text-xs text-redup">Lupa kata sandi? Hubungi admin.</p>
        </div>
    </div>
@endsection
