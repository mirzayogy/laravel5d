<?php

namespace Database\Factories;

use App\Models\Property;
use App\Models\Room;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Room>
 */
class RoomFactory extends Factory
{
    public function definition(): array
    {
        return [
            'property_id' => Property::factory(),
            'room_number' => fake()->unique()->numerify('R-###'),
            'floor' => fake()->numberBetween(1, 3),
            'size_m2' => fake()->randomElement([9, 12, 15]),
            'price_per_day' => 80000,
            'price_per_month' => 1000000,
            'status' => 'available',
        ];
    }
}
