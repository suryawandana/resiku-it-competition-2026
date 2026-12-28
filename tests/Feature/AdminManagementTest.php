<?php

use App\Models\Event;
use App\Models\Reward;
use App\Models\User;
use App\Models\WasteCategory;
use App\Models\WasteDeposit;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('an admin can create update and delete a waste category', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->post(route('admin.categories.store'), [
        'name' => 'Kardus Bekas',
        'icon' => 'box-open',
        'unit' => 'kg',
        'points_per_unit' => 350,
        'description' => 'Kardus kering.',
    ])->assertRedirect(route('admin.categories.index'));

    $category = WasteCategory::firstOrFail();
    expect($category->name)->toBe('Kardus Bekas')
        ->and($category->points_per_unit)->toBe(350);

    $this->actingAs($admin)->put(route('admin.categories.update', $category), [
        'name' => 'Kardus & Kertas',
        'icon' => 'box-open',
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

test('category icon must be one of the available local icons', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->post(route('admin.categories.store'), [
        'name' => 'Kardus Bekas',
        'icon' => 'tidak-ada',
        'unit' => 'kg',
        'points_per_unit' => 350,
    ])->assertSessionHasErrors('icon');

    expect(WasteCategory::count())->toBe(0);
});

test('an admin can manage the reward catalog with an uploaded image', function () {
    Storage::fake('uploads');
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->post(route('admin.rewards.store'), [
        'name' => 'Kursi Palet',
        'category' => 'Furnitur',
        'image' => UploadedFile::fake()->image('kursi-palet.jpg', 800, 600),
        'description' => 'Kursi dari kayu palet bekas.',
        'points_cost' => 2500,
        'price' => 35000,
        'stock' => 4,
        'is_active' => '1',
    ])->assertRedirect(route('admin.rewards.index'));

    $reward = Reward::firstOrFail();
    $originalImage = $reward->image;

    expect($reward->name)->toBe('Kursi Palet')
        ->and($reward->price)->toBe(35000)
        ->and($reward->is_active)->toBeTrue()
        ->and($originalImage)->toStartWith('rewards/');
    Storage::disk('uploads')->assertExists($originalImage);

    $this->actingAs($admin)->put(route('admin.rewards.update', $reward), [
        'name' => 'Kursi Palet Premium',
        'category' => 'Furnitur',
        'image' => UploadedFile::fake()->image('kursi-baru.jpg', 800, 600),
        'description' => 'Kursi dari kayu palet bekas.',
        'points_cost' => 3000,
        'price' => 40000,
        'stock' => 6,
        'is_active' => '0',
    ])->assertRedirect(route('admin.rewards.index'));

    $reward->refresh();

    expect($reward->name)->toBe('Kursi Palet Premium')
        ->and($reward->points_cost)->toBe(3000)
        ->and($reward->is_active)->toBeFalse()
        ->and($reward->image)->not->toBe($originalImage);
    Storage::disk('uploads')->assertMissing($originalImage);
    Storage::disk('uploads')->assertExists($reward->image);

    $updatedImage = $reward->image;

    $this->actingAs($admin)->delete(route('admin.rewards.destroy', $reward))
        ->assertRedirect(route('admin.rewards.index'));

    expect(Reward::count())->toBe(0);
    Storage::disk('uploads')->assertMissing($updatedImage);
});

test('reward and event image uploads are required and must be valid images', function () {
    Storage::fake('uploads');
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->post(route('admin.rewards.store'), [
        'name' => 'Kursi Palet',
        'category' => 'Furnitur',
        'description' => 'Kursi dari kayu palet bekas.',
        'points_cost' => 2500,
        'price' => 35000,
        'stock' => 4,
        'is_active' => '1',
    ])->assertSessionHasErrors('image');

    $this->actingAs($admin)->post(route('admin.rewards.store'), [
        'name' => 'Kursi Palet',
        'category' => 'Furnitur',
        'image' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
        'description' => 'Kursi dari kayu palet bekas.',
        'points_cost' => 2500,
        'price' => 35000,
        'stock' => 4,
        'is_active' => '1',
    ])->assertSessionHasErrors('image');

    $this->actingAs($admin)->post(route('admin.events.store'), [
        'title' => 'Aksi Tanam Pohon',
        'description' => 'Menanam bibit pohon di lahan kritis.',
        'location' => 'Lahan Konservasi Sukamaju',
        'starts_at' => now()->addDays(5)->format('Y-m-d\TH:i'),
        'quota' => 30,
        'points_reward' => 200,
        'is_active' => '1',
    ])->assertSessionHasErrors('image');

    expect(Reward::count())->toBe(0)
        ->and(Event::count())->toBe(0);
});

test('an admin can create update and delete an event with an uploaded image', function () {
    Storage::fake('uploads');
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->post(route('admin.events.store'), [
        'title' => 'Aksi Tanam Pohon',
        'image' => UploadedFile::fake()->image('tanam-pohon.jpg', 960, 600),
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
        ->and($event->quota)->toBe(30)
        ->and($event->image)->toStartWith('events/');
    Storage::disk('uploads')->assertExists($event->image);

    $originalImage = $event->image;

    $this->actingAs($admin)->put(route('admin.events.update', $event), [
        'title' => 'Aksi Tanam 200 Pohon',
        'image' => UploadedFile::fake()->image('tanam-baru.jpg', 960, 600),
        'description' => 'Menanam 200 bibit pohon di lahan kritis.',
        'location' => 'Lahan Konservasi Sukamaju',
        'starts_at' => now()->addDays(6)->format('Y-m-d\TH:i'),
        'quota' => 50,
        'points_reward' => 300,
        'is_active' => '1',
    ])->assertRedirect(route('admin.events.index'));

    $event->refresh();

    expect($event->title)->toBe('Aksi Tanam 200 Pohon')
        ->and($event->points_reward)->toBe(300)
        ->and($event->quota)->toBe(50)
        ->and($event->image)->not->toBe($originalImage);
    Storage::disk('uploads')->assertMissing($originalImage);
    Storage::disk('uploads')->assertExists($event->image);

    $updatedImage = $event->image;

    $this->actingAs($admin)->delete(route('admin.events.destroy', $event))
        ->assertRedirect(route('admin.events.index'));

    expect(Event::count())->toBe(0);
    Storage::disk('uploads')->assertMissing($updatedImage);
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
        ->assertSee($event->title)
        ->assertSee('Ilustrasi Alur Poin')
        ->assertDontSee('Saldo Poin Anda');
});

test('the homepage shows the personal point balance only to logged-in users', function () {
    $user = User::factory()->create(['points' => 4321]);

    $this->get(route('home'))
        ->assertOk()
        ->assertDontSee('Saldo Poin Anda');

    $this->actingAs($user)->get(route('home'))
        ->assertOk()
        ->assertSee('Saldo Poin Anda')
        ->assertSee('4.321');
});

test('event times are converted from the admin timezone to the app timezone', function () {
    Storage::fake('uploads');
    $admin = User::factory()->admin()->create(['timezone' => 'Asia/Jakarta']);

    $this->actingAs($admin)->post(route('admin.events.store'), [
        'title' => 'Event Zona Waktu',
        'image' => UploadedFile::fake()->image('event.jpg', 960, 600),
        'description' => 'Menguji konversi zona waktu.',
        'location' => 'Kampus',
        'starts_at' => '2027-01-10T08:00',
        'quota' => 20,
        'points_reward' => 100,
        'is_active' => '1',
    ])->assertRedirect(route('admin.events.index'));

    $event = Event::where('title', 'Event Zona Waktu')->firstOrFail();

    expect($event->starts_at->timezone('Asia/Makassar')->format('Y-m-d H:i'))->toBe('2027-01-10 09:00');
});
