<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            WasteCategorySeeder::class,
            RewardSeeder::class,
            EventSeeder::class,
            DemoActivitySeeder::class,
        ]);
    }
}
