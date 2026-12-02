use App\Http\Controllers\MeetingPointController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ReportController;

// Endpoint Publik / Meeting Point
prefix: Route::get('/meeting-points', [MeetingPointController::class, 'index']);
Route::get('/reviews', [ReviewController::class, 'index']);

// Endpoint yang memerlukan Login (Authentication)
Route::middleware('auth:sanctum')->group(function () {
    // Orders
    Route::get('/orders', [OrderController::class, 'index']);
    Route::post('/orders', [OrderController::class, 'store']);
    Route::get('/orders/{order}', [OrderController::class, 'show']);
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus']);

    // Reviews
    Route::get('/reviews', [ReviewController::class, 'index']);
    Route::post('/orders/{order}/reviews', [ReviewController::class, 'store']);

    // Reports
    Route::post('/reports', [ReportController::class, 'store']);
    Route::get('/admin/reports', [ReportController::class, 'index']);
    Route::get('/admin/reports/{report}', [ReportController::class, 'show']);
    Route::patch('/admin/reports/{report}/status', [ReportController::class, 'updateStatus']);
});