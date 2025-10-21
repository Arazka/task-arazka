<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// })->middleware('auth');

Route::middleware('auth')->group(function () {
    // dashboard/home
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard.index');

    // tasks
    Route::get('/tasks/data', [TaskController::class, 'getData'])->name('tasks.data');
    Route::resource('tasks', TaskController::class);

    // users
    Route::get('/users/profile', [UserController::class, 'updateProfile'])->name('update.profile')->middleware('isUser');
    Route::middleware('isAdmin')->group(function () {
        Route::get('/users/data', [UserController::class, 'getData'])->name('users.data');
        Route::resource('users', UserController::class);
    });
});
