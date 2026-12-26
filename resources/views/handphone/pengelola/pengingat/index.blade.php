@extends('layouts.app')

@section('title', 'Kirim Pengingat')

@section('content')
    <div class="space-y-3 pt-3">
        <p class="text-sm text-redup">Ingatkan lembaga yang belum mengumpulkan berkas di folder kamu.</p>

        <x-ui.card>
            <form method="GET">
                <x-ui.select label="Folder" name="folder" kosong="Pilih folder" :opsi="$folder->pluck('nama_folder', 'id_folder')"
                    :value="$terpilih?->id_folder" onchange="this.form.submit()" />
                <noscript><x-ui.tombol type="submit" jenis="garis" class="mt-3 w-full">Tampilkan</x-ui.tombol></noscript>
            </form>
        </x-ui.card>

        @if (! $terpilih)
            <x-ui.empty judul="Pilih folder dulu" sub="Daftar lembaga yang belum mengumpulkan muncul setelah folder dipilih." />
        @elseif ($belum->isEmpty())
            <x-ui.empty judul="Semua lembaga sudah mengumpulkan" :sub="'Tidak ada yang perlu diingatkan untuk folder '.$terpilih->nama_folder.'.'" ikon="check" />
        @else
            <x-ui.card>
                <form method="POST" action="{{ route($role.'.pengingat.store') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="folder" value="{{ $terpilih->id_folder }}">

                    <div class="space-y-2">
                        <p class="text-sm font-medium text-redup">Belum mengumpulkan ({{ $belum->count() }} lembaga)</p>
                        @foreach ($belum as $l)
                            <label class="flex items-center gap-3 rounded-xl border border-garis bg-white px-4 py-3 text-sm">
                                <input type="checkbox" name="tujuan[]" value="{{ $l->id_lembaga }}" class="size-5 shrink-0 accent-hijau"
                                    @checked(in_array($l->id_lembaga, array_map('intval', (array) old('tujuan', $belum->pluck('id_lembaga')->all()))))>
                                <span>{{ $l->nama_lembaga }}<span class="block text-xs text-redup">{{ $l->jenis_lembaga }}</span></span>
                            </label>
                        @endforeach
                        @error('tujuan')<p class="text-sm text-merah">{{ $message }}</p>@enderror
                    </div>

                    <x-ui.field label="Judul pengingat" name="judul" ikon="bell" :value="'Pengingat: '.$terpilih->nama_folder" />

                    <div>
                        <label for="isi" class="mb-1.5 block text-sm font-medium text-redup">Pesan</label>
                        <textarea id="isi" name="isi" rows="5" @class([
                            'w-full rounded-xl border bg-white px-4 py-3 text-sm outline-none focus:border-hijau',
                            'border-garis' => ! $errors->has('isi'),
                            'border-merah' => $errors->has('isi'),
                        ])>{{ old('isi', 'Folder '.$terpilih->nama_folder.' belum dikumpulkan. Batas pengumpulan '.$terpilih->batas_pengumpulan->locale('id')->translatedFormat('d F Y').'. Mohon segera unggah berkasnya.') }}</textarea>
                        @error('isi')<p class="mt-1.5 text-sm text-merah">{{ $message }}</p>@enderror
                    </div>

                    <label class="flex items-center gap-3 py-1 text-sm">
                        <input type="checkbox" name="kirim_email" value="1" @checked(old('kirim_email')) class="size-5 accent-hijau">
                        Kirim juga lewat email
                    </label>

                    <x-ui.tombol type="submit" ikon="bell" class="w-full">Kirim Pengingat</x-ui.tombol>
                    <x-ui.tombol jenis="garis" :href="route($role.'.berkas.index')" class="w-full">Batal</x-ui.tombol>
                </form>
            </x-ui.card>
        @endif
    </div>
@endsection