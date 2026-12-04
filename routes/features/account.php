<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth', 'verified'])->group(function (): void {
    Route::get('/profile', [AccountController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [AccountController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [AccountController::class, 'update'])->name('profile.update');
});

Route::prefix('api')
    ->middleware(['web', 'throttle:api', 'auth', 'verified'])
    ->group(function (): void {
        Route::get('/me', [AccountController::class, 'me'])->name('api.me.show');
        Route::patch('/me', [AccountController::class, 'updateMe'])->name('api.me.update');
        Route::get('/dashboard/summary', [DashboardController::class, 'summary'])->name('api.dashboard.summary');
    });