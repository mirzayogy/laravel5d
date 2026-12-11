<?php

namespace Database\Factories;

use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Property>
 */
class PropertyFactory extends Factory
{
    public function definition(): array
    {
        return [
            'owner_id' => User::factory()->state(['role' => 'owner']),
            'name' => 'Kost '.fake()->lastName(),
            'address' => fake()->address(),
            'city' => fake()->randomElement(['Banjarbaru', 'Banjarmasin', 'Martapura']),
            'gender_type' => fake()->randomElement(['male', 'female']),
            'description' => fake()->sentence(12),
        ];
    }

    public function male(): static
    {
        return $this->state(['gender_type' => 'male']);
    }

    public function female(): static
    {
        return $this->state(['gender_type' => 'female']);
    }
}
