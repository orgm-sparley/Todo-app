<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TasksController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

////READ////
Route::get('/', [TasksController::class, 'index'])->name('tasks.index');
Route::get('/tasks', [TasksController::class, 'index']);

////CREATE////  
Route::get('/tasks/create', [TasksController::class, 'create'])->name('tasks.create');
Route::post('/tasks', [TasksController::class, 'store'])->name('tasks.store');

/// COMPLETED TASKS ////
Route::get('/tasks/completed', [TasksController::class, 'completed'])->name('tasks.completed');

///READ ID///
Route::get('/tasks/{id}', [TasksController::class, 'detail'])->name('tasks.detail');




/// UPDATE////
Route::get('/tasks/{id}/edit', [TasksController::class, 'edit'])->name('tasks.edit');
Route::put('/tasks/{id}', [TasksController::class, 'update'])->name('tasks.update');


/// DELETE////
Route::delete('/tasks/{id}', [TasksController::class, 'delete'])->name('tasks.delete');

/// COMPLETE TASK ////
Route::patch('/tasks/{id}/complete', [TasksController::class, 'complete'])->name('tasks.complete');


/// SET DUE DATE ////
Route::patch('/tasks/{id}/due-date', [TasksController::class, 'setDueDate'])->name('tasks.setDueDate');

});