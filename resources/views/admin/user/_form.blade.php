@csrf
@php $diriSendiri = isset($pengguna) && $pengguna->is(auth()->user()); @endphp
<div class="space-y-4">
    <x-ui.field label="Nama lengkap" name="nama_pengguna" ikon="user" placeholder="Nama pengguna"
        :value="$pengguna->nama_pengguna ?? null" />
    <x-ui.field label="Email" name="email" type="email" ikon="mail" placeholder="nama@kampus.ac.id"
        :value="$pengguna->email ?? null" />
    <x-ui.select label="Peran" name="peran" kosong="Pilih peran" :opsi="['admin' => 'Admin', 'ormawa' => 'Ormawa', 'bem' => 'BEM', 'dpm' => 'DPM', 'pembina' => 'Pembina', 'kemahasiswaan' => 'Kemahasiswaan']" :value="$pengguna->peran ?? null" :disabled="$diriSendiri" />
    @if ($diriSendiri)
        <input type="hidden" name="peran" value="{{ $pengguna->peran }}">
        <p class="-mt-2 text-xs text-redup">Peran akun yang sedang Anda pakai tidak bisa diubah.</p>
    @endif

    <div id="kolomLembaga">
        <x-ui.select label="Lembaga" name="id_lembaga" kosong="Pilih lembaga" :opsi="$lembaga->mapWithKeys(fn($l) => [$l->id_lembaga => $l->nama_lembaga . ' (' . $l->jenis_lembaga . ')'])" :value="$pengguna->id_lembaga ?? null" />
        <p class="mt-1.5 text-xs text-redup">Wajib untuk Ormawa, BEM, dan DPM. Lembaga binaan pembina diatur di menu
            Relasi.</p>
    </div>
    @unless (isset($pengguna))
        <div>
            <x-ui.field label="Kata sandi (opsional)" name="sandi" type="password" ikon="lock"
                placeholder="Kosongkan untuk dibuat otomatis" />
            <p class="mt-1.5 text-xs text-redup">Minimal 8 karakter. Jika kosong, sandi acak dibuat dan ditampilkan sekali
                setelah disimpan.</p>
        </div>
    @endunless
</div>

<div class="mt-6 flex items-center gap-3">
    <x-ui.tombol type="submit" ikon="check">Simpan</x-ui.tombol>
    <x-ui.tombol jenis="garis" :href="route('admin.user.index')">Batal</x-ui.tombol>
</div>

@push('scripts')
    <script>
        const peran = document.getElementById('peran');
        const kolom = document.getElementById('kolomLembaga');
        const perluLembaga = ['ormawa', 'bem', 'dpm'];
        const atur = () => kolom.classList.toggle('hidden', !perluLembaga.includes(peran.value));
        peran.addEventListener('change', atur);
        atur();
    </script>
@endpush