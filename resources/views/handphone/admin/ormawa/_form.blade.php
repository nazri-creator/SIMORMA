@csrf

<div class="space-y-4">
    <x-ui.field label="Nama lembaga" name="nama_lembaga" ikon="building" placeholder="Contoh: HIMA Informatika" :value="$lembaga->nama_lembaga ?? null" />
    <x-ui.field label="Kode lembaga" name="kode" ikon="building" placeholder="Contoh: HIMA-TI" :value="$lembaga->kode ?? null" />
    <x-ui.select label="Jenis lembaga" name="jenis_lembaga" kosong="Pilih jenis"
        :opsi="['BEM' => 'BEM', 'DPM' => 'DPM', 'HIMA' => 'HIMA (Himpunan Mahasiswa)', 'UKM' => 'UKM (Unit Kegiatan Mahasiswa)']"
        :value="$lembaga->jenis_lembaga ?? null" />
</div>

<div class="mt-6 space-y-2">
    <x-ui.tombol type="submit" ikon="check" class="w-full">Simpan</x-ui.tombol>
    <x-ui.tombol jenis="garis" :href="route('admin.ormawa.index')" class="w-full">Batal</x-ui.tombol>
</div>