Jawab bahasa Indonesia. Proyek Laravel 13 (Blade, Tailwind v4) "SIMORMA".
Repo: https://github.com/nazri-creator/SIMORMA (branch main).
Aku pegang FRONTEND. Tugas: buat tampilan mobile (HP).

Hemat kuota:
- Baca HANYA file yang disebut di tahap ini. Jangan baca seluruh repo.
- Tulis hanya baris/class yang berubah, bukan seluruh file.
- Tanpa basa-basi dan penjelasan panjang.
- Kerjakan satu tahap, lalu berhenti dan tunggu aku bilang "lanjut".

Aturan:
- Mobile di bawah 1024px (prefix lg: untuk desktop). Desktop tidak boleh berubah.
- Pakai komponen <x-ui.*> dan token warna yang sudah ada. Tanpa library baru.
- Jangan ubah controller, route, atau database.

Tahap:
1. resources/views/layouts/app.blade.php + partials/sidebar + partials/topbar
   + config/menu.php: sidebar disembunyikan di HP, ganti menu bawah
   (maks 4 item + "Lainnya" berisi sisa menu, profil, keluar).
   Kotak cari di topbar jadi lebar penuh.
2. Dashboard (*/dashboard.blade.php): grid-cols-12 / col-span jadi 1 kolom.
3. Halaman daftar dan detail Ormawa/proker/berkas: 1 kolom,
   tabel bisa digeser ke samping atau jadi card.
4. Halaman form dan admin.
5. PWA: manifest, service worker (jangan cache halaman yang butuh login),
   tombol "Pasang aplikasi".

Mulai dari Tahap 1.