@csrf

<div class="space-y-4">
    <x-ui.field label="Nama program kerja" name="judul_proker" ikon="target" placeholder="Masukkan nama program kerja"
        :value="$proker->judul_proker" />

    <div>
        <label for="deskripsi" class="mb-1.5 block text-sm font-medium text-redup">Deskripsi kegiatan</label>
        <textarea id="deskripsi" name="deskripsi" rows="4" placeholder="Tulis informasi kegiatan di sini..." @class([
            'w-full rounded-xl border bg-white px-4 py-3 text-sm outline-none transition-colors placeholder:text-redup/60 focus:border-hijau',
            'border-garis' => !$errors->has('deskripsi'),
            'border-merah' => $errors->has('deskripsi'),
        ])>{{ old('deskripsi', $proker->deskripsi) }}</textarea>
        @error('deskripsi')
        <p class="mt-1.5 text-sm text-merah">{{ $message }}</p>@enderror
    </div>

    <div class="grid grid-cols-2 gap-4">
        <x-ui.field label="Tanggal pelaksanaan" name="tanggal_pelaksanaan" type="date" ikon="calendar"
            :value="$proker->tanggal_pelaksanaan?->toDateString()" />
        <x-ui.field label="Anggaran (Rp)" name="anggaran" type="number" ikon="chart" placeholder="Masukkan anggaran"
            min="0" :value="$proker->anggaran !== null ? (int) $proker->anggaran : null" />
        <x-ui.field label="Penanggung jawab" name="penanggung_jawab" ikon="user" placeholder="Nama penanggung jawab"
            :value="$proker->penanggung_jawab" />
        <x-ui.field label="Jumlah peserta" name="jumlah_peserta" type="number" ikon="users" placeholder="Jumlah peserta"
            min="0" :value="$proker->jumlah_peserta" />
    </div>

    <div class="grid grid-cols-2 gap-4">
        <x-ui.select label="Jenis proker (opsional)" name="jenis_proker" kosong="Tidak ditentukan (kegiatan sekali)"
            :opsi="\App\Models\Proker::JENIS" :value="$proker->jenis_proker" />
        <x-ui.select label="Status" name="status" :opsi="$opsiStatus" :value="$proker->status" />
    </div>
    <p class="-mt-2 text-xs text-redup">Kosongkan jenis untuk kegiatan sekali seperti seminar. Pilih jenis hanya jika
        proker berulang.</p>
</div>

<div class="mt-6 flex items-center gap-3">
    <x-ui.tombol type="submit" ikon="check">Simpan Proker</x-ui.tombol>
    <x-ui.tombol jenis="garis" :href="$proker->exists ? route($prefix . '.proker.show', $proker) : route($prefix . '.proker.index')">Batal</x-ui.tombol>
</div>