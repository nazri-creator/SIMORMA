@php $kunci = config('services.vapid.publik'); @endphp

@if ($kunci)
    @if (request()->is($role.'/profil'))
        <div id="wadahNotif" class="mt-4 hidden">
            <x-ui.tombol id="aktifkanNotif" jenis="garis" ikon="bell" class="w-full py-4">Aktifkan notifikasi</x-ui.tombol>
            <p id="pesanNotif" class="mt-2 text-center text-xs text-redup"></p>
        </div>
    @endif

    <script>
        (async () => {
            if (!('serviceWorker' in navigator) || !('PushManager' in window)) return;

            const reg = await navigator.serviceWorker.ready;
            const simpan = async (l) => {
                const res = await fetch(@json(route('push.simpan')), {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': @json(csrf_token()) },
                    body: JSON.stringify(l),
                });
                if (!res.ok) throw new Error(res.status);
            };
            const wadah = document.getElementById('wadahNotif');
            const lama = await reg.pushManager.getSubscription();

            if (lama && Notification.permission === 'granted') return simpan(lama).catch(() => {});
            if (!wadah) return;

            wadah.classList.remove('hidden');
            document.getElementById('aktifkanNotif').addEventListener('click', async () => {
                const pesan = document.getElementById('pesanNotif');
                try {
                    if (await Notification.requestPermission() !== 'granted') {
                        pesan.textContent = 'Izin notifikasi ditolak. Ubah di pengaturan browser.';
                        return;
                    }
                    await simpan(await reg.pushManager.subscribe({ userVisibleOnly: true, applicationServerKey: @json($kunci) }));
                    wadah.classList.add('hidden');
                } catch (e) {
                    pesan.textContent = 'Gagal mengaktifkan notifikasi.';
                }
            });
        })();
    </script>
@endif