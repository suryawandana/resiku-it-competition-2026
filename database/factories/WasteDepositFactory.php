<?php

namespace Database\Factories;

use App\Enums\DepositStatus;
use App\Models\User;
use App\Models\WasteCategory;
use App\Models\WasteDeposit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WasteDeposit>
 */
class WasteDepositFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'waste_category_id' => WasteCategory::factory(),
            'weight' => fake()->randomFloat(2, 0.5, 15),
            'points_awarded' => 0,
            'status' => DepositStatus::Pending,
            'notes' => fake()->optional()->sentence(),
        ];
    }

    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => DepositStatus::Approved,
            'points_awarded' => (int) floor($attributes['weight'] * 500),
            'reviewed_at' => now(),
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => DepositStatus::Rejected,
            'reviewed_at' => now(),
            'admin_notes' => 'Sampah tidak sesuai kriteria.',
        ]);
    }
}
