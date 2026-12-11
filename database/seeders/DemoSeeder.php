<?php

namespace Database\Seeders;

use App\Models\Beautician;
use App\Models\Booking;
use App\Models\Category;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@example.com'], [
            'name' => 'Admin', 'password' => 'password', 'role' => 'admin',
        ]);
        $customer = User::updateOrCreate(['email' => 'customer@example.com'], [
            'name' => 'Sinta', 'password' => 'password', 'phone' => '081234567890', 'role' => 'customer',
        ]);

        $beautician = Beautician::firstOrCreate(['name' => 'Rina'], ['specialty' => 'Nail Art']);
        Beautician::firstOrCreate(['name' => 'Dewi'], ['specialty' => 'Lash Extension']);

        $nail = Service::firstOrCreate(['name' => 'Gel Nail Art'], [
            'category_id' => Category::where('slug', 'nail-art')->value('id'),
            'price' => 150000, 'duration_minutes' => 90,
        ]);
        $lash = Service::firstOrCreate(['name' => 'Classic Lash'], [
            'category_id' => Category::where('slug', 'lash-extension')->value('id'),
            'price' => 200000, 'duration_minutes' => 120,
        ]);

        $booking = Booking::firstOrCreate(['booking_code' => 'BK-0001'], [
            'user_id' => $customer->id, 'beautician_id' => $beautician->id,
            'booking_date' => '2026-12-15', 'start_time' => '10:00',
            'total_price' => $nail->price + $lash->price,
        ]);
        $booking->services()->sync([
            $nail->id => ['price' => $nail->price],
            $lash->id => ['price' => $lash->price],
        ]);
    }
}