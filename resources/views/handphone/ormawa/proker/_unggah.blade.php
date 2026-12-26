<div class="space-y-3 pt-3">
    <a href="{{ route($prefix.'.proker.show', $proker) }}" class="inline-block py-2 text-sm font-semibold text-hijau">← Kembali</a>

    <div>
        <h1 class="text-xl font-bold">Upload Bukti Dokumentasi</h1>
        <p class="text-sm text-redup">{{ $proker->judul_proker }} · {{ \App\Models\Proker::STATUS[$proker->status] }}</p>
    </div>

    <p class="rounded-xl bg-mint px-4 py-3 text-xs font-medium text-hijau">Bukti wajib agar progres proker dapat diverifikasi BEM.</p>

    <form method="POST" action="{{ route($prefix.'.proker.bukti', $proker) }}" enctype="multipart/form-data" class="space-y-3">
        @csrf
        <x-ui.select label="Jenis bukti" name="jenis_bukti" kosong="Pilih jenis bukti"
            :opsi="collect(\App\Models\Proker::SLOT_BUKTI)->map(fn ($s) => $s[0])->all()" />

        <label class="flex cursor-pointer flex-col items-center gap-2 rounded-kartu border border-dashed border-hijau bg-white px-4 py-8 text-center">
            <span class="grid size-12 place-items-center rounded-full bg-mint text-hijau"><x-ui.icon nama="upload" class="size-5" /></span>
            <span class="text-sm font-semibold">Ambil foto atau pilih berkas</span>
            <span class="text-xs text-redup">JPG, PNG, PDF, Word, Excel, MP4 · maks. 10 MB per berkas</span>
            <input id="berkas" type="file" name="berkas[]" multiple accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.xls,.xlsx,.mp4" class="sr-only">
        </label>

        <ul id="pratinjau" class="grid grid-cols-3 gap-2"></ul>
        <p id="pesanBerkas" role="alert" class="text-sm text-merah">{{ $errors->first('berkas') ?: $errors->first('berkas.*') }}</p>

        <x-ui.card>
            <h2 class="text-base font-semibold">Terekam Otomatis</h2>
            <ul class="mt-3 space-y-3">
                @foreach ([['clock', 'Waktu unggah', 'Dicatat saat bukti dikirim'], ['check', 'Keaslian file', 'Tidak dapat diubah setelah dikirim']] as [$ikon, $judul, $ket])
                    <li class="flex items-center gap-3">
                        <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-mint text-hijau"><x-ui.icon :nama="$ikon" class="size-5" /></span>
                        <div>
                            <p class="text-sm font-semibold">{{ $judul }}</p>
                            <p class="text-xs text-redup">{{ $ket }}</p>
                        </div>
                    </li>
                @endforeach
            </ul>
        </x-ui.card>

        <label class="flex items-start gap-3 py-1 text-sm">
            <input type="checkbox" required class="mt-0.5 size-5 shrink-0 accent-hijau">
            <span>Saya menyatakan bukti ini asli dan sesuai pelaksanaan kegiatan.</span>
        </label>

        <x-ui.tombol type="submit" ikon="check" class="w-full">Kirim untuk Diverifikasi</x-ui.tombol>
    </form>
</div>

@push('scripts')
    <script>
        const input = document.getElementById('berkas');
        const daftar = document.getElementById('pratinjau');
        const pesan = document.getElementById('pesanBerkas');
        let pilihan = [];

        const tampilkan = () => {
            const dt = new DataTransfer();
            pilihan.forEach(f => dt.items.add(f));
            input.files = dt.files;

            daftar.replaceChildren(...pilihan.map((f, i) => {
                const li = document.createElement('li');
                const tombol = document.createElement('button');
                tombol.type = 'button';
                tombol.ariaLabel = 'Hapus ' + f.name;
                tombol.className = 'relative block aspect-square w-full overflow-hidden rounded-xl bg-mint text-hijau';

                if (f.type.startsWith('image/')) {
                    const img = document.createElement('img');
                    img.src = URL.createObjectURL(f);
                    img.onload = () => URL.revokeObjectURL(img.src);
                    img.className = 'size-full object-cover';
                    tombol.append(img);
                } else {
                    const nama = document.createElement('span');
                    nama.textContent = f.name;
                    nama.className = 'block break-all p-2 text-xs font-semibold';
                    tombol.append(nama);
                }

                const hapus = document.createElement('span');
                hapus.textContent = '×';
                hapus.className = 'absolute right-1 top-1 grid size-6 place-items-center rounded-full bg-white text-merah';
                tombol.append(hapus);
                tombol.onclick = () => { pilihan.splice(i, 1); tampilkan(); };
                li.append(tombol);
                return li;
            }));
        };

        input.addEventListener('change', () => {
            const baru = [...input.files];
            const muat = baru.filter(f => f.size <= 10 * 1024 * 1024);
            const gabung = [...pilihan, ...muat];
            pesan.textContent = muat.length < baru.length ? 'Berkas di atas 10 MB tidak ditambahkan.'
                : gabung.length > 10 ? 'Maksimal 10 berkas sekali unggah.' : '';
            pilihan = gabung.slice(0, 10);
            tampilkan();
        });
    </script>
@endpush