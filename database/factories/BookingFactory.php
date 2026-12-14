<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Booking>
 */
class BookingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'tenant_id' => User::factory()->state(['role' => 'tenant']),
            'room_id' => Room::factory(),
            'code' => 'KA-'.strtoupper(Str::random(8)),
            'rental_type' => 'monthly',
            'start_date' => now()->subMonth()->toDateString(),
            'end_date' => now()->toDateString(),
            'duration' => 1,
            'price_per_unit' => 1000000,
            'deposit_amount' => 1000000,
            'total_price' => 1000000,
            'status' => 'active',
        ];
    }
}
