<?php

use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\TaskController;
use App\Models\Course;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Route::view('/', 'welcome')->name('home');

// Route::middleware(['auth', 'verified'])->group(function () {
//     Route::view('dashboard', 'dashboard')->name('dashboard');
// });

// require __DIR__.'/settings.php';

// Route::get('/', function () {
//     return view('welcome');
// });

// Redirect halaman utama
Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
})->name('home');

// Rute untuk Tamu (Belum Login)
Route::middleware('guest')->group(function () {
    // Login & Register Manual
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);

    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);

    // Google OAuth (Laravel Socialite)
    Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('auth.google');
    Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');
});

// Rute Terproteksi (Wajib Login)
Route::middleware('auth')->group(function () {
    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Dashboard & Absensi
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/courses/{course}/toggle-attendance', [DashboardController::class, 'toggleAttendance'])
        ->name('courses.toggle-attendance');

    // Tasks & Reminders
    Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
    Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::patch('/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
    Route::patch('/tasks/{task}/toggle', [TaskController::class, 'toggle'])->name('tasks.toggle');
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');

    // Schedule & Courses
    Route::get('/schedule', [ScheduleController::class, 'index'])->name('schedule.index');
    Route::post('/schedule', [ScheduleController::class, 'store'])->name('schedule.store');
    Route::get('/schedule/{course:slug}', [ScheduleController::class, 'show'])->name('schedule.show');
    Route::patch('/schedule/{course}', [ScheduleController::class, 'update'])->name('schedule.update');
    Route::delete('/schedule/{course}', [ScheduleController::class, 'destroy'])->name('schedule.destroy');
});

// Route::get('/schedule/{course:slug}', function (Course $course) {

//     // $course = Course::find($id);

//     return view('schedule_single', ['title' => 'Single Post', 'post' => $course]);
// });

// Route::get('/schedule', function () {
//     return view('schedule', ['title' => 'Organize Your Schedule']);
// });

// Route::get('/tasks', function () {
//     return view('tasks', ['title' => 'Organize Your Tasks', 'tasks' => Task::all()]);
// });

// Route::get('/tasks/{task:title}', function (Task $task) {
//     return view('tasks_detail', ['title' => 'Detail Task', 'task' => $task]);
// });


