<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

/*
 Web Routes — Dashboard & Profil User (vmart13)
*/
Route::middleware(['web', 'auth', 'verified'])->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [AccountController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [AccountController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [AccountController::class, 'update'])->name('profile.update');
});

/*
 API Routes — Dashboard & Profil User (vmart13)
 Catatan untuk Lead: Endpoint ini siap digabungkan ke routes/api.php

*/
Route::prefix('api')
    ->middleware(['web', 'throttle:api', 'auth', 'verified'])
    ->group(function (): void {
        Route::get('/me', [AccountController::class, 'me'])->name('api.me.show');
        Route::patch('/me', [AccountController::class, 'updateMe'])->name('api.me.update');
        Route::get('/dashboard/summary', [DashboardController::class, 'summary'])->name('api.dashboard.summary');
    });