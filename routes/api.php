<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

dd('api');

Route::get('/tasks', [TaskController::class, 'index']);
Route::post('/tasks', [TaskController::class, 'store']);
Route::put('/tasks/{tasks}', [TaskController::class, 'update']);
Route::delete('/tasks/{tasks}', [TaskController::class, 'destroy']);
