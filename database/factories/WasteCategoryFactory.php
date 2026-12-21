<?php

namespace Database\Factories;

use App\Models\WasteCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WasteCategory>
 */
class WasteCategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->word(),
            'icon' => 'fa-solid fa-recycle',
            'unit' => 'kg',
            'points_per_unit' => fake()->numberBetween(200, 1000),
            'description' => fake()->sentence(),
        ];
    }
}
