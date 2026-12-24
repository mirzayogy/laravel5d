# Database Design — Entity Relationship Diagram

This document describes the database schema of **LaundryKu** and every Eloquent relationship implemented in the project.

## 1. Entity Relationship Diagram

```mermaid
erDiagram
    USERS ||--o| PELANGGANS : "has one (optional)"
    USERS ||--o{ TRANSAKSIS : "serves as cashier"
    USERS ||--o{ PENGANTARANS : "delivers as courier"

    PELANGGANS ||--o| KARTU_MEMBERS : "has one"
    PELANGGANS ||--o{ TRANSAKSIS : "places"

    KATEGORI_LAYANANS ||--o{ LAYANANS : "groups"
    LAYANANS ||--o{ LAYANAN_PEWANGI : "available with"
    PEWANGIS ||--o{ LAYANAN_PEWANGI : "linked to"
    PEWANGIS ||--o{ TRANSAKSIS : "selected in"

    TRANSAKSIS ||--o{ DETAIL_TRANSAKSIS : "contains"
    LAYANANS ||--o{ DETAIL_TRANSAKSIS : "ordered via"
    TRANSAKSIS ||--o{ PEMBAYARANS : "paid with"
    TRANSAKSIS ||--o| PENGANTARANS : "may have"

    USERS {
        bigint id PK
        string name
        string username UK "nullable"
        string email UK
        string password
        string role "admin/kasir/pelanggan"
        string phone "nullable"
        boolean is_active
    }

    PELANGGANS {
        bigint id PK
        bigint user_id FK "unique, nullable"
        string kode_pelanggan UK
        string nama
        string no_hp UK
        text alamat "nullable"
    }

    KARTU_MEMBERS {
        bigint id PK
        bigint pelanggan_id FK "unique"
        string nomor_kartu UK
        string level "reguler/silver/gold"
        int poin
        int diskon_persen
        date berlaku_hingga "nullable"
    }

    KATEGORI_LAYANANS {
        bigint id PK
        string nama
        string slug UK
        text deskripsi "nullable"
    }

    LAYANANS {
        bigint id PK
        bigint kategori_layanan_id FK
        string kode_layanan UK
        string nama_layanan
        string satuan "kg/pcs/pasang"
        decimal harga
        int estimasi_hari
        boolean is_aktif
        text deskripsi "nullable"
    }

    PEWANGIS {
        bigint id PK
        string nama UK
        string aroma
        decimal biaya_tambahan
        boolean is_aktif
    }

    LAYANAN_PEWANGI {
        bigint layanan_id PK,FK
        bigint pewangi_id PK,FK
    }

    TRANSAKSIS {
        bigint id PK
        string kode_nota UK
        bigint pelanggan_id FK
        bigint user_id FK
        bigint pewangi_id FK "nullable"
        date tgl_masuk
        date tgl_estimasi_selesai
        date tgl_diambil "nullable"
        string status "diterima/dicuci/disetrika/selesai/diambil/dibatalkan"
        decimal subtotal
        decimal diskon
        decimal biaya_antar
        decimal total_harga
        text catatan "nullable"
    }

    DETAIL_TRANSAKSIS {
        bigint id PK
        bigint transaksi_id FK
        bigint layanan_id FK
        decimal jumlah
        decimal harga_satuan
        decimal subtotal
        string catatan "nullable"
    }

    PEMBAYARANS {
        bigint id PK
        bigint transaksi_id FK
        date tgl_bayar
        string metode "tunai/transfer/qris"
        decimal jumlah_bayar
        string status_verifikasi "menunggu/terverifikasi/ditolak"
        string bukti_bayar "nullable"
        text catatan "nullable"
    }

    PENGANTARANS {
        bigint id PK
        bigint transaksi_id FK "unique"
        bigint kurir_id FK "nullable"
        string jenis "jemput/antar/jemput_antar"
        text alamat_tujuan
        datetime jadwal_antar
        string status "dijadwalkan/dalam_perjalanan/selesai/dibatalkan"
        decimal biaya
        text catatan "nullable"
    }
```

## 2. Relationship Summary

