<?php

namespace Database\Factories;

use App\Enums\EventRegistrationStatus;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EventRegistration>
 */
class EventRegistrationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'event_id' => Event::factory(),
            'user_id' => User::factory(),
            'status' => EventRegistrationStatus::Registered,
            'points_awarded' => 0,
        ];
    }

    public function attended(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => EventRegistrationStatus::Attended,
            'attended_at' => now(),
        ]);
    }
}
