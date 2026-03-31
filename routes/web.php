<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', [EnrollmentController::class, 'index']);

Route::resource('students', StudentController::class)->only(['index', 'store']);
Route::resource('courses', CourseController::class)->only(['index', 'store']);
Route::resource('enrollments', EnrollmentController::class)->only(['index', 'store', 'destroy']);
