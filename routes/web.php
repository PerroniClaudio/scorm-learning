<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Web\CourseWebController;
use App\Http\Controllers\Web\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Courses
    Route::prefix('courses')->name('courses.')->group(function () {
        Route::get('/', [CourseWebController::class, 'index'])->name('index');
        Route::get('/create', [CourseWebController::class, 'create'])->name('create');
        Route::post('/', [CourseWebController::class, 'store'])->name('store');
        Route::get('/{course}', [CourseWebController::class, 'show'])->name('show');
        Route::get('/{course}/edit', [CourseWebController::class, 'edit'])->name('edit');
        Route::put('/{course}', [CourseWebController::class, 'update'])->name('update');
        Route::delete('/{course}', [CourseWebController::class, 'destroy'])->name('destroy');

        // Course enrollment
        Route::post('/{course}/enroll', [CourseWebController::class, 'enroll'])->name('enroll');
        Route::delete('/{course}/unenroll', [CourseWebController::class, 'unenroll'])->name('unenroll');

        // SCORM management
        Route::post('/{course}/scorm/upload', [CourseWebController::class, 'uploadScorm'])->name('scorm.upload');
        Route::get('/{course}/scorm/{scormPackage}/launch', [CourseWebController::class, 'launchScorm'])->name('scorm.launch');
        Route::get('/{course}/scorm/{scormPackage}/player', [CourseWebController::class, 'playerScorm'])->name('scorm.player');
        Route::delete('/{course}/scorm/{scormPackage}', [CourseWebController::class, 'destroyScorm'])->name('scorm.destroy');
    });

    // Admin routes (will be protected by policies in controllers)
    // Admin routes
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [App\Http\Controllers\Web\AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/users', [App\Http\Controllers\Web\AdminController::class, 'users'])->name('users.index');
        Route::get('/users/{user}/edit', [App\Http\Controllers\Web\AdminController::class, 'userEdit'])->name('users.edit');
        Route::put('/users/{user}', [App\Http\Controllers\Web\AdminController::class, 'userUpdate'])->name('users.update');
        Route::delete('/users/{user}', [App\Http\Controllers\Web\AdminController::class, 'userDestroy'])->name('users.destroy');
    });

    // User settings
    Route::get('/settings', function () {
        return redirect()->route('profile.edit')->with('info', 'Usa il profilo per modificare le impostazioni');
    })->name('settings');
});

require __DIR__.'/auth.php';
