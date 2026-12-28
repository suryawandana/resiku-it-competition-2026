<?php

use App\Enums\Role;
use App\Models\User;
use App\Models\WasteCategory;
use App\Models\WasteDeposit;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('guests cannot access the profile settings page', function () {
    $this->get(route('profile.edit'))->assertRedirect(route('login'));
});

test('a user can update their profile information and email', function () {
    $user = User::factory()->create(['email' => 'lama@example.com']);

    $this->actingAs($user)
        ->put(route('profile.update'), [
            'name' => 'Nama Baru',
            'email' => 'baru@example.com',
            'timezone' => 'Asia/Jakarta',
            'phone' => '081299998888',
            'address' => 'Jl. Baru No. 10',
        ])
        ->assertRedirect(route('profile.edit'));

    $user->refresh();

    expect($user->name)->toBe('Nama Baru')
        ->and($user->email)->toBe('baru@example.com')
        ->and($user->timezone)->toBe('Asia/Makassar')
        ->and($user->phone)->toBe('081299998888')
        ->and($user->address)->toBe('Jl. Baru No. 10');
});

test('a user cannot change their email to one already used', function () {
    User::factory()->create(['email' => 'dipakai@example.com']);
    $user = User::factory()->create();

    $this->actingAs($user)
        ->put(route('profile.update'), [
            'name' => $user->name,
            'email' => 'dipakai@example.com',
        ])
        ->assertSessionHasErrors('email');

    expect($user->fresh()->email)->toBe($user->email);
});

test('a regular user cannot change their own role', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->put(route('profile.update'), [
            'name' => $user->name,
            'email' => $user->email,
            'role' => 'admin',
        ])
        ->assertSessionHasErrors('role');

    expect($user->fresh()->role)->toBe(Role::User);
});

test('an admin can change their own role when another admin exists', function () {
    $admin = User::factory()->admin()->create();
    User::factory()->admin()->create();

    $this->actingAs($admin)
        ->put(route('profile.update'), [
            'name' => $admin->name,
            'email' => $admin->email,
            'role' => 'user',
        ])
        ->assertRedirect(route('profile.edit'));

    expect($admin->fresh()->role)->toBe(Role::User);
});

test('the last admin cannot demote their own role', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->put(route('profile.update'), [
            'name' => $admin->name,
            'email' => $admin->email,
            'role' => 'user',
        ])
        ->assertSessionHasErrors('role');

    expect($admin->fresh()->role)->toBe(Role::Admin);
});

test('a user can upload a profile photo', function () {
    Storage::fake('uploads');
    $user = User::factory()->create();

    $this->actingAs($user)
        ->put(route('profile.update'), [
            'name' => $user->name,
            'email' => $user->email,
            'avatar' => UploadedFile::fake()->image('foto.jpg', 400, 400),
        ])
        ->assertRedirect(route('profile.edit'));

    $user->refresh();

    expect($user->avatar)->toStartWith('avatars/');
    Storage::disk('uploads')->assertExists($user->avatar);
});

test('uploading a new profile photo removes the previous one', function () {
    Storage::fake('uploads');
    $user = User::factory()->create(['avatar' => 'avatars/lama.jpg']);
    Storage::disk('uploads')->put('avatars/lama.jpg', 'x');

    $this->actingAs($user)
        ->put(route('profile.update'), [
            'name' => $user->name,
            'email' => $user->email,
            'avatar' => UploadedFile::fake()->image('baru.jpg', 400, 400),
        ])
        ->assertRedirect(route('profile.edit'));

    $user->refresh();

    Storage::disk('uploads')->assertMissing('avatars/lama.jpg');
    expect($user->avatar)->not->toBe('avatars/lama.jpg');
});

test('a user can delete their own account', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->delete(route('profile.destroy'))
        ->assertRedirect(route('home'));

    $this->assertGuest();
    expect(User::find($user->id))->toBeNull();
});

test('the last admin cannot delete their own account', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->delete(route('profile.destroy'))
        ->assertRedirect(route('profile.edit'))
        ->assertSessionHas('error');

    expect(User::find($admin->id))->not->toBeNull()
        ->and(User::where('role', Role::Admin)->count())->toBe(1);
});

test('displayed times follow the timezone set by the user', function () {
    $user = User::factory()->create(['timezone' => 'Asia/Jakarta']);
    $category = WasteCategory::factory()->create();
    $deposit = WasteDeposit::factory()
        ->for($user)
        ->for($category, 'wasteCategory')
        ->create(['created_at' => Carbon::parse('2026-12-28 12:00:00', 'Asia/Makassar')]);

    $this->actingAs($user)
        ->get(route('deposits.show', $deposit))
        ->assertOk()
        ->assertSee('28 Desember 2026 · 11:00');
});

test('the timezone is synced automatically from the browser when logging in', function () {
    $user = User::factory()->create(['timezone' => 'Asia/Makassar']);

    $this->post(route('login.attempt'), [
        'email' => $user->email,
        'password' => 'password',
        'timezone' => 'Asia/Jakarta',
    ])->assertRedirect(route('dashboard'));

    expect($user->fresh()->timezone)->toBe('Asia/Jakarta');
});

test('a timezone cookie from the device controls the displayed time', function () {
    $user = User::factory()->create(['timezone' => 'Asia/Makassar']);
    $category = WasteCategory::factory()->create();
    $deposit = WasteDeposit::factory()
        ->for($user)
        ->for($category, 'wasteCategory')
        ->create(['created_at' => Carbon::parse('2026-12-28 12:00:00', 'Asia/Makassar')]);

    $this->actingAs($user)
        ->withCookie('resiku_timezone', 'Asia/Jakarta')
        ->get(route('deposits.show', $deposit))
        ->assertOk()
        ->assertSee('28 Desember 2026 · 11:00');
});
