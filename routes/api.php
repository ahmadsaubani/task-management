<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->group(function () {
    Route::prefix('/user')->group(function () {
        Route::post('/refresh', [AuthController::class, 'refresh']);
        Route::post('/logout', [AuthController::class, 'logout']);
    });
    Route::prefix('/tasks')->group(function () {
        Route::get('/', [TaskController::class, 'getAllTaskByUser']);
        Route::get('/{id}', [TaskController::class, 'getTaskById']);
        Route::post('/', [TaskController::class, 'createTask']);
        Route::put('/{id}', [TaskController::class, 'updateTaskById']);
        Route::delete('/{id}', [TaskController::class, 'deleteTaskById']);
    });
});
