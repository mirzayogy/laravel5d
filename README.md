# Manajemen Kos

Aplikasi web untuk mengelola rumah kos: data kamar, booking, sewa, tagihan, dan pembayaran.

| | |
|---|---|
| Nama | Muhammad Nabil Ali |
| NPM | 2410010325 |
| Kelas | 5C |

## Fitur

- Data master kos, tipe kamar, kamar, dan penghuni, lengkap dengan pencarian
- Booking kamar: penghuni memesan, staf menyetujui atau menolak, lalu booking dijadikan sewa
- Sewa dan tagihan (master-detail), pembayaran, dan verifikasinya
- Perpanjangan sewa dan penandaan tagihan terlambat secara otomatis
- Upload foto profil, KTP, dan bukti bayar
- Dashboard dengan grafik pendapatan dan status kamar
- Laporan PDF kamar dan penghuni
- REST API v1 dengan token Laravel Sanctum

## Hak akses

| Role | Akses |
|---|---|
| Pemilik | Semua data di kos miliknya dan manajemen pengguna |
| Pengelola | Operasional semua kos, tanpa menghapus kos dan tanpa manajemen pengguna |
| Penghuni | Booking, tagihan, dan pembayaran miliknya sendiri |

## Teknologi

Laravel 13, AdminLTE 4, Bootstrap 5, Chart.js, html2pdf, dan Laravel Sanctum. Database bawaan: SQLite.

## Cara menjalankan

Membutuhkan PHP 8.3 atau lebih baru dengan ekstensi `gd`, dan Composer.

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Buka http://localhost:8000. Bila PHP tidak memiliki `gd`, jalankan `composer install --ignore-platform-req=ext-gd`; aplikasi tetap berjalan, tetapi tes upload gambar akan gagal.

Perpanjangan sewa dan status terlambat dijalankan penjadwal setiap hari. Jalankan di terminal lain:

```bash
php artisan schedule:work
```

Untuk mencobanya langsung: `php artisan sewa:perpanjang` dan `php artisan tagihan:perbarui-status`.

## Akun contoh

Semua akun memakai password `password`.

| Role | Email |
|---|---|
| Pemilik | pemilik@kos.test |
| Pengelola | pengelola@kos.test |
| Penghuni | penghuni@kos.test |

## Tes

```bash
php artisan test
```

## Rancangan database

ERD tersedia di [docs/progress/database-design.md](docs/progress/database-design.md). Tabel keluhan, pengumuman, pengeluaran, meter utilitas, notifikasi, dan ulasan sudah ada, tetapi halamannya belum dibuat.
