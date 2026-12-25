# Assignment 5: CRUD, Photo Upload, and Status Flow

Sistem Pengaduan Masyarakat/Mahasiswa

| | |
|---|---|
| Student | Muhammad Fairuz Nadhir Amrullah |
| NPM | 2410010083 |
| Class | 5C |
| Phase | CRUD and Status Flow |

## What was done

| Code | Job | Status |
|---|---|---|
| J1 | CRUD kategori dengan pesan validasi berbahasa Indonesia, kategori yang masih dipakai tidak bisa dihapus | Done |
| J2 | CRUD pengaduan: kode tiket otomatis, opsi anonim, soft delete, validasi Indonesia | Done |
| J3 | Upload foto lampiran (maks 3 foto, 2 MB, JPG/PNG/WEBP) ke storage, tampil di detail, bisa dihapus | Done |
| J4 | Ubah status (diterima, diproses, selesai) dengan riwayat otomatis, penangan, dan waktu selesai | Done |
| J5 | Tanggapan pada pengaduan: tambah dan hapus | Done |

## Routes

| URL | Fungsi |
|---|---|
| `/kategori` | CRUD kategori |
| `/pengaduan` | Daftar, buat, ubah, hapus pengaduan |
| `/pengaduan/{id}/lampiran/{id}` | Hapus lampiran |
| `/pengaduan/{id}/status` | Ubah status |
| `/pengaduan/{id}/tanggapan` | Tambah dan hapus tanggapan |

## How to verify

    php artisan migrate:fresh --seed
    php artisan storage:link
    php artisan serve

Buka `http://localhost:8000/pengaduan`.

## Note

Login belum dibuat. Pelapor dipilih manual di form, sedangkan admin yang mengubah
status dan menulis tanggapan sementara memakai admin pertama. Keduanya diganti
dengan user yang sedang login pada tahap Login dan Access Levels.

Branch ini dibuat di atas `feature/tugas-keempat` (Assignment 4), jadi diff juga
memuat tahap sebelumnya sampai PR tersebut digabung.
