# [Assignment 6] Antre Bimbingan

| | |
|---|---|
| Nama | Nazwa Aulia Rizka |
| NPM | 2410010338 |
| Kelas | 5D TI BJB REG |

Web antrean bimbingan skripsi: admin menentukan pembimbing, dosen membuka jadwal, mahasiswa booking dan mendapat nomor antrean.

## Fitur
- **Admin:** dashboard ringkasan, data dosen dan mahasiswa (cari, filter, halaman), data per program studi, menentukan pembimbing (maksimal 5), daftar mahasiswa belum aktif
- **Dosen:** membuka jadwal, menyetujui atau menolak booking, catatan revisi (online), tandai selesai (offline)
- **Mahasiswa:** buat akun, booking dan batalkan jadwal, upload file, cetak kartu bimbingan PDF
- **Semua:** notifikasi, pengingat H-1, kalender, profil dengan foto

## Teknologi
Laravel 13, PHP 8.4+, MySQL, AdminLTE 4, html2pdf (butuh ekstensi `gd`)

## Instalasi
```bash
composer install
cp .env.example .env
php artisan key:generate
# atur DB_DATABASE=db_antrean_bimbingan di .env
php artisan migrate --seed
php artisan serve
```

Pengisian data contoh memakan waktu sekitar 1 menit.

## Akun Uji Coba

| Peran | Username | Password |
|---|---|---|
| Admin | admin@kampus.test | password |
| Dosen | Ahmad Hidayat | 1100000001 |
| Mahasiswa | NPM, misalnya 2310000001 | kode pembayaran (lihat menu Mahasiswa di akun admin) |

Semua data dosen dan mahasiswa adalah data contoh.
