<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\LessonController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect()->route('students.index');
});

// Students routes
Route::resource('students', StudentController::class);
Route::get('students/report', [StudentController::class, 'report'])->name('students.report');

// Teachers routes
Route::resource('teachers', TeacherController::class);
Route::get('teachers/report', [TeacherController::class, 'report'])->name('teachers.report');

// Lessons routes
Route::resource('lessons', LessonController::class);
Route::get('lessons/report', [LessonController::class, 'report'])->name('lessons.report');
