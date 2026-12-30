<?php

namespace Database\Seeders;

use App\Models\{Dosen, Mahasiswa, Prodi, User};
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DataSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $prodi = [];
        foreach (['TI' => 'Teknik Informatika', 'SI' => 'Sistem Informasi', 'MI' => 'Manajemen Informatika', 'TE' => 'Teknik Elektro', 'TM' => 'Teknik Mesin'] as $kode => $nama) {
            $prodi[] = Prodi::firstOrCreate(['kode_prodi' => $kode], ['nama_prodi' => $nama, 'nama_kaprodi' => "Kaprodi $kode"]);
        }

        $depanD = explode(' ', 'Ahmad Budi Citra Dewi Eko Fitri Gunawan Hendra Indah Joko Kartika Lukman Maya Nanda Oktavia Prasetyo Ratna Surya Taufik Wulan');
        $dosen = [];
        foreach ($depanD as $i => $depan) {
            $nama = $depan . ' ' . ['Hidayat', 'Santoso', 'Lestari', 'Wijaya'][$i % 4];
            $nidn = (string) (1100000001 + $i);
            $u = User::updateOrCreate(['email' => "$nidn@kampus.test"], ['name' => $nama, 'role' => 'dosen', 'password' => $nidn]);
            $dosen[$i % 5][] = Dosen::updateOrCreate(['user_id' => $u->id], [
                'nidn' => $nidn, 'prodi_id' => $prodi[$i % 5]->id, 'jenis_kelamin' => $i % 2 ? 'P' : 'L',
                'ruangan' => 'R-' . (101 + $i), 'no_hp' => '0811000' . (1000 + $i),
            ]);
        }

        $depan = explode(' ', 'Aisyah Bagas Clara Dimas Elsa Fajar Gita Hafiz Intan Jihan Kevin Laila Miftah Nabila Omar Putri Rizky Salsa Tegar Zahra');
        $belakang = ['Ramadhan', 'Saputra', 'Maharani', 'Pratama', 'Anggraini'];
        $judul = ['Sistem informasi antrean', 'Aplikasi presensi mahasiswa', 'Analisis kepuasan pengguna', 'Monitoring suhu berbasis IoT', 'Perancangan mesin pemilah'];
        for ($i = 0; $i < 100; $i++) {
            $p = $i % 5;
            $npm = (string) (2310000001 + $i * 37);
            $u = User::updateOrCreate(['email' => "$npm@kampus.test"], ['name' => $depan[$i % 20] . ' ' . $belakang[intdiv($i, 20)], 'role' => 'mahasiswa', 'password' => $prodi[$p]->kode_prodi]);
            $urut = intdiv($i, 5); // 0..19 di tiap prodi
            Mahasiswa::updateOrCreate(['user_id' => $u->id], [
                'nim' => $npm, 'prodi_id' => $prodi[$p]->id, 'jenis_kelamin' => $i % 2 ? 'L' : 'P',
                // 12 per prodi sudah punya pembimbing, 8 dibiarkan untuk dipilih admin
                'dosen_id' => $urut < 12 ? $dosen[$p][$urut % 4]->id : null,
                'judul_skripsi' => $judul[$p] . ' (studi kasus ' . ($i + 1) . ')', 'tahap' => 'Bab ' . ($i % 5 + 1),
                'deskripsi' => 'Penelitian tentang ' . strtolower($judul[$p]) . '.', 'no_hp' => '0852000' . (1000 + $i),
            ]);
        }

        // akun contoh lama ikut aturan login baru
        Dosen::with('user')->whereNull('prodi_id')->get()->each(function ($d) use ($prodi) {
            $d->update(['prodi_id' => $prodi[0]->id]);
            $d->user->update(['password' => $d->nidn]);
        });
        Mahasiswa::with('user')->whereNull('prodi_id')->get()->each(function ($m) use ($prodi) {
            $m->update(['prodi_id' => $prodi[0]->id]);
            $m->user->update(['password' => $prodi[0]->kode_prodi]);
        });
    }
}
