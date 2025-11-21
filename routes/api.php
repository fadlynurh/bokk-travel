<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ArmadaController;

// PUBLIC
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// PROTECTED (Harus login)
Route::middleware('auth:sanctum')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout']);

    // ARMADA CRUD (Hanya bisa diakses setelah login)
    Route::get('/armada', [ArmadaController::class, 'index']);
    Route::post('/armada', [ArmadaController::class, 'store']);
    Route::get('/armada/{id}', [ArmadaController::class, 'show']);
    Route::put('/armada/{id}', [ArmadaController::class, 'update']);
    Route::delete('/armada/{id}', [ArmadaController::class, 'destroy']);
});
