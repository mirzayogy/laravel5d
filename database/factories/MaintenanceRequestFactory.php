<?php

namespace Database\Factories;

use App\Models\MaintenanceRequest;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MaintenanceRequest>
 */
class MaintenanceRequestFactory extends Factory
{
    public function definition(): array
    {
        return [
            'room_id' => Room::factory(),
            'tenant_id' => User::factory()->state(['role' => 'tenant']),
            'title' => fake()->randomElement(['AC rusak', 'Pipa bocor', 'Lampu mati', 'Kunci pintu macet']),
            'description' => fake()->sentence(10),
            'priority' => fake()->randomElement(['low', 'medium', 'high', 'urgent']),
            'status' => 'open',
        ];
    }
}
