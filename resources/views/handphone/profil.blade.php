@extends('layouts.app')

@section('title', 'Profil')

@section('content')
    @php
        $lembaga = $pengguna->lembaga;
        $nama = $lembaga?->nama_lembaga ?? $pengguna->nama_pengguna;
        $info = [
            ['user', 'Ketua Ormawa', $pengguna->nama_pengguna],
            ['mail', 'Email', $pengguna->email],
        ];
        if ($lembaga) {
            $info[] = ['users', 'Pembina', $lembaga->pembina->pluck('nama_pengguna')->join(', ') ?: 'Belum ditentukan'];
        }
    @endphp

    <div class="space-y-3 pt-3">
        <x-ui.card class="flex flex-col items-center text-center">
            <x-ui.avatar :pengguna="$pengguna" class="size-20 text-2xl" />
            @include('foto-form')
            <h2 class="mt-4 text-lg font-bold">{{ $nama }}</h2>
            <div class="mt-2 flex flex-wrap justify-center gap-1.5">
                @if ($lembaga)
                    <x-ui.badge status="selesai">{{ $lembaga->jenis_lembaga }}</x-ui.badge>
                    <x-ui.badge :status="$lembaga->status_aktif ? 'aktif' : 'nonaktif'" />
                @else
                    <x-ui.badge status="selesai">{{ ucfirst($pengguna->peran) }}</x-ui.badge>
                @endif
            </div>
        </x-ui.card>

        <x-ui.card>
            <h2 class="text-base font-semibold">Informasi Akun</h2>
            <dl class="mt-2 divide-y divide-garis/60 text-sm">
                @foreach ($info as [$ikon, $label, $isi])
                    <div class="flex items-center gap-3 py-3">
                        <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-mint text-hijau"><x-ui.icon :nama="$ikon" class="size-5" /></span>
                        <div class="min-w-0">
                            <dt class="text-xs text-redup">{{ $label }}</dt>
                            <dd class="break-words font-semibold">{{ $isi }}</dd>
                        </div>
                    </div>
                @endforeach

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

        <p class="rounded-xl bg-mint px-4 py-3 text-xs font-medium text-hijau">Untuk mengubah kata sandi atau data akun, hubungi admin.</p>
    </div>
@endsection