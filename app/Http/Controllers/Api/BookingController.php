<?php

namespace App\Http\Controllers\Api;

use App\Contracts\PaymentGateway;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Models\PromoCode;
use App\Models\TicketType;
use App\Services\BookingFulfillmentService;
use App\Services\TicketPdfService;
use App\Services\WaitlistService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class BookingController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $perPage = min(24, max(1, (int) $request->integer('per_page', 5)));

        $bookings = Booking::with([
            'ticketType.event:id,title,category,image_url,venue,city,starts_at,ends_at',
            'tickets',
            'promoCode:id,code,discount_type,discount_value',
        ])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate($perPage);

        return response()->json($bookings);
    }

    public function show(Request $request, Booking $booking): JsonResponse
    {
        if ($booking->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        return response()->json($booking->load(['ticketType.event', 'tickets', 'promoCode']));
    }

    public function createPaymentIntent(Request $request, PaymentGateway $gateway): JsonResponse
    {
        $validated = $request->validate([
            'ticket_type_id' => ['required', 'integer', 'exists:ticket_types,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:10'],
            'promo_code' => ['nullable', 'string', 'max:50'],
        ]);

        $ticketType = TicketType::findOrFail($validated['ticket_type_id']);
        $subtotal = (float) bcmul((string) $ticketType->price, (string) $validated['quantity'], 2);
        $discount = $this->resolvePromoDiscount($ticketType->event_id, $validated['promo_code'] ?? null, $subtotal);
        $amount = max(0, round($subtotal - $discount, 2));

        $intent = $gateway->createIntent($amount, 'pkr', [
            'user_id' => (string) $request->user()->id,
            'ticket_type_id' => (string) $ticketType->id,
            'quantity' => (string) $validated['quantity'],
            'promo_code' => (string) ($validated['promo_code'] ?? ''),
        ]);

        return response()->json([
            'subtotal' => $subtotal,
            'discount' => $discount,
            'amount' => $amount,
            'intent' => $intent,
        ]);
    }

    public function createCheckoutSession(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'ticket_type_id' => ['required', 'integer', 'exists:ticket_types,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:10'],
            'promo_code' => ['nullable', 'string', 'max:50'],
        ]);

        $ticketType = TicketType::with('event:id,title')->findOrFail($validated['ticket_type_id']);

        if ($ticketType->availableSeats() < $validated['quantity']) {
            throw ValidationException::withMessages([
                'quantity' => ["Only {$ticketType->availableSeats()} seat(s) remaining for {$ticketType->name}."],
            ]);
        }

        $subtotal = (float) bcmul((string) $ticketType->price, (string) $validated['quantity'], 2);
        $promoCodeText = ! empty($validated['promo_code']) ? strtoupper(trim($validated['promo_code'])) : null;
        $discount = $this->resolvePromoDiscount($ticketType->event_id, $promoCodeText, $subtotal);
        $finalTotal = max(0, round($subtotal - $discount, 2));

        if ($finalTotal <= 0) {
            return response()->json([
                'free' => true,
                'amount' => 0,
            ]);
        }

        $unitAmount = max(100, (int) round(($finalTotal / $validated['quantity']) * 100));

        $stripe = new \Stripe\StripeClient((string) config('services.stripe.secret'));
        $query = http_build_query(array_filter([
            'checkout' => 'success',
            'ticket_type_id' => $ticketType->id,
            'quantity' => $validated['quantity'],
            'promo_code' => $promoCodeText,
        ]));

        $session = $stripe->checkout->sessions->create([
            'mode' => 'payment',
            'customer_email' => $request->user()->email,
            'line_items' => [[
                'price_data' => [
                    'currency' => 'pkr',
                    'unit_amount' => $unitAmount,
                    'product_data' => [
                        'name' => ($ticketType->event?->title ?? 'Event') . ' — ' . $ticketType->name
                            . ($promoCodeText ? " (Promo: {$promoCodeText})" : ''),
                    ],
                ],
                'quantity' => $validated['quantity'],
            ]],
            'metadata' => [
                'user_id' => (string) $request->user()->id,
                'ticket_type_id' => (string) $ticketType->id,
                'quantity' => (string) $validated['quantity'],
                'promo_code' => (string) ($promoCodeText ?? ''),
            ],
            'success_url' => url('/tickets?' . $query . '&session_id={CHECKOUT_SESSION_ID}'),
            'cancel_url' => url('/events/' . $ticketType->event_id . '?checkout=cancelled'),
        ]);

        return response()->json([
            'id' => $session->id,
            'url' => $session->url,
            'discount' => $discount,
            'amount' => $finalTotal,
        ]);
    }

    public function store(StoreBookingRequest $request, BookingFulfillmentService $fulfillment): JsonResponse
    {
        $validated = $request->validated();

        $booking = $fulfillment->fulfill(
            user: $request->user(),
            ticketTypeId: (int) $validated['ticket_type_id'],
            quantity: (int) $validated['quantity'],
            promoCodeText: $validated['promo_code'] ?? null,
            paymentIntentId: $validated['payment_intent_id'] ?? null,
            stripeSessionId: $validated['stripe_session_id'] ?? null,
        );

        return response()->json($booking, 201);
    }

    public function downloadPdf(Request $request, Booking $booking, TicketPdfService $pdfService): Response|JsonResponse
    {
        if ($booking->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $pdfBinary = $pdfService->generateForBooking($booking);

        return response($pdfBinary, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "attachment; filename=\"tickets-booking-{$booking->id}.pdf\"",
        ]);
    }

    public function refund(
        Request $request,
        Booking $booking,
        PaymentGateway $gateway,
        WaitlistService $waitlistService,
    ): JsonResponse {
        $booking->loadMissing('ticketType.event');
        $isOwner = $booking->user_id === $request->user()->id;
        $isEventOrganizer = $request->user()->isOrganizer()
            && $booking->ticketType?->event?->organizer_id === $request->user()->id;

        if (! $isOwner && ! $isEventOrganizer) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        if ($booking->status === 'refunded') {
            return response()->json(['message' => 'Booking has already been refunded.'], 422);
        }

        if ($booking->tickets()->whereNotNull('checked_in_at')->exists()) {
            return response()->json(['message' => 'Cannot refund a booking that already has checked-in tickets.'], 422);
        }

        $refundId = null;
        if ($booking->payment_intent_id && str_starts_with($booking->payment_intent_id, 'pi_')) {
            try {
                $refund = $gateway->refund($booking->payment_intent_id);
                $refundId = $refund['id'];
            } catch (\Throwable $e) {
                return response()->json(['message' => 'Refund failed: ' . $e->getMessage()], 422);
            }
        } elseif ((float) $booking->total_amount > 0) {
            $refundId = 're_manual_' . $booking->id;
        }

        $ticketType = null;
        DB::transaction(function () use ($booking, $refundId, &$ticketType) {
            $ticketType = TicketType::where('id', $booking->ticket_type_id)
                ->lockForUpdate()
                ->first();

            if ($ticketType) {
                $ticketType->decrement('sold_count', min($ticketType->sold_count, $booking->quantity));
            }

            $booking->tickets()->delete();
            $booking->update([
                'status' => 'refunded',
                'refund_id' => $refundId,
                'refunded_at' => now(),
            ]);
        });

        $notified = $ticketType ? $waitlistService->offerNextSeats($ticketType->fresh()) : 0;

        return response()->json([
            'message' => 'Booking refunded and seats released.',
            'refund_id' => $refundId,
            'waitlist_notified' => $notified,
            'booking' => $booking->fresh(['ticketType.event', 'tickets']),
        ]);
    }

    public function destroy(
        Request $request,
        Booking $booking,
        PaymentGateway $gateway,
        WaitlistService $waitlistService,
    ): JsonResponse {
        if ($booking->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        if ($booking->tickets()->whereNotNull('checked_in_at')->exists()) {
            return response()->json(['message' => 'Cannot cancel a booking that already has checked-in tickets.'], 422);
        }

        $refundId = null;
        if ($booking->status !== 'refunded' && $booking->payment_intent_id && str_starts_with($booking->payment_intent_id, 'pi_')) {
            try {
                $refund = $gateway->refund($booking->payment_intent_id);
                $refundId = $refund['id'];
            } catch (\Throwable) {
                // Allow cancellation even if test intent cannot be refunded online
            }
        }

        $ticketType = null;
        DB::transaction(function () use ($booking, &$ticketType) {
            if ($booking->status !== 'refunded') {
                $ticketType = TicketType::where('id', $booking->ticket_type_id)
                    ->lockForUpdate()
                    ->first();

                if ($ticketType) {
                    $ticketType->decrement('sold_count', min($ticketType->sold_count, $booking->quantity));
                }
            }

            $booking->delete();
        });

        $notified = $ticketType ? $waitlistService->offerNextSeats($ticketType->fresh()) : 0;

        return response()->json([
            'message' => $refundId ? 'Booking cancelled, refunded, and seats released.' : 'Booking cancelled and seats released.',
            'refund_id' => $refundId,
            'waitlist_notified' => $notified,
        ]);
    }

    public function ticketQr(string $token): Response
    {
        $svg = QrCode::format('svg')->size(220)->margin(1)->generate($token);

        return response((string) $svg, 200, [
            'Content-Type' => 'image/svg+xml',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }

    private function resolvePromoDiscount(int $eventId, ?string $promoCodeText, float $subtotal): float
    {
        if (! $promoCodeText) {
            return 0.0;
        }

        $promo = PromoCode::where('event_id', $eventId)
            ->whereRaw('UPPER(code) = ?', [strtoupper(trim($promoCodeText))])
            ->first();

        if (! $promo || ! $promo->isValid()) {
            throw ValidationException::withMessages([
                'promo_code' => ['This promo code is invalid, expired, or has reached its usage limit.'],
            ]);
        }

        return $promo->calculateDiscount($subtotal);
    }
}
