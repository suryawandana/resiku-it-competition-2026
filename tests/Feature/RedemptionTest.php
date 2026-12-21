<?php

use App\Enums\PointTransactionType;
use App\Enums\RedemptionStatus;
use App\Models\Redemption;
use App\Models\Reward;
use App\Models\User;

test('a user can redeem a reward and their points are deducted immediately', function () {
    $user = User::factory()->create(['points' => 5000]);
    $reward = Reward::factory()->create(['points_cost' => 1200, 'stock' => 5]);

    $this->actingAs($user)
        ->post(route('redemptions.store'), [
            'reward_id' => $reward->id,
            'quantity' => 2,
            'notes' => 'Ambil hari Sabtu',
        ])
        ->assertRedirect(route('redemptions.index'));

    $redemption = Redemption::firstOrFail();

    expect($redemption->user_id)->toBe($user->id)
        ->and($redemption->reward_id)->toBe($reward->id)
        ->and($redemption->quantity)->toBe(2)
        ->and($redemption->total_points)->toBe(2400)
        ->and($redemption->status)->toBe(RedemptionStatus::Pending)
        ->and($user->fresh()->points)->toBe(2600)
        ->and($reward->fresh()->stock)->toBe(5);

    $transaction = $user->pointTransactions()->firstOrFail();
    expect($transaction->type)->toBe(PointTransactionType::Redemption)
        ->and($transaction->amount)->toBe(-2400)
        ->and($transaction->balance_after)->toBe(2600);
});

test('a user cannot redeem when their points are insufficient', function () {
    $user = User::factory()->create(['points' => 1000]);
    $reward = Reward::factory()->create(['points_cost' => 1200, 'stock' => 5]);

    $this->actingAs($user)
        ->post(route('redemptions.store'), [
            'reward_id' => $reward->id,
            'quantity' => 1,
        ])
        ->assertSessionHasErrors('points');

    expect(Redemption::count())->toBe(0)
        ->and($user->fresh()->points)->toBe(1000);
});

test('a user cannot redeem more than the available stock', function () {
    $user = User::factory()->create(['points' => 10000]);
    $reward = Reward::factory()->create(['points_cost' => 1000, 'stock' => 2]);

    $this->actingAs($user)
        ->post(route('redemptions.store'), [
            'reward_id' => $reward->id,
            'quantity' => 3,
        ])
        ->assertSessionHasErrors('quantity');

    expect(Redemption::count())->toBe(0)
        ->and($user->fresh()->points)->toBe(10000);
});

test('an inactive reward cannot be redeemed', function () {
    $user = User::factory()->create(['points' => 5000]);
    $reward = Reward::factory()->create(['points_cost' => 1000, 'stock' => 5, 'is_active' => false]);

    $this->actingAs($user)
        ->post(route('redemptions.store'), [
            'reward_id' => $reward->id,
            'quantity' => 1,
        ])
        ->assertSessionHasErrors('reward_id');

    expect(Redemption::count())->toBe(0)
        ->and($user->fresh()->points)->toBe(5000);
});

test('an admin approving a redemption decreases reward stock', function () {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->create(['points' => 2000]);
    $reward = Reward::factory()->create(['points_cost' => 1000, 'stock' => 5]);

    $this->actingAs($user)->post(route('redemptions.store'), [
        'reward_id' => $reward->id,
        'quantity' => 2,
    ]);

    $redemption = Redemption::firstOrFail();

    $this->actingAs($admin)
        ->post(route('admin.redemptions.approve', $redemption))
        ->assertRedirect(route('admin.redemptions.index'));

    expect($redemption->fresh()->status)->toBe(RedemptionStatus::Approved)
        ->and($redemption->fresh()->processed_by)->toBe($admin->id)
        ->and($reward->fresh()->stock)->toBe(3)
        ->and($user->fresh()->points)->toBe(0);
});

test('an admin cannot approve a redemption when stock is no longer sufficient', function () {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->create(['points' => 3000]);
    $reward = Reward::factory()->create(['points_cost' => 1000, 'stock' => 3]);

    $this->actingAs($user)->post(route('redemptions.store'), [
        'reward_id' => $reward->id,
        'quantity' => 3,
    ]);

    $redemption = Redemption::firstOrFail();
    $reward->update(['stock' => 1]);

    $this->actingAs($admin)
        ->post(route('admin.redemptions.approve', $redemption))
        ->assertSessionHasErrors('redemption');

    expect($redemption->fresh()->status)->toBe(RedemptionStatus::Pending)
        ->and($reward->fresh()->stock)->toBe(1);
});

test('an admin rejecting a redemption refunds the users points once', function () {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->create(['points' => 2000]);
    $reward = Reward::factory()->create(['points_cost' => 1200, 'stock' => 5]);

    $this->actingAs($user)->post(route('redemptions.store'), [
        'reward_id' => $reward->id,
        'quantity' => 1,
    ]);

    $redemption = Redemption::firstOrFail();

    $this->actingAs($admin)
        ->post(route('admin.redemptions.reject', $redemption), [
            'admin_notes' => 'Stok rusak saat pengecekan.',
        ])
        ->assertRedirect(route('admin.redemptions.index'));

    $this->actingAs($admin)
        ->post(route('admin.redemptions.reject', $redemption), [
            'admin_notes' => 'Diproses ulang.',
        ]);

    expect($redemption->fresh()->status)->toBe(RedemptionStatus::Rejected)
        ->and($redemption->fresh()->admin_notes)->toBe('Stok rusak saat pengecekan.')
        ->and($user->fresh()->points)->toBe(2000)
        ->and($reward->fresh()->stock)->toBe(5);

    $refund = $user->pointTransactions()->where('type', PointTransactionType::Refund)->firstOrFail();
    expect($refund->amount)->toBe(1200)
        ->and($user->pointTransactions()->where('type', PointTransactionType::Refund)->count())->toBe(1);
});

test('a regular user cannot process redemptions', function () {
    $user = User::factory()->create(['points' => 0]);
    $redemption = Redemption::factory()->for($user)->create();

    $this->actingAs($user)
        ->post(route('admin.redemptions.approve', $redemption))
        ->assertForbidden();

    $this->actingAs($user)
        ->post(route('admin.redemptions.reject', $redemption))
        ->assertForbidden();

    expect($redemption->fresh()->status)->toBe(RedemptionStatus::Pending);
});
