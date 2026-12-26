<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Seed the administrator and demo member accounts.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin Resiku',
            'email' => 'admin@resiku.id',
            'password' => 'password',
            'role' => Role::Admin,
            'phone' => '081200000001',
            'address' => 'Kantor Bank Sampah Resiku, Jl. Melati No. 12, Bandung',
        ]);

        $members = [
            ['name' => 'Budi Santoso', 'email' => 'budi@resiku.id', 'phone' => '081234567801', 'address' => 'Jl. Anggrek No. 8, Bandung'],
            ['name' => 'Siti Rahma', 'email' => 'siti@resiku.id', 'phone' => '081234567802', 'address' => 'Jl. Kenanga No. 3, Bandung'],
            ['name' => 'Andi Pratama', 'email' => 'andi@resiku.id', 'phone' => '081234567803', 'address' => 'Jl. Mawar No. 21, Bandung'],
            ['name' => 'Dewi Lestari', 'email' => 'dewi@resiku.id', 'phone' => '081234567804', 'address' => 'Jl. Flamboyan No. 14, Bandung'],
            ['name' => 'Rina Wijaya', 'email' => 'rina@resiku.id', 'phone' => '081234567805', 'address' => 'Jl. Cempaka No. 7, Bandung'],
            ['name' => 'Agus Saputra', 'email' => 'agus@resiku.id', 'phone' => '081234567806', 'address' => 'Jl. Dahlia No. 9, Bandung'],
        ];

        foreach ($members as $member) {
            User::create([
                ...$member,
                'password' => 'password',
                'role' => Role::User,
            ]);
        }
    }
}
