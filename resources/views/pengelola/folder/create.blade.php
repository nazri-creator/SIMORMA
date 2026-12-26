@extends('layouts.app')

@section('title', 'Buat Folder')

@section('content')
    @php
        $namaJenis = ['HIMA' => 'HIMA (Himpunan Mahasiswa)', 'UKM' => 'UKM (Unit Kegiatan Mahasiswa)', 'BEM' => 'BEM', 'DPM' => 'DPM'];
    @endphp

    @php
        $subTujuan = match ($role) {
            'dpm' => 'Folder akan muncul di Berkas lembaga yang dipilih.',
            'bem' => 'Folder akan muncul di Berkas Ormawa yang dipilih.',
            default => 'Folder akan muncul di Berkas DPM.',
        };
    @endphp

    <x-ui.page-header judul="Buat Folder" :sub="$subTujuan" />
    <x-ui.card class="max-w-3xl">
        <form method="POST" action="{{ route($role . '.berkas.store') }}" class="space-y-5">
            @csrf

            <x-ui.field label="Nama folder" name="nama_folder" ikon="folder" placeholder="Contoh: LPJ 2026" />

            <div class="grid grid-cols-2 gap-4">
                <x-ui.select label="Jenis berkas" name="jenis_berkas" kosong="Pilih jenis"
                    :opsi="collect($jenisBerkas)->mapWithKeys(fn($j) => [$j => ucfirst($j)])" />
                <x-ui.field label="Periode" name="periode" ikon="calendar" placeholder="Contoh: 2025/2026" />
            </div>

            <div class="grid grid-cols-2 gap-4">
                <x-ui.field label="Tanggal mulai (opsional)" name="tanggal_mulai" type="date" ikon="calendar" />
                <x-ui.field label="Batas pengumpulan" name="batas_pengumpulan" type="date" ikon="clock" />
            </div>

            <div>
                <label for="catatan" class="mb-1.5 block text-sm font-medium text-redup">Catatan untuk lembaga
                    (opsional)</label>
                <textarea id="catatan" name="catatan" rows="3" placeholder="Contoh: sertakan bukti pembayaran" @class([
                    'w-full rounded-xl border bg-white px-4 py-3 text-sm outline-none focus:border-hijau',
                    'border-garis' => !$errors->has('catatan'),
                    'border-merah' => $errors->has('catatan'),
                ])>{{ old('catatan') }}</textarea>
                @error('catatan')
                <p class="mt-1.5 text-sm text-merah">{{ $message }}</p>@enderror
            </div>

            <div>
                <p class="mb-2 text-sm font-medium text-redup">Lembaga tujuan</p>

                @if ($lembaga->isEmpty())
                    <p class="rounded-xl bg-latar px-4 py-3 text-sm text-redup">Belum ada lembaga aktif yang bisa dituju. Minta
                        admin menambahkannya di Kelola Ormawa.</p>
                @else
                    <label class="flex items-center gap-3 rounded-xl bg-mint px-4 py-3 text-sm font-semibold text-hijau">
                        <input id="semua" type="checkbox" name="semua" value="1" @checked(old('semua'))
                            class="size-4 accent-hijau">
                        Pilih semua lembaga yang bisa dituju
                    </label>

                    @foreach ($lembaga as $jenis => $daftar)
                        <fieldset class="mt-4">
                            <legend class="mb-2 text-sm font-semibold">{{ $namaJenis[$jenis] ?? $jenis }}</legend>
                            <div class="grid grid-cols-2 gap-2">
                                @foreach ($daftar as $l)
                                    <label class="flex items-center gap-3 rounded-xl border border-garis bg-white px-4 py-2.5 text-sm">
                                        <input type="checkbox" name="tujuan[]" value="{{ $l->id_lembaga }}"
                                            @checked(in_array($l->id_lembaga, (array) old('tujuan', []))) class="size-4 accent-hijau">
                                        {{ $l->nama_lembaga }}
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>
                    @endforeach
                @endif

                @error('tujuan')
                <p class="mt-2 text-sm text-merah">{{ $message }}</p>@enderror
                @error('tujuan.*')
                <p class="mt-2 text-sm text-merah">{{ $message }}</p>@enderror
            </div>

            <div class="flex items-center gap-3 pt-2">
                <x-ui.tombol type="submit" ikon="check">Terbitkan Folder</x-ui.tombol>
                <x-ui.tombol jenis="garis" :href="route($role . '.berkas.index')">Batal</x-ui.tombol>
            </div>
        </form>
    </x-ui.card>
@endsection

@push('scripts')
    <script>
        const semua = document.getElementById('semua');
        const pilihan = document.querySelectorAll('input[name="tujuan[]"]');

        if (semua) {
            const atur = () => pilihan.forEach((kotak) => {
                kotak.disabled = semua.checked;
                if (semua.checked) kotak.checked = false;
            });
            semua.addEventListener('change', atur);
            atur();
        }
    </script>
@endpush