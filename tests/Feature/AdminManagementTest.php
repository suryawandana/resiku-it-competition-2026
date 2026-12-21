<?php

use App\Models\Event;
use App\Models\Reward;
use App\Models\User;
use App\Models\WasteCategory;
use App\Models\WasteDeposit;

test('an admin can create update and delete a waste category', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->post(route('admin.categories.store'), [
        'name' => 'Kardus Bekas',
        'icon' => 'fa-solid fa-box',
        'unit' => 'kg',
        'points_per_unit' => 350,
        'description' => 'Kardus kering.',
    ])->assertRedirect(route('admin.categories.index'));

    $category = WasteCategory::firstOrFail();
    expect($category->name)->toBe('Kardus Bekas')
        ->and($category->points_per_unit)->toBe(350);

    $this->actingAs($admin)->put(route('admin.categories.update', $category), [
        'name' => 'Kardus & Kertas',
        'icon' => 'fa-solid fa-box',
        'unit' => 'kg',
        'points_per_unit' => 300,
        'description' => 'Kardus dan kertas kering.',
    ])->assertRedirect(route('admin.categories.index'));

    expect($category->fresh()->name)->toBe('Kardus & Kertas')
        ->and($category->fresh()->points_per_unit)->toBe(300);

    $this->actingAs($admin)->delete(route('admin.categories.destroy', $category))
        ->assertRedirect(route('admin.categories.index'));

    expect(WasteCategory::count())->toBe(0);
});

test('a category with existing deposits cannot be deleted', function () {
    $admin = User::factory()->admin()->create();
    $category = WasteCategory::factory()->create();
    WasteDeposit::factory()->for($category, 'wasteCategory')->create();

    $this->actingAs($admin)->delete(route('admin.categories.destroy', $category))
        ->assertRedirect(route('admin.categories.index'))
        ->assertSessionHas('error');

    expect(WasteCategory::count())->toBe(1);
});

test('a category requires valid input', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->post(route('admin.categories.store'), [
        'name' => '',
        'icon' => '',
        'unit' => '',
        'points_per_unit' => 0,
    ])->assertSessionHasErrors(['name', 'icon', 'unit', 'points_per_unit']);

    expect(WasteCategory::count())->toBe(0);
});

test('icon fields must use valid Font Awesome classes', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->post(route('admin.categories.store'), [
        'name' => 'Kardus Bekas',
        'icon' => '📦',
        'unit' => 'kg',
        'points_per_unit' => 350,
    ])->assertSessionHasErrors('icon');

    expect(WasteCategory::count())->toBe(0);
});

test('an admin can manage the reward catalog', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->post(route('admin.rewards.store'), [
        'name' => 'Kursi Palet',
        'category' => 'Furnitur',
        'icon' => 'fa-solid fa-chair',
        'description' => 'Kursi dari kayu palet bekas.',
        'points_cost' => 2500,
        'price' => 35000,
        'stock' => 4,
        'is_active' => '1',
    ])->assertRedirect(route('admin.rewards.index'));

    $reward = Reward::firstOrFail();
    expect($reward->name)->toBe('Kursi Palet')
        ->and($reward->price)->toBe(35000)
        ->and($reward->is_active)->toBeTrue();

    $this->actingAs($admin)->put(route('admin.rewards.update', $reward), [
        'name' => 'Kursi Palet Premium',
        'category' => 'Furnitur',
        'icon' => 'fa-solid fa-chair',
        'description' => 'Kursi dari kayu palet bekas.',
        'points_cost' => 3000,
        'price' => 40000,
        'stock' => 6,
        'is_active' => '0',
    ])->assertRedirect(route('admin.rewards.index'));

    expect($reward->fresh()->name)->toBe('Kursi Palet Premium')
        ->and($reward->fresh()->points_cost)->toBe(3000)
        ->and($reward->fresh()->is_active)->toBeFalse();

    $this->actingAs($admin)->delete(route('admin.rewards.destroy', $reward))
        ->assertRedirect(route('admin.rewards.index'));

    expect(Reward::count())->toBe(0);
});

test('an admin can create update and delete an event', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->post(route('admin.events.store'), [
        'title' => 'Aksi Tanam Pohon',
        'icon' => 'fa-solid fa-tree',
        'description' => 'Menanam bibit pohon di lahan kritis.',
        'location' => 'Lahan Konservasi Sukamaju',
        'starts_at' => now()->addDays(5)->format('Y-m-d\TH:i'),
        'quota' => 30,
        'points_reward' => 200,
        'is_active' => '1',
    ])->assertRedirect(route('admin.events.index'));

    $event = Event::firstOrFail();
    expect($event->title)->toBe('Aksi Tanam Pohon')
        ->and($event->created_by)->toBe($admin->id)
        ->and($event->quota)->toBe(30);

    $this->actingAs($admin)->put(route('admin.events.update', $event), [
        'title' => 'Aksi Tanam 200 Pohon',
        'icon' => 'fa-solid fa-tree',
        'description' => 'Menanam 200 bibit pohon di lahan kritis.',
        'location' => 'Lahan Konservasi Sukamaju',
        'starts_at' => now()->addDays(6)->format('Y-m-d\TH:i'),
        'quota' => 50,
        'points_reward' => 300,
        'is_active' => '1',
    ])->assertRedirect(route('admin.events.index'));

    expect($event->fresh()->title)->toBe('Aksi Tanam 200 Pohon')
        ->and($event->fresh()->points_reward)->toBe(300)
        ->and($event->fresh()->quota)->toBe(50);

    $this->actingAs($admin)->delete(route('admin.events.destroy', $event))
        ->assertRedirect(route('admin.events.index'));

    expect(Event::count())->toBe(0);
});

test('the public homepage shows bank sampah information', function () {
    $categories = WasteCategory::factory()->count(2)->create();
    $rewards = Reward::factory()->count(2)->create(['is_active' => true, 'stock' => 5]);
    $event = Event::factory()->create(['starts_at' => now()->addDays(4), 'is_active' => true]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Resiku')
        ->assertSee($categories->first()->name)
        ->assertSee($rewards->first()->name)
        ->assertSee($event->title);
});
