# Laporan Progress P03: UI and Features with AdminLTE

| | |
|---|---|
| **Nama** | Norhayati |
| **NPM** | 2410010025 |
| **Kelas** | 5D TI REG BJB |
| **Fase** | P03: UI and Features |
| **Branch** | `feature/p03-ui-and-features` |
| **Status** | ✅ Selesai (2026-12-19) |

## Ringkasan

Membangun tampilan Toko Online Mini dengan template AdminLTE dari repo mata kuliah. Semua halaman memakai layout `layouts.app` dengan section `breadcrumb` dan `content`, mengikuti pola halaman `periode`, `prodi`, dan `praktikum`. Fase ini hanya menampilkan data (baca saja).

## Daftar Pekerjaan

| Job | Deskripsi | Status |
|---|---|---|
| J1 | Sidebar AdminLTE dengan menu Toko Online (Kategori, Produk, Pelanggan, Pesanan) | ✅ Selesai |
| J2 | Dashboard AdminLTE dengan ringkasan data dari database | ✅ Selesai |
| J3 | Halaman daftar kategori, produk (pencarian dan filter kategori), dan pelanggan | ✅ Selesai |
| J4 | Daftar pesanan (filter status) dan halaman detail pesanan (item, harga, subtotal) | ✅ Selesai |
| J5 | Laporan progress dan update README | ✅ Selesai |

## Rincian Halaman

| Halaman | Route | Keterangan |
|---|---|---|
| Dashboard | `/`, `/dashboard` | Jumlah pelanggan, kategori, produk, pesanan, nilai pesanan; pesanan terbaru; pesanan per status; produk terlaris; stok menipis |
| Kategori | `/kategori` | Daftar kategori dengan jumlah produk |
| Produk | `/produk` | Pencarian nama atau SKU dan filter kategori |
| Pelanggan | `/pelanggan` | Profil, jumlah pesanan, total belanja |
| Pesanan | `/pesanan` | Filter status |
| Detail Pesanan | `/pesanan/{order}` | Pelanggan, item dengan data pivot (`unit_price`, `quantity`, `subtotal`) |

## Cara Verifikasi

```bash
php artisan migrate:fresh --seed
php artisan serve
```

Buka `/`, `/kategori`, `/produk` (coba pencarian dan filter), `/pelanggan`, `/pesanan`, lalu klik salah satu nomor pesanan.

## Belum Dikerjakan

- CRUD: tambah, ubah, dan hapus data (P04)
- Login, laporan, dan scheduler (P05)
- Pengujian otomatis
