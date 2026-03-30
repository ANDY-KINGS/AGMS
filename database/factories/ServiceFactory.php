<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Vehicle;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Service>
 */
class ServiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $statuses = ['Open', 'In Progress', 'Completed', 'Closed'];
        $types = ['Regular', 'Full'];
        
        return [
            'vehicle_id' => Vehicle::factory(),
            'user_id' => User::factory(),
            'service_type' => fake()->randomElement($types),
            'driver_name' => fake()->name(),
            'driver_phone' => fake()->phoneNumber(),
            'driver_email' => fake()->optional()->safeEmail(),
            'current_mileage' => fake()->numberBetween(10000, 200000),
            'status' => fake()->randomElement($statuses),
            'service_bay_number' => fake()->numberBetween(1, 5),
            'service_notes' => fake()->optional()->sentence(),
        ];
    }
}
