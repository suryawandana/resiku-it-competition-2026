<?php

use App\Enums\DepositStatus;
use App\Enums\PointTransactionType;
use App\Models\User;
use App\Models\WasteCategory;
use App\Models\WasteDeposit;

test('a user can submit a waste deposit request', function () {
    $user = User::factory()->create(['points' => 0]);
    $category = WasteCategory::factory()->create(['points_per_unit' => 500]);

    $this->actingAs($user)
        ->post(route('deposits.store'), [
            'waste_category_id' => $category->id,
            'weight' => 3.5,
            'notes' => 'Botol sudah dicuci',
        ])
        ->assertRedirect(route('deposits.index'));

    $deposit = WasteDeposit::firstOrFail();

    expect($deposit->user_id)->toBe($user->id)
        ->and($deposit->waste_category_id)->toBe($category->id)
        ->and($deposit->status)->toBe(DepositStatus::Pending)
        ->and((float) $deposit->weight)->toBe(3.5)
        ->and($deposit->points_awarded)->toBe(0)
        ->and($user->fresh()->points)->toBe(0);
});

test('deposit submission validates the category and weight', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('deposits.store'), [
            'waste_category_id' => 9999,
            'weight' => 0,
        ])
        ->assertSessionHasErrors(['waste_category_id', 'weight']);

    expect(WasteDeposit::count())->toBe(0);
});

test('a user cannot view another users deposit', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $deposit = WasteDeposit::factory()->for($owner)->create();

    $this->actingAs($owner)->get(route('deposits.show', $deposit))->assertOk();
    $this->actingAs($otherUser)->get(route('deposits.show', $deposit))->assertForbidden();
});

test('an admin approving a deposit awards points based on the actual weight', function () {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->create(['points' => 100]);
    $category = WasteCategory::factory()->create(['points_per_unit' => 500]);
    $deposit = WasteDeposit::factory()->for($user)->for($category, 'wasteCategory')->create([
        'weight' => 2,
        'status' => DepositStatus::Pending,
    ]);

    $this->actingAs($admin)
        ->post(route('admin.deposits.approve', $deposit), [
            'weight' => 4.75,
            'admin_notes' => 'Sudah ditimbang ulang',
        ])
        ->assertRedirect(route('admin.deposits.show', $deposit));

    $deposit->refresh();

    expect($deposit->status)->toBe(DepositStatus::Approved)
        ->and((float) $deposit->weight)->toBe(4.75)
        ->and($deposit->points_awarded)->toBe(2375)
        ->and($deposit->reviewed_by)->toBe($admin->id)
        ->and($deposit->reviewed_at)->not->toBeNull();

    expect($user->fresh()->points)->toBe(2475);

    $transaction = $user->pointTransactions()->firstOrFail();
    expect($transaction->type)->toBe(PointTransactionType::Deposit)
        ->and($transaction->amount)->toBe(2375)
        ->and($transaction->balance_after)->toBe(2475)
        ->and($transaction->reference_id)->toBe($deposit->id);
});

test('approving an already processed deposit does not award points twice', function () {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->create(['points' => 0]);
    $category = WasteCategory::factory()->create(['points_per_unit' => 500]);
    $deposit = WasteDeposit::factory()->for($user)->for($category, 'wasteCategory')->create([
        'weight' => 2,
        'status' => DepositStatus::Approved,
        'points_awarded' => 1000,
    ]);

    $this->actingAs($admin)
        ->post(route('admin.deposits.approve', $deposit), ['weight' => 2])
        ->assertRedirect(route('admin.deposits.show', $deposit));

    expect($user->fresh()->points)->toBe(0)
        ->and($user->pointTransactions()->count())->toBe(0);
});

test('an admin can reject a pending deposit without awarding points', function () {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->create(['points' => 0]);
    $deposit = WasteDeposit::factory()->for($user)->create(['status' => DepositStatus::Pending]);

    $this->actingAs($admin)
        ->post(route('admin.deposits.reject', $deposit), [
            'admin_notes' => 'Sampah tidak sesuai kriteria.',
        ])
        ->assertRedirect(route('admin.deposits.show', $deposit));

    $deposit->refresh();

    expect($deposit->status)->toBe(DepositStatus::Rejected)
        ->and($deposit->admin_notes)->toBe('Sampah tidak sesuai kriteria.')
        ->and($deposit->reviewed_by)->toBe($admin->id)
        ->and($user->fresh()->points)->toBe(0);
});

test('a regular user cannot approve or reject deposits', function () {
    $user = User::factory()->create(['points' => 0]);
    $category = WasteCategory::factory()->create(['points_per_unit' => 500]);
    $deposit = WasteDeposit::factory()->for($user)->for($category, 'wasteCategory')->create();

    $this->actingAs($user)
        ->post(route('admin.deposits.approve', $deposit), ['weight' => 5])
        ->assertForbidden();

    $this->actingAs($user)
        ->post(route('admin.deposits.reject', $deposit))
        ->assertForbidden();

    expect($deposit->fresh()->status)->toBe(DepositStatus::Pending)
        ->and($user->fresh()->points)->toBe(0);
});

test('approving a deposit requires a valid weight', function () {
    $admin = User::factory()->admin()->create();
    $deposit = WasteDeposit::factory()->create(['status' => DepositStatus::Pending]);

    $this->actingAs($admin)
        ->post(route('admin.deposits.approve', $deposit), ['weight' => 0])
        ->assertSessionHasErrors('weight');

    expect($deposit->fresh()->status)->toBe(DepositStatus::Pending);
});
