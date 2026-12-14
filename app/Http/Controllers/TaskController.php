<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(): View
    {
        $tasks = Task::with('course')
            ->where('user_id', Auth::id())
            ->orderBy('is_completed')
            ->orderBy('due_date')
            ->orderBy('due_time')
            ->get();

        $courses = Course::where('user_id', Auth::id())
            ->orderBy('title')
            ->get();

        return view('tasks.index', [
            'title' => 'Tasks',
            'tasks' => $tasks,
            'courses' => $courses,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'course_id' => [
                'nullable',
                Rule::exists('courses', 'id')->where('user_id', Auth::id()),
            ],
            'title' => ['required', 'string', 'max:255'],
            'due_date' => ['required', 'date'],
            'due_time' => ['nullable', 'date_format:H:i'],
            'task_type' => ['required', 'in:individu,kelompok'],
            'notes' => ['nullable', 'string'],
            'wa_reminder' => ['boolean'],
        ]);

        Task::create([
            ...$validated,
            'user_id' => Auth::id(),
            'wa_reminder' => $request->boolean('wa_reminder'),
            'is_completed' => false,
        ]);

        return back()->with('status', 'Tugas berhasil ditambahkan.');
    }

    public function update(Request $request, Task $task): RedirectResponse
    {
        abort_if($task->user_id !== Auth::id(), 403);

        $validated = $request->validate([
            'course_id' => [
                'nullable',
                Rule::exists('courses', 'id')->where('user_id', Auth::id()),
            ],
            'title' => ['required', 'string', 'max:255'],
            'due_date' => ['required', 'date'],
            'due_time' => ['nullable', 'date_format:H:i'],
            'notes' => ['nullable', 'string'],
            'is_completed' => ['sometimes', 'boolean'],
        ]);

        $task->update($validated);

        return back()->with('status', 'Tugas berhasil diperbarui.');
    }

    public function toggle(Task $task): RedirectResponse
    {
        abort_if($task->user_id !== Auth::id(), 403);

        $task->update([
            'is_completed' => ! $task->is_completed,
        ]);

        return back();
    }

    public function destroy(Task $task): RedirectResponse
    {
        abort_if($task->user_id !== Auth::id(), 403);

        $task->delete();

        return back()->with('status', 'Tugas berhasil dihapus.');
    }
}
