<?php

namespace Database\Factories;

use App\Models\Court;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Booking>
 */
class BookingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'booking_code' => 'BK-' . now()->format('Ymd') . '-' . fake()->unique()->numerify('####'),
            'user_id' => User::factory(),
            'court_id' => Court::factory(),
            'booking_date' => now()->addDay()->toDateString(),
            'start_time' => '09:00:00',
            'end_time' => '10:00:00',
            'duration' => 1,
            'price_per_hour' => 50000,
            'total_price' => 50000,
            'status' => 'pending',
            'payment_option' => 'full_online',
            'payment_status' => 'unpaid',
            'dp_amount' => 0,
            'paid_amount' => 0,
            'remaining_amount' => 50000,
            'expired_at' => now()->addMinutes(15),
            'notes' => null,
        ];
    }
}
