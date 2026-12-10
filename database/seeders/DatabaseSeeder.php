<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // 1. Buat akun user utama
        $user = User::factory()->create([
            'name' => 'Phiong',
            'email' => 'phiong@example.com',
            'password' => Hash::make('password'),
            'timezone' => 'Asia/Makassar',
            'major' => 'Informatics',
            'Semester' => 5,
        ]);

        // 2. Buat 6 data mata kuliah otomatis yang terhubung ke user di atas
        Course::factory()
            ->count(6)
            ->for($user)
            ->create();
    }
}
