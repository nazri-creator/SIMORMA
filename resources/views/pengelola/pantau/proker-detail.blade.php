@extends('layouts.app')

@section('title', $proker->judul_proker)

@section('content')
    @php
        $ruteDaftar = in_array($role, ['bem', 'dpm']) ? $role.'.pantau.proker.index' : $role.'.proker.index';
        $wajib = collect($slot)->where('wajib', true);
        $lengkap = $wajib->where('status', 'diterima')->count();
        $ikon = ['foto' => 'file', 'daftar_hadir' => 'users', 'nota_keuangan' => 'chart', 'lainnya' => 'link'];
        $bukti = $proker->bukti->groupBy('jenis_bukti');
    @endphp

    <x-ui.page-header :judul="$proker->judul_proker" :sub="$proker->lembaga->nama_lembaga.' · '.$proker->tanggal_pelaksanaan->locale('id')->translatedFormat('d F Y')">
        <x-ui.badge :status="$proker->status">{{ \App\Models\Proker::STATUS[$proker->status] }}</x-ui.badge>
        <x-ui.tombol jenis="garis" :href="route($ruteDaftar)">Kembali</x-ui.tombol>
    </x-ui.page-header>

    <div class="grid grid-cols-12 items-start gap-4">
        <div class="col-span-5 space-y-4">
            <x-ui.card>
                <h2 class="text-base font-semibold">Progres</h2>
                <p class="mt-2 text-3xl font-bold">{{ $proker->persentase }}%</p>
                <div class="mt-3"><x-ui.progress :nilai="$proker->persentase" /></div>
                <dl class="mt-4 divide-y divide-garis/60 text-sm">
                    <div class="flex justify-between py-2.5"><dt class="text-redup">Lembaga</dt><dd class="font-medium">{{ $proker->lembaga->nama_lembaga }}</dd></div>
                    <div class="flex justify-between py-2.5"><dt class="text-redup">Tanggal</dt><dd class="font-medium">{{ $proker->tanggal_pelaksanaan->locale('id')->translatedFormat('d M Y') }}</dd></div>
                    <div class="flex justify-between py-2.5"><dt class="text-redup">Jenis</dt><dd class="font-medium">{{ $proker->labelJenis() ?? 'Kegiatan sekali' }}</dd></div>
                    @if ($proker->jumlah_peserta)
                        <div class="flex justify-between py-2.5"><dt class="text-redup">Peserta</dt><dd class="font-medium">{{ $proker->jumlah_peserta }}</dd></div>
                    @endif
                    @if ($proker->anggaran !== null)
                        <div class="flex justify-between py-2.5"><dt class="text-redup">Anggaran</dt><dd class="font-medium">Rp {{ number_format($proker->anggaran, 0, ',', '.') }}</dd></div>
                    @endif
                </dl>
            </x-ui.card>

            @if ($proker->deskripsi)
                <x-ui.card>
                    <h2 class="text-base font-semibold">Deskripsi</h2>
                    <p class="mt-2 whitespace-pre-line text-sm text-redup">{{ $proker->deskripsi }}</p>
                </x-ui.card>
            @endif

            @if ($proker->relationLoaded('catatan'))
                <x-ui.card>
                    <h2 class="text-base font-semibold">Catatan</h2>
                    <ul class="mt-3 divide-y divide-garis/60">
                        @forelse ($proker->catatan as $c)
                            <li class="py-3">
                                <p class="text-sm font-semibold">{{ $c->pengguna?->nama_pengguna ?? 'Akun dihapus' }}
                                    <span class="ml-1 text-xs font-normal text-redup">{{ $c->created_at->locale('id')->translatedFormat('d M Y, H:i') }}</span></p>
                                <p class="mt-1 whitespace-pre-line text-sm text-redup">{{ $c->isi }}</p>
                            </li>
                        @empty
                            <li class="py-3 text-sm text-redup">Belum ada catatan.</li>
                        @endforelse
                    </ul>
                    @if ($role === 'kemahasiswaan')
                        <form method="POST" action="{{ route('kemahasiswaan.proker.catatan', $proker) }}" class="mt-3 space-y-3">
                            @csrf
                            <textarea name="isi" rows="3" placeholder="Tulis catatan" required
                                class="w-full rounded-xl border border-garis bg-white px-4 py-3 text-sm outline-none focus:border-hijau">{{ old('isi') }}</textarea>
                            @error('isi')<p class="text-sm text-merah">{{ $message }}</p>@enderror
                            <x-ui.tombol type="submit" ikon="check">Simpan catatan</x-ui.tombol>
                        </form>
                    @endif
                </x-ui.card>
            @endif
        </div>

        <div class="col-span-7 space-y-4">
            <x-ui.card>
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-semibold">Bukti Dokumentasi</h2>
                    <span class="text-sm font-semibold text-hijau">{{ $lengkap }} dari {{ $wajib->count() }} wajib</span>
                </div>
                <div class="mt-3"><x-ui.progress :nilai="$wajib->count() ? round($lengkap / $wajib->count() * 100) : 0" /></div>

                @if ($errors->has('catatan'))
                    <p class="mt-3 rounded-xl bg-red-100 px-4 py-3 text-sm font-medium text-red-600">{{ $errors->first('catatan') }}</p>
                @endif

                <div class="mt-4 space-y-5">
                    @foreach ($slot as $jenis => $s)
                        <div>
                            <div class="flex items-center gap-3">
                                <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-mint text-hijau"><x-ui.icon :nama="$ikon[$jenis]" class="size-5" /></span>
                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-semibold">{{ $s['label'] }}</p>
                                    <p class="text-xs text-redup">{{ $s['ket'] }} · {{ $s['jumlah'] }} terunggah</p>
                                </div>
                                <x-ui.badge :status="$s['status']" />
                            </div>

                            <ul class="mt-2 divide-y divide-garis/60 rounded-xl border border-garis">
                                @forelse ($bukti->get($jenis, collect()) as $b)
                                    <li class="px-4 py-3">
                                        <div class="flex items-center gap-3">
                                            <p class="min-w-0 flex-1 truncate text-sm font-medium">{{ $b->nama_file_asli }}</p>
                                            <x-ui.badge :status="$b->status_verifikasi" />
                                            <a href="{{ route($role.'.bukti.unduh', $b) }}" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-hijau hover:bg-mint">Unduh</a>
                                        </div>
                                        @if ($b->catatan_verifikasi)
                                            <p class="mt-1 text-xs text-redup">Catatan: {{ $b->catatan_verifikasi }}</p>
                                        @endif

                                        @if ($bisaPeriksa && $b->status_verifikasi === 'menunggu')
                                            <form method="POST" action="{{ route($role.'.bukti.terima', $b) }}" class="mt-3 flex items-center gap-2">
                                                @csrf
                                                <input name="catatan" placeholder="Catatan (wajib jika ditolak)" maxlength="1000"
                                                    class="min-w-0 flex-1 rounded-xl border border-garis bg-white px-3 py-2 text-sm outline-none focus:border-hijau">
                                                <x-ui.tombol type="submit" ikon="check">Terima</x-ui.tombol>
                                                <x-ui.tombol type="submit" jenis="garis" formaction="{{ route($role.'.bukti.tolak', $b) }}">Tolak</x-ui.tombol>
                                            </form>
                                        @endif
                                    </li>
                                @empty
                                    <li class="px-4 py-3 text-sm text-redup">Belum ada berkas.</li>
                                @endforelse
                            </ul>
                        </div>
                    @endforeach
                </div>
            </x-ui.card>
        </div>
    </div>
@endsection