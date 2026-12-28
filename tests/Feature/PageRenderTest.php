<?php

use App\Enums\DepositStatus;
use App\Models\Event;
use App\Models\Purchase;
use App\Models\Reward;
use App\Models\User;
use App\Models\WasteCategory;
use App\Models\WasteDeposit;
use Database\Seeders\DatabaseSeeder;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

test('all main pages render for a regular user', function () {
    $user = User::where('email', 'budi@resiku.id')->firstOrFail();
    $deposit = $user->wasteDeposits()->firstOrFail();
    $pendingDeposit = $user->wasteDeposits()->where('status', DepositStatus::Pending)->firstOrFail();
    $event = Event::query()->upcoming()->firstOrFail();
    $purchase = Purchase::factory()->for($user)->create();

    $urls = [
        route('home'),
        route('user.dashboard'),
        route('deposits.index'),
        route('deposits.create'),
        route('deposits.show', $deposit),
        route('deposits.show', $pendingDeposit),
        route('rewards.index'),
        route('redemptions.index'),
        route('purchases.index'),
        route('purchases.show', $purchase),
        route('events.index'),
        route('events.show', $event),
        route('points.index'),
        route('profile.edit'),
    ];

    foreach ($urls as $url) {
        $this->actingAs($user)->get($url)->assertOk();
    }
});

test('all main pages render for an administrator', function () {
    $admin = User::where('email', 'admin@resiku.id')->firstOrFail();
    $deposit = WasteDeposit::query()->where('status', DepositStatus::Pending)->firstOrFail();
    $processedDeposit = WasteDeposit::query()->where('status', DepositStatus::Approved)->firstOrFail();
    $category = WasteCategory::firstOrFail();
    $reward = Reward::firstOrFail();
    $event = Event::firstOrFail();
    $member = User::where('email', 'budi@resiku.id')->firstOrFail();

    $urls = [
        route('home'),
        route('admin.dashboard'),
        route('admin.deposits.index'),
        route('admin.deposits.index', ['status' => 'pending']),
        route('admin.deposits.index', ['status' => 'approved']),
        route('admin.deposits.index', ['status' => 'rejected']),
        route('admin.deposits.show', $deposit),
        route('admin.deposits.show', $processedDeposit),
        route('admin.categories.index'),
        route('admin.categories.create'),
        route('admin.categories.edit', $category),
        route('admin.rewards.index'),
        route('admin.rewards.create'),
        route('admin.rewards.edit', $reward),
        route('admin.redemptions.index'),
        route('admin.redemptions.index', ['status' => 'pending']),
        route('admin.purchases.index'),
        route('admin.purchases.index', ['status' => 'pending']),
        route('admin.purchases.index', ['status' => 'paid']),
        route('admin.purchases.index', ['status' => 'rejected']),
        route('admin.events.index'),
        route('admin.events.create'),
        route('admin.events.show', $event),
        route('admin.events.edit', $event),
        route('admin.users.index'),
        route('admin.users.create'),
        route('admin.users.edit', $member),
        route('profile.edit'),
    ];

    foreach ($urls as $url) {
        $this->actingAs($admin)->get($url)->assertOk();
    }
});

test('seeded accounts can login and reach their dashboard', function () {
    $this->post(route('login.attempt'), [
        'email' => 'budi@resiku.id',
        'password' => 'password',
    ])->assertRedirect(route('dashboard'));

    $this->get(route('dashboard'))->assertRedirect(route('user.dashboard'));
    $this->get(route('user.dashboard'))->assertOk();

    $this->post(route('logout'));

    $this->post(route('login.attempt'), [
        'email' => 'admin@resiku.id',
        'password' => 'password',
    ])->assertRedirect(route('dashboard'));

    $this->get(route('dashboard'))->assertRedirect(route('admin.dashboard'));
    $this->get(route('admin.dashboard'))->assertOk();
});
