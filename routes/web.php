<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\LessonController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('courses', CourseController::class)->withTrashed();
Route::patch('courses/{course}/restore', [CourseController::class, 'restore'])->name('courses.restore');

Route::get('lessons', [LessonController::class, 'overview'])->name('lessons.index');
Route::get('courses/{course}/lessons', [LessonController::class, 'index'])->name('courses.lessons.index');
Route::get('courses/{course}/lessons/create', [LessonController::class, 'create'])->name('courses.lessons.create');
Route::post('courses/{course}/lessons', [LessonController::class, 'store'])->name('courses.lessons.store');
Route::get('courses/{course}/lessons/{lesson}/edit', [LessonController::class, 'edit'])->name('courses.lessons.edit');
Route::put('courses/{course}/lessons/{lesson}', [LessonController::class, 'update'])->name('courses.lessons.update');
Route::delete('courses/{course}/lessons/{lesson}', [LessonController::class, 'destroy'])->name('courses.lessons.destroy');

Route::get('enrollments', [EnrollmentController::class, 'index'])->name('enrollments.index');
Route::get('enrollments/create', [EnrollmentController::class, 'create'])->name('enrollments.create');
Route::post('enrollments', [EnrollmentController::class, 'store'])->name('enrollments.store');
