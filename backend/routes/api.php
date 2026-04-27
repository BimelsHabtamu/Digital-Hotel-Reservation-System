<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SocialAuthController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\AdminBookingController;
use App\Http\Controllers\StripePaymentController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ChapaPaymentController;
use App\Http\Controllers\ReportsController;

use App\Http\Controllers\QrController;
use App\Http\Controllers\ChatController;

// ── Public ────────────────────────────────────────────────────────────────────
Route::post('/register',        [AuthController::class, 'register']);
Route::post('/login',           [AuthController::class, 'login']);
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/reset-password',  [AuthController::class, 'resetPassword']);
Route::get('/stats', function () {
    try {
        return response()->json([
            'guests'   => \App\Models\User::where('is_admin', false)->where('is_receptionist', false)->count(),
            'rooms'    => \App\Models\Room::count(),
            'rating'   => round(\App\Models\Review::where('status', 'approved')->avg('rating') ?? 0, 1),
            'bookings' => \App\Models\Booking::whereIn('status', ['confirmed', 'completed'])->count(),
        ]);
    } catch (\Exception $e) {
        return response()->json(['guests' => 0, 'rooms' => 0, 'rating' => 0, 'bookings' => 0]);
    }
});

// AI Chatbot — public so guests can use it without logging in
Route::post('/chat', [ChatController::class, 'chat']);

// Google OAuth
Route::get('/auth/google/redirect', [SocialAuthController::class, 'redirectToGoogle']);
Route::get('/auth/google/callback', [SocialAuthController::class, 'handleGoogleCallback']);
Route::get('/rooms',                    [RoomController::class, 'index']);
Route::get('/rooms/search',             [RoomController::class, 'search']);
Route::get('/rooms/{room}',             [RoomController::class, 'show']);
Route::get('/rooms/{room}/images',      [RoomController::class, 'images']);
Route::get('/rooms/{room}/availability',[RoomController::class, 'availability']);
Route::get('/rooms-by-status',          [RoomController::class, 'byStatus']);
Route::get('/reviews',                  [ReviewController::class, 'index']);
Route::get('/rooms/{room}/reviews',     [ReviewController::class, 'roomReviews']);

// Stripe webhook — must be public
Route::post('/payments/stripe/webhook', [StripePaymentController::class, 'webhook']);
// Chapa webhook — must be public
Route::post('/payments/chapa/webhook',  [ChapaPaymentController::class, 'webhook']);

// ── Authenticated ─────────────────────────────────────────────────────────────
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user',    [AuthController::class, 'user']);
    Route::put('/user/profile', [AuthController::class, 'updateProfile']);
    Route::post('/user/avatar', [AuthController::class, 'uploadAvatar']);

    // Invoices (guests: own bookings only — controller enforces ownership)
    Route::get('/invoices/{booking}/preview',  [InvoiceController::class, 'generate']);
    Route::get('/invoices/{booking}/download', [InvoiceController::class, 'download']);
    Route::get('/invoices/{booking}/stream',   [InvoiceController::class, 'stream']);
    Route::post('/invoices/{booking}/email',   [InvoiceController::class, 'email']);

    // QR Code
    Route::get('/bookings/{booking}/qr',  [QrController::class, 'show']);
    Route::post('/qr/scan',               [QrController::class, 'scan']);
    Route::post('/qr/checkin',            [QrController::class, 'checkIn']);

    // Bookings (guests: own only — controller enforces)
    Route::get('/bookings',           [BookingController::class, 'index']);
    Route::post('/bookings',          [BookingController::class, 'store']);
    Route::get('/bookings/{booking}', [BookingController::class, 'show']);

    // Payments
    Route::get('/payments',            [PaymentController::class, 'index']);
    Route::post('/payments',           [PaymentController::class, 'store']);
    Route::get('/payments/{payment}',  [PaymentController::class, 'show']);
    Route::post('/payments/stripe/intent',  [StripePaymentController::class, 'process']);
    Route::post('/payments/stripe/confirm', [StripePaymentController::class, 'confirm']);
    Route::post('/payments/chapa/initiate', [ChapaPaymentController::class, 'initiate']);
    Route::post('/payments/chapa/verify',   [ChapaPaymentController::class, 'verify']);

    // Reviews (guests)
    Route::post('/reviews',      [ReviewController::class, 'store']);
    Route::get('/my/reviews',    [ReviewController::class, 'myReviews']);

    // ── Staff: Admin + Receptionist ───────────────────────────────────────────
    Route::middleware('can:admin-or-receptionist')->group(function () {

        // Rooms: create & status — both roles; edit & delete — admin only (enforced in controller)
        Route::post('/rooms',                        [RoomController::class, 'store']);
        Route::put('/rooms/{room}',                  [RoomController::class, 'update']);
        Route::post('/rooms/{room}',                 [RoomController::class, 'update']);
        Route::post('/rooms/{room}/images',          [RoomController::class, 'manageImages']);
        Route::delete('/rooms/{room}',               [RoomController::class, 'destroy']);
        Route::patch('/rooms/{room}/status',         [RoomController::class, 'updateStatus']);

        // Bookings management
        Route::patch('/bookings/{booking}/status', [BookingController::class, 'updateStatus']);
        Route::delete('/bookings/{booking}',        [BookingController::class, 'destroy']);

        // Payments: confirm (both roles), refund (admin only — enforced in controller)
        Route::post('/payments/{payment}/confirm', [PaymentController::class, 'confirm']);
        Route::post('/payments/{payment}/refund',  [PaymentController::class, 'refund']);

        // Reviews moderation
        Route::patch('/reviews/{review}/status',       [ReviewController::class, 'updateStatus']);

        Route::prefix('admin')->group(function () {
            // Bookings
            Route::get('/bookings',                  [AdminBookingController::class, 'index']);
            Route::get('/bookings/stats',            [AdminBookingController::class, 'stats']);
            Route::get('/bookings/export',           [AdminBookingController::class, 'export']);
            Route::put('/bookings/{booking}/status', [AdminBookingController::class, 'updateStatus']);

            // Reviews
            Route::get('/reviews/pending',           [ReviewController::class, 'pending']);
            Route::put('/reviews/{review}/approve',  [ReviewController::class, 'approve']);
            Route::put('/reviews/{review}/reject',   [ReviewController::class, 'reject']);
            Route::delete('/reviews/{review}',       [ReviewController::class, 'destroy']);

            // Reports — admin only (enforced in controller via gate)
            Route::prefix('reports')->group(function () {
                Route::get('/occupancy',     [ReportsController::class, 'occupancy']);
                Route::get('/revenue',       [ReportsController::class, 'revenue']);
                Route::get('/popular-rooms', [ReportsController::class, 'popularRooms']);
                Route::get('/cancellations', [ReportsController::class, 'cancellations']);
            });

            // User management — admin only (enforced in controller)
            Route::get('/users',              [AuthController::class, 'listUsers']);
            Route::patch('/users/{user}/role',[AuthController::class, 'updateRole']);
        });
    });
});
