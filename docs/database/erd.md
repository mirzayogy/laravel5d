# Kost Area: Dokumentasi ERD

Dokumen ini menjelaskan skema database Kost Area secara lengkap: 11 tabel, kolom, kunci,
dan seluruh relasi antar tabel. Isinya selaras dengan [README](../../README.md).

## Diagram ERD

```mermaid
erDiagram
    USERS {
        bigint id PK
        string name
        string email
        string password
        enum role "admin, owner, tenant"
    }
    PROFILES {
        bigint id PK
        bigint user_id FK "unique"
        enum gender "male, female"
        string phone
        text address
        string occupation
        string emergency_contact
        string avatar
    }
    PROPERTIES {
        bigint id PK
        bigint owner_id FK
        string name
        text address
        string city
        enum gender_type "male, female"
        text description
        datetime deleted_at "nullable, soft delete"
    }
    ROOMS {
        bigint id PK
        bigint property_id FK
        string room_number "unique per property"
        int floor
        decimal size_m2
        decimal price_per_day
        decimal price_per_month
        enum status "available, maintenance"
        datetime deleted_at "nullable, soft delete"
    }
    FACILITIES {
        bigint id PK
        string name
        enum scope "room, property"
    }
    FACILITY_ROOM {
        bigint facility_id PK, FK
        bigint room_id PK, FK
    }
    FACILITY_PROPERTY {
        bigint facility_id PK, FK
        bigint property_id PK, FK
    }
    IMAGES {
        bigint id PK
        string imageable_type "Property, Room, MaintenanceRequest"
        bigint imageable_id
        string path
        boolean is_cover
        int sort_order
    }
    BOOKINGS {
        bigint id PK
        bigint tenant_id FK
        bigint room_id FK
        bigint previous_booking_id FK "nullable, perpanjangan"
        string code
        enum rental_type "daily, monthly"
        date start_date
        date end_date
        int duration "hari atau bulan sesuai rental_type"
        decimal price_per_unit "tarif saat booking"
        decimal deposit_amount "0 untuk sewa harian"
        decimal total_price
        datetime expires_at "nullable, batas bayar saat pending"
        datetime checked_in_at "nullable"
        datetime checked_out_at "nullable"
        enum status "pending, confirmed, active, completed, cancelled"
    }
    PAYMENTS {
        bigint id PK
        bigint booking_id FK
        bigint verified_by FK "nullable, users"
        enum type "deposit, rent, late_fee, refund"
        decimal amount
        date due_date
        enum method "cash, transfer, qris, nullable"
        enum status "unpaid, waiting_verification, paid, overdue"
        string proof_path "nullable"
        text notes "nullable"
        datetime paid_at "nullable"
        datetime verified_at "nullable"
    }
    MAINTENANCE_REQUESTS {
        bigint id PK
        bigint room_id FK
        bigint tenant_id FK
        string title
        text description
        enum priority "low, medium, high, urgent"
        enum status "open, in_progress, resolved"
        datetime resolved_at "nullable"
    }

    USERS ||--o| PROFILES : "has one"
    USERS ||--o{ PROPERTIES : owns
    PROPERTIES ||--o{ ROOMS : has
    ROOMS ||--o{ FACILITY_ROOM : equipped
    FACILITIES ||--o{ FACILITY_ROOM : "installed in"
    PROPERTIES ||--o{ FACILITY_PROPERTY : provides
    FACILITIES ||--o{ FACILITY_PROPERTY : "offered by"
    PROPERTIES ||--o{ IMAGES : "has photos"
    ROOMS ||--o{ IMAGES : "has photos"
    MAINTENANCE_REQUESTS ||--o{ IMAGES : "has photos"
    USERS ||--o{ BOOKINGS : "makes (tenant)"
    ROOMS ||--o{ BOOKINGS : "is booked in"
    BOOKINGS ||--o| BOOKINGS : "extended by"
    BOOKINGS ||--o{ PAYMENTS : "billed by"
    USERS ||--o{ PAYMENTS : "verifies"
    USERS ||--o{ MAINTENANCE_REQUESTS : reports
    ROOMS ||--o{ MAINTENANCE_REQUESTS : "has issue"
```

## Daftar Tabel

