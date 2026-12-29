<?php

namespace Database\Seeders;

use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Database\Seeder;

class BimbinganSeeder extends Seeder
{
    private function akun(string $email, string $nama, string $role): User
    {
        return User::updateOrCreate(['email' => $email], ['name' => $nama, 'role' => $role, 'password' => 'password']);
    }

    public function run(): void
    {
        $user = $this->akun('dosen@kampus.test', 'Dosen Contoh', 'dosen');
        $dosen = Dosen::updateOrCreate(['user_id' => $user->id], ['nidn' => 'D001', 'jenis_kelamin' => 'L']);

        foreach ([['M001', 'Mahasiswa Satu', 'mahasiswa@kampus.test', 'P'], ['M002', 'Mahasiswa Dua', 'mhs2@kampus.test', 'L']] as [$nim, $nama, $email, $jk]) {
            $mhs = $this->akun($email, $nama, 'mahasiswa');
            Mahasiswa::updateOrCreate(['user_id' => $mhs->id], ['dosen_id' => $dosen->id, 'nim' => $nim, 'jenis_kelamin' => $jk]);
        }
    }
}
