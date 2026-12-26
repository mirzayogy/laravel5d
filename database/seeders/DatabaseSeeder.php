<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@toko.test',
            'password' => 'password',
            'level' => 'admin',
        ]);

        $pelanggan = User::create([
            'name' => 'Pelanggan Contoh',
            'email' => 'pelanggan@toko.test',
            'password' => 'password',
            'phone' => '080000000000',
        ]);

        $pelanggan->addresses()->create([
            'recipient_name' => 'Pelanggan Contoh',
            'address' => 'Jl. Contoh No. 1',
            'city' => 'Banjarmasin',
            'postal_code' => '70111',
        ]);

        $elektronik = Category::create(['name' => 'Elektronik']);
        $pakaian = Category::create(['name' => 'Pakaian']);

        $elektronik->products()->create(['name' => 'Mouse Wireless', 'price' => 85000, 'stock' => 20]);
        $pakaian->products()->create(['name' => 'Kaos Polos', 'price' => 50000, 'stock' => 35]);
    }
}
