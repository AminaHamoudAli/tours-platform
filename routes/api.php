<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\{
    AuthController,
    TourController,
    BookingController,
    PaymentController,
    TourImageController,
    TourReviewController,
    NotificationController,
    MediaFileController,
    PaymentWebhookController,
    TransactionController,
    RefundController,
    BookingLogController,
    SettingsController,
    SystemLogController,
    ProviderDocumentController,
    ProviderPayoutController,
    CancellationPolicyController
};
use App\Http\Controllers\Api\UserController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::prefix('v1')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    // Cancellation policies
    Route::get('/cancellation-policies', [CancellationPolicyController::class, 'index']);
    Route::get('/cancellation-policies/{policy}', [CancellationPolicyController::class, 'show']);
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::prefix('v1')->middleware('auth:sanctum')->group(function () {

    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Notifications
    Route::apiResource('notifications', NotificationController::class)->except(['update']);
    Route::patch('notifications/{notification}/read', [NotificationController::class, 'markAsRead']);

    // Tours
    Route::apiResource('tour-reviews', TourReviewController::class);
    Route::get('tours/{tour}/reviews', [TourReviewController::class, 'indexByTour']);
    Route::apiResource('tour-images', TourImageController::class);
    Route::get('tours/{tour}/images', [TourImageController::class, 'indexByTour']);

    // Booking Logs
    Route::apiResource('booking-logs', BookingLogController::class);
    Route::get('bookings/{booking}/logs', [BookingLogController::class, 'indexByBooking']);
    Route::post('bookings/{booking}/logs', [BookingLogController::class, 'storeByBooking']);

    // Transactions
    Route::apiResource('transactions', TransactionController::class);
    Route::get('payments/{payment}/transactions', [TransactionController::class, 'indexByPayment']);
    Route::get('users/{user}/transactions', [TransactionController::class, 'indexByUser']);
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {

    // Users
    Route::apiResource('users', UserController::class);

    // Tours & Bookings & Payments
    Route::prefix('v1')->group(function () {
        Route::apiResource('tours', TourController::class);
        Route::apiResource('bookings', BookingController::class);

        // Nested Payments under bookings
        Route::prefix('bookings/{booking}')->group(function () {
            Route::get('payments', [PaymentController::class, 'indexByBooking']);
            Route::post('payments', [PaymentController::class, 'storeByBooking']);
        });

        Route::apiResource('payments', PaymentController::class)->except(['store']);
    });

    // Refunds
    Route::apiResource('refunds', RefundController::class);
    Route::get('payments/{payment}/refunds', [RefundController::class, 'indexByPayment']);
    Route::post('payments/{payment}/refunds', [RefundController::class, 'storeByPayment']);

    // Payment Webhooks
    Route::apiResource('payment-webhooks', PaymentWebhookController::class);
    Route::get('payments/{payment}/webhooks', [PaymentWebhookController::class, 'indexByPayment']);
    Route::post('payments/{payment}/webhooks', [PaymentWebhookController::class, 'storeByPayment']);

    // Media Files
    Route::apiResource('media-files', MediaFileController::class);

    // Provider Documents & Payouts
    Route::apiResource('provider-documents', ProviderDocumentController::class);
    Route::apiResource('provider-payouts', ProviderPayoutController::class);

    // System Logs & Settings
    Route::apiResource('system-logs', SystemLogController::class);
    Route::apiResource('settings', SettingsController::class);

    // Cancellation Policies
    Route::post('/tours/{tour}/cancellation-policies', [CancellationPolicyController::class, 'store']);
    Route::put('/cancellation-policies/{policy}', [CancellationPolicyController::class, 'update']);
    Route::delete('/cancellation-policies/{policy}', [CancellationPolicyController::class, 'destroy']);
});
