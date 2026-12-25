@extends('layouts.app')

@section('title', 'Kirim Pengingat')

@section('content')
    <x-ui.page-header judul="Kirim Pengingat" sub="Ingatkan lembaga yang belum mengumpulkan berkas di folder kamu." />

    <x-ui.card class="mb-4 max-w-3xl">
        <form method="GET" class="flex items-end gap-3">
            <div class="w-96">
                <x-ui.select label="Folder" name="folder" kosong="Pilih folder"
                    :opsi="$folder->pluck('nama_folder', 'id_folder')" :value="$terpilih?->id_folder" onchange="this.form.submit()" />
            </div>
            <noscript><x-ui.tombol type="submit" jenis="garis">Tampilkan</x-ui.tombol></noscript>
        </form>
    </x-ui.card>

    @if (! $terpilih)
        <x-ui.empty judul="Pilih folder dulu" sub="Daftar lembaga yang belum mengumpulkan muncul setelah folder dipilih." ikon="folder" />
    @elseif ($belum->isEmpty())
        <x-ui.empty judul="Semua lembaga sudah mengumpulkan" :sub="'Tidak ada yang perlu diingatkan untuk folder '.$terpilih->nama_folder.'.'" ikon="check" />
    @else
        <x-ui.card class="max-w-3xl">
            <form method="POST" action="{{ route($role.'.pengingat.store') }}" class="space-y-5">
                @csrf
                <input type="hidden" name="folder" value="{{ $terpilih->id_folder }}">

                <div>
                    <p class="mb-2 text-sm font-medium text-redup">Belum mengumpulkan ({{ $belum->count() }} lembaga)</p>
                    <div class="grid grid-cols-2 gap-2">
                        @foreach ($belum as $l)
                            <label class="flex items-center gap-3 rounded-xl border border-garis bg-white px-4 py-2.5 text-sm">
                                <input type="checkbox" name="tujuan[]" value="{{ $l->id_lembaga }}"
                                    @checked(in_array($l->id_lembaga, array_map('intval', (array) old('tujuan', $belum->pluck('id_lembaga')->all())))) class="size-4 accent-hijau">
                                <span>{{ $l->nama_lembaga }}<span class="block text-xs text-redup">{{ $l->jenis_lembaga }}</span></span>
                            </label>
                        @endforeach
                    </div>
                    @error('tujuan')<p class="mt-2 text-sm text-merah">{{ $message }}</p>@enderror
                </div>

                <x-ui.field label="Judul pengingat" name="judul" ikon="bell" :value="'Pengingat: '.$terpilih->nama_folder" />

                <div>
                    <label for="isi" class="mb-1.5 block text-sm font-medium text-redup">Pesan</label>
                    <textarea id="isi" name="isi" rows="4" @class([
                        'w-full rounded-xl border bg-white px-4 py-3 text-sm outline-none focus:border-hijau',
                        'border-garis' => ! $errors->has('isi'),
                        'border-merah' => $errors->has('isi'),
                    ])>{{ old('isi', 'Folder '.$terpilih->nama_folder.' belum dikumpulkan. Batas pengumpulan '.$terpilih->batas_pengumpulan->locale('id')->translatedFormat('d F Y').'. Mohon segera unggah berkasnya.') }}</textarea>
                    @error('isi')<p class="mt-1.5 text-sm text-merah">{{ $message }}</p>@enderror
                </div>

                <label class="flex items-center gap-3 text-sm">
                    <input type="checkbox" name="kirim_email" value="1" @checked(old('kirim_email')) class="size-4 accent-hijau">
                    Kirim juga lewat email
                </label>

                <div class="flex items-center gap-3 pt-2">
                    <x-ui.tombol type="submit" ikon="bell">Kirim Pengingat</x-ui.tombol>
                    <x-ui.tombol jenis="garis" :href="route($role.'.berkas.index')">Batal</x-ui.tombol>
                </div>
            </form>
        </x-ui.card>
    @endif
@endsection