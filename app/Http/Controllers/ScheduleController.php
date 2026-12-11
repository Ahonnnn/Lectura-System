<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function index(): View
    {
        $courses = Course::where('user_id', Auth::id())
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get();

        return view('schedule.index', [
            'title' => 'Schedule',
            'courses' => $courses,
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
            'color_theme' => ['nullable', 'string', 'max:50'],
        ]);

        Course::create([
            ...$validated,
            'user_id' => Auth::id(),
            'slug' => Str::slug($validated['title']) . '-' . Str::lower(Str::random(5)),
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
            'color_theme' => ['nullable', 'string', 'max:50'],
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
