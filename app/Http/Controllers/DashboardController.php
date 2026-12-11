<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $courses = Course::where('user_id', Auth::id())
            ->orderBy('start_time')
            ->get();

        return view('dashboard', [
            'title' => 'Dashboard',
            'posts' => $courses,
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
