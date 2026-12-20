@extends('layouts.app')

@section('title', 'Edit Akun')

@section('content')
    <x-ui.page-header judul="Edit Akun" :sub="$pengguna->email" />

    <x-ui.card class="max-w-xl">
        <form method="POST" action="{{ route('admin.user.update', $pengguna) }}">
            @method('PUT')
            @include('admin.user._form')
        </form>
        <x-ui.card id="reset" class="mt-4 max-w-xl">
            <h2 class="text-base font-semibold">Reset Kata Sandi</h2>
            <p class="mb-4 mt-1 text-sm text-redup">Ketik kata sandi baru untuk akun ini, lalu sampaikan ke pengguna.</p>

            <form method="POST" action="{{ route('admin.user.reset', $pengguna) }}" class="space-y-4">
                @csrf
                <x-ui.field label="Kata sandi baru" name="sandi" type="password" ikon="lock"
                    placeholder="Minimal 8 karakter" />
                <x-ui.field label="Ulangi kata sandi baru" name="sandi_confirmation" type="password" ikon="lock"
                    placeholder="Ketik ulang kata sandi" />
                <x-ui.tombol type="submit" ikon="lock">Simpan Kata Sandi</x-ui.tombol>
            </form>
        </x-ui.card>
    </x-ui.card>
@endsection