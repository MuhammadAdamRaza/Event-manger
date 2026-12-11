<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\CheckInController;
use App\Http\Controllers\Api\EventController;
use App\Http\Controllers\Api\OrganizerAttendeeController;
use App\Http\Controllers\Api\PromoCodeController;
use App\Http\Controllers\Api\StripeWebhookController;
use App\Http\Controllers\Api\TicketTypeController;
use App\Http\Controllers\Api\WaitlistController;
use Illuminate\Support\Facades\Route;

// Stripe Webhook (server-side payment confirmation & refund sync)
Route::post('/webhooks/stripe', [StripeWebhookController::class, 'handle']);

Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
    Route::post('/reset-password', [AuthController::class, 'resetPassword']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);
    });
});

Route::get('/events', [EventController::class, 'index']);
Route::get('/events/{event}', [EventController::class, 'show']);
Route::get('/events/{event}/ticket-types', [TicketTypeController::class, 'index']);
Route::post('/events/{event}/promo-codes/validate', [PromoCodeController::class, 'validateCode']);
Route::get('/tickets/{token}/qr', [BookingController::class, 'ticketQr'])->whereUuid('token');

Route::middleware(['auth:sanctum', 'role:organizer'])->group(function () {
    Route::get('/organizer/events', [EventController::class, 'myEvents']);
    Route::get('/organizer/pending-events', [EventController::class, 'pending']);
    Route::post('/events/{event}/approve', [EventController::class, 'approve']);
    Route::post('/events/{event}/reject', [EventController::class, 'reject']);
    Route::put('/events/{event}', [EventController::class, 'update']);
    Route::patch('/events/{event}', [EventController::class, 'update']);
    Route::delete('/events/{event}', [EventController::class, 'destroy']);

    Route::post('/events/{event}/ticket-types', [TicketTypeController::class, 'store']);
    Route::put('/events/{event}/ticket-types/{ticketType}', [TicketTypeController::class, 'update']);
    Route::patch('/events/{event}/ticket-types/{ticketType}', [TicketTypeController::class, 'update']);
    Route::delete('/events/{event}/ticket-types/{ticketType}', [TicketTypeController::class, 'destroy']);

    // Organizer Promo Codes, Attendees, CSV Export & Email Broadcast
    Route::get('/events/{event}/promo-codes', [PromoCodeController::class, 'index']);
    Route::post('/events/{event}/promo-codes', [PromoCodeController::class, 'store']);
    Route::delete('/events/{event}/promo-codes/{promoCode}', [PromoCodeController::class, 'destroy']);

    Route::get('/organizer/events/{event}/attendees', [OrganizerAttendeeController::class, 'index']);
    Route::get('/organizer/events/{event}/attendees/export', [OrganizerAttendeeController::class, 'exportCsv']);
    Route::post('/organizer/events/{event}/broadcast', [OrganizerAttendeeController::class, 'broadcast']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/my-events', [EventController::class, 'mySubmissions']);
    Route::post('/events', [EventController::class, 'store']);

    Route::get('/bookings', [BookingController::class, 'index']);
    Route::post('/payments/intent', [BookingController::class, 'createPaymentIntent'])->middleware('throttle:bookings');
    Route::post('/payments/checkout-session', [BookingController::class, 'createCheckoutSession'])->middleware('throttle:bookings');
    Route::post('/bookings', [BookingController::class, 'store'])->middleware('throttle:bookings');
    Route::get('/bookings/{booking}', [BookingController::class, 'show']);
    Route::post('/bookings/{booking}/refund', [BookingController::class, 'refund']);
    Route::delete('/bookings/{booking}', [BookingController::class, 'destroy']);
    Route::get('/bookings/{booking}/pdf', [BookingController::class, 'downloadPdf']);

    // Waitlist for sold-out ticket types
    Route::get('/waitlist', [WaitlistController::class, 'index']);
    Route::post('/ticket-types/{ticketType}/waitlist', [WaitlistController::class, 'store']);
    Route::delete('/waitlist/{waitlist}', [WaitlistController::class, 'destroy']);
});

Route::middleware(['auth:sanctum', 'role:staff,organizer'])->group(function () {
    Route::get('/check-in/recent', [CheckInController::class, 'recent']);
    Route::post('/check-in', [CheckInController::class, 'store'])->middleware('throttle:check-in');
});
