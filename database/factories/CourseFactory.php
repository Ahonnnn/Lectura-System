<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @extends Factory<Course>
 */
class CourseFactory extends Factory
{
    public function definition(): array
    {
        $courses = [
            'UI/UX Design Class',
            'Services & Database',
            'Wireframing & Algorithm',
            'Pemrograman Framework',
            'Sistem Keamanan',
            'Jaringan Nirkabel & Mobile',
            'Rekayasa Perangkat Lunak',
            'Machine Learning Dasar',
        ];

        $rooms = [
            'Room H2.4, Gedung B',
            'Room H3.1, Gedung B',
            'Lab Komputer 1',
            'Lab Komputer 3',
            'Ruang Teori A1',
        ];

        $startHour = fake()->numberBetween(8, 15);
        $startTime = Carbon::createFromTime($startHour, fake()->randomElement([0, 30]), 0);
        $endTime = $startTime->copy()->addMinutes(100);
        
        $code = 'IF-' . fake()->unique()->numberBetween(101, 499);
        $title = fake()->randomElement($courses);

        return [
            'user_id' => User::factory(),
            'code' => 'IF-' . fake()->unique()->numberBetween(101, 499),
            'title' => fake()->randomElement($courses),
            'slug' => Str::slug($title . '-' . $code),
            'lecturer' => fake()->name() . ', M.Kom',
            'room' => fake()->randomElement($rooms),
            'day_of_week' => fake()->randomElement(['Mon', 'Tue', 'Wed', 'Thu', 'Fri']),
            'start_time' => $startTime->format('H:i:s'),
            'end_time' => $endTime->format('H:i:s'),
            'color_variant' => fake()->randomElement(['cobalt', 'mustard', 'emerald', 'plum']),
            'category_badge' => fake()->randomElement(['Lecture', 'Studio', 'Lab']),
        ];
    }
}
