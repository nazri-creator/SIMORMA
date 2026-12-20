@extends('layouts.app')

@section('title', 'Profil')

@section('content')
    <x-ui.page-header judul="Profil" sub="Informasi akun admin dan pengaturan kata sandi." />

    <div class="grid max-w-4xl grid-cols-2 items-start gap-4">
        <x-ui.card>
            <div class="flex items-center gap-4">
                <span class="grid size-14 shrink-0 place-items-center rounded-full bg-hijau text-lg font-bold text-white">{{ $pengguna->inisial }}</span>
                <div class="min-w-0">
                    <p class="truncate text-base font-semibold">{{ $pengguna->nama_pengguna }}</p>
                    <p class="truncate text-sm text-redup">{{ $pengguna->email }}</p>
                </div>
            </div>

            <dl class="mt-5 divide-y divide-garis/60 text-sm">
                <div class="flex items-center justify-between py-3">
                    <dt class="text-redup">Peran</dt>
                    <dd><x-ui.badge status="selesai">Admin</x-ui.badge></dd>
                </div>
                <div class="flex items-center justify-between py-3">
                    <dt class="text-redup">Status</dt>
                    <dd><x-ui.badge status="aktif" /></dd>
                </div>
            </dl>
        </x-ui.card>

        <x-ui.card>
            <h2 class="text-base font-semibold">Ubah kata sandi</h2>
            <form method="POST" action="{{ route('admin.profil.sandi') }}" class="mt-4 space-y-4">
                @csrf @method('PUT')
                <x-ui.field label="Kata sandi saat ini" name="sandi_lama" type="password" ikon="lock" />
                <x-ui.field label="Kata sandi baru" name="sandi_baru" type="password" ikon="lock" placeholder="Minimal 8 karakter" />
                <x-ui.field label="Ulangi kata sandi baru" name="sandi_baru_confirmation" type="password" ikon="lock" />
                <x-ui.tombol type="submit" ikon="check">Simpan</x-ui.tombol>
            </form>
        </x-ui.card>
    </div>
@endsection