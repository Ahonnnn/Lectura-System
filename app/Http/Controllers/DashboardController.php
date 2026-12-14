<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Course;
use App\Models\ScheduleOverride;
use App\Models\Task;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();
        $timezone = $user->timezone ?? 'Asia/Makassar';
        $now = now($timezone);

        // Sapaan berdasarkan jam lokal
        $hour = $now->hour;
        $greeting = match (true) {
            $hour < 11 => 'Selamat Pagi',
            $hour < 15 => 'Selamat Siang',
            $hour < 18 => 'Selamat Sore',
            default => 'Selamat Malam',
        };

        $courses = Course::where('user_id', $user->id)
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get();

        $attendedCourseIds = Attendance::where('user_id', $user->id)
            ->whereDate('attended_at', $now->toDateString())
            ->pluck('course_id')
            ->toArray();

        // Data Tugas Aktif & Mendesak
        $activeTasks = Task::with('course')
            ->where('user_id', $user->id)
            ->where('is_completed', false)
            ->orderBy('due_date')
            ->orderBy('due_time')
            ->get();

        $urgentTasks = $activeTasks->filter(
            fn (Task $task) => $task->due_date && $task->due_date->lte($now->copy()->addDays(2)->endOfDay())
        );

        // Parameter bulan untuk kalender (?month=YYYY-MM)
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

        // Pastikan rentang override mencakup minggu berjalan (untuk strip hari) sekaligus kalender bulanan
        $weekStart = $now->copy()->startOfWeek(Carbon::MONDAY);
        $weekEnd = $now->copy()->endOfWeek(Carbon::SUNDAY);

        $queryStart = $calendarStart->lt($weekStart) ? $calendarStart->copy()->subDays(7) : $weekStart->copy()->subDays(7);
        $queryEnd = $calendarEnd->gt($weekEnd) ? $calendarEnd->copy()->addDays(7) : $weekEnd->copy()->addDays(7);

        $overrides = ScheduleOverride::with('course')
            ->where('user_id', $user->id)
            ->where(function ($query) use ($queryStart, $queryEnd) {
                $startStr = $queryStart->toDateString();
                $endStr = $queryEnd->toDateString();
                $query->whereBetween('original_date', [$startStr, $endStr])
                    ->orWhereBetween('new_date', [$startStr, $endStr]);
            })
            ->get();

        $movedAwayKeys = $overrides->mapWithKeys(
            fn (ScheduleOverride $o) => [$o->course_id . '_' . $o->original_date->toDateString() => true]
        );
        $overridesByNewDate = $overrides->groupBy(fn (ScheduleOverride $o) => $o->new_date->toDateString());
        $coursesByDay = $courses->groupBy('day_of_week');

        // Helper penyusun sesi kuliah per tanggal (memperhitungkan jadwal geser 1 minggu)
        $buildSessionsForDate = function (CarbonInterface $date) use ($coursesByDay, $movedAwayKeys, $overridesByNewDate) {
            $dateStr = $date->toDateString();
            $sessions = collect();

            foreach ($coursesByDay->get($date->dayOfWeekIso, collect()) as $course) {
                if ($movedAwayKeys->has($course->id . '_' . $dateStr)) {
                    continue;
                }

                $sessions->push([
                    'course' => $course,
                    'is_rescheduled' => false,
                    'original_date' => null,
                    'start_time' => $course->start_time,
                    'end_time' => $course->end_time,
                    'room' => $course->room,
                    'reason' => null,
                ]);
            }

            foreach ($overridesByNewDate->get($dateStr, collect()) as $override) {
                if (! $override->course) {
                    continue;
                }

                $sessions->push([
                    'course' => $override->course,
                    'is_rescheduled' => true,
                    'original_date' => $override->original_date,
                    'start_time' => $override->start_time,
                    'end_time' => $override->end_time,
                    'room' => $override->room ?: $override->course->room,
                    'reason' => $override->reason,
                ]);
            }

            return $sessions->sortBy('start_time')->values();
        };

        // Strip 7 hari minggu ini + sesi kelas per hari
        $weekDays = [];
        $weekSessionsByDay = collect();

        for ($d = 0; $d < 7; $d++) {
            $dayDate = $weekStart->copy()->addDays($d);
            $dayIso = $dayDate->dayOfWeekIso;

            $weekDays[] = [
                'day_of_week' => $dayIso,
                'pill_label' => $dayDate->translatedFormat('D, j'),
                'is_today' => $dayDate->isSameDay($now),
            ];

            $weekSessionsByDay->put($dayIso, $buildSessionsForDate($dayDate));
        }

        $todayDayOfWeek = $now->dayOfWeekIso;
        $todaySessions = $weekSessionsByDay->get($todayDayOfWeek, collect());

        $currentTimeStr = $now->format('H:i:s');
        $nextSession = $todaySessions->first(fn ($s) => $s['end_time'] >= $currentTimeStr);
        $nextClassLabel = match (true) {
            $todaySessions->isEmpty() => 'Tidak ada kelas hari ini',
            $nextSession !== null => 'Berikutnya: ' . substr($nextSession['start_time'], 0, 5) . ' • ' . $nextSession['course']->title,
            default => 'Semua kelas hari ini selesai',
        };

        // Matriks kalender bulanan
        $totalDays = (int) $calendarStart->diffInDays($calendarEnd);
        $calendarDays = [];

        for ($i = 0; $i <= $totalDays; $i++) {
            $date = $calendarStart->copy()->addDays($i);

            $calendarDays[] = [
                'date' => $date,
                'day_number' => $date->day,
                'is_current_month' => $date->month === $currentMonth->month,
                'is_today' => $date->isSameDay($now),
                'sessions' => $buildSessionsForDate($date),
            ];
        }

        return view('dashboard', [
            'title' => 'Dashboard',
            'greeting' => $greeting,
            'now' => $now,
            'courses' => $courses,
            'todayDayOfWeek' => $todayDayOfWeek,
            'weekDays' => $weekDays,
            'weekSessionsByDay' => $weekSessionsByDay,
            'todaySessions' => $todaySessions,
            'nextClassLabel' => $nextClassLabel,
            'attendedCourseIds' => $attendedCourseIds,
            'activeTasks' => $activeTasks,
            'urgentTasks' => $urgentTasks,
            'currentMonth' => $currentMonth,
            'prevMonth' => $currentMonth->copy()->subMonth()->format('Y-m'),
            'nextMonth' => $currentMonth->copy()->addMonth()->format('Y-m'),
            'calendarDays' => $calendarDays,
        ]);
    }

    public function toggleAttendance(Course $course): RedirectResponse
    {
        abort_if($course->user_id !== Auth::id(), 403);

        $timezone = Auth::user()->timezone ?? 'Asia/Makassar';
        $today = now($timezone)->toDateString();

        $existing = Attendance::where('user_id', Auth::id())
            ->where('course_id', $course->id)
            ->whereDate('attended_at', $today)
            ->first();

        if ($existing) {
            $existing->delete();
            return back()->with('status', "Status hadir untuk {$course->title} dibatalkan.");
        }

        Attendance::create([
            'user_id' => Auth::id(),
            'course_id' => $course->id,
            'attended_at' => now($timezone),
        ]);

        return back()->with('status', "Berhasil Check In untuk {$course->title}.");
    }
}
