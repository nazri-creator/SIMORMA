@extends('layouts.app')

@section('title', 'Profil')

@section('content')
    <div class="space-y-3 pt-3">
        <x-ui.card class="flex flex-col items-center text-center">
            <span class="grid size-20 place-items-center rounded-full bg-hijau text-2xl font-bold text-white">{{ $pengguna->inisial }}</span>
            <h2 class="mt-3 text-lg font-bold">{{ $pengguna->nama_pengguna }}</h2>
            <p class="break-all text-sm text-redup">{{ $pengguna->email }}</p>
            <div class="mt-2 flex gap-1.5">
                <x-ui.badge status="selesai">Admin</x-ui.badge>
                <x-ui.badge status="aktif" />
            </div>
        </x-ui.card>

        <x-ui.tombol jenis="garis" ikon="lock" id="bukaSandi" class="w-full">Ubah kata sandi</x-ui.tombol>

        <dialog id="dialogSandi" aria-labelledby="judulSandi"
            class="m-auto max-h-[85dvh] w-[calc(100%-2rem)] max-w-sm overflow-y-auto rounded-kartu bg-white p-5 text-teks backdrop:bg-black/40">
            <div class="flex items-center justify-between">
                <h2 id="judulSandi" class="text-base font-semibold">Ubah kata sandi</h2>
                <button type="button" id="tutupSandi" aria-label="Tutup" class="grid size-10 place-items-center text-2xl text-redup">×</button>
            </div>
            <form method="POST" action="{{ route('admin.profil.sandi') }}" class="mt-3 space-y-4">
                @csrf @method('PUT')
                <x-ui.field label="Kata sandi saat ini" name="sandi_lama" type="password" ikon="lock" />
                <x-ui.field label="Kata sandi baru" name="sandi_baru" type="password" ikon="lock" placeholder="Minimal 8 karakter" />
                <x-ui.field label="Ulangi kata sandi baru" name="sandi_baru_confirmation" type="password" ikon="lock" />
                <x-ui.tombol type="submit" ikon="check" class="w-full">Simpan</x-ui.tombol>
            </form>
        </dialog>
    </div>
@endsection

@push('scripts')
    <script>
        const dialogSandi = document.getElementById('dialogSandi');
        document.getElementById('bukaSandi').addEventListener('click', () => dialogSandi.showModal());
        document.getElementById('tutupSandi').addEventListener('click', () => dialogSandi.close());

        @if ($errors->hasAny(['sandi_lama', 'sandi_baru']))
            dialogSandi.showModal();
        @endif
    </script>
@endpush