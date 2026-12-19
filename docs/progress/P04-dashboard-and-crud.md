# Laporan Progress P04: CRUD and Dashboard

| | |
|---|---|
| **Nama** | Norhayati |
| **NPM** | 2410010025 |
| **Kelas** | 5D TI REG BJB |
| **Fase** | P04: Dashboard and CRUD |
| **Branch** | `feature/p04-dashboard-and-crud` |
| **Status** | ✅ Selesai (2026-12-20) |

## Ringkasan

Menambahkan CRUD lengkap untuk kategori, produk, dan pelanggan, unggah foto produk (polymorphic), alur pemesanan dan pembayaran, serta dashboard dengan grafik pendapatan. Semua halaman memakai layout AdminLTE dari repo mata kuliah dan pola yang sama dengan halaman `periode`, `prodi`, dan `praktikum` (form bersama untuk tambah dan ubah, modal hapus, validasi per field).

## Daftar Pekerjaan

| Job | Deskripsi | Status |
|---|---|---|
| J1 | CRUD kategori, produk, dan pelanggan dengan form bersama: combobox (kategori, kota), radiobutton (status produk), dan validasi | ✅ Selesai |
| J2 | Unggah foto produk dengan `ImageService`: banyak foto, cover, hapus (relasi polymorphic `images`) | ✅ Selesai |
| J3 | Alur pesanan: buat (combobox pelanggan, checkbox produk dikelompokkan per kategori, estimasi total, stok berkurang), kirim, selesai, batal (stok kembali) | ✅ Selesai |
| J4 | Pembayaran: unggah bukti transfer, verifikasi, tolak, catat tunai; pesanan menjadi Paid setelah pembayaran terverifikasi mencukupi | ✅ Selesai |
| J5 | Dashboard: kartu ringkasan, grafik pendapatan 6 bulan terakhir (Chart.js), pesanan terbaru, pembayaran perlu verifikasi, stok menipis | ✅ Selesai |

## Perubahan Basis Data

Tiga migration baru: kolom `products.status`, tabel `images` (polymorphic), dan tabel `payments`. Detail ada di [`docs/database/erd.md`](../database/erd.md).

## Aturan Bisnis

- Pesanan baru berstatus `pending`, stok produk langsung berkurang, dan harga satuan disalin ke `order_items`.
- Pembayaran tunai langsung terverifikasi, pembayaran transfer menunggu verifikasi.
- Pesanan `pending` menjadi `paid` saat total pembayaran terverifikasi mencapai total pesanan.
- Alur status: `pending` → `paid` → `shipped` → `completed`. Pesanan `pending` atau `paid` bisa dibatalkan dan stok dikembalikan.
- Kategori yang masih punya produk, produk yang sudah dipakai pesanan, dan pelanggan yang sudah punya pesanan tidak bisa dihapus.

## Cara Verifikasi

```bash
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve
```

Coba tambah, ubah, dan hapus kategori, produk, dan pelanggan. Unggah foto di halaman ubah produk. Buat pesanan baru, catat pembayaran, verifikasi, lalu tandai dikirim dan selesai. Buka dashboard untuk melihat grafik.

## Belum Dikerjakan

- Login dan hak akses (P05)
- Laporan PDF dan scheduler (P05)
- Pengujian otomatis
