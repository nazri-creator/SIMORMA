# SIMORMA - Sistem Organisasi Mahasiswa

Aplikasi web untuk memantau program kerja (proker), mengelola folder dan berkas, serta mengumpulkan laporan/LPJ organisasi mahasiswa (BEM, DPM, HIMA, UKM) dalam satu sistem. Dibuat untuk tugas kelompok mata kuliah **Literasi Digital**, Politeknik LP3I Kampus Tasikmalaya, kelas TI25.

## Daftar Isi

1. [Latar Belakang](#latar-belakang)
2. [Fitur](#fitur)
3. [Peran Pengguna](#peran-pengguna)
4. [Alur Pemeriksaan](#alur-pemeriksaan)
5. [Teknologi](#teknologi)
6. [Instalasi](#instalasi)
7. [Konfigurasi](#konfigurasi)
8. [Struktur Folder](#struktur-folder)
9. [Aturan Unggahan](#aturan-unggahan)
10. [Pengujian](#pengujian)
11. [Keamanan](#keamanan)
12. [Troubleshooting](#troubleshooting)
13. [Tim](#tim)

## Latar Belakang

Pemantauan proker dan pengumpulan laporan organisasi mahasiswa umumnya dilakukan lewat chat dan penyimpanan terpisah, sehingga sulit dilacak, mudah terlambat, dan tidak terdokumentasi. SIMORMA mengumpulkan semuanya di satu tempat: proker, bukti kegiatan, berkas, pemeriksaan, catatan, dan notifikasi.

## Fitur

- **Proker**: jenis mingguan, bulanan, tahunan, atau fleksibel. Setiap proker punya bukti kegiatan dan progres otomatis.
- **Progres otomatis**: draft 10%, menunggu 30%, selesai 100%. Selain itu 40% ditambah porsi bukti wajib yang sudah diterima (maksimal 90%). Status Selesai hanya bisa dipilih setelah semua bukti wajib diterima.
- **Folder dan berkas**: BEM/DPM membuat folder, lembaga menyimpan draf lalu mengirimnya untuk diperiksa. Keterlambatan ditandai.
- **Pemeriksaan berjenjang**: berkas dan bukti proker diperiksa oleh lembaga di atasnya.
- **Catatan**: hanya kemahasiswaan yang menulis catatan.
- **Pantau dan pengingat**: BEM, DPM, pembina, dan kemahasiswaan memantau proker dan mengirim pengingat.
- **Notifikasi**: di dalam aplikasi, dan Web Push (opsional).
- **Log aktivitas** lengkap dengan alamat IP, serta arsip dan laporan untuk admin.
- **Tampilan handphone** (PWA) dan onboarding untuk pengguna baru.
- **Profil**: foto, ubah kata sandi (sesi di perangkat lain otomatis keluar).

## Peran Pengguna

Satu akun dipakai bersama per lembaga. Akun hanya dibuat oleh admin, dan satu lembaga punya satu pembina.

| Peran | Keterangan |
|---|---|
| admin | Kelola akun, lembaga, relasi pembina, log, arsip, laporan |
| ormawa | HIMA dan UKM: kelola proker, bukti, dan berkas |
| bem | Kelola proker sendiri, buat folder untuk HIMA/UKM, periksa HIMA/UKM |
| dpm | Kelola proker sendiri, buat folder untuk HIMA/UKM/BEM (dan DPM sendiri), periksa BEM |
| pembina | Memantau lembaga binaan, memeriksa berkas DPM bila membina DPM |
| kemahasiswaan | Memeriksa DPM, menulis catatan |

## Alur Pemeriksaan

**Berkas**

| Berkas milik | Diperiksa oleh |
|---|---|
| HIMA / UKM | Pembuat folder (BEM atau DPM) |
| DPM (di folder BEM) | BEM |
| DPM (di folder DPM sendiri) | Pembina DPM dan Kemahasiswaan |

**Bukti proker**

| Bukti milik | Diperiksa oleh |
|---|---|
| HIMA / UKM | BEM |
| BEM | DPM |
| DPM | Kemahasiswaan |

Folder dibuat manual. BEM mengirim ke HIMA/UKM. DPM mengirim ke HIMA/UKM/BEM, dan ke DPM sendiri bila dicentang secara eksplisit (tidak termasuk pilihan "semua").

## Teknologi

PHP 8.3, Laravel 13, MySQL, Tailwind CSS, JavaScript (Vite), Web Push (`minishlink/web-push`).

## Instalasi

Syarat: PHP 8.3, Composer, Node.js, MySQL (contoh: Laragon).

```bash
git clone https://github.com/nazri-creator/SIMORMA.git
cd SIMORMA
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Buat database kosong di MySQL, lalu isi `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` di `.env`. Setelah itu:

```bash
php artisan migrate --seed
npm run dev
php artisan serve
```

Buka **http://localhost:8000**. Gunakan alamat ini terus (jangan campur dengan `127.0.0.1`), karena `APP_URL` bernilai `http://localhost:8000` dan cookie login bergantung pada alamat itu.

Tanpa `npm run dev`, jalankan `npm run build` satu kali. Build dan font membutuhkan koneksi internet.

### Akun admin

Seeder membuat satu akun admin dari `.env`:

```
ADMIN_EMAIL=admin@lp3i.com
ADMIN_PASSWORD=isi-password-admin
```

Isi `ADMIN_PASSWORD` sebelum `php artisan migrate --seed`. Akun BEM, DPM, HIMA, UKM, pembina, dan kemahasiswaan dibuat admin lewat menu Pengguna setelah login.

### Reset data

```bash
php artisan migrate:fresh --seed
```

Perintah ini menghapus seluruh data. Berkas unggahan di `storage/app/private` perlu dihapus manual bila ingin benar-benar bersih.

## Konfigurasi

### php.ini

Agar unggahan berkas dan video berhasil:

```
upload_max_filesize = 20M
post_max_size = 100M
```

Restart server (Laragon) setelah mengubahnya.

### Web Push (opsional)

Tambahkan di `.env`. Tanpa ketiganya, Web Push nonaktif dan fitur lain tetap jalan.

```
VAPID_SUBJECT=mailto:email@contoh.com
VAPID_PUBLIC_KEY=
VAPID_PRIVATE_KEY=
```

Kunci privat jangan pernah di-commit. Tombol "Aktifkan notifikasi" ada di halaman profil pada tampilan handphone, dan browser butuh HTTPS (atau localhost).

### Email

Secara bawaan `MAIL_MAILER=log`, jadi email ditulis ke `storage/logs` dan tidak dikirim.

## Struktur Folder

```
app/Http/Controllers/   Admin, Ormawa, Pembina, Pengelola (BEM/DPM), Push, Profil, Auth
app/Http/Middleware/    CekRole, HeaderKeamanan, BatasiUnggah, TampilanHandphone
app/Http/Requests/      Validasi (Form Request)
app/Policies/           Hak akses per data
app/Models/             Model Eloquent
app/Services/           Notifikasi dan Web Push
database/migrations/    Skema database
database/seeders/       Data awal (akun admin)
resources/views/        Tampilan desktop dan handphone
resources/js/           Skrip (onboarding, animasi)
public/sw.js            Service worker (offline dan push)
tests/                  Pengujian
```

## Aturan Unggahan

| Jenis | Format | Ukuran | Jumlah |
|---|---|---|---|
| Berkas | pdf, docx, xlsx, pptx | 20 MB | 5 per unggah, maksimal 10 draf per lembaga per folder |
| Bukti proker | jpg, jpeg, png, pdf, docx, xlsx, mp4 | 10 MB | 10 per unggah |

Unggahan dibatasi 30 permintaan per menit per pengguna, dan percobaan login 10 per menit.

## Pengujian

```bash
php artisan test
```

## Keamanan

- Validasi lewat Form Request, hak akses lewat Policy dan middleware peran.
- Satu lembaga tidak bisa membuka data lembaga lain.
- Berkas disimpan di storage privat dan dikirim sebagai unduhan dengan `nosniff`.
- Jenis berkas dicek dari isi, bukan hanya nama ekstensi.
- Header keamanan (X-Frame-Options, nosniff, Referrer-Policy, Permissions-Policy, HSTS di HTTPS).
- Pembatasan login dan unggahan, sesi di database, sesi dicabut saat kata sandi diganti atau direset.
- Log aktivitas dengan alamat IP.

Sebelum dipakai di server sungguhan: set `APP_ENV=production` dan `APP_DEBUG=false`, buat `APP_KEY` baru, gunakan HTTPS dan `SESSION_SECURE_COOKIE=true`, ganti semua kata sandi uji, dan jalankan `composer audit` serta `npm audit`.

## Troubleshooting

| Masalah | Solusi |
|---|---|
| `No application encryption key` / error 500 saat buka | `cp .env.example .env` lalu `php artisan key:generate` |
| `Vite manifest not found` | Jalankan `npm run dev` atau `npm run build` |
| `'vite' is not recognized` | Jalankan `npm install` |
| `Unknown column 'ip_address'` atau kolom/tabel tidak ada | Jalankan `php artisan migrate` |
| Tidak bisa login padahal sandi benar | Buka lewat `http://localhost:8000`, hapus cookie, atau coba jendela Incognito |
| Unggah video atau berkas besar gagal | Naikkan `upload_max_filesize` dan `post_max_size` di php.ini, lalu restart server |
| Halaman 429 | Terlalu banyak permintaan, tunggu satu menit |
| Font tidak muncul / build gagal | Butuh koneksi internet saat build |
| Tombol notifikasi tidak muncul | Isi kunci VAPID di `.env` dan buka tampilan handphone |

## Tim

- Backend dan database: nazri-creator
- Frontend: Sir-S27, RikyTzy
- Laporan dan diagram: anggota kelompok lainnya

Dosen pengampu: Uyu Wachyu Ruhiyat, M.Kom.
