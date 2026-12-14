<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Course;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();
        $timezone = $user->timezone ?? 'Asia/Makassar';
        $now = now($timezone);

        $courses = Course::where('user_id', $user->id)
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get();

        $attendedCourseIds = Attendance::where('user_id', $user->id)
            ->whereDate('attended_at', $now->toDateString())
            ->pluck('course_id')
            ->toArray();

        // Parse parameter ?month=YYYY-MM (default bulan berjalan)
        $monthParam = $request->query('month');
        try {
            $currentMonth = $monthParam
                ? Carbon::createFromFormat('!Y-m', $monthParam, $timezone)->startOfMonth()
                : $now->copy()->startOfMonth();
        } catch (\Throwable) {
            $currentMonth = $now->copy()->startOfMonth();
        }

        // Susun grid kalender dari Senin minggu pertama hingga Minggu minggu terakhir
        $calendarStart = $currentMonth->copy()->startOfWeek(Carbon::MONDAY);
        $calendarEnd = $currentMonth->copy()->endOfMonth()->endOfWeek(Carbon::SUNDAY);

        $coursesByDay = $courses->groupBy('day_of_week');
        $totalDays = (int) $calendarStart->diffInDays($calendarEnd);
        $calendarDays = [];

        for ($i = 0; $i <= $totalDays; $i++) {
            $date = $calendarStart->copy()->addDays($i);

            $calendarDays[] = [
                'date' => $date,
                'day_number' => $date->day,
                'is_current_month' => $date->month === $currentMonth->month,
                'is_today' => $date->isSameDay($now),
                'courses' => $coursesByDay->get($date->dayOfWeekIso, collect()),
            ];
        }

        return view('schedule.index', [
            'title' => 'Jadwal Kuliah',
            'courses' => $courses,
            'attendedCourseIds' => $attendedCourseIds,
            'now' => $now,
            'currentMonth' => $currentMonth,
            'prevMonth' => $currentMonth->copy()->subMonth()->format('Y-m'),
            'nextMonth' => $currentMonth->copy()->addMonth()->format('Y-m'),
            'calendarDays' => $calendarDays,
        ]);
    }

    public function show(Course $course): View
    {
        abort_if($course->user_id !== Auth::id(), 403);

        $course->load(['tasks' => fn ($query) => $query->orderBy('due_date')]);

        return view('schedule.show', [
            'title' => $course->title,
            'course' => $course,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20'],
            'title' => ['required', 'string', 'max:255'],
            'lecturer' => ['nullable', 'string', 'max:255'],
            'room' => ['nullable', 'string', 'max:100'],
            'day_of_week' => ['required', 'integer', 'between:1,7'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'wa_reminder_minutes' => ['nullable', 'integer', 'in:0,10,30,60'],
            'notes' => ['nullable', 'string'],
        ]);

        $themes = ['cobalt', 'emerald', 'mustard', 'plum'];
        $courseCount = Course::where('user_id', Auth::id())->count();
        $autoColorTheme = $themes[$courseCount % count($themes)];

        Course::create([
            ...$validated,
            'user_id' => Auth::id(),
            'slug' => Str::slug($validated['title']) . '-' . Str::lower(Str::random(5)),
            'color_theme' => $autoColorTheme,
        ]);

        return back()->with('status', 'Jadwal mata kuliah berhasil ditambahkan.');
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        abort_if($course->user_id !== Auth::id(), 403);

        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20'],
            'title' => ['required', 'string', 'max:255'],
            'lecturer' => ['nullable', 'string', 'max:255'],
            'room' => ['nullable', 'string', 'max:100'],
            'day_of_week' => ['required', 'integer', 'between:1,7'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'wa_reminder_minutes' => ['nullable', 'integer', 'in:0,10,30,60'],
            'notes' => ['nullable', 'string'],
        ]);

        $course->update($validated);

        return back()->with('status', 'Jadwal mata kuliah berhasil diperbarui.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        abort_if($course->user_id !== Auth::id(), 403);

        $course->delete();

        return redirect()->route('schedule.index')->with('status', 'Jadwal mata kuliah berhasil dihapus.');
    }
}
