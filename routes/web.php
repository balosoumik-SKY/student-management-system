<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Models\Student;
use App\Models\Course;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('home');
});

Route::get('/students', [StudentController::class, 'index']);
Route::get('/courses', [CourseController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Auth Required Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {

        $totalStudents = Student::count();
        $totalCourses = Course::count();
        $latestStudents = Student::latest()->take(5)->get();

        return view('dashboard', compact(
            'totalStudents',
            'totalCourses',
            'latestStudents'
        ));

    })->name('dashboard');


    /*
    |--------------------------
    | Student Routes
    |--------------------------
    */

    Route::get('/add_students', function () {
        return view('add_students');
    });

    Route::post('/students/store', [StudentController::class, 'store'])->name('student.store');

    Route::get('/student/edit/{id}', [StudentController::class, 'edit']);

    Route::put('/student/update/{id}', [StudentController::class, 'update']);

    Route::delete('/student/delete/{id}', [StudentController::class, 'delete']);


    /*
    |--------------------------
    | Course Routes
    |--------------------------
    */

    Route::get('/add_course', function () {
        return view('add_course');
    });

    Route::get('/courses/create', [CourseController::class, 'create']);

    Route::post('/courses/store', [CourseController::class, 'store']);

    Route::get('/courses/edit/{id}', [CourseController::class, 'edit']);

    Route::put('/courses/update/{id}', [CourseController::class, 'update']);

    Route::delete('/courses/delete/{id}', [CourseController::class, 'destroy']);

});


/*
|--------------------------------------------------------------------------
| Profile Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});


require __DIR__.'/auth.php';

