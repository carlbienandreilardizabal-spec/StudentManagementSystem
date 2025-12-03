<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\Admin\StudentSubjController;
use App\Http\Controllers\Admin\ActivityLogController;
use Illuminate\Support\Facades\Route;

// Public welcome page
Route::get('/', function () {
    return view('welcome');
});

// Dashboard (authenticated users only)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Profile routes (authenticated users only)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin routes for managing the SMS
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    // Students
    Route::resource('students', StudentController::class);
    
    // Enroll/Drop subjects for students
    Route::post('students/{student}/enroll', [StudentController::class, 'enroll'])->name('students.enroll');
    Route::post('students/{student}/drop', [StudentController::class, 'drop'])->name('students.drop');

    // Other resources
    Route::resource('courses', CourseController::class);
    Route::resource('subjects', SubjectController::class);
    Route::resource('student-subjs', StudentSubjController::class);
    Route::resource('activity-logs', ActivityLogController::class);
});

require __DIR__.'/auth.php';
