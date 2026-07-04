<?php

use App\Http\Controllers\AchievementFileController;
use App\Livewire\Admin\ManageUsers;
use App\Livewire\Auth\Login;
use App\Livewire\Faculty\Dashboard as FacultyDashboard;
use App\Livewire\Student\Dashboard as StudentDashboard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Defined explicitly here so it doesn't depend on how Breeze's routes/auth.php
// happens to name/implement logout in this Laravel version.
Route::post('/logout', function (Request $request) {
    Auth::guard('web')->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->middleware('auth')->name('logout');

Route::middleware(['auth'])->group(function () {

    // Smart redirect based on role
    Route::get('/dashboard', function () {
        return match (auth()->user()->role) {
            'student' => redirect()->route('student.dashboard'),
            'faculty' => redirect()->route('faculty.dashboard'),
            'admin' => redirect()->route('admin.users'),
        };
    })->name('dashboard');

    Route::get('/student/dashboard', StudentDashboard::class)
        ->middleware('role:student')
        ->name('student.dashboard');

    Route::get('/faculty/dashboard', FacultyDashboard::class)
        ->middleware('role:faculty')
        ->name('faculty.dashboard');

    Route::get('/admin/users', ManageUsers::class)
        ->middleware('role:admin')
        ->name('admin.users');

    Route::get('/achievements/{achievement}/file', [AchievementFileController::class, 'show'])
        ->name('achievements.file');
});

require __DIR__ . '/auth.php';

// Registered AFTER auth.php on purpose: Laravel's route table is keyed by
// method+URI, so whichever GET /login route is registered LAST wins for
// actual request handling. This guarantees our role-aware Login component
// is what actually runs, regardless of what auth.php also declared for /login.
Route::get('/login', Login::class)
    ->middleware('guest')
    ->name('login');
