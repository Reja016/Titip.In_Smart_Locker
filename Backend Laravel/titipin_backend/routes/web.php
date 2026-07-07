<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CardController;

Route::get('/', function () {
    return redirect()->route('admin.dashboard');
});

// Admin Dashboard Routes
Route::prefix('admin')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/cards', [CardController::class, 'index'])->name('admin.cards');
    Route::post('/cards', [CardController::class, 'store'])->name('admin.cards.store');
    Route::delete('/cards/{id}', [CardController::class, 'destroy'])->name('admin.cards.destroy');
    Route::get('/sessions', [DashboardController::class, 'sessions'])->name('admin.sessions');
});
