<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AttendanceController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/students', [StudentController::class, 'index'])
    ->name('students.index');

Route::get('/students/create', [StudentController::class, 'create'])
    ->name('students.create');

Route::get('/attendances', [AttendanceController::class, 'index'])
    ->name('attendances.index');

Route::get('/attendances/create', [AttendanceController::class, 'create'])
    ->name('attendances.create');
