<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MeetingPointController;
use App\Http\Controllers\RegisteredUserController;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('landing'))->name('landing');
Route::get('/login', [AuthController::class, 'create'])->name('login');
Route::post('/login', [AuthController::class, 'store'])
    ->middleware('throttle:login')
    ->name('login.store');
Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
Route::post('/register', [RegisteredUserController::class, 'store'])
    ->middleware('throttle:registration')
    ->name('register.store');
Route::post('/logout', [AuthController::class, 'destroy'])->middleware('auth')->name('logout');

Route::get('/email/verify', function () {
    return view('auth.verify-email');
})->middleware('auth')->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    if ($request->user()->markEmailAsVerified()) {
        event(new Verified($request->user()));
    }

    $request->user()->forceFill(['status' => 'active'])->save();

    return redirect()->route('dashboard')->with('status', 'Email berhasil diverifikasi.');
})->middleware(['auth', 'signed', 'throttle:6,1'])->name('verification.verify');

Route::post('/email/verification-notification', function (Request $request) {
    if ($request->user()->hasVerifiedEmail()) {
        return redirect()->route('dashboard');
    }

    $request->user()->sendEmailVerificationNotification();

    return back()->with('status', 'Link verifikasi sudah dikirim ulang.');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');

Route::view('/dashboard', 'dashboard')->middleware(['auth', 'verified'])->name('dashboard');
Route::view('/produk', 'products.index')->name('products.index');

Route::middleware(['auth', 'verified', 'admin'])
    ->prefix('admin')
    ->group(function (): void {
        Route::resource('meeting-points', MeetingPointController::class)->except(['show']);
    });

foreach (glob(__DIR__ . '/features/*.php') ?: [] as $featureRoute) {
    require $featureRoute;
}

if (file_exists(__DIR__ . '/favorites.php')) {
    require __DIR__ . '/favorites.php';
}
