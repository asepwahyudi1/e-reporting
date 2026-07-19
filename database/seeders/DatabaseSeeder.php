<?php

namespace Database\Seeders;

use App\Models\User;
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
        // 1. Create Admin
        $admin = User::create([
            'name' => 'Administrator SPPG',
            'email' => 'admin@sppg.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        // 2. Create Petugas
        $petugas = User::create([
            'name' => 'Ahmad Petugas',
            'email' => 'petugas@sppg.com',
            'password' => bcrypt('password'),
            'role' => 'petugas',
            'status' => 'active',
        ]);

        // 3. Create dummy activities spread across the current and past months
        $categories = ['Produksi', 'Distribusi', 'Monitoring', 'Rapat', 'Kunjungan', 'Lainnya'];
        $statuses = ['Draft', 'Published'];

        $locations = [
            'Lahan Produksi SPPG Tegaldatar',
            'Gudang Distribusi Maniis',
            'Kantor Administrasi SPPG',
            'Pusat Pelatihan Peternakan',
            'Area Kunjungan Lapangan',
        ];

        // Let's seed activities for current year
        $now = now();
        for ($month = 1; $month <= $now->month; $month++) {
            $activityCount = rand(3, 8); // 3 to 8 activities per month
            for ($i = 0; $i < $activityCount; $i++) {
                $day = rand(1, 28);
                $date = now()->month($month)->day($day);
                
                \App\Models\Activity::create([
                    'title' => 'Kegiatan ' . $categories[array_rand($categories)] . ' - Batch #' . ($month * 10 + $i),
                    'description' => 'Ini adalah deskripsi kegiatan harian di SPPG Tegaldatar. Meliputi pencatatan rutin, monitoring berkala, dan penyusunan laporan harian untuk memastikan proses berjalan optimal.',
                    'location' => $locations[array_rand($locations)],
                    'activity_date' => $date,
                    'category' => $categories[array_rand($categories)],
                    'status' => $statuses[array_rand($statuses)],
                    'created_by' => rand(0, 1) ? $admin->id : $petugas->id,
                ]);
            }
        }
    }
}
