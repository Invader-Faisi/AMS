<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RolePermissionController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function (){return view('dashboard');})->name('dashboard');
    Route::resource('users', UserController::class);
    Route::get('attendance/report', [AttendanceController::class, 'report'])->name('attendance.report');
    Route::get('attendance/grading', [AttendanceController::class, 'grading'])->name('attendance.grading');
    Route::get('attendance/student-attendance', [AttendanceController::class, 'studentAttendance'])->name('attendance.student-attendance');
    Route::post('attendance/mark-student-attendance', [AttendanceController::class, 'markStudentAttendance'])->name('attendance.mark-student-attendance');
    Route::resource('attendance', AttendanceController::class);
    Route::resource('leave', LeaveController::class);
    Route::resource('tasks', TaskController::class);
});

Route::middleware(['auth','verified', 'role:admin'])->group(function () {
    Route::get('/roles-permissions', [RolePermissionController::class, 'index'])->name('roles-permissions.index');
    Route::post('/roles', [RolePermissionController::class, 'storeRole'])->name('roles.store');
    Route::delete('/roles/{role}', [RolePermissionController::class, 'destroyRole'])->name('roles.destroy');
    Route::post('/permissions', [RolePermissionController::class, 'storePermission'])->name('permissions.store');
    Route::delete('/permissions/{permission}', [RolePermissionController::class, 'destroyPermission'])->name('permissions.destroy');
    Route::post('/roles/{role}/permissions', [RolePermissionController::class, 'assignPermissions'])->name('roles.permissions.assign');
    Route::post('/users/{user}/roles', [RolePermissionController::class, 'assignRoles'])->name('users.roles.assign');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
