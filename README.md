# PenyewaanCamp: Sistem Informasi Penyewaan Alat Camping

PenyewaanCamp adalah aplikasi web penyewaan alat camping berbasis **Laravel**, **Blade**, dan **Tailwind CSS**. Aplikasi ini mengelola data alat dan paket sewa, transaksi penyewaan, pembayaran, pengembalian alat beserta denda keterlambatan, serta ulasan dari penyewa.

| | |
|---|---|
| **Mahasiswa** | Maulida Hasanah |
| **NPM** | 2410010242 |
| **Kelas** | TI 5D REG BJB |
| **Repository** | [maulidahasanah14/laravel5d](https://github.com/maulidahasanah14/laravel5d) |
| **Fase saat ini** | P04: Dashboard and CRUD |

## Tech Stack

- PHP 8.2+ dan Laravel
- Blade + Tailwind CSS
- MySQL / MariaDB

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

## Dokumentasi

- ERD lengkap: [`docs/database/erd.md`](docs/database/erd.md)
- Progress report P01: [`docs/progress/P01-database-design.md`](docs/progress/P01-database-design.md)
- Progress report P02: [`docs/progress/P02-application.md`](docs/progress/P02-application.md)
- Progress report P03: [`docs/progress/P03-ui-and-features.md`](docs/progress/P03-ui-and-features.md)
- Progress report P04: [`docs/progress/P04-dashboard-and-crud.md`](docs/progress/P04-dashboard-and-crud.md)

## Progress per Fase

| Fase | Branch | Status |
|---|---|---|
| P01 Database Design | `feature/p01-database-design` | 🚧 In progress |
| P02 Application | `feature/p02-application` | 🚧 In progress |
| P03 UI and Features | `feature/p03-ui-and-features` | 🚧 In progress |
| P04 Dashboard and CRUD | `feature/p04-dashboard-and-crud` | 🚧 In progress |
| P05 Auth, Reports, Scheduler | `feature/p05-auth-reports-scheduler` | ⏳ Belum |

## Menjalankan Proyek

```bash
git clone https://github.com/maulidahasanah14/laravel5d.git
cd laravel5d
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed --class=CampSeeder
php artisan camp:check
php artisan serve   # lalu buka http://localhost:8000
```

## License

Proyek ini dibangun di atas framework Laravel yang berlisensi [MIT](https://opensource.org/licenses/MIT).
