<?php

namespace Database\Factories;

use App\Enums\PaymentMethod;
use App\Enums\PurchaseStatus;
use App\Models\Purchase;
use App\Models\Reward;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Purchase>
 */
class PurchaseFactory extends Factory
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
            'reward_id' => Reward::factory(),
            'quantity' => 1,
            'total_price' => 50000,
            'payment_method' => PaymentMethod::BankTransfer,
            'status' => PurchaseStatus::Pending,
            'notes' => null,
        ];
    }

    public function paid(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => PurchaseStatus::Paid,
            'processed_at' => now(),
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => PurchaseStatus::Rejected,
            'processed_at' => now(),
            'admin_notes' => 'Pembayaran tidak ditemukan.',
        ]);
    }
}
