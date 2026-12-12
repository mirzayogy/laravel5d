<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun demo: login dengan 081234567890 / PIN 123456
        User::factory()->create([
            'name'  => 'Pengguna Demo',
            'phone' => '081234567890',
        ])->categories()->createMany(Category::DEFAULTS);
    }
}
