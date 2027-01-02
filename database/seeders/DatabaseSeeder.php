<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Akun contoh, semuanya memakai password "password".
     */
    public function run(): void
    {
        User::factory()->create(['name' => 'Budi Pemilik', 'email' => 'pemilik@kos.test', 'role' => 'pemilik']);
        User::factory()->create(['name' => 'Sari Pengelola', 'email' => 'pengelola@kos.test', 'role' => 'pengelola']);

        $this->call([KosSeeder::class, SewaSeeder::class, BookingSeeder::class]);
    }
}
