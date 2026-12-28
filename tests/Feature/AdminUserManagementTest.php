<?php

use App\Enums\Role;
use App\Models\User;

test('an admin can create a new member account', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->post(route('admin.users.store'), [
        'name' => 'Warga Baru',
        'email' => 'warga@resiku.id',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'role' => 'user',
    ])->assertRedirect(route('admin.users.index'));

    $user = User::where('email', 'warga@resiku.id')->firstOrFail();
    expect($user->role)->toBe(Role::User)
        ->and($user->points)->toBe(0);
});

test('an admin can create another admin account', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->post(route('admin.users.store'), [
        'name' => 'Admin Kedua',
        'email' => 'admin2@resiku.id',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'role' => 'admin',
    ])->assertRedirect(route('admin.users.index'));

    $user = User::where('email', 'admin2@resiku.id')->firstOrFail();
    expect($user->role)->toBe(Role::Admin);
});

test('creating an account requires a unique email', function () {
    $admin = User::factory()->admin()->create();
    User::factory()->create(['email' => 'ada@resiku.id']);

    $this->actingAs($admin)->post(route('admin.users.store'), [
        'name' => 'Duplikat',
        'email' => 'ada@resiku.id',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'role' => 'user',
    ])->assertSessionHasErrors('email');

    expect(User::count())->toBe(2);
});

test('an admin can view the edit page for another account', function () {
    $admin = User::factory()->admin()->create();
    $member = User::factory()->create();

    $this->actingAs($admin)
        ->get(route('admin.users.edit', $member))
        ->assertOk()
        ->assertSee($member->email);
});

test('an admin can update the identity of another user', function () {
    $admin = User::factory()->admin()->create();
    $member = User::factory()->create(['email' => 'lama@resiku.id']);

    $this->actingAs($admin)
        ->put(route('admin.users.update', $member), [
            'name' => 'Identitas Baru',
            'email' => 'baru@resiku.id',
            'role' => 'admin',
            'phone' => '081277776666',
            'address' => 'Jl. Diperbarui No. 5',
        ])
        ->assertRedirect(route('admin.users.index'));

    $member->refresh();

    expect($member->name)->toBe('Identitas Baru')
        ->and($member->email)->toBe('baru@resiku.id')
        ->and($member->role)->toBe(Role::Admin)
        ->and($member->phone)->toBe('081277776666')
        ->and($member->address)->toBe('Jl. Diperbarui No. 5');
});

test('updating another user requires a unique email', function () {
    $admin = User::factory()->admin()->create();
    $member = User::factory()->create();
    User::factory()->create(['email' => 'terpakai@resiku.id']);

    $this->actingAs($admin)
        ->put(route('admin.users.update', $member), [
            'name' => $member->name,
            'email' => 'terpakai@resiku.id',
            'role' => 'user',
        ])
        ->assertSessionHasErrors('email');

    expect($member->fresh()->email)->not->toBe('terpakai@resiku.id');
});

test('the last admin cannot be demoted by another admin', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->put(route('admin.users.update', $admin), [
            'name' => $admin->name,
            'email' => $admin->email,
            'role' => 'user',
        ])
        ->assertSessionHasErrors('role');

    expect($admin->fresh()->role)->toBe(Role::Admin);
});

test('a regular user cannot edit or update other accounts', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();

    $this->actingAs($user)->get(route('admin.users.edit', $other))->assertForbidden();
    $this->actingAs($user)->put(route('admin.users.update', $other), [
        'name' => 'Hacked',
        'email' => $other->email,
        'role' => 'admin',
    ])->assertForbidden();

    expect($other->fresh()->name)->not->toBe('Hacked');
});

test('an admin can delete another account', function () {
    $admin = User::factory()->admin()->create();
    $member = User::factory()->create();

    $this->actingAs($admin)
        ->delete(route('admin.users.destroy', $member))
        ->assertRedirect(route('admin.users.index'));

    expect(User::find($member->id))->toBeNull();
});

test('an admin cannot delete their own account from the users page', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->delete(route('admin.users.destroy', $admin))
        ->assertRedirect(route('admin.users.index'))
        ->assertSessionHas('error');

    expect(User::find($admin->id))->not->toBeNull();
});

test('an admin can delete another admin account when more than one remains', function () {
    $admin = User::factory()->admin()->create();
    $otherAdmin = User::factory()->admin()->create();

    $this->actingAs($otherAdmin)
        ->delete(route('admin.users.destroy', $admin))
        ->assertRedirect(route('admin.users.index'));

    expect(User::find($admin->id))->toBeNull()
        ->and(User::where('role', Role::Admin)->count())->toBe(1);
});
