<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    /**
     * Seed community events.
     */
    public function run(): void
    {
        $admin = User::where('email', 'admin@resiku.id')->firstOrFail();

        $events = [
            [
                'title' => 'Bersih-Bersih Sungai Cikapundung',
                'image' => 'events/bersih-bersih-sungai.jpg',
                'description' => 'Aksi gotong royong membersihkan sampah plastik dan sedimen di bantaran Sungai Cikapundung. Peserta akan dibekali sarung tangan, karung, dan konsumsi ringan. Gunakan pakaian yang nyaman dan alas kaki tertutup.',
                'location' => 'Bantaran Sungai Cikapundung, Bandung',
                'starts_at' => now()->subDays(10)->setTime(7, 30),
                'quota' => 40,
                'points_reward' => 250,
                'is_active' => true,
            ],
            [
                'title' => 'Aksi Tanam 200 Pohon di Lahan Kritis',
                'image' => 'events/aksi-tanam-pohon.jpg',
                'description' => 'Bersama komunitas penghijauan, kita akan menanam 200 bibit pohon keras dan buah di lahan kritis Sukamaju. Peserta akan mempelajari teknik penanaman dan perawatan bibit. Bibit, alat, dan konsumsi disediakan oleh panitia.',
                'location' => 'Lahan Konservasi Sukamaju, Bandung',
                'starts_at' => now()->addDays(6)->setTime(8, 0),
                'quota' => 50,
                'points_reward' => 300,
                'is_active' => true,
            ],
            [
                'title' => 'Workshop Daur Ulang Plastik Jadi Furnitur',
                'image' => 'events/workshop-daur-ulang.jpg',
                'description' => 'Belajar langsung cara mengolah plastik bekas menjadi furnitur bernilai jual bersama pengrajin binaan Bank Sampah Resiku. Peserta akan praktik membuat pot dan rangka kursi dari bahan daur ulang. Semua bahan disediakan.',
                'location' => 'Bank Sampah Resiku, Jl. Melati No. 12, Bandung',
                'starts_at' => now()->addDays(12)->setTime(9, 0),
                'quota' => 30,
                'points_reward' => 200,
                'is_active' => true,
            ],
            [
                'title' => 'Edukasi Kompos untuk Keluarga',
                'image' => 'events/edukasi-kompos.jpg',
                'description' => 'Sesi edukasi praktis membuat kompos dari sampah dapur di rumah menggunakan ember tumpuk. Cocok untuk keluarga dan pemula. Peserta akan membawa pulang satu set starter kompos.',
                'location' => 'Balai RW 05, Kelurahan Hijau, Bandung',
                'starts_at' => now()->addDays(18)->setTime(10, 0),
                'quota' => 25,
                'points_reward' => 150,
                'is_active' => true,
            ],
            [
                'title' => 'Penanaman Mangrove Pesisir',
                'image' => 'events/penanaman-mangrove.jpg',
                'description' => 'Kegiatan penanaman 500 bibit mangrove untuk melindungi garis pantai dan habitat biota laut. Transportasi bersama tersedia dari titik kumpul Bank Sampah Resiku.',
                'location' => 'Pantai Indah, Bekasi',
                'starts_at' => now()->addDays(25)->setTime(7, 30),
                'quota' => 60,
                'points_reward' => 350,
                'is_active' => true,
            ],
        ];

        foreach ($events as $event) {
            Event::create([...$event, 'created_by' => $admin->id]);
        }
    }
}
