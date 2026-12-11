<?php

namespace App\Services;

use App\Mail\BookingTicketsMail;
use App\Models\Booking;
use App\Models\PromoCode;
use App\Models\TicketType;
use App\Models\User;
use App\Models\Waitlist;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class BookingFulfillmentService
{
    public function fulfill(
        User $user,
        int $ticketTypeId,
        int $quantity,
        ?string $promoCodeText = null,
        ?string $paymentIntentId = null,
        ?string $stripeSessionId = null,
    ): Booking {
        if ($stripeSessionId) {
            $existing = Booking::with(['ticketType.event:id,title,venue,starts_at', 'tickets', 'promoCode'])
                ->where('stripe_session_id', $stripeSessionId)
                ->first();
            if ($existing) {
                return $existing;
            }
        }

        $booking = DB::transaction(function () use ($user, $ticketTypeId, $quantity, $promoCodeText, $paymentIntentId, $stripeSessionId) {
            if ($stripeSessionId) {
                $existing = Booking::where('stripe_session_id', $stripeSessionId)->lockForUpdate()->first();
                if ($existing) {
                    return $existing->load(['ticketType.event:id,title,venue,starts_at', 'tickets', 'promoCode']);
                }
            }

            /** @var TicketType $ticketType */
            $ticketType = TicketType::where('id', $ticketTypeId)
                ->lockForUpdate()
                ->firstOrFail();

            $available = $ticketType->capacity - $ticketType->sold_count;

            if ($available < $quantity) {
                throw ValidationException::withMessages([
                    'quantity' => ["Only {$available} seat(s) remaining for {$ticketType->name}."],
                ]);
            }

            $subtotal = (float) bcmul((string) $ticketType->price, (string) $quantity, 2);
            $discount = 0.0;
            $promo = null;

            if ($promoCodeText) {
                $promo = PromoCode::where('event_id', $ticketType->event_id)
                    ->whereRaw('UPPER(code) = ?', [strtoupper(trim($promoCodeText))])
                    ->lockForUpdate()
                    ->first();

                if (! $promo || ! $promo->isValid()) {
                    throw ValidationException::withMessages([
                        'promo_code' => ['This promo code is invalid, expired, or has reached its usage limit.'],
                    ]);
                }

                $discount = $promo->calculateDiscount($subtotal);
                $promo->increment('used_count');
            }

            $finalTotal = max(0, round($subtotal - $discount, 2));

            $ticketType->increment('sold_count', $quantity);

            $booking = Booking::create([
                'user_id' => $user->id,
                'ticket_type_id' => $ticketType->id,
                'promo_code_id' => $promo?->id,
                'quantity' => $quantity,
                'total_amount' => number_format($finalTotal, 2, '.', ''),
                'discount_amount' => number_format($discount, 2, '.', ''),
                'status' => 'confirmed',
                'payment_intent_id' => $paymentIntentId,
                'stripe_session_id' => $stripeSessionId,
            ]);

            $tickets = [];
            for ($i = 0; $i < $quantity; $i++) {
                $tickets[] = [
                    'ticket_type_id' => $ticketType->id,
                    'user_id' => $user->id,
                ];
            }
            $booking->tickets()->createMany($tickets);

            Waitlist::where('user_id', $user->id)
                ->where('ticket_type_id', $ticketType->id)
                ->whereIn('status', ['waiting', 'offered'])
                ->update(['status' => 'claimed']);

            return $booking->load(['ticketType.event:id,title,venue,starts_at', 'tickets', 'promoCode']);
        });

        Mail::to($user)->queue(new BookingTicketsMail($booking));

        return $booking;
    }
}
