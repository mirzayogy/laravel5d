<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Password ditulis biasa, otomatis di-hash oleh cast 'hashed' di model User
        User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => 'password',
            'role' => 'admin',
        ]);

        foreach (range(1, 5) as $i) {
            User::create([
                'name' => "Mahasiswa $i",
                'email' => "user$i@example.com",
                'password' => 'password',
                'identity_number' => '24100100' . $i,
                'phone' => '08123456789' . $i,
                'role' => 'user',
            ]);
        }
    }
}