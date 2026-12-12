# Laporan Progress P01: Database Design and Table Relationships

| | |
|---|---|
| **Nama** | Norhayati |
| **NPM** | 2410010025 |
| **Kelas** | 5D TI REG BJB |
| **Fase** | P01: Database Design and Table Relationships |
| **Branch** | `feature/p01-database-design` |
| **Status** | ✅ Selesai (2026-12-12) |

## Ringkasan

Merancang basis data Toko Online Mini beserta relasi antar tabelnya dalam bentuk ERD (Mermaid) dan dokumentasi tertulis.

## Daftar Pekerjaan

| Job | Deskripsi | Status |
|---|---|---|
| J1 | README project dengan diagram ERD | ✅ Selesai |
| J2 | Dokumentasi ERD (6 tabel) dan sinkronisasi README | ✅ Selesai |
| J3 | Laporan progress | ✅ Selesai |

## Jenis Relasi yang Dicakup

- **One-to-One**: `User` ↔ `UserProfile`
- **One-to-Many**: `Category` → `Product`, `User` → `Order`, `Order` → `OrderItem`
- **Many-to-Many dengan data pivot**: `Order` ↔ `Product` melalui `order_items` (`quantity`, `unit_price`, `subtotal`)
- **Has-Many-Through**: `User` → `OrderItem` melalui `Order`

## Bukti

- ERD: [`docs/database/erd.md`](../database/erd.md)
- README: [`README.md`](../../README.md)

## Cara Verifikasi

Buka file ERD dan README di GitHub. Diagram Mermaid akan dirender langsung di halaman.

## Belum Dikerjakan

- Migration, model Eloquent, factory, dan seeder (P02)
- Dashboard dan CRUD (P04)
- Pengujian otomatis