| No | Tabel | Fungsi |
|---|---|---|
| 1 | `users` | Akun pengguna dengan peran `admin`, `owner`, atau `tenant` |
| 2 | `profiles` | Profil penghuni: jenis kelamin, telepon, pekerjaan, kontak darurat |
| 3 | `properties` | Kos milik pemilik (khusus putra atau putri) |
| 4 | `rooms` | Kamar di dalam sebuah kos |
| 5 | `facilities` | Daftar fasilitas (cakupan kamar atau kos) |
| 6 | `facility_room` | Pivot fasilitas dan kamar |
| 7 | `facility_property` | Pivot fasilitas dan kos |
| 8 | `images` | Foto untuk kos, kamar, dan laporan kerusakan (polimorfik) |
| 9 | `bookings` | Pemesanan kamar oleh penghuni |
| 10 | `payments` | Tagihan dan pembayaran dari sebuah booking |
| 11 | `maintenance_requests` | Laporan kerusakan dari penghuni |

## Detail Tabel

### 1. `users`

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | bigint | Primary key |
| `name` | string | Nama pengguna |
| `email` | string | Email pengguna |
| `password` | string | Kata sandi (hash) |
| `role` | enum | `admin`, `owner`, `tenant` |

### 2. `profiles`

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | bigint | Primary key |
| `user_id` | bigint | FK ke `users`, unique (satu profil per pengguna) |
| `gender` | enum | `male`, `female` |
| `phone` | string | Nomor telepon |
| `address` | text | Alamat |
| `occupation` | string | Pekerjaan |
| `emergency_contact` | string | Kontak darurat |
| `avatar` | string | Foto profil |

### 3. `properties`

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | bigint | Primary key |
| `owner_id` | bigint | FK ke `users` (pemilik) |
| `name` | string | Nama kos |
| `address` | text | Alamat |
| `city` | string | Kota |
| `gender_type` | enum | `male` (putra) atau `female` (putri) |
| `description` | text | Deskripsi |
| `deleted_at` | datetime | Nullable, soft delete |

### 4. `rooms`

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | bigint | Primary key |
| `property_id` | bigint | FK ke `properties` |
| `room_number` | string | Nomor kamar, unik per kos |
| `floor` | int | Lantai |
| `size_m2` | decimal | Ukuran kamar (m²) |
| `price_per_day` | decimal | Harga sewa harian |
| `price_per_month` | decimal | Harga sewa bulanan |
| `status` | enum | `available`, `maintenance` |
| `deleted_at` | datetime | Nullable, soft delete |

### 5. `facilities`

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | bigint | Primary key |
| `name` | string | Nama fasilitas (AC, Wi-Fi, parkir, dan seterusnya) |
| `scope` | enum | `room` atau `property` |

### 6. `facility_room`

| Kolom | Tipe | Keterangan |
|---|---|---|
| `facility_id` | bigint | PK, FK ke `facilities` |
| `room_id` | bigint | PK, FK ke `rooms` |

### 7. `facility_property`

| Kolom | Tipe | Keterangan |
|---|---|---|
| `facility_id` | bigint | PK, FK ke `facilities` |
| `property_id` | bigint | PK, FK ke `properties` |

### 8. `images`

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | bigint | Primary key |
| `imageable_type` | string | `Property`, `Room`, atau `MaintenanceRequest` |
| `imageable_id` | bigint | ID pemilik foto |
| `path` | string | Lokasi file |
| `is_cover` | boolean | Foto sampul |
| `sort_order` | int | Urutan tampil |

### 9. `bookings`

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | bigint | Primary key |
| `tenant_id` | bigint | FK ke `users` (penghuni) |
| `room_id` | bigint | FK ke `rooms` |
| `previous_booking_id` | bigint | FK ke `bookings`, nullable (perpanjangan sewa) |
| `code` | string | Kode booking |
| `rental_type` | enum | `daily`, `monthly` |
| `start_date` | date | Tanggal mulai |
| `end_date` | date | Tanggal selesai |
| `duration` | int | Hari (`daily`) atau bulan (`monthly`) |
| `price_per_unit` | decimal | Tarif saat booking |
| `deposit_amount` | decimal | Deposit, 0 untuk sewa harian |
| `total_price` | decimal | `price_per_unit` × `duration` |
| `expires_at` | datetime | Nullable, batas bayar saat `pending` |
| `checked_in_at` | datetime | Nullable, check-in aktual |
| `checked_out_at` | datetime | Nullable, check-out aktual |
| `status` | enum | `pending`, `confirmed`, `active`, `completed`, `cancelled` |

### 10. `payments`

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | bigint | Primary key |
| `booking_id` | bigint | FK ke `bookings` |
| `verified_by` | bigint | FK ke `users`, nullable (pemilik yang memverifikasi) |
| `type` | enum | `deposit`, `rent`, `late_fee`, `refund` |
| `amount` | decimal | Jumlah |
| `due_date` | date | Jatuh tempo |
| `method` | enum | `cash`, `transfer`, `qris`, nullable |
| `status` | enum | `unpaid`, `waiting_verification`, `paid`, `overdue` |
| `proof_path` | string | Nullable, bukti bayar |
| `notes` | text | Nullable, misalnya alasan potongan deposit |
| `paid_at` | datetime | Nullable |
| `verified_at` | datetime | Nullable |

