# Progress Report P04: Dashboard and CRUD

| | |
|---|---|
| **Mahasiswa** | Maulida Hasanah |
| **NPM** | 2410010242 |
| **Kelas** | TI 5D REG BJB |
| **Proyek** | PenyewaanCamp (Sistem Informasi Penyewaan Alat Camping) |
| **Branch** | `feature/p04-dashboard-and-crud` |
| **Tanggal** | 2026-12-17 |

## Pekerjaan

| Job | Deskripsi | Status |
|---|---|---|
| J1 | CRUD Kategori (tambah, ubah, hapus) | ✅ Done |
| J2 | CRUD Alat Camping dengan pencarian dan filter kategori | ✅ Done |
| J3 | CRUD Paket Sewa beserta isi paket (pivot `quantity`) | ✅ Done |
| J4 | Penyewaan: tambah transaksi (total dihitung otomatis), ubah status, hapus | ✅ Done |
| J5 | Validasi form, pesan sukses dan gagal, modal konfirmasi hapus | ✅ Done |
| J6 | Progress report dan update README | ✅ Done |

## Pola yang dipakai
Mengikuti contoh CRUD `periode` dari dosen: `Route::resource`, validasi dengan pesan Bahasa Indonesia, `redirect()->with('success', ...)`, form `create` dan `edit` memakai satu partial `_form`, dan modal konfirmasi hapus per baris.

## Aturan data
- Kategori yang masih dipakai alat tidak dapat dihapus.
- Alat yang sudah pernah disewa tidak dapat dihapus.
- Penyewaan baru: minimal satu alat, jumlah tidak boleh melebihi stok, tanggal selesai tidak boleh sebelum tanggal mulai.
- Total penyewaan = jumlah (harga x jumlah alat x lama sewa), disimpan beserta pivot `equipment_rental`.

## Rute

| Rute | Keterangan |
|---|---|
| `kategori`, `alat`, `paket` | resource tanpa `show` (index, create, store, edit, update, destroy) |
| `penyewaan` | index, create, store, show, destroy |
| `PATCH penyewaan/{id}/status` | ubah status penyewaan |

## Belum dikerjakan
- Login dan hak akses
- Laporan PDF dan scheduler
- Automated test
