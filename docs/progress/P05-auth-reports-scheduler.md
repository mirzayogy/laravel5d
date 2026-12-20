# Laporan Progress P05: Login, Access Levels, PDF Reports, and Scheduler

| | |
|---|---|
| **Nama** | Norhayati |
| **NPM** | 2410010025 |
| **Kelas** | 5D TI REG BJB |
| **Fase** | P05: Auth, Reports, and Scheduler |
| **Branch** | `feature/p05-auth-reports-scheduler` |
| **Status** | ✅ Selesai (2026-12-21) |

## Ringkasan

Menambahkan login, logout, registrasi pelanggan, dan halaman profil; dua tingkat akses (admin dan pelanggan) yang ditegakkan dengan middleware; laporan PDF dengan `spipu/html2pdf`; serta command harian yang dijadwalkan. Semua halaman memakai layout AdminLTE dari repo mata kuliah.

## Daftar Pekerjaan

| Job | Deskripsi | Status |
|---|---|---|
| J1 | Login, logout, dan registrasi mandiri pelanggan (`AuthController`), halaman profil dan ubah password (`ProfileController`) | ✅ Selesai |
| J2 | Tingkat akses dengan `RoleMiddleware` dan grup route: admin (semua), pelanggan (pesanan, pembayaran, dan profil miliknya sendiri, serta daftar produk aktif) | ✅ Selesai |
| J3 | Laporan PDF dengan `spipu/html2pdf`: pesanan, pembayaran, dan ringkasan pendapatan per kategori, dengan filter bulan dan status atau kategori | ✅ Selesai |
| J4 | Command `php artisan toko:daily` yang dijadwalkan harian: batalkan pesanan pending kedaluwarsa, selesaikan pesanan terkirim, laporkan stok menipis | ✅ Selesai |
| J5 | Laporan progress dan update README | ✅ Selesai |

## Perubahan Basis Data

Satu migration baru: kolom `users.role` (`admin` atau `pelanggan`, default `pelanggan`). Registrasi mandiri selalu membuat pelanggan, role tidak diambil dari input form.

## Hak Akses

| Fitur | Admin | Pelanggan |
|---|---|---|
| Dashboard | Ringkasan toko dan grafik | Ringkasan pesanan sendiri |
| Kategori, pelanggan, data master, laporan | Ya | Tidak (403) |
| Produk | CRUD dan foto | Lihat produk aktif saja |
| Pesanan | Semua pesanan, kirim, selesai, batal | Pesanan sendiri, buat dan batalkan saat Pending |
| Pembayaran | Catat tunai atau transfer, verifikasi, tolak | Unggah bukti transfer untuk pesanan sendiri |
| Profil | Ya | Ya |

## Tugas Terjadwal

`toko:daily` didaftarkan di `routes/console.php` dengan `Schedule::command('toko:daily')->daily()`.

1. Pesanan Pending lebih dari 3 hari dibatalkan, stok dikembalikan, dan bukti transfer yang menunggu ditolak.
2. Pesanan Shipped lebih dari 14 hari ditandai Completed.
3. Produk aktif dengan stok 10 atau kurang dilaporkan.

Opsi `--dry-run` menampilkan tindakan tanpa mengubah data.

## Cara Verifikasi

```bash
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve
```

- Login sebagai `admin@example.com` dan `budi@example.com` (password `password`) lalu bandingkan menu dan akses.
- Coba buka `/kategori` sebagai pelanggan: harus muncul 403.
- Buka **Laporan Toko** sebagai admin dan cetak ketiga PDF.
- `php artisan toko:daily --dry-run`, lalu `php artisan schedule:list`.

## Belum Dikerjakan

- Pengujian otomatis yang lebih lengkap
- Reset password lewat email
