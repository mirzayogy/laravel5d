# Progress Report: P03 AdminLTE dan CRUD

## Yang dikerjakan
- Mengganti branding template AdminLTE menjadi NailArt & Lash.
- Menambahkan tema warna pastel (public/css/nailart.css).
- Mengganti menu sidebar dan kartu dashboard sesuai tema (jumlah booking, layanan, beautician, kategori).
- Membuat CRUD Kategori (CategoryController, route resource, view index dan form).
- Membuat CRUD Layanan (ServiceController, route resource, view index dan form dengan dropdown kategori).
- Menambahkan validasi form dan pesan sukses/gagal.

## Cara verifikasi
- `php artisan migrate:fresh --seed`
- `php artisan serve`
- Buka `/dashboard`, `/categories`, dan `/services`, lalu coba tambah, ubah, dan hapus data.

## Belum dikerjakan
- CRUD Beautician dan Booking.
- Autentikasi.