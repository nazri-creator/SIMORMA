@extends('layouts.app')

@section('title', $proker->judul_proker)

@section('content')
    @php
        $ruteDaftar = in_array($role, ['bem', 'dpm']) ? $role.'.pantau.proker.index' : $role.'.proker.index';
        $wajib = collect($slot)->where('wajib', true);
        $lengkap = $wajib->where('status', 'diterima')->count();
        $bukti = $proker->bukti->groupBy('jenis_bukti');
        $info = array_filter([
            'Lembaga' => $proker->lembaga->nama_lembaga,
            'Tanggal' => $proker->tanggal_pelaksanaan->locale('id')->translatedFormat('d M Y'),
            'Jenis' => $proker->labelJenis() ?? 'Kegiatan sekali',
            'Peserta' => $proker->jumlah_peserta,
            'Anggaran' => $proker->anggaran !== null ? 'Rp '.number_format($proker->anggaran, 0, ',', '.') : null,
        ]);
    @endphp

    <div class="space-y-3 pt-3">
        <a href="{{ route($ruteDaftar) }}" class="inline-block py-2 text-sm font-semibold text-hijau">← Kembali</a>

        <div class="flex items-start gap-3">
            <p class="min-w-0 flex-1 break-words text-base font-semibold">{{ $proker->judul_proker }}</p>
            <x-ui.badge :status="$proker->status">{{ \App\Models\Proker::STATUS[$proker->status] }}</x-ui.badge>
        </div>

        <x-ui.card>
            <p class="text-3xl font-bold">{{ $proker->persentase }}%</p>
            <div class="mt-2"><x-ui.progress :nilai="$proker->persentase" /></div>
            <dl class="mt-3 divide-y divide-garis/60 text-sm">
                @foreach ($info as $label => $isi)
                    <div class="flex justify-between gap-4 py-2.5"><dt class="text-redup">{{ $label }}</dt><dd class="text-right font-medium">{{ $isi }}</dd></div>
                @endforeach
            </dl>
        </x-ui.card>

        @if ($proker->deskripsi)
            <x-ui.card>
                <h2 class="text-base font-semibold">Deskripsi</h2>
                <p class="mt-2 whitespace-pre-line break-words text-sm text-redup">{{ $proker->deskripsi }}</p>
            </x-ui.card>
        @endif

        <x-ui.card>
            <div class="flex items-center justify-between gap-3">
                <h2 class="text-base font-semibold">Bukti Dokumentasi</h2>
                <span class="shrink-0 text-xs font-semibold text-hijau">{{ $lengkap }} dari {{ $wajib->count() }} wajib</span>
            </div>
            <div class="mt-3"><x-ui.progress :nilai="$wajib->count() ? round($lengkap / $wajib->count() * 100) : 0" /></div>
            @error('catatan')<p class="mt-3 rounded-xl bg-red-100 px-4 py-3 text-sm font-medium text-red-600">{{ $message }}</p>@enderror

            <div class="mt-4 space-y-5">
                @foreach ($slot as $jenis => $s)
                    <div>
                        <div class="flex items-start gap-3">
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-semibold">{{ $s['label'] }}</p>
                                <p class="text-xs text-redup">{{ $s['ket'] }} · {{ $s['jumlah'] }} terunggah</p>
                            </div>
                            <x-ui.badge :status="$s['status']" />
                        </div>

                        <ul class="mt-2 divide-y divide-garis/60 rounded-xl border border-garis">
                            @forelse ($bukti->get($jenis, collect()) as $b)
                                <li class="px-3 py-3">
                                    <p class="break-all text-sm font-medium">{{ $b->nama_file_asli }}</p>
                                    <div class="mt-1 flex items-center justify-between">
                                        <x-ui.badge :status="$b->status_verifikasi" />
                                        <a href="{{ route($role.'.bukti.unduh', $b) }}" class="px-3 py-2 text-sm font-semibold text-hijau">Unduh</a>
                                    </div>
                                    @if ($b->catatan_verifikasi)
                                        <p class="text-xs text-redup">Catatan: {{ $b->catatan_verifikasi }}</p>
                                    @endif

                                    @if ($bisaPeriksa && $b->status_verifikasi === 'menunggu')
                                        <form method="POST" action="{{ route($role.'.bukti.terima', $b) }}" class="mt-2 space-y-2">
                                            @csrf
                                            <input name="catatan" placeholder="Catatan (wajib jika ditolak)" maxlength="1000" aria-label="Catatan"
                                                class="w-full rounded-xl border border-garis bg-white px-3 py-2 text-base outline-none focus:border-hijau">
                                            <div class="grid grid-cols-2 gap-2">
                                                <x-ui.tombol type="submit" ikon="check">Terima</x-ui.tombol>
                                                <x-ui.tombol type="submit" jenis="garis" formaction="{{ route($role.'.bukti.tolak', $b) }}">Tolak</x-ui.tombol>
                                            </div>
                                        </form>
                                    @endif
                                </li>
                            @empty
                                <li class="px-3 py-3 text-sm text-redup">Belum ada berkas.</li>
                            @endforelse
                        </ul>
                    </div>
                @endforeach
            </div>
        </x-ui.card>

        @if ($proker->relationLoaded('catatan'))
            <x-ui.card>
                <h2 class="text-base font-semibold">Catatan</h2>
                <ul class="mt-2 divide-y divide-garis/60">
                    @forelse ($proker->catatan as $c)
                        <li class="py-3">
                            <p class="text-sm font-semibold">{{ $c->pengguna?->nama_pengguna ?? 'Akun dihapus' }}</p>
                            <p class="text-xs text-redup">{{ $c->created_at->locale('id')->translatedFormat('d M Y, H:i') }}</p>
                            <p class="mt-1 whitespace-pre-line break-words text-sm text-redup">{{ $c->isi }}</p>
                        </li>
                    @empty
                        <li class="py-3 text-sm text-redup">Belum ada catatan.</li>
                    @endforelse
                </ul>
                @if ($role === 'kemahasiswaan')
                    <form method="POST" action="{{ route('kemahasiswaan.proker.catatan', $proker) }}" class="mt-3 space-y-3">
                        @csrf
                        <textarea name="isi" rows="3" placeholder="Tulis catatan" required
                            class="w-full rounded-xl border border-garis bg-white px-4 py-3 text-base outline-none focus:border-hijau">{{ old('isi') }}</textarea>
                        @error('isi')<p class="text-sm text-merah">{{ $message }}</p>@enderror
                        <x-ui.tombol type="submit" ikon="check" class="w-full">Simpan catatan</x-ui.tombol>
                    </form>
                @endif
            </x-ui.card>
        @endif
    </div>
@endsection