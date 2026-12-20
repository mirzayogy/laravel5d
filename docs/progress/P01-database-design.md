# Progress Report P01: Database Design and Table Relationships

| | |
|---|---|
| **Mahasiswa** | Maulida Hasanah |
| **NPM** | 2410010242 |
| **Kelas** | TI 5D REG BJB |
| **Proyek** | PenyewaanCamp (Sistem Informasi Penyewaan Alat Camping) |
| **Branch** | `feature/p01-database-design` |
| **Tanggal** | 2026-12-11 |

## Pekerjaan

| Job | Deskripsi | Status |
|---|---|---|
| J1 | README proyek dengan diagram ERD | ✅ Done |
| J2 | Dokumentasi ERD (12 tabel) dan sinkronisasi README | ✅ Done |
| J3 | Progress report | ✅ Done |

## Relasi yang dicakup
- One-to-One: `users` → `profiles`, `rentals` → `returns`
- One-to-Many: `categories` → `equipment`, `users` → `rentals`, `rentals` → `payments`, `equipment` → `equipment_images`
- Many-to-Many: `packages` ↔ `equipment` (pivot `equipment_package`)
- Many-to-Many dengan data pivot: `quantity`, `price_per_day`, `subtotal` (equipment_rental), `rating`, `comment`, `reviewed_at` (reviews)
- Has-Many-Through: `users` → `rentals` → `payments`

## File yang ditambahkan
- `README.md`
- `docs/database/erd.md`
- `docs/progress/P01-database-design.md`

## Belum dikerjakan
- Migration, model Eloquent, factory, dan seeder
- Automated test
- Autentikasi, halaman CRUD, laporan, dan scheduler (fase berikutnya)
