# Progress Report P03: UI and Features

| | |
|---|---|
| **Mahasiswa** | Maulida Hasanah |
| **NPM** | 2410010242 |
| **Kelas** | TI 5D REG BJB |
| **Proyek** | PenyewaanCamp (Sistem Informasi Penyewaan Alat Camping) |
| **Branch** | `feature/p03-ui-and-features` |
| **Tanggal** | 2026-12-17 |

## Pekerjaan

| Job | Deskripsi | Status |
|---|---|---|
| J1 | Sidebar AdminLTE berisi menu PenyewaanCamp | ✅ Done |
| J2 | Dashboard AdminLTE dengan ringkasan data dari database | ✅ Done |
| J3 | Halaman daftar Kategori, Alat Camping (dengan pencarian dan filter), dan Paket Sewa | ✅ Done |
| J4 | Halaman daftar Penyewaan dan detail penyewaan (alat, pembayaran, pengembalian) | ✅ Done |
| J5 | Progress report dan update README | ✅ Done |

## Template
Memakai template AdminLTE 4 dari dosen (`public/dist` dan layout Blade `resources/views/layouts`). Setiap halaman memakai `@extends('layouts.app')` dengan section `breadcrumb` dan `content`, sama seperti contoh halaman `periode`.

## Rute

| Rute | Controller | Keterangan |
|---|---|---|
| `/dashboard` | `DashboardController@index` | Ringkasan dan penyewaan terbaru |
| `/kategori` | `CategoryController@index` | Daftar kategori |
| `/alat` | `EquipmentController@index` | Daftar alat, cari nama dan filter kategori |
| `/paket` | `PackageController@index` | Daftar paket beserta isinya |
| `/penyewaan` | `RentalController@index` | Daftar penyewaan |
| `/penyewaan/{id}` | `RentalController@show` | Detail penyewaan |

## Belum dikerjakan
- Tambah, ubah, dan hapus data (CRUD) untuk data PenyewaanCamp
- Login dan hak akses
- Laporan PDF dan scheduler
- Automated test
