<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LockerController;
use App\Http\Controllers\CardController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Loker API (untuk ESP32)
Route::post('/locker/tap', [LockerController::class, 'handleTap']);
Route::post('/locker/update', [LockerController::class, 'update']);
Route::post('/locker/notify', [LockerController::class, 'notifyLeftBehind']);
Route::get('/locker/status', [LockerController::class, 'status']);
Route::post('/locker/heartbeat', [LockerController::class, 'heartbeat']);

// Kartu API
Route::get('/cards/{uid}/check', [CardController::class, 'check']);
