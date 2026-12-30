@extends('layouts.app')

@section('title', 'Lembaga Binaan')

@section('content')
    <div class="space-y-3 pt-3">
        <p class="break-words text-sm text-redup">{{ $pembina->nama_pengguna }} · {{ $pembina->email }}</p>

        <form method="POST" action="{{ route('admin.relasi.update', $pembina) }}" class="space-y-3">
            @csrf @method('PUT')

            @forelse ($lembaga as $jenis => $daftar)
                <x-ui.card class="space-y-2">
                    <h2 class="text-sm font-semibold text-redup">{{ $jenis }}</h2>
                    @foreach ($daftar as $l)
                        <label class="flex items-center gap-3 rounded-xl border border-garis px-4 py-3 text-sm has-[:checked]:border-hijau has-[:checked]:bg-mint">
                            <input type="checkbox" name="lembaga[]" value="{{ $l->id_lembaga }}" class="size-5 shrink-0 accent-hijau"
                                @checked(in_array($l->id_lembaga, old('lembaga', $terpilih)))>
                            <span class="min-w-0 flex-1 font-medium">{{ $l->nama_lembaga }}</span>
                            @unless ($l->status_aktif)<x-ui.badge status="nonaktif" />@endunless
                        </label>
                    @endforeach
                </x-ui.card>
            @empty
                <x-ui.empty judul="Belum ada lembaga" sub="Tambahkan lembaga dulu di menu Ormawa." ikon="building" />
            @endforelse

            @if ($errors->has('lembaga.*'))
                <p class="text-sm text-merah">{{ $errors->first('lembaga.*') }}</p>
            @endif

            <x-ui.tombol type="submit" ikon="check" class="w-full">Simpan</x-ui.tombol>
            <x-ui.tombol jenis="garis" :href="route('admin.relasi.index')" class="w-full">Batal</x-ui.tombol>
        </form>
    </div>
@endsection