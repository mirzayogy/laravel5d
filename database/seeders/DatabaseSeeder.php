<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            PeriodeSeeder::class,
            ProdiSeeder::class,
            PraktikumSeeder::class,
            LaundrySeeder::class,
            OperationalSeeder::class,
            WorkshopSeeder::class,
            LoyaltyAndPickupSeeder::class,
            SubscriptionAndExpenseSeeder::class,
            OutletExperienceSeeder::class,
        ]);
    }
}
