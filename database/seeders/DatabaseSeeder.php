<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(UserSeeder::class);
        $this->call(PeriodeSeeder::class);
        $this->call(ProdiSeeder::class);
        $this->call(PraktikumSeeder::class);
        $this->call(BimbinganSeeder::class);
        $this->call(DataSeeder::class);
        $this->call(AktifSeeder::class);
        $this->call(KodeBayarSeeder::class);
    }
}
