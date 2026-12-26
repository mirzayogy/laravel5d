# Aplikasi E-Commerce Sederhana

| | |
|---|---|
| **Nama** | Muhammad Rizky |
| **NPM** | 2410010226 |
| **Kelas** | 5C |

## Tentang Proyek
Panel admin untuk mengelola toko online sederhana: produk, pelanggan, pesanan, dan pembayaran. Proyek ini dibuat untuk mata kuliah Pemrograman Berorientasi Objek 2.

## Fitur
- Login admin
- Dashboard ringkasan data
- Kelola kategori dan produk, dengan pencarian dan paginasi
- Kelola pelanggan dan alamat
- Pesanan dengan hitung total dan stok otomatis
- Pencatatan pembayaran dan pembatalan pesanan
- Laporan PDF produk dan pesanan

## Teknologi
Laravel 13, PHP 8.4, MySQL, AdminLTE 4, dan spipu/html2pdf.

## Struktur Database
users, addresses, categories, products, orders, order_items, payments.

## Kode Aplikasi
Kode lengkap ada di branch `feature/login`.

## Cara Menjalankan
1. `git switch feature/login`
2. `composer install`
3. Salin `.env.example` menjadi `.env`
4. `php artisan key:generate`
5. `php artisan migrate --seed`
6. `php artisan serve`

Akun uji coba: `admin@toko.test` / `password`