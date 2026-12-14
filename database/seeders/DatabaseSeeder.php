<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'phiongherson44@gmail.com'],
            [
                'name' => 'Phiong Herson',
                'email_verified_at' => now(),
                'password' => null,
                'timezone' => 'Asia/Makassar',
                'major' => 'Informatics',
                'semester' => 5,
            ]
        );

        $coursesData = [
            [
                'code' => 'IF-301',
                'title' => 'Pemrograman Web',
                'lecturer' => 'Dr. Rita',
                'room' => 'Ruang H2.4',
                'day_of_week' => 1,
                'start_time' => '08:00',
                'end_time' => '10:40',
                'color_theme' => 'cobalt',
            ],
            [
                'code' => 'IF-304',
                'title' => 'Algoritma Lanjut',
                'lecturer' => 'Ir. Hendra Wijaya',
                'room' => 'Lab Komputer 3',
                'day_of_week' => 2,
                'start_time' => '09:00',
                'end_time' => '10:40',
                'color_theme' => 'emerald',
            ],
            [
                'code' => 'IF-308',
                'title' => 'Basis Data II',
                'lecturer' => 'Budi Santoso, M.Kom.',
                'room' => 'Zoom Meeting',
                'day_of_week' => 3,
                'start_time' => '13:00',
                'end_time' => '14:40',
                'color_theme' => 'mustard',
            ],
        ];

        foreach ($coursesData as $item) {
            $course = Course::create([
                ...$item,
                'user_id' => $user->id,
                'slug' => Str::slug($item['title']) . '-' . Str::lower(Str::random(5)),
                'wa_reminder_minutes' => 30,
            ]);

            Task::create([
                'user_id' => $user->id,
                'course_id' => $course->id,
                'title' => 'Tugas ' . $item['title'],
                'due_date' => now('Asia/Makassar')->addDays(2)->toDateString(),
                'due_time' => '23:59',
                'task_type' => 'individu',
                'notes' => 'Kumpulkan dalam format PDF sebelum tenggat.',
                'wa_reminder' => true,
                'is_completed' => false,
            ]);
        }
    }
}
