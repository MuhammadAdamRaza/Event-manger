<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\TicketType;
use App\Models\User;
use App\Services\BookingFulfillmentService;
use App\Services\WaitlistService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Stripe\Exception\SignatureVerificationException;
use Stripe\Webhook;
use UnexpectedValueException;

class StripeWebhookController extends Controller
{
    public function handle(
        Request $request,
        BookingFulfillmentService $fulfillment,
        WaitlistService $waitlistService,
    ): JsonResponse {
        $payload = $request->getContent();
        $sigHeader = (string) $request->header('Stripe-Signature', '');
        $secret = (string) config('services.stripe.webhook_secret', '');

        if ($secret !== '') {
            try {
                $event = Webhook::constructEvent($payload, $sigHeader, $secret);
                $type = $event->type;
                $object = $event->data->object->toArray();
            } catch (SignatureVerificationException|UnexpectedValueException) {
                return response()->json(['message' => 'Invalid Stripe webhook signature.'], 400);
            }
        } else {
            $decoded = json_decode($payload, true);
            if (! is_array($decoded) || empty($decoded['type'])) {
                return response()->json(['message' => 'Invalid webhook payload.'], 400);
            }
            $type = $decoded['type'];
            $object = $decoded['data']['object'] ?? [];
        }

        if ($type === 'checkout.session.completed') {
            $metadata = $object['metadata'] ?? [];
            $userId = isset($metadata['user_id']) ? (int) $metadata['user_id'] : null;
            $ticketTypeId = isset($metadata['ticket_type_id']) ? (int) $metadata['ticket_type_id'] : null;
            $quantity = isset($metadata['quantity']) ? max(1, (int) $metadata['quantity']) : 1;
            $promoCode = ! empty($metadata['promo_code']) ? (string) $metadata['promo_code'] : null;
            $sessionId = ! empty($object['id']) ? (string) $object['id'] : null;
            $paymentIntentId = ! empty($object['payment_intent']) ? (string) $object['payment_intent'] : $sessionId;

            if ($userId && $ticketTypeId) {
                $user = User::find($userId);
                if ($user) {
                    $booking = $fulfillment->fulfill(
                        user: $user,
                        ticketTypeId: $ticketTypeId,
                        quantity: $quantity,
                        promoCodeText: $promoCode,
                        paymentIntentId: $paymentIntentId,
                        stripeSessionId: $sessionId,
                    );

                    return response()->json([
                        'received' => true,
                        'booking_id' => $booking->id,
                    ]);
                }
            }
        }

        if ($type === 'charge.refunded') {
            $paymentIntentId = $object['payment_intent'] ?? null;
            if ($paymentIntentId) {
                $booking = Booking::where('payment_intent_id', $paymentIntentId)
                    ->where('status', '!=', 'refunded')
                    ->first();

                if ($booking) {
                    $ticketType = null;
                    DB::transaction(function () use ($booking, &$ticketType) {
                        $ticketType = TicketType::where('id', $booking->ticket_type_id)->lockForUpdate()->first();
                        if ($ticketType) {
                            $ticketType->decrement('sold_count', min($ticketType->sold_count, $booking->quantity));
                        }
                        $booking->tickets()->delete();
                        $booking->update([
                            'status' => 'refunded',
                            'refunded_at' => now(),
                        ]);
                    });

                    if ($ticketType) {
                        $waitlistService->offerNextSeats($ticketType->fresh());
                    }
                }
            }
        }

        return response()->json(['received' => true]);
    }
}
