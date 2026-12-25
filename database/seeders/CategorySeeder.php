<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $names = ['Fasilitas', 'Akademik', 'Kebersihan', 'Keamanan', 'Pelayanan'];

        foreach ($names as $name) {
            Category::create([
                'name' => $name,
                'slug' => Str::slug($name),
                'description' => "Pengaduan terkait $name",
            ]);
        }
    }
}