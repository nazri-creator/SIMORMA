
// Partikel logo (layar pembuka)
const kanvas = document.getElementById('partikel');
if (kanvas) {
    const ctx = kanvas.getContext('2d');
    const UKURAN = 448, KOTAK = 90, skala = UKURAN / KOTAK;
    const diam = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const sentuh = { x: -999, y: -999 };
    const gambar = new Image();
    kanvas.width = kanvas.height = UKURAN;

    gambar.onload = () => {
        const bantu = document.createElement('canvas');
        bantu.width = bantu.height = KOTAK;
        const b = bantu.getContext('2d');
        b.drawImage(gambar, 0, 0, KOTAK, KOTAK);
        const data = b.getImageData(0, 0, KOTAK, KOTAK).data;
        const titik = [];

        for (let i = 0; i < data.length; i += 4) {
            const [r, g, bl, a] = data.slice(i, i + 4);
            if (a < 128) continue;
            const gelap = r * 0.3 + g * 0.6 + bl * 0.1 < 110;
            titik.push({
                x: Math.random() * UKURAN, y: Math.random() * UKURAN,
                tx: (i / 4 % KOTAK) * skala, ty: Math.floor(i / 4 / KOTAK) * skala,
                warna: `rgb(${r},${g},${bl})`,
                laju: 0.03 + Math.random() * 0.05,
            });
        }

        const gerak = (t) => {
            if (!kanvas.isConnected) return;
            ctx.clearRect(0, 0, UKURAN, UKURAN);
            for (const p of titik) {
                const dx = p.x - sentuh.x, dy = p.y - sentuh.y, jarak = Math.hypot(dx, dy);
                if (jarak < 60) { p.x += dx / (jarak || 1) * 8; p.y += dy / (jarak || 1) * 8; }
                p.x += (p.tx + Math.sin(t / 700 + p.ty) * 0.8 - p.x) * (diam ? 1 : p.laju);
                p.y += (p.ty + Math.cos(t / 700 + p.tx) * 0.8 - p.y) * (diam ? 1 : p.laju);
                ctx.fillStyle = p.warna;
                ctx.fillRect(p.x, p.y, skala * 0.75, skala * 0.75);
            }
            if (!diam) requestAnimationFrame(gerak);
        };
        requestAnimationFrame(gerak);
    };
    gambar.src = kanvas.dataset.gambar;

    kanvas.addEventListener('pointermove', (e) => {
        const k = kanvas.getBoundingClientRect();
        sentuh.x = (e.clientX - k.left) * UKURAN / k.width;
        sentuh.y = (e.clientY - k.top) * UKURAN / k.height;
    });
    ['pointerup', 'pointerleave', 'pointercancel'].forEach((n) =>
        kanvas.addEventListener(n, () => sentuh.x = sentuh.y = -999));
}

// Musik onboarding, tidak terputus antar slide
const lagu = document.getElementById('lagu');
if (lagu) {
    const putar = () => lagu.play().catch(() => { });
    lagu.volume = 0.4;
    putar();

    let sibuk = false;

    const ganti = async (url) => {
        if (sibuk) return;
        sibuk = true;

        const res = await fetch(url);
        if (!res.ok) throw new Error('gagal memuat');
        const baru = new DOMParser().parseFromString(await res.text(), 'text/html');
        const titik = document.querySelector('[data-titik]');
        const titikBaru = baru.querySelector('[data-titik]');

        if (!titik || !titikBaru) {
            // Dari layar pembuka ke slide 1: struktur berbeda, ganti semuanya.
            document.body.firstElementChild.replaceWith(baru.body.firstElementChild);
        } else {
            const lama = [...document.querySelectorAll('[data-geser]')];
            const isi = baru.querySelectorAll('[data-geser]');
            const gerak = (el, dari, ke) => el.animate([dari, ke],
                { duration: 280, easing: 'cubic-bezier(.4,0,.2,1)', fill: 'forwards' }).finished;
            const tengah = { opacity: 1, transform: 'translateX(0)' };

            [...titik.children].forEach((t, i) => t.className = titikBaru.children[i].className);
            await Promise.all(lama.map((el) => gerak(el, tengah, { opacity: 0, transform: 'translateX(-32px)' })));
            lama.forEach((el, i) => el.innerHTML = isi[i].innerHTML);

            const tombolBaru = baru.querySelector('[data-lanjut]');
            document.querySelectorAll('[data-lanjut]').forEach((t) => {
                t.href = tombolBaru.href;
                t.textContent = tombolBaru.textContent;
            });

            await Promise.all(lama.map((el) => gerak(el, { opacity: 0, transform: 'translateX(32px)' }, tengah)));
        }

        document.title = baru.title;
        sibuk = false;
    };
    const keLogin = async (url) => {
        if (lagu.dataset.meredup) return;
        lagu.dataset.meredup = '1';

        const res = await fetch(url);
        if (!res.ok) throw new Error('gagal memuat');
        const baru = new DOMParser().parseFromString(await res.text(), 'text/html');

        // Ganti isi layar, pemutar lagu dibiarkan.
        [...document.body.children].forEach((el) => el !== lagu && el.remove());
        document.body.append(...baru.body.children);

        // Script di halaman login (tombol lihat sandi) perlu dijalankan ulang.
        document.body.querySelectorAll('script:not([src]):not([type])').forEach((s) => {
            const salinan = document.createElement('script');
            salinan.textContent = s.textContent;
            s.replaceWith(salinan);
        });
        history.pushState(null, '', url);
        document.title = baru.title;

        const awal = lagu.volume, mulai = performance.now();
        const redup = () => {
            const sisa = Math.max(0, 1 - (performance.now() - mulai) / 2500);
            lagu.volume = awal * sisa * sisa;
            if (sisa > 0 && !lagu.paused) requestAnimationFrame(redup);
            else lagu.pause();
        };
        redup();
    };
    document.addEventListener('click', (e) => {
        const keluar = e.target.closest('a[href$="/login"]');
        if (keluar) {
            e.preventDefault();
            keLogin(keluar.href).catch(() => { location.href = keluar.href; });
            return;
        }
        putar();
        const tautan = e.target.closest('a[href*="/onboarding/"]');
        if (!tautan) return;
        e.preventDefault();
        history.pushState(null, '', tautan.href);
        ganti(tautan.href).catch(() => { sibuk = false; location.href = tautan.href; });
    });
    addEventListener('popstate', () => location.reload());
}

// Loading saat form dikirim, sekaligus cegah kirim dua kali
document.addEventListener('submit', (e) => {
    const form = e.target;
    if (e.defaultPrevented || form.method !== 'post') return;
    if (form.dataset.terkirim) return e.preventDefault();

    form.dataset.terkirim = '1';
    e.submitter?.classList.add('memuat');
});

// Pulihkan kalau pengguna kembali lewat tombol Back
addEventListener('pageshow', () => {
    document.querySelectorAll('form[data-terkirim]').forEach((f) => delete f.dataset.terkirim);
    document.querySelectorAll('.memuat').forEach((t) => t.classList.remove('memuat'));
});

// Pesan sukses hilang setelah 4 detik; pesan gagal tetap tampil
document.querySelectorAll('[role="alert"].bg-green-50').forEach((pesan) => {
    setTimeout(() => {
        pesan.animate([{ opacity: 1 }, { opacity: 0, transform: 'translateY(-8px)' }], 300)
            .finished.then(() => pesan.remove());
    }, 4000);
});