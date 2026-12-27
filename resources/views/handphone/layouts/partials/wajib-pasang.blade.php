@production
    <div class="fixed inset-0 z-50 flex flex-col items-center justify-center gap-4 bg-white p-8 text-center [@media(display-mode:standalone)]:hidden">
        <img src="{{ asset('assets/img/logo.png') }}" alt="SIMORMA" class="size-20">
        <h1 class="text-xl font-bold">Pasang SIMORMA dulu</h1>
        <p class="text-sm text-redup">
            Android: tekan tombol di bawah, atau menu ⋮ Chrome lalu "Instal aplikasi".<br>
            iPhone: di Safari, ketuk Bagikan lalu "Tambah ke Layar Utama".<br>
            Sudah terpasang? Buka dari ikon di layar HP.
        </p>
        <button type="button" id="pasangWajib" class="hidden w-full rounded-xl bg-hijau py-4 text-sm font-semibold text-white">Pasang aplikasi</button>
    </div>
    <script>
        (() => {
            if (!document.querySelector('link[rel=manifest]')) {
                document.head.insertAdjacentHTML('beforeend', '<link rel="manifest" href="/manifest.webmanifest">');
            }
            const tombol = document.getElementById('pasangWajib');
            addEventListener('beforeinstallprompt', (e) => {
                e.preventDefault();
                tombol.classList.remove('hidden');
                tombol.onclick = () => e.prompt();
            });
        })();
    </script>
@endproduction