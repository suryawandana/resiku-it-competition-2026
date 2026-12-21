<?php

use App\Enums\PaymentMethod;
use App\Enums\PurchaseStatus;
use App\Models\Purchase;
use App\Models\Reward;
use App\Models\User;

test('a user can buy a product with money through an order', function () {
    $user = User::factory()->create(['points' => 500]);
    $reward = Reward::factory()->create(['points_cost' => 2500, 'price' => 25000, 'stock' => 4]);

    $this->actingAs($user)
        ->post(route('purchases.store'), [
            'reward_id' => $reward->id,
            'quantity' => 2,
            'payment_method' => PaymentMethod::BankTransfer->value,
            'notes' => 'Ambil Sabtu sore',
        ])
        ->assertRedirect();

    $purchase = Purchase::firstOrFail();

    expect($purchase->user_id)->toBe($user->id)
        ->and($purchase->reward_id)->toBe($reward->id)
        ->and($purchase->quantity)->toBe(2)
        ->and($purchase->total_price)->toBe(50000)
        ->and($purchase->payment_method)->toBe(PaymentMethod::BankTransfer)
        ->and($purchase->status)->toBe(PurchaseStatus::Pending)
        ->and($purchase->notes)->toBe('Ambil Sabtu sore')
        ->and($reward->fresh()->stock)->toBe(4)
        ->and($user->fresh()->points)->toBe(500);
});

test('a user can choose qris or cash on pickup as payment method', function (PaymentMethod $method) {
    $user = User::factory()->create();
    $reward = Reward::factory()->create(['price' => 20000, 'stock' => 3]);

    $this->actingAs($user)
        ->post(route('purchases.store'), [
            'reward_id' => $reward->id,
            'quantity' => 1,
            'payment_method' => $method->value,
        ])
        ->assertRedirect();

    expect(Purchase::firstOrFail()->payment_method)->toBe($method);
})->with([
    'qris' => [PaymentMethod::Qris],
    'cash on pickup' => [PaymentMethod::CashOnPickup],
]);

test('purchase validation rejects invalid payment methods and quantities', function () {
    $user = User::factory()->create();
    $reward = Reward::factory()->create(['price' => 20000, 'stock' => 3]);

    $this->actingAs($user)
        ->post(route('purchases.store'), [
            'reward_id' => $reward->id,
            'quantity' => 0,
            'payment_method' => 'bitcoin',
        ])
        ->assertSessionHasErrors(['quantity', 'payment_method']);

    expect(Purchase::count())->toBe(0);
});

test('a user cannot buy an inactive product', function () {
    $user = User::factory()->create();
    $reward = Reward::factory()->create(['price' => 20000, 'stock' => 3, 'is_active' => false]);

    $this->actingAs($user)
        ->post(route('purchases.store'), [
            'reward_id' => $reward->id,
            'quantity' => 1,
            'payment_method' => PaymentMethod::Qris->value,
        ])
        ->assertSessionHasErrors('reward_id');

    expect(Purchase::count())->toBe(0);
});

test('a user cannot order more than the available stock', function () {
    $user = User::factory()->create();
    $reward = Reward::factory()->create(['price' => 20000, 'stock' => 2]);

    $this->actingAs($user)
        ->post(route('purchases.store'), [
            'reward_id' => $reward->id,
            'quantity' => 3,
            'payment_method' => PaymentMethod::BankTransfer->value,
        ])
        ->assertSessionHasErrors('quantity');

    expect(Purchase::count())->toBe(0);
});

test('a user cannot view another users purchase', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $purchase = Purchase::factory()->for($owner)->create();

    $this->actingAs($owner)->get(route('purchases.show', $purchase))->assertOk();
    $this->actingAs($otherUser)->get(route('purchases.show', $purchase))->assertForbidden();
});

test('an admin confirming payment marks the order paid and decreases stock once', function () {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->create(['points' => 0]);
    $reward = Reward::factory()->create(['price' => 30000, 'stock' => 5]);
    $purchase = Purchase::factory()->for($user)->for($reward)->create([
        'quantity' => 2,
        'total_price' => 60000,
        'status' => PurchaseStatus::Pending,
    ]);

    $this->actingAs($admin)
        ->post(route('admin.purchases.approve', $purchase))
        ->assertRedirect(route('admin.purchases.index'));

    $this->actingAs($admin)
        ->post(route('admin.purchases.approve', $purchase))
        ->assertRedirect(route('admin.purchases.index'));

    $purchase->refresh();

    expect($purchase->status)->toBe(PurchaseStatus::Paid)
        ->and($purchase->processed_by)->toBe($admin->id)
        ->and($purchase->processed_at)->not->toBeNull()
        ->and($reward->fresh()->stock)->toBe(3)
        ->and($user->fresh()->points)->toBe(0);
});

test('an admin cannot confirm a purchase when stock is no longer sufficient', function () {
    $admin = User::factory()->admin()->create();
    $reward = Reward::factory()->create(['price' => 30000, 'stock' => 4]);
    $purchase = Purchase::factory()->for($reward)->create([
        'quantity' => 3,
        'total_price' => 90000,
        'status' => PurchaseStatus::Pending,
    ]);

    $reward->update(['stock' => 1]);

    $this->actingAs($admin)
        ->post(route('admin.purchases.approve', $purchase))
        ->assertSessionHasErrors('purchase');

    expect($purchase->fresh()->status)->toBe(PurchaseStatus::Pending)
        ->and($reward->fresh()->stock)->toBe(1);
});

test('an admin can reject a purchase without changing stock', function () {
    $admin = User::factory()->admin()->create();
    $reward = Reward::factory()->create(['price' => 30000, 'stock' => 4]);
    $purchase = Purchase::factory()->for($reward)->create([
        'quantity' => 1,
        'total_price' => 30000,
        'status' => PurchaseStatus::Pending,
    ]);

    $this->actingAs($admin)
        ->post(route('admin.purchases.reject', $purchase), [
            'admin_notes' => 'Dana belum masuk.',
        ])
        ->assertRedirect(route('admin.purchases.index'));

    $purchase->refresh();

    expect($purchase->status)->toBe(PurchaseStatus::Rejected)
        ->and($purchase->admin_notes)->toBe('Dana belum masuk.')
        ->and($purchase->processed_by)->toBe($admin->id)
        ->and($reward->fresh()->stock)->toBe(4);
});

test('a regular user cannot confirm or reject purchases', function () {
    $user = User::factory()->create();
    $purchase = Purchase::factory()->for($user)->create();

    $this->actingAs($user)->post(route('admin.purchases.approve', $purchase))->assertForbidden();
    $this->actingAs($user)->post(route('admin.purchases.reject', $purchase))->assertForbidden();

    expect($purchase->fresh()->status)->toBe(PurchaseStatus::Pending);
});
