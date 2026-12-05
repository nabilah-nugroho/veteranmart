<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MeetingPointController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

// Halaman Web Admin
Route::middleware(['auth', 'verified', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::view('/', 'admin.dashboard')->name('dashboard');
        Route::view('/pengguna', 'admin.users.index')->name('users.index');
        Route::view('/produk', 'admin.products.index')->name('products.index');
        Route::view('/kategori', 'admin.categories.index')->name('categories.index');
        Route::view('/meeting-point', 'admin.meeting-points.index')->name('meeting-points.index');
        Route::view('/laporan', 'admin.reports.index')->name('reports.index');
        Route::get('/laporan/{report}', fn (int $report) => view('admin.reports.show', ['reportId' => $report]))->name('reports.show');

        Route::redirect('/users', '/admin/pengguna');
        Route::redirect('/products', '/admin/produk');
        Route::redirect('/categories', '/admin/kategori');
        Route::redirect('/meeting-points', '/admin/meeting-point');
        Route::redirect('/reports', '/admin/laporan');
    });

// Endpoint API Admin (menggunakan session web auth + admin middleware)
Route::middleware(['auth', 'verified', 'admin'])
    ->prefix('api/admin')
    ->name('api.admin.')
    ->group(function (): void {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::patch('/users/{user}/status', [UserController::class, 'updateStatus'])->name('users.update-status');

        Route::get('/products', [ProductController::class, 'index'])->name('products.index');
        Route::patch('/products/{product}/status', [ProductController::class, 'updateStatus'])->name('products.update-status');
        Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

        Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::match(['put', 'patch'], '/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
        
        Route::get('/meeting-points', [MeetingPointController::class, 'index'])->name('meeting-points.index');
        Route::post('/meeting-points', [MeetingPointController::class, 'store'])->name('meeting-points.store');
        Route::match(['put', 'patch'], '/meeting-points/{meetingPoint}', [MeetingPointController::class, 'update'])->name('meeting-points.update');
        Route::delete('/meeting-points/{meetingPoint}', [MeetingPointController::class, 'destroy'])->name('meeting-points.destroy');
        
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/{report}', [ReportController::class, 'show'])->name('reports.show');
        Route::patch('/reports/{report}/status', [ReportController::class, 'updateStatus'])->name('reports.update-status');
        });