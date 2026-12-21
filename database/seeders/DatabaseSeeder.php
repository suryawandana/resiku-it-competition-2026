<?php

namespace Database\Seeders;

use App\Enums\DepositStatus;
use App\Enums\EventRegistrationStatus;
use App\Enums\PaymentMethod;
use App\Enums\PointTransactionType;
use App\Enums\PurchaseStatus;
use App\Enums\RedemptionStatus;
use App\Enums\Role;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\Reward;
use App\Models\User;
use App\Models\WasteCategory;
use App\Models\WasteDeposit;
use App\Services\PointService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $pointService = app(PointService::class);

        $admin = User::create([
            'name' => 'Admin Resiku',
            'email' => 'admin@resiku.id',
            'password' => 'password',
            'role' => Role::Admin,
            'phone' => '081200000001',
            'address' => 'Kantor Bank Sampah Resiku, Jl. Melati No. 12, Bandung',
        ]);

        $users = [
            'budi' => User::create(['name' => 'Budi Santoso', 'email' => 'budi@resiku.id', 'password' => 'password', 'role' => Role::User, 'phone' => '081234567801', 'address' => 'Jl. Anggrek No. 8, Bandung']),
            'siti' => User::create(['name' => 'Siti Rahma', 'email' => 'siti@resiku.id', 'password' => 'password', 'role' => Role::User, 'phone' => '081234567802', 'address' => 'Jl. Kenanga No. 3, Bandung']),
            'andi' => User::create(['name' => 'Andi Pratama', 'email' => 'andi@resiku.id', 'password' => 'password', 'role' => Role::User, 'phone' => '081234567803', 'address' => 'Jl. Mawar No. 21, Bandung']),
            'dewi' => User::create(['name' => 'Dewi Lestari', 'email' => 'dewi@resiku.id', 'password' => 'password', 'role' => Role::User, 'phone' => '081234567804', 'address' => 'Jl. Flamboyan No. 14, Bandung']),
            'rina' => User::create(['name' => 'Rina Wijaya', 'email' => 'rina@resiku.id', 'password' => 'password', 'role' => Role::User, 'phone' => '081234567805', 'address' => 'Jl. Cempaka No. 7, Bandung']),
            'agus' => User::create(['name' => 'Agus Saputra', 'email' => 'agus@resiku.id', 'password' => 'password', 'role' => Role::User, 'phone' => '081234567806', 'address' => 'Jl. Dahlia No. 9, Bandung']),
        ];

        $categories = collect([
            ['name' => 'Plastik PET', 'icon' => 'fa-solid fa-bottle-water', 'unit' => 'kg', 'points_per_unit' => 500, 'description' => 'Botol plastik bening, bersih, dan tanpa tutup.'],
            ['name' => 'Kertas & Kardus', 'icon' => 'fa-solid fa-box-open', 'unit' => 'kg', 'points_per_unit' => 300, 'description' => 'Kertas bekas, koran, dan kardus yang kering dan tidak berminyak.'],
            ['name' => 'Botol Kaca', 'icon' => 'fa-solid fa-wine-bottle', 'unit' => 'kg', 'points_per_unit' => 400, 'description' => 'Botol kaca utuh atau pecahan kaca yang sudah dibersihkan.'],
            ['name' => 'Kaleng & Logam', 'icon' => 'fa-solid fa-jar', 'unit' => 'kg', 'points_per_unit' => 800, 'description' => 'Kaleng minuman, kaleng susu, dan potongan logam rumah tangga.'],
            ['name' => 'Sampah Organik', 'icon' => 'fa-solid fa-leaf', 'unit' => 'kg', 'points_per_unit' => 150, 'description' => 'Sisa sayur, buah, dan sampah dapur yang dapat diolah menjadi kompos.'],
            ['name' => 'Minyak Jelantah', 'icon' => 'fa-solid fa-oil-can', 'unit' => 'liter', 'points_per_unit' => 1000, 'description' => 'Minyak goreng bekas yang disaring dan disimpan dalam jeriken.'],
            ['name' => 'Elektronik Kecil', 'icon' => 'fa-solid fa-plug', 'unit' => 'kg', 'points_per_unit' => 1200, 'description' => 'Charger, kabel, dan perangkat elektronik kecil yang sudah rusak.'],
        ])->map(fn (array $category) => WasteCategory::create($category))->keyBy('name');

        $rewards = collect([
            ['name' => 'Pot Bunga Ban Bekas', 'category' => 'Dekorasi', 'icon' => 'fa-solid fa-seedling', 'points_cost' => 1200, 'price' => 25000, 'stock' => 20, 'description' => 'Pot bunga unik dari ban bekas yang dilapisi cat ramah lingkungan.'],
            ['name' => 'Tas Anyaman Plastik', 'category' => 'Aksesoris', 'icon' => 'fa-solid fa-bag-shopping', 'points_cost' => 1800, 'price' => 45000, 'stock' => 15, 'description' => 'Tas tangan hasil anyaman kemasan plastik daur ulang yang kuat dan stylish.'],
            ['name' => 'Lampu Hias Botol Kaca', 'category' => 'Dekorasi', 'icon' => 'fa-solid fa-lightbulb', 'points_cost' => 2200, 'price' => 65000, 'stock' => 10, 'description' => 'Lampu tidur dari botol kaca bekas dengan lampu LED hemat energi.'],
            ['name' => 'Kursi Anyaman Ban Bekas', 'category' => 'Furnitur', 'icon' => 'fa-solid fa-chair', 'points_cost' => 2500, 'price' => 85000, 'stock' => 8, 'description' => 'Kursi santai kokoh dengan dudukan anyaman dari ban luar bekas.'],
            ['name' => 'Rak Buku Kayu Palet', 'category' => 'Furnitur', 'icon' => 'fa-solid fa-book', 'points_cost' => 3200, 'price' => 110000, 'stock' => 6, 'description' => 'Rak buku minimalis dari kayu palet bekas yang dipoles halus.'],
            ['name' => 'Meja Kopi Kayu Palet', 'category' => 'Furnitur', 'icon' => 'fa-solid fa-table', 'points_cost' => 4000, 'price' => 140000, 'stock' => 5, 'description' => 'Meja kopi bergaya industrial dari kayu palet bekas berkualitas.'],
            ['name' => 'Tempat Sampah Pilah 3 Warna', 'category' => 'Kebutuhan Rumah', 'icon' => 'fa-solid fa-trash-can', 'points_cost' => 900, 'price' => 20000, 'stock' => 25, 'description' => 'Tempat sampah terpilah dari ember plastik daur ulang untuk rumah tangga.'],
        ])->map(fn (array $reward) => Reward::create($reward))->keyBy('name');

        $events = collect([
            [
                'title' => 'Bersih-Bersih Sungai Cikapundung',
                'icon' => 'fa-solid fa-water',
                'description' => 'Aksi gotong royong membersihkan sampah plastik dan sedimen di bantaran Sungai Cikapundung. Peserta akan dibekali sarung tangan, karung, dan konsumsi ringan. Gunakan pakaian yang nyaman dan alas kaki tertutup.',
                'location' => 'Bantaran Sungai Cikapundung, Bandung',
                'starts_at' => now()->subDays(10)->setTime(7, 30),
                'quota' => 40,
                'points_reward' => 250,
                'is_active' => true,
            ],
            [
                'title' => 'Aksi Tanam 200 Pohon di Lahan Kritis',
                'icon' => 'fa-solid fa-tree',
                'description' => 'Bersama komunitas penghijauan, kita akan menanam 200 bibit pohon keras dan buah di lahan kritis Sukamaju. Peserta akan mempelajari teknik penanaman dan perawatan bibit. Bibit, alat, dan konsumsi disediakan oleh panitia.',
                'location' => 'Lahan Konservasi Sukamaju, Bandung',
                'starts_at' => now()->addDays(6)->setTime(8, 0),
                'quota' => 50,
                'points_reward' => 300,
                'is_active' => true,
            ],
            [
                'title' => 'Workshop Daur Ulang Plastik Jadi Furnitur',
                'icon' => 'fa-solid fa-screwdriver-wrench',
                'description' => 'Belajar langsung cara mengolah plastik bekas menjadi furnitur bernilai jual bersama pengrajin binaan Bank Sampah Resiku. Peserta akan praktik membuat pot dan rangka kursi dari bahan daur ulang. Semua bahan disediakan.',
                'location' => 'Bank Sampah Resiku, Jl. Melati No. 12, Bandung',
                'starts_at' => now()->addDays(12)->setTime(9, 0),
                'quota' => 30,
                'points_reward' => 200,
                'is_active' => true,
            ],
            [
                'title' => 'Edukasi Kompos untuk Keluarga',
                'icon' => 'fa-solid fa-seedling',
                'description' => 'Sesi edukasi praktis membuat kompos dari sampah dapur di rumah menggunakan ember tumpuk. Cocok untuk keluarga dan pemula. Peserta akan membawa pulang satu set starter kompos.',
                'location' => 'Balai RW 05, Kelurahan Hijau, Bandung',
                'starts_at' => now()->addDays(18)->setTime(10, 0),
                'quota' => 25,
                'points_reward' => 150,
                'is_active' => true,
            ],
            [
                'title' => 'Penanaman Mangrove Pesisir',
                'icon' => 'fa-solid fa-leaf',
                'description' => 'Kegiatan penanaman 500 bibit mangrove untuk melindungi garis pantai dan habitat biota laut. Transportasi bersama tersedia dari titik kumpul Bank Sampah Resiku.',
                'location' => 'Pantai Indah, Bekasi',
                'starts_at' => now()->addDays(25)->setTime(7, 30),
                'quota' => 60,
                'points_reward' => 350,
                'is_active' => true,
            ],
        ])->mapWithKeys(fn (array $event) => [
            $event['title'] => Event::create([...$event, 'created_by' => $admin->id]),
        ]);

        $seedDeposit = function (
            User $user,
            string $categoryName,
            float $weight,
            int $daysAgo,
            DepositStatus $status = DepositStatus::Approved,
            ?string $notes = null,
            ?string $adminNotes = null,
        ) use ($admin, $categories, $pointService): WasteDeposit {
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
                $pointService->credit(
                    $user,
                    $points,
                    PointTransactionType::Deposit,
                    'Setor sampah '.$category->name.' '.$weight.' '.$category->unit,
                    $deposit,
                );
            }

            return $deposit;
        };

        $seedDeposit($users['budi'], 'Plastik PET', 4.5, 14, DepositStatus::Approved, 'Botol sudah dicuci dan dipisahkan dari tutupnya.', 'Pemilahan sangat rapi.');
        $seedDeposit($users['budi'], 'Kertas & Kardus', 12, 9, DepositStatus::Approved, 'Kardus bekas paket belanja online.');
        $seedDeposit($users['budi'], 'Botol Kaca', 3, 4, DepositStatus::Approved);

        $seedDeposit($users['siti'], 'Kertas & Kardus', 8, 12, DepositStatus::Approved);
        $seedDeposit($users['siti'], 'Plastik PET', 3, 6, DepositStatus::Approved, 'Botol air mineral.');

        $seedDeposit($users['andi'], 'Minyak Jelantah', 6, 11, DepositStatus::Approved, 'Minyak disaring ke dalam jeriken 6 liter.');
        $seedDeposit($users['andi'], 'Kaleng & Logam', 4, 5, DepositStatus::Approved);

        $seedDeposit($users['dewi'], 'Plastik PET', 2, 8, DepositStatus::Approved);
        $seedDeposit($users['dewi'], 'Kertas & Kardus', 4, 3, DepositStatus::Approved);

        $seedDeposit($users['rina'], 'Botol Kaca', 5, 7, DepositStatus::Approved);
        $seedDeposit($users['rina'], 'Kaleng & Logam', 2, 2, DepositStatus::Approved);

        $seedDeposit($users['agus'], 'Elektronik Kecil', 1.5, 6, DepositStatus::Approved, 'Charger dan kabel bekas.');
        $seedDeposit($users['agus'], 'Plastik PET', 1, 2, DepositStatus::Rejected, 'Botol plastik bercampur sisa makanan.', 'Sampah belum dipilah dan bercampur organik.');

        $seedDeposit($users['budi'], 'Plastik PET', 3.5, 1, DepositStatus::Pending, 'Botol deterjen dan botol minuman.', null);
        $seedDeposit($users['siti'], 'Kertas & Kardus', 2, 0, DepositStatus::Pending, null, null);
        $seedDeposit($users['dewi'], 'Sampah Organik', 5, 0, DepositStatus::Pending, 'Sisa sayur dan kulit buah dari dapur.', null);

        foreach (['budi', 'siti', 'andi', 'dewi'] as $key) {
            $registration = EventRegistration::create([
                'event_id' => $events['Bersih-Bersih Sungai Cikapundung']->id,
                'user_id' => $users[$key]->id,
                'status' => EventRegistrationStatus::Attended,
                'points_awarded' => 250,
                'attended_at' => $events['Bersih-Bersih Sungai Cikapundung']->starts_at,
            ]);

            $pointService->credit(
                $users[$key],
                250,
                PointTransactionType::Event,
                'Hadir event Bersih-Bersih Sungai Cikapundung',
                $registration,
            );
        }

        foreach ([
            ['event' => 'Aksi Tanam 200 Pohon di Lahan Kritis', 'user' => 'budi'],
            ['event' => 'Aksi Tanam 200 Pohon di Lahan Kritis', 'user' => 'siti'],
            ['event' => 'Aksi Tanam 200 Pohon di Lahan Kritis', 'user' => 'rina'],
            ['event' => 'Workshop Daur Ulang Plastik Jadi Furnitur', 'user' => 'andi'],
            ['event' => 'Edukasi Kompos untuk Keluarga', 'user' => 'dewi'],
        ] as $registrationData) {
            EventRegistration::create([
                'event_id' => $events[$registrationData['event']]->id,
                'user_id' => $users[$registrationData['user']]->id,
                'status' => EventRegistrationStatus::Registered,
            ]);
        }

        $seedRedemption = function (
            User $user,
            string $rewardName,
            int $quantity,
            RedemptionStatus $status,
            ?string $notes = null,
            ?string $adminNotes = null,
        ) use ($admin, $rewards, $pointService): void {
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

            $pointService->debit(
                $user,
                $totalPoints,
                PointTransactionType::Redemption,
                'Penukaran '.$quantity.'x '.$reward->name,
                $redemption,
            );

            if ($status === RedemptionStatus::Approved) {
                $reward->decrement('stock', $quantity);
            }
        };

        $seedRedemption($users['budi'], 'Pot Bunga Ban Bekas', 1, RedemptionStatus::Approved, 'Akan diambil hari Sabtu.', 'Sudah diambil di kantor bank sampah.');
        $seedRedemption($users['siti'], 'Tas Anyaman Plastik', 1, RedemptionStatus::Pending, 'Mohon dikabari jika sudah siap.');
        $seedRedemption($users['andi'], 'Meja Kopi Kayu Palet', 1, RedemptionStatus::Approved, null, 'Dijadwalkan pengiriman minggu depan.');

        $seedPurchase = function (
            User $user,
            string $rewardName,
            int $quantity,
            PaymentMethod $paymentMethod,
            PurchaseStatus $status,
            ?string $notes = null,
            ?string $adminNotes = null,
        ) use ($admin, $rewards): void {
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
        };

        $seedPurchase($users['andi'], 'Rak Buku Kayu Palet', 1, PaymentMethod::BankTransfer, PurchaseStatus::Paid, 'Transfer dari rekening BCA.', 'Pembayaran terverifikasi.');
        $seedPurchase($users['siti'], 'Pot Bunga Ban Bekas', 2, PaymentMethod::Qris, PurchaseStatus::Pending, 'Akan dibayar sore ini.');
        $seedPurchase($users['dewi'], 'Tempat Sampah Pilah 3 Warna', 1, PaymentMethod::BankTransfer, PurchaseStatus::Rejected, null, 'Dana masuk belum terdeteksi. Silakan konfirmasi ulang ke admin.');
    }
}
