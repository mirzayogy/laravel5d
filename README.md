# Toko Online Mini

Toko Online Mini adalah aplikasi web e-commerce sederhana yang dibangun dengan **Laravel**. Fokus tugas ini adalah perancangan **relasi antar tabel basis data** yang nantinya diimplementasikan dengan migration, model Eloquent, dan seeder.

## Fitur

- Katalog produk yang dikelompokkan berdasarkan kategori
- Profil tambahan untuk setiap pengguna (telepon, alamat, kota)
- Pemesanan: satu pesanan berisi satu atau lebih produk lengkap dengan jumlah dan harga
- Harga produk disimpan pada setiap item pesanan sebagai harga saat transaksi
- Dashboard ringkasan, daftar kategori, produk (pencarian dan filter kategori), pelanggan, serta daftar dan detail pesanan dengan template AdminLTE (baca saja)

## Desain Basis Data

```mermaid
erDiagram
    USERS ||--o| USER_PROFILES : "has one"
    USERS ||--o{ ORDERS : "places"
    CATEGORIES ||--o{ PRODUCTS : "contains"
    ORDERS ||--o{ ORDER_ITEMS : "has"
    PRODUCTS ||--o{ ORDER_ITEMS : "appears in"

    USERS {
        bigint id PK
        string name
        string email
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
```

Dokumentasi lengkap ada di [`docs/database/erd.md`](docs/database/erd.md).

### Relasi yang Dicakup

| Jenis | Contoh |
|---|---|
| One-to-One | `User` ↔ `UserProfile` |
| One-to-Many | `Category` → `Product`, `User` → `Order`, `Order` → `OrderItem` |
| Many-to-Many dengan data pivot | `Order` ↔ `Product` melalui `order_items` (`quantity`, `unit_price`, `subtotal`) |
| Has-Many-Through | `User` → `OrderItem` melalui `Order` |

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
php artisan shop:check
php artisan serve
```

## Struktur Project

```
app/Http/Controllers/    Dashboard, Category, Product, Customer, Order
app/Models/              Model Eloquent dan relasinya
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
- [ ] P04: CRUD (tambah, ubah, hapus)

## Penulis

Norhayati, NPM 2410010025, TI 5D REG BJB

## Lisensi

Dirilis di bawah [Lisensi MIT](https://opensource.org/licenses/MIT).
