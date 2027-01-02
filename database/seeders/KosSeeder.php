<?php

namespace Database\Seeders;

use App\Models\Fasilitas;
use App\Models\Kos;
use App\Models\Penghuni;
use App\Models\User;
use Illuminate\Database\Seeder;

class KosSeeder extends Seeder
{
    public function run(): void
    {
        $fasilitas = collect([
            'AC' => 'bi-snow',
            'WiFi' => 'bi-wifi',
            'Kamar Mandi Dalam' => 'bi-droplet',
            'Lemari' => 'bi-archive',
            'Kasur' => 'bi-lamp',
        ])->map(fn (string $ikon, string $nama) => Fasilitas::create(['nama_fasilitas' => $nama, 'ikon' => $ikon]))->values();

        $pemilik = User::where('email', 'pemilik@kos.test')->firstOrFail();

        $semuaKos = [
            ['nama_kos' => 'Kos Melati', 'alamat' => 'Jl. Ahmad Yani Km. 36', 'kota' => 'Banjarbaru', 'jenis' => 'putri'],
            ['nama_kos' => 'Kos Borneo', 'alamat' => 'Jl. Panglima Batur No. 12', 'kota' => 'Banjarbaru', 'jenis' => 'putra'],
        ];

        foreach ($semuaKos as $data) {
            $kos = Kos::create([...$data, 'pemilik_id' => $pemilik->id, 'peraturan' => 'Jam malam pukul 22.00.']);

            $standar = $kos->tipeKamar()->create(['nama_tipe' => 'Standar', 'harga_bulanan' => 650000, 'harga_harian' => 60000, 'deposit' => 200000, 'luas_m2' => 9]);
            $vip = $kos->tipeKamar()->create(['nama_tipe' => 'VIP', 'harga_bulanan' => 1200000, 'harga_harian' => 110000, 'deposit' => 500000, 'luas_m2' => 16]);

            foreach (range(1, 6) as $nomor) {
                $kamar = $kos->kamar()->create([
                    'tipe_kamar_id' => $nomor <= 4 ? $standar->id : $vip->id,
                    'nomor_kamar' => ($nomor <= 3 ? 'A0' : 'B0').$nomor,
                    'lantai' => $nomor <= 3 ? 1 : 2,
                    'status' => $nomor === 6 ? 'maintenance' : 'kosong',
                ]);
                $kamar->fasilitas()->attach($nomor <= 4 ? $fasilitas->slice(3)->pluck('id') : $fasilitas->pluck('id'));
            }
        }

        foreach (['Aisyah Putri', 'Rahmat Hidayat', 'Dewi Lestari', 'Fajar Ramadhan'] as $i => $nama) {
            $user = User::factory()->create([
                'name' => $nama,
                'email' => $i === 0 ? 'penghuni@kos.test' : 'penghuni'.($i + 1).'@kos.test',
                'no_hp' => '08120000000'.$i,
            ]);
            Penghuni::create([
                'user_id' => $user->id,
                'nik' => '637200000000000'.$i,
                'pekerjaan' => 'Mahasiswa',
                'kontak_darurat_nama' => 'Orang tua '.$nama,
                'kontak_darurat_hp' => '08130000000'.$i,
            ]);
        }
    }
}
