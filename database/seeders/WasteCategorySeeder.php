<?php

namespace Database\Seeders;

use App\Models\WasteCategory;
use Illuminate\Database\Seeder;

class WasteCategorySeeder extends Seeder
{
    /**
     * Seed the accepted waste categories and their point values.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Plastik PET', 'icon' => 'bottle-water', 'unit' => 'kg', 'points_per_unit' => 500, 'description' => 'Botol plastik bening, bersih, dan tanpa tutup.'],
            ['name' => 'Kertas & Kardus', 'icon' => 'box-open', 'unit' => 'kg', 'points_per_unit' => 300, 'description' => 'Kertas bekas, koran, dan kardus yang kering dan tidak berminyak.'],
            ['name' => 'Botol Kaca', 'icon' => 'wine-bottle', 'unit' => 'kg', 'points_per_unit' => 400, 'description' => 'Botol kaca utuh atau pecahan kaca yang sudah dibersihkan.'],
            ['name' => 'Kaleng & Logam', 'icon' => 'jar', 'unit' => 'kg', 'points_per_unit' => 800, 'description' => 'Kaleng minuman, kaleng susu, dan potongan logam rumah tangga.'],
            ['name' => 'Sampah Organik', 'icon' => 'leaf', 'unit' => 'kg', 'points_per_unit' => 150, 'description' => 'Sisa sayur, buah, dan sampah dapur yang dapat diolah menjadi kompos.'],
            ['name' => 'Minyak Jelantah', 'icon' => 'oil-can', 'unit' => 'liter', 'points_per_unit' => 1000, 'description' => 'Minyak goreng bekas yang disaring dan disimpan dalam jeriken.'],
            ['name' => 'Elektronik Kecil', 'icon' => 'plug', 'unit' => 'kg', 'points_per_unit' => 1200, 'description' => 'Charger, kabel, dan perangkat elektronik kecil yang sudah rusak.'],
        ];

        foreach ($categories as $category) {
            WasteCategory::create($category);
        }
    }
}
