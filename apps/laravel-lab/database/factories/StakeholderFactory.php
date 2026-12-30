<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Organization;
use App\Models\Stakeholder;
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
            'name' => fake()->name(),
            'organization_id' => Organization::factory(),
            'user_id' => User::factory(),
            'email' => fake()->unique()->safeEmail(),
            'role' => fake()->randomElement(['backend', 'frontend', 'fullstack']),
            'influence' => fake()->numberBetween(1, 5),
            'active' => true,
            'notes' => fake()->optional()->sentence()

        ];
    }
}
