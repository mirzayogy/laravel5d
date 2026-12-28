# [Assignment 1] Sistem Booking Jadwal Bimbingan Dosen: Antre Bimbingan

| | |
|---|---|
| Student | Nazwa Aulia Rizka |
| NPM | 2410010338 |
| Class | 5D TI BJB REG |
| Phase | P01: Fondasi dan Login |
| Status | Done (28 Desember 2026) |
| Repository / branch | antre-bimbingan / `main` |

## What was done

| Job | Description | Status |
|---|---|---|
| J1 | Menentukan 3 level pengguna (admin, dosen, mahasiswa) | Done |
| J2 | Menyiapkan project Laravel dari repo dosen dan database MySQL | Done |
| J3 | Membuat migration kolom `role` pada tabel `users` | Done |
| J4 | Membuat seeder akun contoh tiap level | Done |
| J5 | Membuat login, logout, dashboard, dan pembatasan menu admin | Done |
| J6 | Membuat rancangan ERD dan README | Done |

## ERD (rancangan)

Pada Assignment 1 baru kolom `role` di tabel `users` yang ditambahkan.

```mermaid
erDiagram
    USERS ||--o| DOSEN : "punya profil"
    USERS ||--o| MAHASISWA : "punya profil"
    DOSEN ||--o{ MAHASISWA : "membimbing"
    DOSEN ||--o{ JADWAL : "membuka"
    JADWAL ||--o{ BOOKING : "dipesan"
    MAHASISWA ||--o{ BOOKING : "memesan"
    BOOKING ||--o| REVISI : "menghasilkan"
    USERS ||--o{ NOTIFICATIONS : "menerima"
```

## How to verify

```bash
composer install
cp .env.example .env
php artisan key:generate
# atur DB_DATABASE=db_antrean_bimbingan di .env
php artisan migrate --seed
php artisan serve
```

| Level | Email | Password |
|---|---|---|
| Admin | admin@kampus.test | password |
| Dosen | dosen@kampus.test | password |
| Mahasiswa | mahasiswa@kampus.test | password |

Menu data master hanya muncul untuk admin.

## Not done yet


- Jadwal dan booking bimbingan
- Catatan revisi dan cetak kartu bimbingan PDF
- Notifikasi
## Assignment 2: CRUD Data Master

| Job | Description | Status |
|---|---|---|
| J1 | Tabel `dosen` dan `mahasiswa` beserta relasi pembimbing | Done |
| J2 | CRUD data dosen (khusus admin) | Done |
| J3 | CRUD data mahasiswa dan pemilihan pembimbing | Done |
| J4 | Seeder data contoh dan perintah `antre:check` | Done |

Cek relasi data:

```bash
php artisan db:seed --class=BimbinganSeeder
php artisan antre:check
```
