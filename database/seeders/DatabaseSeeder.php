<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Urutan penting: user dan kategori harus ada sebelum laporan
        $this->call([
            UserSeeder::class,
            CategorySeeder::class,
            ComplaintSeeder::class,
        ]);
    }
}