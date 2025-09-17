<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

// Default route now shows Todo List
Route::get('/', [TaskController::class, 'index']);

// Add new task
Route::post('/tasks', [TaskController::class, 'store']);

// Toggle completed
Route::get('/tasks/{id}/update', [TaskController::class, 'update']);

// Delete task
Route::get('/tasks/{id}/delete', [TaskController::class, 'destroy']);
