<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Level;
use App\Models\Badge;
use App\Models\Point;
use App\Models\UserBadge;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Buat Users (Admin, Guru, Siswa)
        $admin = User::firstOrCreate(['email' => 'admin@sekolah.com'], [
            'name' => 'Super Admin',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $guru = User::firstOrCreate(['email' => 'guru@sekolah.com'], [
            'name' => 'Budi Guru',
            'password' => Hash::make('password'),
            'role' => 'guru',
        ]);

        $siswa = User::firstOrCreate(['email' => 'siswa@sekolah.com'], [
            'name' => 'Andi Siswa',
            'password' => Hash::make('password'),
            'role' => 'siswa',
        ]);

        // 2. Setup Levels
        $levels = [
            ['name' => '1', 'min_points' => 0, 'max_points' => 100],
            ['name' => '2', 'min_points' => 100, 'max_points' => 250],
            ['name' => '3', 'min_points' => 250, 'max_points' => 500],
            ['name' => '4', 'min_points' => 500, 'max_points' => 1000],
            ['name' => '5', 'min_points' => 1000, 'max_points' => 2000],
        ];
        
        foreach ($levels as $level) {
            Level::firstOrCreate(['name' => $level['name']], $level);
        }

        // 3. Setup Badges
        $badges = [
            ['name' => 'Sejarah Explorer', 'description' => 'Menyelesaikan bab pertama sejarah', 'icon' => '🧭', 'requirement_type' => 'missions', 'requirement_value' => 1],
            ['name' => 'Rajin Belajar', 'description' => 'Mendapatkan 150 poin', 'icon' => '📖', 'requirement_type' => 'points', 'requirement_value' => 150],
            ['name' => 'Penjelajah Nusantara', 'description' => 'Mendapatkan 300 poin', 'icon' => '🗺️', 'requirement_type' => 'points', 'requirement_value' => 300],
        ];

        foreach ($badges as $badge) {
            Badge::firstOrCreate(['name' => $badge['name']], $badge);
        }

        // 4. Berikan Poin Dummy ke Siswa
        if (Point::where('user_id', $siswa->id)->count() === 0) {
            Point::create([
                'user_id' => $siswa->id,
                'amount' => 120,
                'source' => 'login',
                'description' => 'Poin sambutan harian'
            ]);

            // Assign Badge "Rajin Belajar" to Siswa (since 120 + we can pretend they earned it)
            // Wait, requirement is 150. Let's give them 150 points.
            Point::create([
                'user_id' => $siswa->id,
                'amount' => 30,
                'source' => 'mission',
                'description' => 'Menonton video proklamasi'
            ]);

            $badge1 = Badge::where('name', 'Sejarah Explorer')->first();
            $badge2 = Badge::where('name', 'Rajin Belajar')->first();

            UserBadge::create(['user_id' => $siswa->id, 'badge_id' => $badge1->id]);
            UserBadge::create(['user_id' => $siswa->id, 'badge_id' => $badge2->id]);
        }
    }
}
