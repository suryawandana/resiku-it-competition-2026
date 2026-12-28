<?php

namespace Database\Seeders;

use App\Enums\DepositStatus;
use App\Enums\EventRegistrationStatus;
use App\Enums\PaymentMethod;
use App\Enums\PointTransactionType;
use App\Enums\PurchaseStatus;
use App\Enums\RedemptionStatus;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\Reward;
use App\Models\User;
use App\Models\WasteCategory;
use App\Models\WasteDeposit;
use App\Services\PointService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;

class DemoActivitySeeder extends Seeder
{
    public function __construct(private readonly PointService $pointService) {}

    /**
     * Seed demo deposits, event registrations, redemptions, and purchases.
     */
    public function run(): void
    {
        $admin = User::where('email', 'admin@resiku.id')->firstOrFail();

        $users = [
            'budi' => User::where('email', 'budi@resiku.id')->firstOrFail(),
            'siti' => User::where('email', 'siti@resiku.id')->firstOrFail(),
            'andi' => User::where('email', 'andi@resiku.id')->firstOrFail(),
            'dewi' => User::where('email', 'dewi@resiku.id')->firstOrFail(),
            'rina' => User::where('email', 'rina@resiku.id')->firstOrFail(),
            'agus' => User::where('email', 'agus@resiku.id')->firstOrFail(),
        ];

        $categories = WasteCategory::all()->keyBy('name');
        $rewards = Reward::all()->keyBy('name');
        $events = Event::all()->keyBy('title');

        $this->seedDeposits($admin, $users, $categories);
        $this->seedEventRegistrations($admin, $users, $events);
        $this->seedRedemptions($admin, $users, $rewards);
        $this->seedPurchases($admin, $users, $rewards);
    }

    /**
     * @param  array<string, User>  $users
     * @param  Collection<string, WasteCategory>  $categories
     */
    private function seedDeposits(User $admin, array $users, Collection $categories): void
    {
        $this->seedDeposit($admin, $categories, $users['budi'], 'Plastik PET', 4.5, 14, DepositStatus::Approved, 'Botol sudah dicuci dan dipisahkan dari tutupnya.', 'Pemilahan sangat rapi.');
        $this->seedDeposit($admin, $categories, $users['budi'], 'Kertas & Kardus', 12, 9, DepositStatus::Approved, 'Kardus bekas paket belanja online.');
        $this->seedDeposit($admin, $categories, $users['budi'], 'Botol Kaca', 3, 4);

        $this->seedDeposit($admin, $categories, $users['siti'], 'Kertas & Kardus', 8, 12);
        $this->seedDeposit($admin, $categories, $users['siti'], 'Plastik PET', 3, 6, DepositStatus::Approved, 'Botol air mineral.');

        $this->seedDeposit($admin, $categories, $users['andi'], 'Minyak Jelantah', 6, 11, DepositStatus::Approved, 'Minyak disaring ke dalam jeriken 6 liter.');
        $this->seedDeposit($admin, $categories, $users['andi'], 'Kaleng & Logam', 4, 5);

        $this->seedDeposit($admin, $categories, $users['dewi'], 'Plastik PET', 2, 8);
        $this->seedDeposit($admin, $categories, $users['dewi'], 'Kertas & Kardus', 4, 3);

        $this->seedDeposit($admin, $categories, $users['rina'], 'Botol Kaca', 5, 7);
        $this->seedDeposit($admin, $categories, $users['rina'], 'Kaleng & Logam', 2, 2);

        $this->seedDeposit($admin, $categories, $users['agus'], 'Elektronik Kecil', 1.5, 6, DepositStatus::Approved, 'Charger dan kabel bekas.');
        $this->seedDeposit($admin, $categories, $users['agus'], 'Plastik PET', 1, 2, DepositStatus::Rejected, 'Botol plastik bercampur sisa makanan.', 'Sampah belum dipilah dan bercampur organik.');

        $this->seedDeposit($admin, $categories, $users['budi'], 'Plastik PET', 3.5, 1, DepositStatus::Pending, 'Botol deterjen dan botol minuman.');
        $this->seedDeposit($admin, $categories, $users['siti'], 'Kertas & Kardus', 2, 0, DepositStatus::Pending);
        $this->seedDeposit($admin, $categories, $users['dewi'], 'Sampah Organik', 5, 0, DepositStatus::Pending, 'Sisa sayur dan kulit buah dari dapur.');
    }

    /**
     * @param  Collection<string, WasteCategory>  $categories
     */
    private function seedDeposit(
        User $admin,
        Collection $categories,
        User $user,
        string $categoryName,
        float $weight,
        int $daysAgo,
        DepositStatus $status = DepositStatus::Approved,
        ?string $notes = null,
        ?string $adminNotes = null,
    ): WasteDeposit {
        $category = $categories[$categoryName];
        $points = $status === DepositStatus::Approved
            ? (int) floor($weight * $category->points_per_unit)
            : 0;
        $createdAt = now()->subDays($daysAgo);

        $deposit = WasteDeposit::create([
            'user_id' => $user->id,
            'waste_category_id' => $category->id,
            'weight' => $weight,
            'points_awarded' => $points,
            'status' => $status,
            'notes' => $notes,
            'admin_notes' => $adminNotes,
            'reviewed_by' => $status === DepositStatus::Pending ? null : $admin->id,
            'reviewed_at' => $status === DepositStatus::Pending ? null : $createdAt->copy()->addHours(3),
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ]);

        if ($points > 0) {
            $this->pointService->credit(
                $user,
                $points,
                PointTransactionType::Deposit,
                'Setor sampah '.$category->name.' '.$weight.' '.$category->unit,
                $deposit,
            );
        }

        return $deposit;
    }

