import './animasi';

// Bunyi notifikasi saat jumlah yang belum dibaca bertambah.
const lonceng = document.querySelector('[data-belum]');
if (lonceng) {
    const jumlah = Number(lonceng.dataset.belum);

    if (jumlah <= Number(sessionStorage.getItem('belum') || 0)) {
        sessionStorage.setItem('belum', jumlah);
    } else {
        const suara = new Audio('/assets/audio/notif.mp3');
        const bunyi = () => suara.play()
            .then(() => sessionStorage.setItem('belum', jumlah))
            .catch(() => document.addEventListener('pointerdown', bunyi, { once: true }));
        bunyi();
    }
}