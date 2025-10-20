<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BatcheController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\EnrollmentController;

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
    return view('home');
});

Route::get('/home', function () {
    return view('home');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*  ------------- PARTIE BREEZE AUTHENTIFICATION -----------------*/

Route::middleware(['auth'])->group(function(){

    Route::get('/dahsboard', function () {
        return view('dashboard');
    })->name('dashboard');
    
    Route::resource('/students',StudentController::class);
    Route::resource('/teachers',TeacherController::class);
    Route::resource('/enrollments',EnrollmentController::class);

}); 

/*Route::resource('/students',StudentController::class);
Route::resource('/teachers',TeacherController::class);
Route::resource('/enrollments',EnrollmentController::class);*/

Route::resource('/courses',CourseController::class);
Route::resource('/batches',BatcheController::class);


