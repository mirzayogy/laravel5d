# Web Antrean Bimbingan Dosen

Aplikasi Laravel untuk booking jadwal bimbingan, antrean, dan catatan revisi.

## Pengguna
- **Admin/prodi:** mengelola data mahasiswa, dosen, dan pembimbing
- **Dosen:** membuka jadwal, menyetujui booking, menulis revisi
- **Mahasiswa:** booking jadwal dan melihat revisi

## Progres
- [x] Assignment 1: Login dan level pengguna
- [ ] Assignment 2: CRUD data master
- [ ] Assignment 3: Jadwal dan booking
- [ ] Assignment 4: Revisi dan cetak PDF
- [ ] Assignment 5: Notifikasi

## Teknologi
Laravel 13, PHP 8.3+, MySQL, AdminLTE 4

## Instalasi
```bash
composer install
cp .env.example .env
php artisan key:generate
# atur DB_DATABASE=db_antrean_bimbingan di .env
php artisan migrate --seed
php artisan serve
```

## Akun Uji Coba (password: `password`)
| Role | Email |
|---|---|
| Admin | admin@kampus.test |
| Dosen | dosen@kampus.test |
| Mahasiswa | mahasiswa@kampus.test |