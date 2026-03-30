<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Customer;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Vehicle>
 */
class VehicleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $makes = ['Toyota', 'Nissan', 'Mazda', 'Subaru', 'Mitsubishi', 'Isuzu', 'Volkswagen', 'Mercedes-Benz'];
        $models = ['Corolla', 'X-Trail', 'CX-5', 'Forester', 'L200', 'D-Max', 'Transporter', 'Actros'];
        $categories = ['Car', 'Van', 'Mini Truck', 'Truck', 'Trailer'];
        
        return [
            'customer_id' => Customer::factory(),
            'registration_number' => fake()->unique()->regexify('[A-Z]{3} [0-9]{3}[A-Z]'),
            'make' => fake()->randomElement($makes),
            'model' => fake()->randomElement($models),
            'category' => fake()->randomElement($categories),
            'chassis_number' => fake()->unique()->regexify('[A-Z0-9]{17}'),
            'current_mileage' => fake()->numberBetween(10000, 200000),
        ];
    }
}
