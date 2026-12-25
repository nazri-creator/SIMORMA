@extends('layouts.app')

@section('title', $folder->nama_folder)

@section('content')
    @php
        $s = $folder->sorotan();
        $label = [
            'belum' => 'Belum diunggah',
            'menunggu' => 'Menunggu pemeriksaan',
            'diterima' => 'Diterima',
            'ditolak' => 'Perlu diunggah ulang',
            'terlambat' => 'Terlambat',
        ][$status];
    @endphp

    <x-ui.page-header :judul="$folder->nama_folder" :sub="'Folder dari ' . ($folder->pembuat?->nama_lembaga ?? 'BEM')">
        <x-ui.tombol jenis="garis" :href="route($berkas.'.index')">Kembali</x-ui.tombol>
    </x-ui.page-header>

    <div class="grid grid-cols-12 items-start gap-4">
        <div class="col-span-5 space-y-4">
            <x-ui.hero-card judul="Batas pengumpulan" :status="$label" :baris="$s['baris']" :besar="$s['besar']" :kecil="$s['kecil']"
                :persen="$s['persen']" />

            @if ($folder->catatan)
                <x-ui.card>
                    <h2 class="text-base font-semibold">Catatan dari BEM</h2>
                    <p class="mt-2 whitespace-pre-line text-sm text-redup">{{ $folder->catatan }}</p>
                </x-ui.card>
            @endif
        </div>

        <div class="col-span-7 space-y-4">
            <x-ui.card>
                <h2 class="text-base font-semibold">Upload Berkas</h2>
                <form method="POST" action="{{ route($berkas.'.store', $folder) }}" enctype="multipart/form-data"
                    class="mt-4">
                    @csrf
                    <div
                        class="relative flex flex-col items-center rounded-kartu border-2 border-dashed border-garis px-6 py-10 text-center transition-colors hover:bg-mint/40">
                        <span class="grid size-12 place-items-center rounded-full bg-mint text-hijau"><x-ui.icon
                                nama="upload" class="size-5" /></span>
                        <p class="mt-3 text-sm font-semibold">Tarik file atau pilih dari perangkat</p>
                        <p class="mt-1 text-xs text-redup">PDF, DOCX, XLSX, atau PPTX · Maks. 20 MB</p>
                        <p id="namaBerkas" class="mt-2 text-xs font-medium text-hijau"></p>
                        <input id="berkas" type="file" name="berkas[]" multiple accept=".pdf,.docx,.xlsx,.pptx"
                            aria-label="Pilih berkas" class="absolute inset-0 size-full cursor-pointer opacity-0"
                            onchange="document.getElementById('namaBerkas').textContent = Array.from(this.files).map(f => f.name).join(', ')">
                    </div>
                    @if ($errors->first('berkas') || $errors->first('berkas.*'))
                        <p class="mt-1.5 text-sm text-merah">{{ $errors->first('berkas') ?: $errors->first('berkas.*') }}
                        </p>
                    @endif
                    <x-ui.tombol type="submit" ikon="upload" class="mt-4">Upload Berkas</x-ui.tombol>
                    <button type="submit" name="aksi" value="draf" class="mt-4 ml-2 rounded-xl border border-garis px-4 py-2 text-sm font-medium hover:bg-mint/40">Simpan sebagai Draf</button>
                </form>
            </x-ui.card>
            @if ($draf->isNotEmpty())
                <x-ui.card>
                    <h2 class="text-base font-semibold">Draf (belum dikirim)</h2>
                    <ul class="mt-2 divide-y divide-garis/60">
                        @foreach ($draf as $d)
                            <li class="flex items-center justify-between gap-3 py-3">
                                <span class="min-w-0 flex-1 truncate text-sm">{{ $d->nama_file_asli }}</span>
                                <form method="POST" action="{{ route($berkas . '.draf.hapus', $d) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-sm text-merah">Hapus</button>
                                </form>
                            </li>
                        @endforeach
                    </ul>
                    <form method="POST" action="{{ route($berkas . '.draf.kirim', $folder) }}" class="mt-4">
                        @csrf
                        <x-ui.tombol type="submit" ikon="upload">Kirim Semua Draf</x-ui.tombol>
                    </form>
                </x-ui.card>
            @endif
            <x-ui.card>
                <h2 class="text-base font-semibold">File Terunggah</h2>
                <ul class="mt-2 divide-y divide-garis/60">
                    @forelse ($laporan as $l)
                        @php
                            $mb = $l->ukuran_file / 1048576;
                            $ukuran =
                                $mb >= 1
                                    ? number_format($mb, 1, ',', '.') . ' MB'
                                    : number_format($l->ukuran_file / 1024, 0, ',', '.') . ' KB';
                        @endphp
                        <li class="py-3">
                            <div class="flex items-center gap-4">
                                <span
                                    class="grid size-10 shrink-0 place-items-center rounded-xl bg-mint text-hijau"><x-ui.icon
                                        nama="file" class="size-5" /></span>
                                <div class="min-w-0 flex-1">
                                    <a href="{{ route($berkas.'.unduh', $l) }}"
                                        class="block truncate text-sm font-semibold hover:underline">{{ $l->nama_file_asli }}</a>
                                    <p class="text-xs text-redup">
                                        {{ $l->tanggal_unggah_pertama->locale('id')->translatedFormat('d M Y') }} ·
                                        {{ $ukuran }}@if ($l->status_unggah === 'terlambat')
                                            · Terlambat
                                        @endif
                                    </p>
                                </div>
                                <x-ui.badge :status="$l->status_verifikasi" />
                            </div>

                            @if ($l->status_verifikasi === 'ditolak')
                                <div class="mt-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3">
                                    <p class="text-xs font-semibold text-red-600">Catatan BEM</p>
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $l->catatan_verifikasi ?: 'Berkas ditolak. Mohon unggah ulang.' }}</p>
                                    <form method="POST" action="{{ route($berkas.'.ulang', $l) }}"
                                        enctype="multipart/form-data" class="mt-3 flex items-center gap-3">
                                        @csrf
                                        <input type="file" name="berkas" accept=".pdf,.docx,.xlsx,.pptx" required
                                            class="min-w-0 flex-1 rounded-xl border border-garis bg-white px-3 py-2 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-mint file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-hijau">
                                        <x-ui.tombol type="submit" ikon="upload">Upload Ulang</x-ui.tombol>
                                    </form>
                                </div>
                            @endif
                        </li>
                        @if ($l->status_verifikasi === 'menunggu')
                            <form method="POST" action="{{ route($berkas.'.ulang', $l) }}"
                                enctype="multipart/form-data" class="mt-3 flex items-center gap-3">
                                @csrf
                                <input type="file" name="berkas" accept=".pdf,.docx,.xlsx,.pptx" required
                                    class="min-w-0 flex-1 rounded-xl border border-garis bg-white px-3 py-2 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-mint file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-hijau">
                                <x-ui.tombol type="submit" ikon="upload">Ganti Berkas</x-ui.tombol>
                            </form>
                        @endif
                        @empty
                            <li class="py-10 text-center text-sm text-redup">Belum ada berkas diunggah ke folder ini.</li>
                        @endforelse
                    </ul>
                </x-ui.card>
            </div>
        </div>
    @endsection
