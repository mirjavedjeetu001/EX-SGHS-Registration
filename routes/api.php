<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\ProfileController;
use App\Http\Controllers\Api\V1\EventController;
use App\Http\Controllers\Api\V1\BatchmateController;
use App\Http\Controllers\Api\V1\DonationController;
use App\Http\Controllers\Api\V1\MiscController;
use App\Http\Controllers\Api\V1\ChatController;
use App\Http\Controllers\Api\V1\ChatRequestController;
use App\Http\Controllers\Api\V1\FcmController;
use App\Http\Controllers\Api\V1\NotificationController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Public routes (no auth required)
Route::prefix('v1')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/send-otp', [AuthController::class, 'sendOtp']);
    Route::post('/verify-otp', [AuthController::class, 'verifyOtp']);
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
    Route::get('/settings', [MiscController::class, 'settings']);
    Route::get('/advertisements', [MiscController::class, 'advertisements']);
    Route::get('/batchwise-chart', [MiscController::class, 'batchwiseChart']);
    Route::get('/br-list', [MiscController::class, 'brList']);
});

// Authenticated routes (Sanctum token required)
Route::prefix('v1')->middleware('auth:sanctum')->group(function () {
    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // Profile
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::post('/profile/update', [ProfileController::class, 'update']);
    Route::get('/dashboard', [ProfileController::class, 'dashboard']);
    Route::get('/id-card', [ProfileController::class, 'idCard']);

    // Events
    Route::get('/events', [EventController::class, 'index']);
    Route::get('/events/{id}', [EventController::class, 'show']);
    Route::get('/my-registrations', [EventController::class, 'myRegistrations']);
    Route::post('/events/{id}/register', [EventController::class, 'register']);
    Route::post('/events/{id}/add-guests', [EventController::class, 'addGuests']);

    // Batchmates (with advanced filters)
    Route::get('/batchmates/search', [BatchmateController::class, 'search']);
    Route::get('/batchmates/my-batch', [BatchmateController::class, 'myBatch']);
    Route::get('/batchmates/batches', [BatchmateController::class, 'batches']);
    Route::get('/batchmates/{id}', [BatchmateController::class, 'memberDetail']);

    // Donations
    Route::get('/donations', [DonationController::class, 'index']);
    Route::post('/donations', [DonationController::class, 'store']);

    // Chat Requests
    Route::post('/chat/request', [ChatRequestController::class, 'sendRequest']);
    Route::get('/chat/requests', [ChatRequestController::class, 'myRequests']);
    Route::post('/chat/requests/{id}/accept', [ChatRequestController::class, 'accept']);
    Route::post('/chat/requests/{id}/decline', [ChatRequestController::class, 'decline']);
    Route::get('/chat/request-status/{userId}', [ChatRequestController::class, 'status']);

    // Chat (modern messenger-style)
    Route::get('/chat/conversations', [ChatController::class, 'conversations']);
    Route::get('/chat/messages/{userId}', [ChatController::class, 'messages']);
    Route::post('/chat/send', [ChatController::class, 'send']);
    Route::delete('/chat/messages/{id}', [ChatController::class, 'deleteMessage']);
    Route::post('/chat/mark-read/{userId}', [ChatController::class, 'markAsRead']);
    Route::get('/chat/unread-count', [ChatController::class, 'unreadCount']);

    // FCM Token
    Route::post('/fcm/token', [FcmController::class, 'storeToken']);
    Route::delete('/fcm/token', [FcmController::class, 'removeToken']);

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead']);
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead']);
    Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount']);
});
