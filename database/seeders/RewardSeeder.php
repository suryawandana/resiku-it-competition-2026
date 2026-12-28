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
            ['name' => 'Pot Bunga', 'category' => 'Dekorasi', 'image' => 'rewards/pot-bunga.jpg', 'points_cost' => 1200, 'price' => 25000, 'stock' => 20, 'description' => 'Pot bunga unik dari ban bekas yang dilapisi cat ramah lingkungan.'],
            ['name' => 'Tas Plastik', 'category' => 'Aksesoris', 'image' => 'rewards/tas-plastik.jpg', 'points_cost' => 1800, 'price' => 45000, 'stock' => 15, 'description' => 'Tas tangan hasil anyaman kemasan plastik daur ulang yang kuat dan stylish.'],
            ['name' => 'Lampu Hias', 'category' => 'Dekorasi', 'image' => 'rewards/lampu-hias.jpg', 'points_cost' => 2200, 'price' => 65000, 'stock' => 10, 'description' => 'Lampu tidur dari botol kaca bekas dengan lampu LED hemat energi.'],
            ['name' => 'Kursi Plastik', 'category' => 'Furnitur', 'image' => 'rewards/kursi-plastik.jpg', 'points_cost' => 2500, 'price' => 85000, 'stock' => 8, 'description' => 'Kursi santai kokoh dengan dudukan anyaman dari ban luar bekas.'],
            ['name' => 'Rak Buku', 'category' => 'Furnitur', 'image' => 'rewards/rak-buku.jpg', 'points_cost' => 3200, 'price' => 110000, 'stock' => 6, 'description' => 'Rak buku minimalis dari kayu palet bekas yang dipoles halus.'],
            ['name' => 'Meja Plastik', 'category' => 'Furnitur', 'image' => 'rewards/meja-plastik.jpg', 'points_cost' => 4000, 'price' => 140000, 'stock' => 5, 'description' => 'Meja kopi bergaya industrial dari kayu palet bekas berkualitas.'],
            ['name' => 'Tempat Sampah Plastik', 'category' => 'Kebutuhan Rumah', 'image' => 'rewards/tempat-sampah-plastik.jpg', 'points_cost' => 900, 'price' => 20000, 'stock' => 25, 'description' => 'Tempat sampah dari ember plastik daur ulang untuk rumah tangga.'],
            ['name' => 'Pupuk Organik', 'category' => 'Pertanian', 'image' => 'rewards/pupuk-organik.jpg', 'points_cost' => 700, 'price' => 15000, 'stock' => 30, 'description' => 'Pupuk organik hasil pengolahan sampah organik rumah tangga yang ramah lingkungan untuk tanaman hias dan kebun.'],
        ];

        foreach ($rewards as $reward) {
            Reward::create($reward);
        }
    }
}
