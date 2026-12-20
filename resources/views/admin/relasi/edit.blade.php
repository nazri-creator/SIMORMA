@extends('layouts.app')

@section('title', 'Atur Lembaga Binaan')

@section('content')
    <x-ui.page-header judul="Atur Lembaga Binaan" :sub="$pembina->nama_pengguna.' · '.$pembina->email" />

    <form method="POST" action="{{ route('admin.relasi.update', $pembina) }}">
        @csrf @method('PUT')

        <div class="max-w-2xl space-y-4">
            @forelse ($lembaga as $jenis => $daftar)
                <x-ui.card>
                    <h2 class="mb-3 text-sm font-semibold text-redup">{{ $jenis }}</h2>
                    <div class="grid grid-cols-2 gap-2">
                        @foreach ($daftar as $l)
                            <label class="flex items-center gap-3 rounded-xl border border-garis px-4 py-3 text-sm has-[:checked]:border-hijau has-[:checked]:bg-mint">
                                <input type="checkbox" name="lembaga[]" value="{{ $l->id_lembaga }}" class="size-4 accent-hijau"
                                    @checked(in_array($l->id_lembaga, old('lembaga', $terpilih)))>
                                <span class="font-medium">{{ $l->nama_lembaga }}</span>
                                @unless ($l->status_aktif)<x-ui.badge status="nonaktif" />@endunless
                            </label>
                        @endforeach
                    </div>
                </x-ui.card>
            @empty
                <x-ui.empty judul="Belum ada lembaga" sub="Tambahkan lembaga dulu di menu Ormawa." ikon="building" />
            @endforelse

            @if ($errors->has('lembaga.*'))
                <p class="text-sm text-merah">{{ $errors->first('lembaga.*') }}</p>
            @endif

            <div class="flex items-center gap-3">
                <x-ui.tombol type="submit" ikon="check">Simpan</x-ui.tombol>
                <x-ui.tombol jenis="garis" :href="route('admin.relasi.index')">Batal</x-ui.tombol>
            </div>
        </div>
    </form>
@endsection