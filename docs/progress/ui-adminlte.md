# Assignment 4: User Interface with AdminLTE

Sistem Pengaduan Masyarakat/Mahasiswa

| | |
|---|---|
| Student | Muhammad Fairuz Nadhir Amrullah |
| NPM | 2410010083 |
| Class | 5C |
| Phase | User Interface with AdminLTE |

## What was done

| Code | Job | Status |
|---|---|---|
| J1 | Sidebar AdminLTE berbahasa Indonesia (Dashboard, Pengaduan, Kategori, Pengguna) | Done |
| J2 | Helper `App\Support\Format` untuk tanggal Indonesia, label dan warna status, nama pelapor, ukuran file | Done |
| J3 | Dashboard: total pengaduan, jumlah per status, pengaduan terbaru, persentase per kategori | Done |
| J4 | Daftar dengan pencarian, filter, dan pagination: pengaduan, kategori, pengguna | Done |
| J5 | Halaman detail pengaduan: lampiran, tanggapan, riwayat status | Done |

## Routes

| URL | Halaman |
|---|---|
| `/` | Dashboard |
| `/pengaduan` | Daftar pengaduan (filter status dan kategori, pencarian judul/kode tiket) |
| `/pengaduan/{id}` | Detail pengaduan |
| `/kategori` | Daftar kategori |
| `/pengguna` | Daftar pengguna (filter role) |

## How to verify

    php artisan migrate:fresh --seed
    php artisan serve

Buka `http://localhost:8000`.

## Note

Branch ini dibuat di atas `feature/tugas-ketiga` (Assignment 3), jadi diff
juga memuat tahap sebelumnya sampai PR tersebut digabung.
