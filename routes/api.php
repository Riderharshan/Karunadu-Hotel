<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\{RoomApiController, AuthApiController, NotificationApiController};

/*
|--------------------------------------------------------------------------
| API Routes - /api/v1/...
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {

    // Public API
    Route::get('/rooms', [RoomApiController::class, 'index']);
    Route::get('/rooms/featured', [RoomApiController::class, 'featured']);
    Route::get('/rooms/types', [RoomApiController::class, 'types']);
    Route::get('/rooms/{room}', [RoomApiController::class, 'show']);
    Route::post('/rooms/check-availability', [RoomApiController::class, 'checkAvailability']);

    // Auth API
    Route::post('/auth/login', [AuthApiController::class, 'login']);

    // Protected API (Sanctum)
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/auth/logout', [AuthApiController::class, 'logout']);
        Route::get('/auth/me', [AuthApiController::class, 'me']);

        // Notifications
        Route::get('/notifications', [NotificationApiController::class, 'index']);
        Route::get('/notifications/unread', [NotificationApiController::class, 'unread']);
        Route::post('/notifications/{notification}/read', [NotificationApiController::class, 'markRead']);
        Route::post('/notifications/read-all', [NotificationApiController::class, 'markAllRead']);

        // Staff Call Requests (Admin/Staff only)
        Route::middleware('admin')->group(function () {
            Route::get('/staff-calls/pending', [NotificationApiController::class, 'getPendingCalls']);
            Route::post('/staff-calls/{call}/acknowledge', [NotificationApiController::class, 'acknowledgeCall']);
            Route::post('/staff-calls/{call}/complete', [NotificationApiController::class, 'completeCall']);
        });
    });
});
