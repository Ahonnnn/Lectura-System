<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Course;
use App\Models\ScheduleOverride;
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
            ->with(['overrides' => fn ($q) => $q->whereDate('new_date', '>=', $now->toDateString())->orderBy('original_date')])
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get();

        // Hitung 4 tanggal pertemuan terdekat per mata kuliah untuk dropdown modal geser jadwal
        $courses->each(function (Course $course) use ($now) {
            $upcoming = [];
            $daysUntilNext = ($course->day_of_week - $now->dayOfWeekIso + 7) % 7;
            $firstDate = $now->copy()->addDays($daysUntilNext);

            for ($w = 0; $w < 4; $w++) {
                $d = $firstDate->copy()->addWeeks($w);
                $upcoming[] = [
                    'value' => $d->toDateString(),
                    'label' => $d->translatedFormat('l, j M Y'),
                ];
            }

            $course->upcoming_dates = $upcoming;
        });

        $attendedCourseIds = Attendance::where('user_id', $user->id)
            ->whereDate('attended_at', $now->toDateString())
            ->pluck('course_id')
            ->toArray();

        $monthParam = $request->query('month');
        try {
            $currentMonth = $monthParam
                ? Carbon::createFromFormat('!Y-m', $monthParam, $timezone)->startOfMonth()
                : $now->copy()->startOfMonth();
        } catch (\Throwable) {
            $currentMonth = $now->copy()->startOfMonth();
        }

        $calendarStart = $currentMonth->copy()->startOfWeek(Carbon::MONDAY);
        $calendarEnd = $currentMonth->copy()->endOfMonth()->endOfWeek(Carbon::SUNDAY);

        // Ambil semua pergeseran sementara yang bersinggungan dengan rentang kalender
        $overrides = ScheduleOverride::with('course')
            ->where('user_id', $user->id)
            ->where(function ($query) use ($calendarStart, $calendarEnd) {
                $rangeStart = $calendarStart->copy()->subDays(14)->toDateString();
                $rangeEnd = $calendarEnd->copy()->addDays(14)->toDateString();
                $query->whereBetween('original_date', [$rangeStart, $rangeEnd])
                    ->orWhereBetween('new_date', [$rangeStart, $rangeEnd]);
            })
            ->get();

        $movedAwayKeys = $overrides->mapWithKeys(
            fn (ScheduleOverride $o) => [$o->course_id . '_' . $o->original_date->toDateString() => true]
        );
        $overridesByNewDate = $overrides->groupBy(fn (ScheduleOverride $o) => $o->new_date->toDateString());
        $coursesByDay = $courses->groupBy('day_of_week');

        $totalDays = (int) $calendarStart->diffInDays($calendarEnd);
        $calendarDays = [];

        for ($i = 0; $i <= $totalDays; $i++) {
            $date = $calendarStart->copy()->addDays($i);
            $dateStr = $date->toDateString();
            $sessions = collect();

            // 1. Jadwal rutin pada hari tersebut (kecuali yang digeser ke tanggal lain)
            foreach ($coursesByDay->get($date->dayOfWeekIso, collect()) as $course) {
                if ($movedAwayKeys->has($course->id . '_' . $dateStr)) {
                    continue;
                }

                $sessions->push([
                    'course' => $course,
                    'override' => null,
                    'is_rescheduled' => false,
                    'original_date' => null,
                    'start_time' => $course->start_time,
                    'end_time' => $course->end_time,
                    'room' => $course->room,
                    'reason' => null,
                ]);
            }

            // 2. Jadwal pengganti (geser 1 minggu) yang jatuh pada tanggal ini
            foreach ($overridesByNewDate->get($dateStr, collect()) as $override) {
                if (! $override->course) {
                    continue;
                }

                $sessions->push([
                    'course' => $override->course,
                    'override' => $override,
                    'is_rescheduled' => true,
                    'original_date' => $override->original_date,
                    'start_time' => $override->start_time,
                    'end_time' => $override->end_time,
                    'room' => $override->room ?: $override->course->room,
                    'reason' => $override->reason,
                ]);
            }

            $calendarDays[] = [
                'date' => $date,
                'day_number' => $date->day,
                'is_current_month' => $date->month === $currentMonth->month,
                'is_today' => $date->isSameDay($now),
                'sessions' => $sessions->sortBy('start_time')->values(),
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

        $course->load([
            'tasks' => fn ($query) => $query->orderBy('due_date'),
            'overrides' => fn ($query) => $query->orderBy('original_date'),
        ]);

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

    public function reschedule(Request $request, Course $course): RedirectResponse
    {
        abort_if($course->user_id !== Auth::id(), 403);

        $mode = $request->input('mode', 'temporary');

        if ($mode === 'permanent') {
            $validated = $request->validate([
                'day_of_week' => ['required', 'integer', 'between:1,7'],
                'start_time' => ['required', 'date_format:H:i'],
                'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
                'room' => ['nullable', 'string', 'max:100'],
            ]);

            $course->update($validated);

            // Hapus pergeseran sementara di masa depan agar tidak bentrok dengan jadwal permanen baru
            $timezone = Auth::user()->timezone ?? 'Asia/Makassar';
            ScheduleOverride::where('course_id', $course->id)
                ->whereDate('original_date', '>=', now($timezone)->toDateString())
                ->delete();

            return back()->with('status', "Jadwal {$course->title} berhasil dipindahkan secara permanen.");
        }

        $validated = $request->validate([
            'original_date' => ['required', 'date'],
            'new_date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'room' => ['nullable', 'string', 'max:100'],
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        ScheduleOverride::updateOrCreate(
            [
                'course_id' => $course->id,
                'original_date' => $validated['original_date'],
            ],
            [
                'user_id' => Auth::id(),
                'new_date' => $validated['new_date'],
                'start_time' => $validated['start_time'],
                'end_time' => $validated['end_time'],
                'room' => $validated['room'] ?? $course->room,
                'reason' => $validated['reason'] ?? null,
            ]
        );

        return back()->with('status', "Jadwal {$course->title} berhasil digeser untuk 1 pertemuan.");
    }

    public function destroyOverride(ScheduleOverride $override): RedirectResponse
    {
        abort_if($override->user_id !== Auth::id(), 403);

        $override->delete();

        return back()->with('status', 'Pergeseran jadwal dibatalkan dan dikembalikan ke jadwal normal.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        abort_if($course->user_id !== Auth::id(), 403);

        $course->delete();

        return redirect()->route('schedule.index')->with('status', 'Jadwal mata kuliah berhasil dihapus.');
    }
}
