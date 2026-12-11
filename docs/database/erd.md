# ERD PenyewaanCamp

Dokumentasi rancangan database PenyewaanCamp (P01: Database Design and Table Relationships).

## Daftar Tabel (12 tabel)

| No | Tabel | Keterangan |
|---|---|---|
| 1 | `users` | Akun pengguna (admin dan penyewa) |
| 2 | `profiles` | Data diri penyewa (NIK, alamat, no. HP, foto KTP) |
| 3 | `categories` | Kategori alat (tenda, carrier, alat masak, sleeping bag, dll.) |
| 4 | `equipment` | Data alat camping beserta stok dan harga sewa per hari |
| 5 | `equipment_images` | Foto-foto alat camping |
| 6 | `packages` | Paket sewa (misalnya Paket Hemat 2 Orang) |
| 7 | `equipment_package` | Pivot isi paket (alat ↔ paket) |
| 8 | `rentals` | Transaksi penyewaan |
| 9 | `equipment_rental` | Pivot detail alat yang disewa per transaksi |
| 10 | `payments` | Pembayaran transaksi (DP dan pelunasan) |
| 11 | `returns` | Pengembalian alat (kondisi dan denda) |
| 12 | `reviews` | Ulasan penyewa terhadap alat |

## Entity Relationship Diagram

```mermaid
erDiagram
    USERS ||--|| PROFILES : "has one"
    USERS ||--o{ RENTALS : "makes"
    CATEGORIES ||--o{ EQUIPMENT : "has many"
    EQUIPMENT ||--o{ EQUIPMENT_IMAGES : "has many"
    PACKAGES }o--o{ EQUIPMENT : "contains (equipment_package)"
    RENTALS }o--o{ EQUIPMENT : "rents (equipment_rental)"
    RENTALS ||--o{ PAYMENTS : "has many"
    RENTALS ||--o| RETURNS : "has one"
    USERS }o--o{ EQUIPMENT : "reviews (reviews)"

    USERS {
        bigint id PK
        string name
        string email
        string password
        enum role "admin, customer"
    }
    PROFILES {
        bigint id PK
        bigint user_id FK
        string nik
        string phone
        text address
        string id_card_photo
    }
    CATEGORIES {
        bigint id PK
        string name
        string slug
    }
    EQUIPMENT {
        bigint id PK
        bigint category_id FK
        string name
        text description
        int stock
        decimal price_per_day
        enum condition "good, minor_damage, broken"
    }
    EQUIPMENT_IMAGES {
        bigint id PK
        bigint equipment_id FK
        string image_path
    }
    PACKAGES {
        bigint id PK
        string name
        decimal price_per_day
    }
    EQUIPMENT_PACKAGE {
        bigint package_id FK
        bigint equipment_id FK
        int quantity
    }
    RENTALS {
        bigint id PK
        bigint user_id FK
        string rental_code
        date start_date
        date end_date
        decimal total_price
        enum status "pending, ongoing, returned, cancelled"
    }
    EQUIPMENT_RENTAL {
        bigint rental_id FK
        bigint equipment_id FK
        int quantity
        decimal price_per_day
        decimal subtotal
    }
    PAYMENTS {
        bigint id PK
        bigint rental_id FK
        decimal amount
        enum method "cash, transfer, ewallet"
        enum type "dp, full"
        timestamp paid_at
    }
    RETURNS {
        bigint id PK
        bigint rental_id FK
        date returned_at
        int late_days
        decimal late_fee
        text condition_notes
    }
    REVIEWS {
        bigint id PK
        bigint user_id FK
        bigint equipment_id FK
        tinyint rating
        text comment
        timestamp reviewed_at
    }
```

## Jenis Relasi

| Jenis relasi | Contoh di PenyewaanCamp | Eloquent |
|---|---|---|
| One-to-One | `users` → `profiles`, `rentals` → `returns` | `hasOne` / `belongsTo` |
| One-to-Many | `categories` → `equipment`, `users` → `rentals`, `rentals` → `payments`, `equipment` → `equipment_images` | `hasMany` / `belongsTo` |
| Many-to-Many | `packages` ↔ `equipment` lewat `equipment_package` | `belongsToMany` |
| Many-to-Many + data pivot | `rentals` ↔ `equipment` (`quantity`, `price_per_day`, `subtotal`), `users` ↔ `equipment` lewat `reviews` (`rating`, `comment`, `reviewed_at`) | `belongsToMany()->withPivot()` |
| Has-Many-Through | `users` → `rentals` → `payments` | `hasManyThrough` |

## Detail Relasi per Tabel

| Tabel | Relasi | Ke tabel | Foreign key / pivot |
|---|---|---|---|
| `users` | hasOne | `profiles` | `profiles.user_id` |
| `users` | hasMany | `rentals` | `rentals.user_id` |
| `users` | hasManyThrough | `payments` | lewat `rentals` |
| `users` | belongsToMany | `equipment` | pivot `reviews` (`rating`, `comment`, `reviewed_at`) |
| `categories` | hasMany | `equipment` | `equipment.category_id` |
| `equipment` | hasMany | `equipment_images` | `equipment_images.equipment_id` |
| `equipment` | belongsToMany | `packages` | pivot `equipment_package` (`quantity`) |
| `rentals` | belongsToMany | `equipment` | pivot `equipment_rental` (`quantity`, `price_per_day`, `subtotal`) |
| `rentals` | hasMany | `payments` | `payments.rental_id` |
| `rentals` | hasOne | `returns` | `returns.rental_id` |
