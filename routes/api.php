<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CreneauController;
use App\Http\Controllers\PackController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\SalleController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Routes publiques (pas besoin d'être connecté)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Routes protégées (besoin d'être connecté avec un token)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::apiResource('salles', SalleController::class);
    Route::apiResource('creneaux', CreneauController::class);
    Route::apiResource('packs', PackController::class);
    Route::apiResource('reservations', ReservationController::class);
});
