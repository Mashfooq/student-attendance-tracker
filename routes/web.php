<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AttendanceController;

Route::get('/', function () {
    return redirect()->route('students.index');
});

// Student routes
Route::resource('students', StudentController::class);

// Attendance routes
Route::get('/attendance/today', [AttendanceController::class, 'today'])->name('attendance.today');
Route::post('/attendance/today', [AttendanceController::class, 'storeToday'])->name('attendance.store-today');
Route::get('/attendance/{student}', [AttendanceController::class, 'show'])->name('attendance.show');
