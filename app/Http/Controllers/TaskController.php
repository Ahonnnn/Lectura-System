<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TaskController extends Controller
{
    public function index(): View
    {
        $userId = Auth::id();

        $tasks = Task::with('course')
            ->where('user_id', $userId)
            ->orderBy('is_completed')
            ->orderBy('due_date')
            ->orderBy('due_time')
            ->get();

        $courses = Course::where('user_id', $userId)
            ->orderBy('title')
            ->get();

        return view('tasks.index', [
            'title' => 'Daftar Tugas',
            'tasks' => $tasks,
            'courses' => $courses,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'course_id' => ['nullable', 'exists:courses,id'],
            'title' => ['required', 'string', 'max:255'],
            'due_date' => ['required', 'date'],
            'due_time' => ['nullable', 'date_format:H:i'],
            'task_type' => ['required', 'in:individu,kelompok'],
            'notes' => ['nullable', 'string'],
            'wa_reminder' => ['nullable', 'boolean'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,zip,rar,txt,jpg,jpeg,png', 'max:10240'],
        ]);

        if (! empty($validated['course_id'])) {
            abort_unless(
                Course::where('id', $validated['course_id'])->where('user_id', Auth::id())->exists(),
                403
            );
        }

        $attachmentPath = null;
        $attachmentName = null;

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $attachmentName = $file->getClientOriginalName();
            $attachmentPath = $file->store('task-attachments', 'public');
        }

        Task::create([
            'user_id' => Auth::id(),
            'course_id' => $validated['course_id'] ?? null,
            'title' => $validated['title'],
            'due_date' => $validated['due_date'],
            'due_time' => $validated['due_time'] ?? null,
            'task_type' => $validated['task_type'],
            'notes' => $validated['notes'] ?? null,
            'attachment_path' => $attachmentPath,
            'attachment_name' => $attachmentName,
            'wa_reminder' => $request->boolean('wa_reminder'),
        ]);

        return back()->with('status', 'Tugas baru berhasil ditambahkan.');
    }

    public function update(Request $request, Task $task): RedirectResponse
    {
        abort_if($task->user_id !== Auth::id(), 403);

        $validated = $request->validate([
            'course_id' => ['nullable', 'exists:courses,id'],
            'title' => ['required', 'string', 'max:255'],
            'due_date' => ['required', 'date'],
            'due_time' => ['nullable', 'date_format:H:i'],
            'task_type' => ['required', 'in:individu,kelompok'],
            'notes' => ['nullable', 'string'],
            'wa_reminder' => ['nullable', 'boolean'],
            'remove_attachment' => ['nullable', 'boolean'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,zip,rar,txt,jpg,jpeg,png', 'max:10240'],
        ]);

        if (! empty($validated['course_id'])) {
            abort_unless(
                Course::where('id', $validated['course_id'])->where('user_id', Auth::id())->exists(),
                403
            );
        }

        $attachmentPath = $task->attachment_path;
        $attachmentName = $task->attachment_name;

        // Hapus lampiran lama jika pengguna mencentang hapus atau mengunggah file pengganti
        if ($request->boolean('remove_attachment') && ! $request->hasFile('attachment')) {
            if ($attachmentPath && Storage::disk('public')->exists($attachmentPath)) {
                Storage::disk('public')->delete($attachmentPath);
            }
            $attachmentPath = null;
            $attachmentName = null;
        }

        if ($request->hasFile('attachment')) {
            if ($attachmentPath && Storage::disk('public')->exists($attachmentPath)) {
                Storage::disk('public')->delete($attachmentPath);
            }
            $file = $request->file('attachment');
            $attachmentName = $file->getClientOriginalName();
            $attachmentPath = $file->store('task-attachments', 'public');
        }

        $task->update([
            'course_id' => $validated['course_id'] ?? null,
            'title' => $validated['title'],
            'due_date' => $validated['due_date'],
            'due_time' => $validated['due_time'] ?? null,
            'task_type' => $validated['task_type'],
            'notes' => $validated['notes'] ?? null,
            'attachment_path' => $attachmentPath,
            'attachment_name' => $attachmentName,
            'wa_reminder' => $request->boolean('wa_reminder'),
        ]);

        return back()->with('status', 'Perubahan tugas berhasil disimpan.');
    }

    public function toggle(Task $task): RedirectResponse
    {
        abort_if($task->user_id !== Auth::id(), 403);

        $task->update([
            'is_completed' => ! $task->is_completed,
        ]);

        return back()->with('status', $task->is_completed ? 'Tugas ditandai selesai.' : 'Tugas dikembalikan ke daftar aktif.');
    }

    public function downloadAttachment(Task $task): BinaryFileResponse
    {
        abort_if($task->user_id !== Auth::id(), 403);
        abort_if(! $task->attachment_path || ! Storage::disk('public')->exists($task->attachment_path), 404);

        return response()->download(
            Storage::disk('public')->path($task->attachment_path),
            $task->attachment_name ?: basename($task->attachment_path)
        );
    }

    public function destroy(Task $task): RedirectResponse
    {
        abort_if($task->user_id !== Auth::id(), 403);

        if ($task->attachment_path && Storage::disk('public')->exists($task->attachment_path)) {
            Storage::disk('public')->delete($task->attachment_path);
        }

        $task->delete();

        return back()->with('status', 'Tugas berhasil dihapus.');
    }
}
