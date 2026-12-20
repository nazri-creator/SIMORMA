# Konteks SIMORMAWA

Kode di repo adalah kebenaran. Dokumen ini hanya menjelaskan aturan dan keputusan yang tidak terlihat di kode.

## Aturan akses
- Admin satu-satunya akun dari seeder. Akun dan lembaga lain dibuat admin. Tanpa registrasi dan lupa password.
- Ormawa, BEM, DPM sama-sama mengisi proker dan mengunggah berkas.
- DPM > BEM: tampilan sama, DPM juga melihat proker dan berkas BEM. BEM tidak boleh melihat apa pun milik DPM.
- BEM/DPM membuat folder pengumpulan; BEM memeriksa berkas Ormawa. Berkas BEM/DPM sendiri tanpa pemeriksa (asumsi).
- Pembina read-only, hanya lembaga binaannya (termasuk DPM). Admin melihat semua berkas sebagai arsip/cadangan.
- Proker berjalan/selesai wajib bukti dokumentasi; tidak bisa Selesai sebelum bukti wajib diterima.
- Kemahasiswaan: tampilan sama seperti Pembina (read-only), tetapi melihat semua Ormawa.

## Gaya dan konvensi
- Tailwind dengan token di app.css, komponen <x-ui.*>, flash 'sukses'/'galat', Form Request, Policy, composer lint.

## Belum dikerjakan
Relasi Pembina, Log Aktivitas, Arsip Berkas, Laporan, Buat Folder/Berkas BEM-DPM, Proker, Bukti, Upload, Pembina, notifikasi, responsif HP, PWA.