# Laporan Progress P02: Application (Migrations, Models, and Seeders)

| | |
|---|---|
| **Nama** | Norhayati |
| **NPM** | 2410010025 |
| **Kelas** | 5D TI REG BJB |
| **Fase** | P02: Application |
| **Branch** | `feature/p02-application` |
| **Status** | ✅ Selesai (2026-12-19) |

## Ringkasan

Mengimplementasikan rancangan ERD dari P01 menjadi migration, model Eloquent beserta relasinya, seeder data contoh, dan command artisan untuk menunjukkan relasi.

## Daftar Pekerjaan

| Job | Deskripsi | Status |
|---|---|---|
| J1 | Migration untuk 5 tabel baru berdasarkan ERD P01 (`user_profiles`, `categories`, `products`, `orders`, `order_items`) | ✅ Selesai |
| J2 | Model Eloquent dan relasinya | ✅ Selesai |
| J3 | Seeder data contoh (`ShopSeeder`) | ✅ Selesai |
| J4 | Command `php artisan shop:check` untuk menunjukkan relasi | ✅ Selesai |
| J5 | Laporan progress dan update README | ✅ Selesai |

Tabel `users` memakai migration bawaan Laravel, sehingga total ada 6 tabel sesuai ERD.

## Jenis Relasi yang Dicakup

- **One-to-One**: `User` ↔ `UserProfile`
- **One-to-Many**: `Category` → `Product`, `User` → `Order`, `Order` → `OrderItem`
- **Many-to-Many dengan data pivot**: `Order` ↔ `Product` melalui `order_items` (`quantity`, `unit_price`, `subtotal`)
- **Has-Many-Through**: `User` → `OrderItem` melalui `Order`

## Cara Verifikasi

```bash
php artisan migrate:fresh --seed
php artisan shop:check
```

Command `shop:check` menampilkan contoh setiap jenis relasi beserta datanya.

## Belum Dikerjakan

- Template AdminLTE dan tampilan (P03)
- Dashboard dan CRUD (P04)
- Login, laporan, dan scheduler (P05)
- Pengujian otomatis
