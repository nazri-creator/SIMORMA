@extends('layouts.app')

@section('title', $proker->judul_proker)

@section('content')
    @php
        $wajib = collect($slot)->where('wajib', true);
        $lengkap = $wajib->where('status', 'diterima')->count();
        $ikon = ['foto' => 'file', 'daftar_hadir' => 'users', 'nota_keuangan' => 'chart', 'lainnya' => 'link'];
        $langkah = ['draft' => 'Draft', 'menunggu' => 'Diajukan', 'berjalan' => 'Berjalan', 'selesai' => 'Selesai'];
        $urut = array_keys($langkah);
        $posisi = array_search($proker->status === 'macet' ? 'berjalan' : $proker->status, $urut);
        $pemeriksa =
            ['HIMA' => 'BEM', 'UKM' => 'BEM', 'BEM' => 'DPM', 'DPM' => 'Kemahasiswaan'][
                $proker->lembaga->jenis_lembaga
            ] ?? 'BEM';
        $bukti = $proker->bukti->groupBy('jenis_bukti');
    @endphp

    <x-ui.page-header :judul="$proker->judul_proker" :sub="'Program kerja' .
        ($proker->jenis_proker ? ' ' . strtolower($proker->labelJenis()) : '') .
        ' · ' .
        $proker->tanggal_pelaksanaan->locale('id')->translatedFormat('d F Y')">
        <x-ui.badge :status="$proker->status">{{ \App\Models\Proker::STATUS[$proker->status] }}</x-ui.badge>
        <x-ui.tombol jenis="garis" :href="route($prefix . '.proker.index')">Kembali</x-ui.tombol>
        <x-ui.tombol :href="route($prefix . '.proker.edit', $proker)">Edit Proker</x-ui.tombol>
    </x-ui.page-header>

    <div class="grid grid-cols-12 items-start gap-4">
        <div class="col-span-5 space-y-4">
            <x-ui.hero-card judul="Progres pelaksanaan" :status="\App\Models\Proker::STATUS[$proker->status]" :baris="array_values(
                array_filter([
                    ['calendar', $proker->tanggal_pelaksanaan->locale('id')->translatedFormat('d M Y')],
                    $proker->jenis_proker ? ['clock', 'Proker ' . strtolower($proker->labelJenis())] : null,
                    $proker->jumlah_peserta ? ['users', $proker->jumlah_peserta . ' peserta'] : null,
                    $proker->anggaran !== null
                        ? ['chart', 'Rp ' . number_format($proker->anggaran, 0, ',', '.')]
                        : null,
                ]),
            )" :besar="$proker->persentase . '%'" kecil="selesai"
                :persen="$proker->persentase" />

            <x-ui.card>
                <h2 class="text-base font-semibold">Timeline Status</h2>
                <ol class="mt-4 space-y-4">
                    @foreach ($langkah as $kode => $label)
                        @php
                            $i = array_search($kode, $urut);
                            $sudah = $i < $posisi || ($i === $posisi && $proker->status === 'selesai');
                            $sekarang = $i === $posisi && !$sudah;
                        @endphp
                        <li class="flex items-center gap-3">
                            <span @class([
                                'grid size-7 shrink-0 place-items-center rounded-full',
                                'bg-hijau text-white' => $sudah,
                                'border-2 border-kuning bg-white' => $sekarang,
                                'border border-garis bg-white' => !$sudah && !$sekarang,
                            ])>
                                @if ($sudah)
                                    <x-ui.icon nama="check" class="size-4" />
                                @endif
                            </span>
                            <div>
                                <p @class([
                                    'text-sm font-semibold',
                                    'text-redup' => !$sudah && !$sekarang,
                                ])>{{ $label }}</p>
                                @if ($kode === 'draft')
                                    <p class="text-xs text-redup">Dibuat
                                        {{ $proker->created_at->locale('id')->translatedFormat('d M Y') }}</p>
                                @elseif ($sekarang && $proker->status === 'macet')
                                    <p class="text-xs font-medium text-merah">Sedang macet</p>
                                @elseif ($kode === 'selesai' && !$sudah)
                                    <p class="text-xs text-redup">Butuh bukti diterima {{ $pemeriksa }}</p>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ol>
            </x-ui.card>

            @if ($proker->deskripsi)
                <x-ui.card>
                    <h2 class="text-base font-semibold">Deskripsi</h2>
                    <p class="mt-2 whitespace-pre-line text-sm text-redup">{{ $proker->deskripsi }}</p>
                </x-ui.card>
            @endif
        </div>

        <div class="col-span-7 space-y-4">
            <x-ui.card>
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-semibold">Bukti Dokumentasi</h2>
                    <span class="text-sm font-semibold text-hijau">{{ $lengkap }} dari {{ $wajib->count() }}
                        wajib</span>
                </div>
                <div class="mt-3"><x-ui.progress :nilai="$wajib->count() ? round(($lengkap / $wajib->count()) * 100) : 0" /></div>

                <ul class="mt-4 divide-y divide-garis/60">
                    @foreach ($slot as $jenis => $s)
                        <li class="py-3">
                            <div class="flex items-center gap-4">
                                <span
                                    class="grid size-10 shrink-0 place-items-center rounded-xl bg-mint text-hijau"><x-ui.icon
                                        :nama="$ikon[$jenis]" class="size-5" /></span>
                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-semibold">{{ $s['label'] }}</p>
                                    <p class="text-xs text-redup">{{ $s['ket'] }}@if ($s['jumlah'])
                                            · {{ $s['jumlah'] }} terunggah
                                        @endif
                                    </p>
                                </div>
                                <x-ui.badge :status="$s['status']" />
                            </div>

                            @foreach ($bukti->get($jenis, collect()) as $b)
                                <div class="ml-14 mt-2 rounded-xl border border-garis px-4 py-2.5">
                                    <div class="flex items-center gap-3">
                                        <p class="min-w-0 flex-1 truncate text-sm">{{ $b->nama_file_asli }}</p>
                                        <x-ui.badge :status="$b->status_verifikasi" />
                                        <a href="{{ route($prefix . '.bukti.unduh', $b) }}"
                                            class="rounded-lg px-2.5 py-1 text-xs font-semibold text-hijau hover:bg-mint">Unduh</a>
                                    </div>
                                    @if ($b->catatan_verifikasi)
                                        <p @class([
                                            'mt-1.5 text-xs',
                                            'font-medium text-merah' => $b->status_verifikasi === 'ditolak',
                                            'text-redup' => $b->status_verifikasi !== 'ditolak',
                                        ])>
                                            {{ $b->status_verifikasi === 'ditolak' ? 'Perlu diperbaiki: ' : 'Catatan: ' }}{{ $b->catatan_verifikasi }}
                                        </p>
                                    @endif
                                </div>
                            @endforeach
                        </li>
                    @endforeach
                </ul>

                <div class="mt-2 space-y-2">
                    <p class="rounded-xl bg-mint px-4 py-3 text-xs font-medium text-hijau">Waktu unggah bukti direkam
                        otomatis dan tidak dapat diubah setelah dikirim.</p>
                    <p class="rounded-xl bg-amber-100 px-4 py-3 text-xs font-medium text-amber-700">Proker hanya bisa
                        ditandai Selesai setelah semua bukti wajib diterima {{ $pemeriksa }}.</p>
                </div>
            </x-ui.card>

            @if (in_array($proker->status, ['berjalan', 'macet']))
                <x-ui.card>
                    <h2 class="text-base font-semibold">Upload Bukti Dokumentasi</h2>
                    <form method="POST" action="{{ route($prefix . '.proker.bukti', $proker) }}"
                        enctype="multipart/form-data" class="mt-4 space-y-4">
                        @csrf
                        <x-ui.select label="Jenis bukti" name="jenis_bukti" kosong="Pilih jenis bukti" :opsi="collect(\App\Models\Proker::SLOT_BUKTI)->map(fn($s) => $s[0])->all()" />
                        <div>
                            <label for="berkas" class="mb-1.5 block text-sm font-medium text-redup">Berkas (maks. 10
                                berkas, 10 MB per berkas)</label>
                            <input id="berkas" type="file" name="berkas[]" multiple
                                accept=".jpg,.jpeg,.png,.pdf,.docx,.xlsx,.mp4"
                                class="w-full rounded-xl border border-garis bg-white px-4 py-3 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-mint file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-hijau">
                            @if ($errors->first('berkas') || $errors->first('berkas.*'))
                                <p class="mt-1.5 text-sm text-merah">
                                    {{ $errors->first('berkas') ?: $errors->first('berkas.*') }}</p>
                            @endif
                        </div>
                        <x-ui.tombol type="submit" ikon="upload">Upload Bukti</x-ui.tombol>
                    </form>
                </x-ui.card>
            @endif
        </div>
    </div>
@endsection
