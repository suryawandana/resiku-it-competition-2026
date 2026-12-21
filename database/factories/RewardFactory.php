<?php

namespace Database\Factories;

use App\Models\Reward;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Reward>
 */
class RewardFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true),
            'category' => fake()->randomElement(['Furnitur', 'Dekorasi', 'Aksesoris']),
            'icon' => 'fa-solid fa-chair',
            'description' => fake()->sentence(12),
            'points_cost' => fake()->numberBetween(500, 5000),
            'price' => fake()->numberBetween(20, 200) * 1000,
            'stock' => fake()->numberBetween(1, 20),
            'is_active' => true,
        ];
    }
}
