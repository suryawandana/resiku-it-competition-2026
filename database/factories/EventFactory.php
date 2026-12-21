<?php

namespace Database\Factories;

use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(4),
            'icon' => 'fa-solid fa-tree',
            'description' => fake()->paragraph(),
            'location' => fake()->address(),
            'starts_at' => now()->addDays(fake()->numberBetween(1, 20)),
            'quota' => fake()->numberBetween(10, 50),
            'points_reward' => fake()->numberBetween(100, 400),
            'is_active' => true,
            'created_by' => User::factory()->admin(),
        ];
    }

    public function past(): static
    {
        return $this->state(fn (array $attributes) => [
            'starts_at' => now()->subDays(3),
        ]);
    }
}
