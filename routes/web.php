<?php

use App\Http\Controllers\TasksController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TasksController::class, 'index'])->name('tasks.index');
Route::get('/tasks', [TasksController::class, 'index']);
Route::get('/tasks/create', [TasksController::class, 'create'])->name('tasks.create');
Route::post('/tasks', [TasksController::class, 'store'])->name('tasks.store');

Route::patch('/tasks/{id}', [TasksController::class, 'update'])->name('tasks.update');

Route::delete('/tasks/{id}', [TasksController::class, 'delete'])->name('tasks.delete');