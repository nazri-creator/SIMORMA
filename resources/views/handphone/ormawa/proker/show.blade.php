@extends('layouts.app')

@php $unggah = request()->boolean('unggah') && in_array($proker->status, ['berjalan', 'macet']); @endphp

@section('title', $unggah ? 'Upload Bukti' : $proker->judul_proker)

@section('content')
    @if ($unggah)
        @include('ormawa.proker._unggah')
    @else
        @php
            $wajib = collect($slot)->where('wajib', true);
            $lengkap = $wajib->where('status', 'diterima')->count();
            $pemeriksa =
                ['HIMA' => 'BEM', 'UKM' => 'BEM', 'BEM' => 'DPM', 'DPM' => 'Kemahasiswaan'][
                    $proker->lembaga->jenis_lembaga
                ] ?? 'BEM';
            $bukti = $proker->bukti->groupBy('jenis_bukti');
            $ikon = ['foto' => 'file', 'daftar_hadir' => 'users', 'nota_keuangan' => 'chart', 'lainnya' => 'link'];
            $langkah = ['draft' => 'Draft', 'menunggu' => 'Diajukan', 'berjalan' => 'Berjalan', 'selesai' => 'Selesai'];
            $urut = array_keys($langkah);
            $posisi = array_search($proker->status === 'macet' ? 'berjalan' : $proker->status, $urut);
        @endphp

        <div class="space-y-3 pt-3">
            <a href="{{ route($prefix . '.proker.index') }}" class="inline-block py-2 text-sm font-semibold text-hijau">←
                Kembali</a>

            <div class="flex items-start gap-3">
                <p class="min-w-0 flex-1 text-base font-semibold">{{ $proker->judul_proker }}</p>
                <x-ui.badge :status="$proker->status">{{ \App\Models\Proker::STATUS[$proker->status] }}</x-ui.badge>
            </div>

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

            @if (in_array($proker->status, ['berjalan', 'macet']))
                <x-ui.tombol ikon="upload" :href="route($prefix . '.proker.show', ['proker' => $proker, 'unggah' => 1])" class="w-full">Upload Bukti</x-ui.tombol>
            @endif
            <x-ui.tombol jenis="garis" :href="route($prefix . '.proker.edit', $proker)" class="w-full">Edit Proker</x-ui.tombol>

            @if ($proker->deskripsi)
                <x-ui.card>
                    <h2 class="text-base font-semibold">Deskripsi</h2>
                    <p class="mt-2 whitespace-pre-line break-words text-sm text-redup">{{ $proker->deskripsi }}</p>
                </x-ui.card>
            @endif

            <x-ui.card>
                <div class="flex items-center justify-between gap-3">
                    <h2 class="text-base font-semibold">Bukti Dokumentasi</h2>
                    <span class="shrink-0 text-xs font-semibold text-hijau">{{ $lengkap }} dari {{ $wajib->count() }}
                        wajib</span>
                </div>
                <div class="mt-3"><x-ui.progress :nilai="$wajib->count() ? round(($lengkap / $wajib->count()) * 100) : 0" /></div>

                <ul class="mt-3 divide-y divide-garis/60">
                    @foreach ($slot as $jenis => $s)
                        <li class="py-3">
                            <div class="flex items-start gap-3">
                                <span
                                    class="grid size-10 shrink-0 place-items-center rounded-xl bg-mint text-hijau"><x-ui.icon
                                        :nama="$ikon[$jenis]" class="size-5" /></span>
                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-semibold">{{ $s['label'] }}</p>
                                    <p class="text-xs text-redup">{{ $s['ket'] }}@if ($s['jumlah'])
                                            · {{ $s['jumlah'] }} terunggah
                                        @endif
                                    </p>
                                    <div class="mt-1"><x-ui.badge :status="$s['status']" /></div>
                                </div>
                            </div>

                            @foreach ($bukti->get($jenis, collect()) as $b)
                                <div class="mt-2 rounded-xl border border-garis px-3 py-2.5">
                                    <p class="break-words text-sm">{{ $b->nama_file_asli }}</p>
                                    <div class="mt-1.5 flex items-center justify-between gap-2">
                                        <x-ui.badge :status="$b->status_verifikasi" />
                                        <a href="{{ route($prefix . '.bukti.unduh', $b) }}"
                                            class="px-1 py-2 text-xs font-semibold text-hijau">Unduh</a>
                                    </div>
                                    @if ($b->catatan_verifikasi)
                                        <p @class([
                                            'mt-1 break-words text-xs',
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
                    <p class="rounded-xl bg-mint px-3 py-2 text-xs font-medium text-hijau">Waktu unggah bukti direkam
                        otomatis dan tidak dapat diubah setelah dikirim.</p>
                    <p class="rounded-xl bg-amber-100 px-3 py-2 text-xs font-medium text-amber-700">Proker hanya bisa
                        ditandai Selesai setelah semua bukti wajib diterima {{ $pemeriksa }}.</p>
                </div>
            </x-ui.card>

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
        </div>
    @endif
@endsection
