# Progress Report P02: Application

| | |
|---|---|
| **Mahasiswa** | Maulida Hasanah |
| **NPM** | 2410010242 |
| **Kelas** | TI 5D REG BJB |
| **Proyek** | PenyewaanCamp (Sistem Informasi Penyewaan Alat Camping) |
| **Branch** | `feature/p02-application` |
| **Tanggal** | 2026-12-16 |

## Pekerjaan

| Job | Deskripsi | Status |
|---|---|---|
| J1 | Migration untuk 12 tabel sesuai ERD P01 | ✅ Done |
| J2 | Model Eloquent beserta relasinya | ✅ Done |
| J3 | Seeder data contoh (`CampSeeder`) | ✅ Done |
| J4 | Perintah `php artisan camp:check` untuk membuktikan relasi | ✅ Done |
| J5 | Progress report dan update README | ✅ Done |

## Migration
`users` (kolom `role` ditambahkan), `profiles`, `categories`, `equipment`, `equipment_images`, `packages`, `equipment_package`, `rentals`, `equipment_rental`, `payments`, `returns`, `reviews`.

## Model dan relasi

| Model | Relasi |
|---|---|
| `User` | hasOne `Profile`, hasMany `Rental`, hasManyThrough `Payment` (lewat `Rental`), belongsToMany `Equipment` (pivot `reviews`) |
| `Profile` | belongsTo `User` |
| `Category` | hasMany `Equipment` |
| `Equipment` | belongsTo `Category`, hasMany `EquipmentImage`, belongsToMany `Package` (pivot `quantity`), belongsToMany `Rental` (pivot `quantity`, `price_per_day`, `subtotal`), belongsToMany `User` (pivot `rating`, `comment`, `reviewed_at`) |
| `EquipmentImage` | belongsTo `Equipment` |
| `Package` | belongsToMany `Equipment` (pivot `quantity`) |
| `Rental` | belongsTo `User`, belongsToMany `Equipment`, hasMany `Payment`, hasOne `RentalReturn` |
| `Payment` | belongsTo `Rental` |
| `RentalReturn` | belongsTo `Rental` (tabel `returns`) |
| `Review` | belongsTo `User`, belongsTo `Equipment` |

Relasi `User` ditulis di trait `App\Models\Concerns\HasCampRelations` agar file `User.php` bawaan tidak banyak berubah.

## Cara menjalankan

```bash
php artisan migrate
php artisan db:seed --class=CampSeeder
php artisan camp:check
```

Akun contoh: `admin@camp.test`, `siti@camp.test`, `budi@camp.test` (password: `password`).

## Belum dikerjakan
- Autentikasi dan halaman CRUD
- Tampilan (Blade + Tailwind) dan dashboard
- Laporan PDF dan scheduler
- Automated test