| Type | Relationship | Eloquent |
|---|---|---|
| One-to-One | `Pelanggan` ↔ `KartuMember` | `hasOne` / `belongsTo` |
| One-to-One (optional) | `User` ↔ `Pelanggan` | `hasOne` / `belongsTo` |
| One-to-One (optional) | `Transaksi` ↔ `Pengantaran` | `hasOne` / `belongsTo` |
| One-to-Many | `KategoriLayanan` → `Layanan` | `hasMany` / `belongsTo` |
| One-to-Many | `Pelanggan` → `Transaksi` | `hasMany` / `belongsTo` |
| One-to-Many | `User` (kasir) → `Transaksi` | `hasMany` / `belongsTo` |
| One-to-Many | `User` (kurir) → `Pengantaran` | `hasMany` / `belongsTo` |
| One-to-Many | `Pewangi` → `Transaksi` | `hasMany` / `belongsTo` |
| One-to-Many | `Transaksi` → `DetailTransaksi` | `hasMany` / `belongsTo` |
| One-to-Many | `Transaksi` → `Pembayaran` | `hasMany` / `belongsTo` |
| Many-to-Many | `Layanan` ↔ `Pewangi` (pivot `layanan_pewangi`) | `belongsToMany` |
| Many-to-Many + pivot data | `Transaksi` ↔ `Layanan` (pivot `detail_transaksis`) | `belongsToMany` + `withPivot` |
| Has-Many-Through | `Pelanggan` → `Pembayaran` through `Transaksi` | `hasManyThrough` |
| Has-Many-Through | `Pelanggan` → `DetailTransaksi` through `Transaksi` | `hasManyThrough` |
| Has-Many-Through | `KategoriLayanan` → `DetailTransaksi` through `Layanan` | `hasManyThrough` |

## 3. Seeded Service Categories

| Name | Slug | Description |
|---|---|---|
| Cuci Kiloan | `cuci-kiloan` | Regular laundry priced per kilogram |
| Cuci Satuan | `cuci-satuan` | Individual garment or bulky item care |
| Express | `express` | Fast-track same-day or next-day service |
| Perawatan Khusus | `perawatan-khusus` | Shoes, bags, carpets, and delicate fabrics |

## 4. Design Notes

- **Unique constraints:** `users.username`, `users.email`, `pelanggans.user_id`, `pelanggans.kode_pelanggan`, `pelanggans.no_hp`, `kartu_members.pelanggan_id`, `kartu_members.nomor_kartu`, `kategori_layanans.slug`, `layanans.kode_layanan`, `pewangis.nama`, `transaksis.kode_nota`, `pengantarans.transaksi_id`, and composite primary key (`layanan_pewangi.layanan_id`, `layanan_pewangi.pewangi_id`).
- **Delete rules:** Deleting a `pelanggan` cascades to their `kartu_members` record, while deleting a `pelanggan`, `kategori_layanan`, `layanan`, `pewangi`, or cashier `user` that still has dependent orders is restricted. Deleting a `transaksi` cascades to `detail_transaksis`, `pembayarans`, and `pengantarans`.
- **Automatic totals:** `transaksis.subtotal` stores the sum of `detail_transaksis.subtotal` plus any `pewangi.biaya_tambahan`. `transaksis.diskon` is calculated from the active `kartu_members.diskon_persen`, and `total_harga = subtotal - diskon + biaya_antar`.
- **Price snapshot:** `detail_transaksis.harga_satuan` copies the service price at order time so later catalog price changes do not alter past invoices.
- **Payment tracking:** Paid total is computed from `pembayarans` with `status_verifikasi = 'terverifikasi'`, allowing partial payments and manual proof verification without storing redundant balance columns.

## 5. Operational Extensions (P07-P08)

Seven additional tables extend the core schema for full outlet operations:

| Table | Purpose | Key Relationships |
|---|---|---|
| `promos` | Voucher codes (`persen` or `nominal`) with quota and validity window | `Promo` hasMany `Transaksi` (`promo_id`, `diskon_promo`) |
| `bahan_bakus` | Detergent, softener, and packaging stock with minimum thresholds | `BahanBaku` hasMany `MutasiBahan` |
| `mutasi_bahans` | Stock-in and stock-out ledger per supply item | `MutasiBahan` belongsTo `BahanBaku`, `User` |
| `komplains` | Wash-guarantee claims for completed/picked-up orders | `Komplain` belongsTo `Transaksi`, `User` (`pelapor_id`, `ditangani_oleh`) |
| `mesins` | Washers, dryers, and steam irons with availability state | `Mesin` hasMany `LogMesin`, hasOne `logAktif` |
| `log_mesins` | Production cycle log linking a machine, order, and operator | `LogMesin` belongsTo `Mesin`, `Transaksi`, `User` (`operator_id`) |
| `shift_kasirs` | Cashier shift cash-drawer open/close and variance audit | `ShiftKasir` belongsTo `User` |
