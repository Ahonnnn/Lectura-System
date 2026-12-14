<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Course;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        $timezone = $user->timezone ?? 'Asia/Makassar';
        $now = now($timezone);
        $today = $now->toDateString();

        $greeting = match (true) {
            $now->hour < 12 => 'Good Morning',
            $now->hour < 18 => 'Good Afternoon',
            default => 'Good Evening',
        };

        $timezoneLabel = match ($timezone) {
            'Asia/Jakarta' => 'WIB (UTC+7)',
            'Asia/Jayapura' => 'WIT (UTC+9)',
            default => 'WITA (UTC+8)',
        };
        $tzShort = explode(' ', $timezoneLabel)[0];

        // Semua mata kuliah milik user
        $courses = Course::where('user_id', $user->id)
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get();

        $coursesByDay = $courses->groupBy('day_of_week');
        $todayCourses = $coursesByDay->get($now->dayOfWeekIso, collect());

        // Jadwal kelas berikutnya hari ini
        $nextCourse = $todayCourses->first(fn ($c) => $c->start_time >= $now->format('H:i:s'))
            ?? $todayCourses->first();
        $nextClassLabel = $nextCourse
            ? 'Next: ' . substr($nextCourse->start_time, 0, 5) . ' ' . $tzShort
            : 'No classes today';

        // Daftar 7 hari dalam minggu berjalan (Senin - Minggu)
        $startOfWeek = $now->copy()->startOfWeek();
        $weekDays = collect(range(0, 6))->map(function (int $offset) use ($startOfWeek, $now) {
            $date = $startOfWeek->copy()->addDays($offset);

            return [
                'day_of_week' => $date->dayOfWeekIso,
                'short_name' => $date->format('D'),
                'day_num' => $date->format('d'),
                'pill_label' => $offset === 0 ? $date->format('D d M') : $date->format('D d'),
                'is_today' => $date->isSameDay($now),
            ];
        });

        // ID mata kuliah yang sudah Check In hari ini
        $attendedCourseIds = Attendance::where('user_id', $user->id)
            ->whereDate('attended_at', $today)
            ->pluck('course_id')
            ->toArray();

        // Tugas aktif & pengingat mendesak (H-1 / hari ini / terlewat)
        $activeTasks = Task::with('course')
            ->where('user_id', $user->id)
            ->where('is_completed', false)
            ->orderBy('due_date')
            ->orderBy('due_time')
            ->get();

        $urgentTasks = $activeTasks->filter(
            fn ($task) => $task->due_date && $task->due_date->lte($now->copy()->addDay()->endOfDay())
        )->values();

        return view('dashboard', [
            'title' => 'Dashboard',
            'greeting' => $greeting,
            'todayDayOfWeek' => $now->dayOfWeekIso,
            'todayCourses' => $todayCourses,
            'coursesByDay' => $coursesByDay,
            'attendedCourseIds' => $attendedCourseIds,
            'activeTasks' => $activeTasks,
            'urgentTasks' => $urgentTasks,
            'weekDays' => $weekDays,
            'weekLabel' => 'Week ' . $now->weekOfMonth . ' • ' . $now->format('M Y'),
            'timezoneLabel' => $timezoneLabel,
            'nextClassLabel' => $nextClassLabel,
        ]);
    }

    public function toggleAttendance(Course $course): RedirectResponse
    {
        abort_if($course->user_id !== Auth::id(), 403);

        $today = now(Auth::user()->timezone ?? 'Asia/Makassar')->toDateString();

        $attendance = Attendance::where('user_id', Auth::id())
            ->where('course_id', $course->id)
            ->whereDate('attended_at', $today)
            ->first();

        if ($attendance) {
            $attendance->delete();
        } else {
            Attendance::create([
                'user_id' => Auth::id(),
                'course_id' => $course->id,
                'attended_at' => $today,
                'status' => 'present',
            ]);
        }

        return back();
    }
}
