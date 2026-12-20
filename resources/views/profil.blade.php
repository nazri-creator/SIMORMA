<x-ui.page-header judul="Profil" sub="Data akun dikelola admin. Hubungi admin jika ada yang perlu diubah." />

<x-ui.card class="max-w-xl">
    <div class="flex items-center gap-4">
        <span class="grid size-14 shrink-0 place-items-center rounded-full bg-hijau text-lg font-bold text-white">{{ $pengguna->inisial }}</span>
        <div class="min-w-0">
            <p class="truncate text-base font-semibold">{{ $pengguna->nama_pengguna }}</p>
            <p class="truncate text-sm text-redup">{{ $pengguna->email }}</p>
        </div>
    </div>

    <dl class="mt-5 divide-y divide-garis/60 text-sm">
        <div class="flex items-center justify-between py-3">
            <dt class="text-redup">Peran</dt>
            <dd><x-ui.badge status="selesai">{{ ucfirst($pengguna->peran) }}</x-ui.badge></dd>
        </div>
        @if ($pengguna->lembaga)
            <div class="flex items-center justify-between py-3">
                <dt class="text-redup">Lembaga</dt>
                <dd class="font-medium">{{ $pengguna->lembaga->nama_lembaga }}</dd>
            </div>
        @endif
        @if ($pengguna->peran === 'pembina')
            <div class="py-3">
                <dt class="text-redup">Lembaga binaan</dt>
                <dd class="mt-2 flex flex-wrap gap-1.5">
                    @forelse ($pengguna->lembagaBinaan as $l)
                        <x-ui.badge status="selesai">{{ $l->nama_lembaga }}</x-ui.badge>
                    @empty
                        <span class="text-redup">Belum ada. Hubungi admin.</span>
                    @endforelse
                </dd>
            </div>
        @endif
    </dl>
</x-ui.card>