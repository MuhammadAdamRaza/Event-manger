<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\PromoCode;
use App\Models\TicketType;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class PromoCodeController extends Controller
{
    public function index(Request $request, Event $event): JsonResponse
    {
        Gate::authorize('update', $event);

        $perPage = min(24, max(1, (int) $request->integer('per_page', 10)));

        return response()->json(
            $event->promoCodes()->latest()->paginate($perPage)
        );
    }

    public function store(Request $request, Event $event): JsonResponse
    {
        Gate::authorize('update', $event);

        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:50',
                'alpha_dash',
                Rule::unique('promo_codes', 'code')->where('event_id', $event->id),
            ],
            'discount_type' => ['required', Rule::in(['percent', 'fixed'])],
            'discount_value' => ['required', 'numeric', 'min:0.01'],
            'max_uses' => ['nullable', 'integer', 'min:1'],
            'expires_at' => ['nullable', 'date', 'after:now'],
        ]);

        $validated['code'] = strtoupper(trim($validated['code']));

        if ($validated['discount_type'] === 'percent' && $validated['discount_value'] > 100) {
            return response()->json(['message' => 'Percent discount cannot exceed 100%.'], 422);
        }

        $promo = $event->promoCodes()->create($validated);

        return response()->json($promo, 201);
    }

    public function destroy(Event $event, PromoCode $promoCode): JsonResponse
    {
        Gate::authorize('update', $event);

        if ($promoCode->event_id !== $event->id) {
            return response()->json(['message' => 'Promo code does not belong to this event.'], 404);
        }

        $promoCode->delete();

        return response()->json(['message' => 'Promo code deleted.']);
    }

    public function validateCode(Request $request, Event $event): JsonResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50'],
            'ticket_type_id' => ['required', 'integer', 'exists:ticket_types,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:10'],
        ]);

        $ticketType = TicketType::where('id', $validated['ticket_type_id'])
            ->where('event_id', $event->id)
            ->firstOrFail();

        $promo = PromoCode::where('event_id', $event->id)
            ->whereRaw('UPPER(code) = ?', [strtoupper(trim($validated['code']))])
            ->first();

        if (! $promo || ! $promo->isValid()) {
            return response()->json([
                'valid' => false,
                'message' => 'Promo code is invalid, expired, or fully redeemed.',
            ], 422);
        }

        $subtotal = (float) bcmul((string) $ticketType->price, (string) $validated['quantity'], 2);
        $discount = $promo->calculateDiscount($subtotal);

        return response()->json([
            'valid' => true,
            'code' => $promo->code,
            'discount_type' => $promo->discount_type,
            'discount_value' => (float) $promo->discount_value,
            'subtotal' => $subtotal,
            'discount_amount' => $discount,
            'final_total' => max(0, round($subtotal - $discount, 2)),
        ]);
    }
}
