<?php

use App\Enums\EventRegistrationStatus;
use App\Enums\PointTransactionType;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\User;

test('a user can register for an upcoming event', function () {
    $user = User::factory()->create();
    $event = Event::factory()->create(['starts_at' => now()->addDays(3), 'quota' => 10]);

    $this->actingAs($user)
        ->post(route('events.register', $event))
        ->assertRedirect(route('events.show', $event));

    $registration = EventRegistration::firstOrFail();

    expect($registration->event_id)->toBe($event->id)
        ->and($registration->user_id)->toBe($user->id)
        ->and($registration->status)->toBe(EventRegistrationStatus::Registered);
});

test('a user cannot register for the same event twice', function () {
    $user = User::factory()->create();
    $event = Event::factory()->create(['starts_at' => now()->addDays(3)]);
    EventRegistration::factory()->for($event)->for($user)->create();

    $this->actingAs($user)
        ->post(route('events.register', $event))
        ->assertSessionHasErrors('event');

    expect(EventRegistration::count())->toBe(1);
});

test('a user can cancel and re-register for an event', function () {
    $user = User::factory()->create();
    $event = Event::factory()->create(['starts_at' => now()->addDays(3)]);
    $registration = EventRegistration::factory()->for($event)->for($user)->create();

    $this->actingAs($user)
        ->delete(route('events.cancel', $event))
        ->assertRedirect(route('events.show', $event));

    expect($registration->fresh()->status)->toBe(EventRegistrationStatus::Cancelled);

    $this->actingAs($user)
        ->post(route('events.register', $event))
        ->assertRedirect(route('events.show', $event));

    expect($registration->fresh()->status)->toBe(EventRegistrationStatus::Registered)
        ->and(EventRegistration::count())->toBe(1);
});

test('registration is blocked when the event quota is full', function () {
    $event = Event::factory()->create(['starts_at' => now()->addDays(3), 'quota' => 1]);
    EventRegistration::factory()->for($event)->for(User::factory())->create();

    $this->actingAs(User::factory()->create())
        ->post(route('events.register', $event))
        ->assertSessionHasErrors('event');

    expect(EventRegistration::count())->toBe(1);
});

test('registration is blocked for past or inactive events', function () {
    $user = User::factory()->create();
    $pastEvent = Event::factory()->past()->create();
    $inactiveEvent = Event::factory()->create(['starts_at' => now()->addDays(2), 'is_active' => false]);

    $this->actingAs($user)->post(route('events.register', $pastEvent))->assertSessionHasErrors('event');
    $this->actingAs($user)->post(route('events.register', $inactiveEvent))->assertSessionHasErrors('event');

    expect(EventRegistration::count())->toBe(0);
});

test('an admin can mark a participant as attended and award points once', function () {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->create(['points' => 50]);
    $event = Event::factory()->create(['points_reward' => 300]);
    $registration = EventRegistration::factory()->for($event)->for($user)->create();

    $this->actingAs($admin)
        ->post(route('admin.events.participants.attend', [$event, $registration]))
        ->assertRedirect(route('admin.events.show', $event));

    $this->actingAs($admin)
        ->post(route('admin.events.participants.attend', [$event, $registration]))
        ->assertRedirect(route('admin.events.show', $event));

    $registration->refresh();

    expect($registration->status)->toBe(EventRegistrationStatus::Attended)
        ->and($registration->points_awarded)->toBe(300)
        ->and($registration->attended_at)->not->toBeNull()
        ->and($user->fresh()->points)->toBe(350)
        ->and($user->pointTransactions()->where('type', PointTransactionType::Event)->count())->toBe(1);
});

test('a cancelled participant cannot be marked as attended', function () {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->create(['points' => 0]);
    $event = Event::factory()->create(['points_reward' => 300]);
    $registration = EventRegistration::factory()->for($event)->for($user)->create([
        'status' => EventRegistrationStatus::Cancelled,
    ]);

    $this->actingAs($admin)
        ->post(route('admin.events.participants.attend', [$event, $registration]))
        ->assertRedirect(route('admin.events.show', $event));

    expect($registration->fresh()->status)->toBe(EventRegistrationStatus::Cancelled)
        ->and($user->fresh()->points)->toBe(0);
});

test('a registration cannot be marked attended through a different event', function () {
    $admin = User::factory()->admin()->create();
    $event = Event::factory()->create();
    $otherEvent = Event::factory()->create();
    $registration = EventRegistration::factory()->for($otherEvent)->create();

    $this->actingAs($admin)
        ->post(route('admin.events.participants.attend', [$event, $registration]))
        ->assertNotFound();
});

test('a regular user cannot mark event attendance', function () {
    $user = User::factory()->create();
    $event = Event::factory()->create(['points_reward' => 300]);
    $registration = EventRegistration::factory()->for($event)->for($user)->create();

    $this->actingAs($user)
        ->post(route('admin.events.participants.attend', [$event, $registration]))
        ->assertForbidden();

    expect($user->fresh()->points)->toBe(0)
        ->and($registration->fresh()->status)->toBe(EventRegistrationStatus::Registered);
});