    /**
     * @param  array<string, User>  $users
     * @param  Collection<string, Event>  $events
     */
    private function seedEventRegistrations(User $admin, array $users, Collection $events): void
    {
        $pastEvent = $events['Bersih-Bersih Sungai Cikapundung'];

        foreach (['budi', 'siti', 'andi', 'dewi'] as $key) {
            $registration = EventRegistration::create([
                'event_id' => $pastEvent->id,
                'user_id' => $users[$key]->id,
                'status' => EventRegistrationStatus::Attended,
                'points_awarded' => 250,
                'attended_at' => $pastEvent->starts_at,
                'attended_by' => $admin->id,
            ]);

            $this->pointService->credit(
                $users[$key],
                250,
                PointTransactionType::Event,
                'Hadir event '.$pastEvent->title,
                $registration,
            );
        }

        $upcomingRegistrations = [
            ['event' => 'Aksi Tanam 200 Pohon di Lahan Kritis', 'user' => 'budi'],
            ['event' => 'Aksi Tanam 200 Pohon di Lahan Kritis', 'user' => 'siti'],
            ['event' => 'Aksi Tanam 200 Pohon di Lahan Kritis', 'user' => 'rina'],
            ['event' => 'Workshop Daur Ulang Plastik Jadi Furnitur', 'user' => 'andi'],
            ['event' => 'Edukasi Kompos untuk Keluarga', 'user' => 'dewi'],
        ];

        foreach ($upcomingRegistrations as $registration) {
            EventRegistration::create([
                'event_id' => $events[$registration['event']]->id,
                'user_id' => $users[$registration['user']]->id,
                'status' => EventRegistrationStatus::Registered,
            ]);
        }
    }

    /**
     * @param  array<string, User>  $users
     * @param  Collection<string, Reward>  $rewards
     */
    private function seedRedemptions(User $admin, array $users, Collection $rewards): void
    {
        $this->seedRedemption($admin, $rewards, $users['budi'], 'Pot Bunga', 1, RedemptionStatus::Approved, 'Akan diambil hari Sabtu.', 'Sudah diambil di kantor bank sampah.');
        $this->seedRedemption($admin, $rewards, $users['siti'], 'Tas Plastik', 1, RedemptionStatus::Pending, 'Mohon dikabari jika sudah siap.');
        $this->seedRedemption($admin, $rewards, $users['andi'], 'Meja Plastik', 1, RedemptionStatus::Approved, null, 'Dijadwalkan pengiriman minggu depan.');
    }

    /**
     * @param  Collection<string, Reward>  $rewards
     */
    private function seedRedemption(
        User $admin,
        Collection $rewards,
        User $user,
        string $rewardName,
        int $quantity,
        RedemptionStatus $status,
        ?string $notes = null,
        ?string $adminNotes = null,
    ): void {
        $reward = $rewards[$rewardName]->fresh();
        $totalPoints = $reward->points_cost * $quantity;

        $redemption = $user->redemptions()->create([
            'reward_id' => $reward->id,
            'quantity' => $quantity,
            'total_points' => $totalPoints,
            'status' => $status,
            'notes' => $notes,
            'admin_notes' => $adminNotes,
            'processed_by' => $status === RedemptionStatus::Pending ? null : $admin->id,
            'processed_at' => $status === RedemptionStatus::Pending ? null : now(),
        ]);

        $this->pointService->debit(
            $user,
            $totalPoints,
            PointTransactionType::Redemption,
            'Penukaran '.$quantity.'x '.$reward->name,
            $redemption,
        );

        if ($status === RedemptionStatus::Approved) {
            $reward->decrement('stock', $quantity);
        }
    }

    /**
     * @param  array<string, User>  $users
     * @param  Collection<string, Reward>  $rewards
     */
    private function seedPurchases(User $admin, array $users, Collection $rewards): void
    {
        $this->seedPurchase($admin, $rewards, $users['andi'], 'Rak Buku', 1, PaymentMethod::BankTransfer, PurchaseStatus::Paid, 'Transfer dari rekening BCA.', 'Pembayaran terverifikasi.');
        $this->seedPurchase($admin, $rewards, $users['siti'], 'Pot Bunga', 2, PaymentMethod::Qris, PurchaseStatus::Pending, 'Akan dibayar sore ini.');
        $this->seedPurchase($admin, $rewards, $users['dewi'], 'Tempat Sampah Plastik', 1, PaymentMethod::BankTransfer, PurchaseStatus::Rejected, null, 'Dana masuk belum terdeteksi. Silakan konfirmasi ulang ke admin.');
    }

    /**
     * @param  Collection<string, Reward>  $rewards
     */
    private function seedPurchase(
        User $admin,
        Collection $rewards,
        User $user,
        string $rewardName,
        int $quantity,
        PaymentMethod $paymentMethod,
        PurchaseStatus $status,
        ?string $notes = null,
        ?string $adminNotes = null,
    ): void {
        $reward = $rewards[$rewardName]->fresh();

        $user->purchases()->create([
            'reward_id' => $reward->id,
            'quantity' => $quantity,
            'total_price' => $reward->price * $quantity,
            'payment_method' => $paymentMethod,
            'status' => $status,
            'notes' => $notes,
            'admin_notes' => $adminNotes,
            'processed_by' => $status === PurchaseStatus::Pending ? null : $admin->id,
            'processed_at' => $status === PurchaseStatus::Pending ? null : now(),
        ]);

        if ($status === PurchaseStatus::Paid) {
            $reward->decrement('stock', $quantity);
        }
    }
}
