# Toko Online Mini

Toko Online Mini adalah aplikasi web e-commerce sederhana yang dibangun dengan **Laravel**. Fokus tugas ini adalah perancangan **relasi antar tabel basis data** yang nantinya diimplementasikan dengan migration, model Eloquent, dan seeder.

## Fitur

- Katalog produk yang dikelompokkan berdasarkan kategori
- Profil tambahan untuk setiap pengguna (telepon, alamat, kota)
- Pemesanan: satu pesanan berisi satu atau lebih produk lengkap dengan jumlah dan harga
- Harga produk disimpan pada setiap item pesanan sebagai harga saat transaksi
- Login, logout, registrasi pelanggan, dan halaman profil
- Dua tingkat akses (admin dan pelanggan) dengan `RoleMiddleware`
- Laporan PDF (pesanan, pembayaran, ringkasan pendapatan) dengan filter bulan
- Command harian `toko:daily` yang dijadwalkan: batalkan pesanan kedaluwarsa, selesaikan pesanan terkirim, laporkan stok menipis
- CRUD kategori, produk, dan pelanggan dengan form bersama dan validasi
- Unggah foto produk (polymorphic) dengan foto cover
- Alur pesanan: buat pesanan, pembayaran (transfer dengan verifikasi atau tunai), kirim, selesai, batal
- Dashboard ringkasan dengan grafik pendapatan 6 bulan terakhir (Chart.js)

## Desain Basis Data

```mermaid
erDiagram
    USERS ||--o| USER_PROFILES : "has one"
    USERS ||--o{ ORDERS : "places"
    CATEGORIES ||--o{ PRODUCTS : "contains"
    ORDERS ||--o{ ORDER_ITEMS : "has"
    PRODUCTS ||--o{ ORDER_ITEMS : "appears in"
    ORDERS ||--o{ PAYMENTS : "paid by"
    PRODUCTS ||--o{ IMAGES : "has photos (morph)"

    USERS {
        bigint id PK
        string name
        string email
        string role
        string password
    }
    USER_PROFILES {
        bigint id PK
        bigint user_id FK
        string phone
        text address
        string city
    }
    CATEGORIES {
        bigint id PK
        string name
        string slug
        text description
    }
    PRODUCTS {
        bigint id PK
        bigint category_id FK
        string name
        string sku
        int price
        int stock
        string status
    }
    ORDERS {
        bigint id PK
        bigint user_id FK
        string order_number
        string status
        bigint total_amount
        timestamp ordered_at
    }
    ORDER_ITEMS {
        bigint id PK
        bigint order_id FK
        bigint product_id FK
        int quantity
        int unit_price
        bigint subtotal
    }
    PAYMENTS {
        bigint id PK
        bigint order_id FK
        string method
        bigint amount
        string proof_path
        string status
        timestamp paid_at
        timestamp verified_at
    }
    IMAGES {
        bigint id PK
        string imageable_type
        bigint imageable_id
        string path
        boolean is_cover
    }
```

Dokumentasi lengkap ada di [`docs/database/erd.md`](docs/database/erd.md).

### Relasi yang Dicakup

| Jenis | Contoh |
|---|---|
| One-to-One | `User` ↔ `UserProfile` |
| One-to-Many | `Category` → `Product`, `User` → `Order`, `Order` → `OrderItem` |
| Many-to-Many dengan data pivot | `Order` ↔ `Product` melalui `order_items` (`quantity`, `unit_price`, `subtotal`) |
| Has-Many-Through | `User` → `OrderItem` melalui `Order` |
| One-to-Many | `Order` → `Payment` |
| Polymorphic One-to-Many | `Product` → `Image` (`imageable`) |

### Aturan Basis Data

- `order_number` pada pesanan dan `sku` pada produk harus unik.
- `user_profiles.user_id` bersifat unik, sehingga satu user hanya punya satu profil.
- `order_items` memiliki unique gabungan `(order_id, product_id)`.
- `unit_price` pada `order_items` adalah salinan harga produk saat pembelian, sehingga perubahan harga di kemudian hari tidak memengaruhi pesanan lama.
- Hapus pesanan akan menghapus item-nya (`cascadeOnDelete`). Kategori, produk, dan user yang masih dipakai tidak bisa dihapus (`restrictOnDelete`).

## Teknologi

- PHP 8.3+ dan Laravel
- MySQL atau SQLite

## Memulai

```bash
git clone https://github.com/nrhyti/laravel5d
cd laravel5d
composer install
cp .env.example .env
php artisan key:generate
# atur DB_* di .env, lalu:
php artisan migrate:fresh --seed
php artisan storage:link
php artisan shop:check
php artisan serve
```

Akun contoh setelah `migrate:fresh --seed` (password semuanya `password`):

| Role | Email |
|---|---|
| Admin | `admin@example.com` |
| Pelanggan | `budi@example.com`, `siti@example.com`, `rudi@example.com`, `dewi@example.com` |

Untuk menjalankan tugas terjadwal:

```bash
php artisan toko:daily --dry-run   # simulasi tanpa mengubah data
php artisan toko:daily
php artisan schedule:list
php artisan schedule:work          # menjalankan scheduler saat pengembangan
```

## Struktur Project

```
app/Http/Controllers/    Dashboard, Category, Product, Customer, Order
app/Models/              Model Eloquent dan relasinya
app/Services/            ImageService (unggah foto)
app/Http/Middleware/      RoleMiddleware
app/Console/Commands/    shop:check dan toko:daily
app/Console/Commands/    Command shop:check
database/
  migrations/            Definisi tabel
  seeders/               ShopSeeder (data contoh)
resources/views/         dashboard, kategori, produk, pelanggan, pesanan
docs/
  database/        Dokumentasi ERD
  progress/        Laporan progress per fase
```

## Roadmap

- [x] P01: Perancangan dan dokumentasi basis data (ERD)
- [x] P02: Migration, model, dan seeder
- [x] P03: UI dan fitur dengan AdminLTE
- [x] P04: CRUD, unggah foto, alur pesanan dan pembayaran, dashboard dengan grafik
- [x] P05: Login, tingkat akses, laporan PDF, dan scheduler

## Penulis

Norhayati, NPM 2410010025, TI 5D REG BJB

## Lisensi

Dirilis di bawah [Lisensi MIT](https://opensource.org/licenses/MIT).
