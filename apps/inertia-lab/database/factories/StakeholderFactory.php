<?php

namespace Database\Factories;

use App\Models\Stakeholder;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Stakeholder>
 */
class StakeholderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'organization_id' => Organization::factory(),
            'user_id' => User::factory(),
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'role' => fake()->randomElement([
                'frontend',
                'backend',
                'fullstack',
            ]),
            'influence' => fake()->numberBetween(1, 5),
            'active' => fake()->boolean(80),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
