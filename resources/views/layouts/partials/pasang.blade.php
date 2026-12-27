<div id="kotakPasang" class="mt-4 hidden rounded-kartu bg-mint p-4">
    <p id="teksPasang" class="text-sm text-hijau">Pasang SIMORMA di HP supaya terbuka seperti aplikasi.</p>
    <div id="wadahTombol" class="mt-3 hidden">
        <x-ui.tombol id="tombolPasang" class="w-full" ikon="plus">Pasang aplikasi</x-ui.tombol>
    </div>
</div>

@push('scripts')
    <script>
        (() => {
            if (matchMedia('(display-mode: standalone)').matches || navigator.standalone) return;

            const kotak = document.getElementById('kotakPasang');
            const wadah = document.getElementById('wadahTombol');
            let ajakan;

            if (/iPhone|iPad/.test(navigator.userAgent)) {
                document.getElementById('teksPasang').textContent = 'Di Safari, ketuk Bagikan lalu "Tambah ke Layar Utama".';
                kotak.classList.remove('hidden');
            }

            addEventListener('beforeinstallprompt', (e) => {
                e.preventDefault();
                ajakan = e;
                kotak.classList.remove('hidden');
                wadah.classList.remove('hidden');
            });

            document.getElementById('tombolPasang').addEventListener('click', async () => {
                await ajakan.prompt();
                kotak.classList.add('hidden');
            });
        })();
    </script>
@endpush