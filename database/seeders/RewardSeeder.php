<?php

namespace Database\Seeders;

use App\Models\Reward;
use Illuminate\Database\Seeder;

class RewardSeeder extends Seeder
{
    /**
     * Seed the recycled product catalog.
     */
    public function run(): void
    {
        $rewards = [
            ['name' => 'Pot Bunga Ban Bekas', 'category' => 'Dekorasi', 'image' => 'rewards/pot-bunga-ban-bekas.jpg', 'points_cost' => 1200, 'price' => 25000, 'stock' => 20, 'description' => 'Pot bunga unik dari ban bekas yang dilapisi cat ramah lingkungan.'],
            ['name' => 'Tas Anyaman Plastik', 'category' => 'Aksesoris', 'image' => 'rewards/tas-anyaman-plastik.jpg', 'points_cost' => 1800, 'price' => 45000, 'stock' => 15, 'description' => 'Tas tangan hasil anyaman kemasan plastik daur ulang yang kuat dan stylish.'],
            ['name' => 'Lampu Hias Botol Kaca', 'category' => 'Dekorasi', 'image' => 'rewards/lampu-hias-botol-kaca.jpg', 'points_cost' => 2200, 'price' => 65000, 'stock' => 10, 'description' => 'Lampu tidur dari botol kaca bekas dengan lampu LED hemat energi.'],
            ['name' => 'Kursi Anyaman Ban Bekas', 'category' => 'Furnitur', 'image' => 'rewards/kursi-anyaman-ban-bekas.jpg', 'points_cost' => 2500, 'price' => 85000, 'stock' => 8, 'description' => 'Kursi santai kokoh dengan dudukan anyaman dari ban luar bekas.'],
            ['name' => 'Rak Buku Kayu Palet', 'category' => 'Furnitur', 'image' => 'rewards/rak-buku-kayu-palet.jpg', 'points_cost' => 3200, 'price' => 110000, 'stock' => 6, 'description' => 'Rak buku minimalis dari kayu palet bekas yang dipoles halus.'],
            ['name' => 'Meja Kopi Kayu Palet', 'category' => 'Furnitur', 'image' => 'rewards/meja-kopi-kayu-palet.jpg', 'points_cost' => 4000, 'price' => 140000, 'stock' => 5, 'description' => 'Meja kopi bergaya industrial dari kayu palet bekas berkualitas.'],
            ['name' => 'Tempat Sampah Pilah 3 Warna', 'category' => 'Kebutuhan Rumah', 'image' => 'rewards/tempat-sampah-pilah-3-warna.jpg', 'points_cost' => 900, 'price' => 20000, 'stock' => 25, 'description' => 'Tempat sampah terpilah dari ember plastik daur ulang untuk rumah tangga.'],
        ];

        foreach ($rewards as $reward) {
            Reward::create($reward);
        }
    }
}