### 11. `maintenance_requests`

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | bigint | Primary key |
| `room_id` | bigint | FK ke `rooms` |
| `tenant_id` | bigint | FK ke `users` (pelapor) |
| `title` | string | Judul laporan |
| `description` | text | Deskripsi kerusakan |
| `priority` | enum | `low`, `medium`, `high`, `urgent` |
| `status` | enum | `open`, `in_progress`, `resolved` |
| `resolved_at` | datetime | Nullable |

## Relasi

| Jenis | Relasi | Eloquent |
|---|---|---|
| One-to-One | `User` ↔ `Profile` | `User::profile()` `hasOne`, `Profile::user()` `belongsTo` |
| One-to-Many | `User` (owner) → `Property` | `hasMany` lewat `owner_id`, `Property::owner()` `belongsTo` |
| One-to-Many | `Property` → `Room` | `hasMany`, `Room::property()` `belongsTo` |
| One-to-Many | `Room` → `Booking` | `hasMany`, `Booking::room()` `belongsTo` |
| One-to-Many | `User` (tenant) → `Booking` | `hasMany` lewat `tenant_id`, `Booking::tenant()` `belongsTo` |
| One-to-Many | `Booking` → `Payment` | `hasMany`, `Payment::booking()` `belongsTo` |
| One-to-Many | `User` (verifikator) → `Payment` | `hasMany` lewat `verified_by`, `Payment::verifier()` `belongsTo` |
| One-to-Many | `Room` → `MaintenanceRequest` | `hasMany`, `MaintenanceRequest::room()` `belongsTo` |
| One-to-Many | `User` (tenant) → `MaintenanceRequest` | `hasMany` lewat `tenant_id`, `MaintenanceRequest::tenant()` `belongsTo` |
| Many-to-Many | `Room` ↔ `Facility` | `belongsToMany` lewat `facility_room` |
| Many-to-Many | `Property` ↔ `Facility` | `belongsToMany` lewat `facility_property` |
| Many-to-Many dengan data pivot | `User` (tenant) ↔ `Room` | `belongsToMany` lewat `bookings`, `withPivot` (`rental_type`, `start_date`, `end_date`, `duration`, `price_per_unit`, `deposit_amount`, `status`) |
| Has-Many-Through | `Property` → `Booking` melalui `Room` | `hasManyThrough` |
| Has-Many-Through | `User` (owner) → `Room` melalui `Property` | `hasManyThrough` |
| Polymorphic One-to-Many | `Image` milik `Property`, `Room`, `MaintenanceRequest` | `morphMany` pada pemilik, `Image::imageable()` `morphTo` |
| Self-referencing | `Booking` → `Booking` lewat `previous_booking_id` | `Booking::previousBooking()` `belongsTo`, `Booking::extension()` `hasOne` |

## Kunci dan Batasan

- `profiles.user_id` unique, sehingga satu pengguna hanya punya satu profil.
- `rooms.room_number` unik dalam satu kos, yaitu kombinasi unik (`property_id`, `room_number`).
- `facility_room` dan `facility_property` memakai primary key gabungan dari kedua kolom foreign key.
- `properties` dan `rooms` memakai soft delete (`deleted_at`) agar riwayat booking dan pembayaran tetap utuh.
- `images` bersifat polimorfik lewat pasangan `imageable_type` dan `imageable_id`.
- `bookings.previous_booking_id` menunjuk ke tabel `bookings` sendiri untuk perpanjangan sewa.
- `bookings.price_per_unit` menyimpan tarif saat booking, sehingga perubahan harga kamar tidak memengaruhi booking lama.

## Aturan Bisnis yang Memengaruhi Skema

- Jenis kos (`properties.gender_type`) hanya `male` atau `female`, dan penghuni hanya boleh memesan kos yang sama dengan `profiles.gender` miliknya.
- `rooms.status` hanya `available` atau `maintenance`. Ketersediaan kamar dihitung dari tanggal booking yang beririsan, bukan dari satu kolom status.
- Sewa bulanan membuat satu pembayaran `deposit` dan satu pembayaran `rent` per bulan. Sewa harian tidak punya deposit dan hanya satu pembayaran `rent`.
- Denda keterlambatan (`late_fee`) dan pengembalian deposit (`refund`) dicatat sebagai pembayaran tersendiri.

Daftar lengkap aturan bisnis ada di bagian *Aturan Bisnis* pada [README](../../README.md).
