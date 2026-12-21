<?php

use App\Enums\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('guests are redirected to login when accessing the dashboard', function () {
    $this->get(route('dashboard'))->assertRedirect(route('login'));
    $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
});

test('a new user can register', function () {
    $response = $this->post(route('register.store'), [
        'name' => 'Warga Baru',
        'email' => 'warga@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'phone' => '08123456789',
        'address' => 'Jl. Melati No. 1',
    ]);

    $response->assertRedirect(route('dashboard'));
    $this->assertAuthenticated();

    $user = User::where('email', 'warga@example.com')->firstOrFail();
    expect($user->role)->toBe(Role::User)
        ->and($user->points)->toBe(0)
        ->and(Hash::check('password123', $user->password))->toBeTrue();
});

test('registration requires a unique email and confirmed password', function () {
    User::factory()->create(['email' => 'existing@example.com']);

    $this->post(route('register.store'), [
        'name' => 'Warga Baru',
        'email' => 'existing@example.com',
        'password' => 'password123',
        'password_confirmation' => 'different',
    ])->assertSessionHasErrors(['email', 'password']);

    $this->assertGuest();
});

test('a user can login with valid credentials', function () {
    $user = User::factory()->create([
        'email' => 'user@example.com',
        'password' => 'secret-password',
    ]);

    $this->post(route('login.attempt'), [
        'email' => 'user@example.com',
        'password' => 'secret-password',
    ])->assertRedirect(route('dashboard'));

    $this->assertAuthenticatedAs($user);
});

test('a user cannot login with invalid credentials', function () {
    User::factory()->create([
        'email' => 'user@example.com',
        'password' => 'secret-password',
    ]);

    $this->post(route('login.attempt'), [
        'email' => 'user@example.com',
        'password' => 'wrong-password',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
});

test('dashboard redirects users based on their role', function () {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->create();

    $this->actingAs($admin)->get(route('dashboard'))->assertRedirect(route('admin.dashboard'));
    $this->actingAs($user)->get(route('dashboard'))->assertRedirect(route('user.dashboard'));
});

test('a user cannot access admin pages', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get(route('admin.dashboard'))->assertForbidden();
    $this->actingAs($user)->get(route('admin.deposits.index'))->assertForbidden();
    $this->actingAs($user)->get(route('admin.users.index'))->assertForbidden();
});

test('an admin can logout', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->post(route('logout'))->assertRedirect(route('home'));

    $this->assertGuest();
});
