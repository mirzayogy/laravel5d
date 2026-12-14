<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        foreach (['AC', 'Kamar Mandi Dalam', 'Wi-Fi', 'Kasur', 'Lemari', 'Meja Belajar'] as $name) {
            Facility::firstOrCreate(['name' => $name, 'scope' => 'room']);
        }

        foreach (['Parkir', 'Dapur Bersama', 'Laundry', 'CCTV'] as $name) {
            Facility::firstOrCreate(['name' => $name, 'scope' => 'property']);
        }
    }
}
