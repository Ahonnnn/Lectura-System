<?php

use App\Models\Course;
use App\Models\Task;
use Illuminate\Support\Facades\Route;

// Route::view('/', 'welcome')->name('home');

// Route::middleware(['auth', 'verified'])->group(function () {
//     Route::view('dashboard', 'dashboard')->name('dashboard');
// });

// require __DIR__.'/settings.php';

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    return view('home', ['name' => 'Ahonn']);
});

Route::get('/dashboard', function () {
    return view('dashboard', ['title' => 'Hello', 'posts' => Course::all()]);
});

Route::get('/schedule/{course:slug}', function (Course $course) {

    // $course = Course::find($id);

    return view('schedule_single', ['title' => 'Single Post', 'post' => $course]);
});

Route::get('/schedule', function () {
    return view('schedule', ['title' => 'Organize Your Schedule']);
});

Route::get('/tasks', function () {
    return view('tasks', ['title' => 'Organize Your Tasks', 'tasks' => Task::all()]);
});

Route::get('/tasks/{task:title}', function (Task $task) {
    return view('tasks_detail', ['title' => 'Detail Task', 'task' => $task]);
});
