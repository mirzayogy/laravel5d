<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'dosen', 'mahasiswa'] as $role) {
            User::updateOrCreate(
                ['email' => "$role@kampus.test"],
                ['name' => ucfirst($role), 'password' => 'password', 'role' => $role]
            );
        }
    }
}
