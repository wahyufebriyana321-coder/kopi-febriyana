KEDAI KOPI SENJA - APLIKASI KASIR PHP NATIVE
================================================

KEBUTUHAN
- XAMPP (Apache dan MySQL)
- PHP 8.1 atau lebih baru disarankan
- MySQL/MariaDB dengan InnoDB

INSTALASI BARU
1. Salin folder kedai_kopi_senja ke C:\xampp\htdocs\
2. Jalankan Apache dan MySQL dari XAMPP.
3. Buka http://localhost/phpmyadmin
4. Import database.sql. File ini membuat database kedai_kopi_senja, tiga tabel transaksi/menu, tabel users, dan data contoh.
5. Buka config.php dan sesuaikan host, user, password MySQL jika berbeda.
6. Buka http://localhost/kedai_kopi_senja/login.php

DATABASE SUDAH ADA DARI VERSI SEBELUMNYA
- Jangan import database.sql lagi jika ingin mempertahankan data lama.
- Pilih database kedai_kopi_senja di phpMyAdmin lalu import auth_update.sql untuk menambah tabel users dan akun awal.

AKUN AWAL
Admin: username admin | password Admin123!
Kasir: username kasir | password Kasir123!
Segera ubah password melalui menu Pengguna setelah masuk sebagai admin.

HAK AKSES
Admin: dashboard, CRUD menu/stok, transaksi, riwayat/detail, laporan, dan manajemen pengguna.
Kasir: dashboard, transaksi, riwayat/detail, dan cetak struk.
Pemeriksaan role dilakukan di sisi server.

FILE UTAMA
- database.sql: instalasi database baru
- auth_update.sql: migrasi login untuk database versi sebelumnya
- config.php: koneksi database dan session
- functions.php: autentikasi, otorisasi, layout
- login.php/logout.php: masuk dan keluar
- users.php: manajemen akun oleh admin
- index.php: dashboard
- menus.php: CRUD menu (admin)
- transaksi.php/simpan_transaksi.php: transaksi multi-item dan validasi stok
- riwayat.php/detail.php: riwayat, detail, cetak struk
- laporan.php: laporan penjualan (admin)
- style.css: tampilan responsif

CATATAN
Akun bawaan disediakan untuk pengujian lokal. Ganti password sebelum digunakan sungguhan. Untuk penggunaan produksi, aktifkan HTTPS dan tambahkan perlindungan CSRF serta kebijakan backup database berkala.
