<?php

namespace App\Http\Controllers\Api;

use App\Contracts\PaymentGateway;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookingRequest;
use App\Mail\BookingTicketsMail;
use App\Models\Booking;
use App\Models\TicketType;
use App\Services\TicketPdfService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class BookingController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $bookings = Booking::with(['ticketType.event:id,title,category,image_url,venue,city,starts_at,ends_at', 'tickets'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(20);

        return response()->json($bookings);
    }

    public function show(Request $request, Booking $booking): JsonResponse
    {
        if ($booking->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        return response()->json($booking->load(['ticketType.event', 'tickets']));
    }

    public function createPaymentIntent(Request $request, PaymentGateway $gateway): JsonResponse
    {
        $validated = $request->validate([
            'ticket_type_id' => ['required', 'integer', 'exists:ticket_types,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:10'],
        ]);

        $ticketType = TicketType::findOrFail($validated['ticket_type_id']);
        $amount = (float) bcmul((string) $ticketType->price, (string) $validated['quantity'], 2);

        $intent = $gateway->createIntent($amount, 'pkr', [
            'user_id' => (string) $request->user()->id,
            'ticket_type_id' => (string) $ticketType->id,
            'quantity' => (string) $validated['quantity'],
        ]);

        return response()->json([
            'amount' => $amount,
            'intent' => $intent,
        ]);
    }

    public function createCheckoutSession(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'ticket_type_id' => ['required', 'integer', 'exists:ticket_types,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:10'],
        ]);

        $ticketType = TicketType::with('event:id,title')->findOrFail($validated['ticket_type_id']);
        $unitAmount = max(100, (int) round((float) $ticketType->price * 100));

        $stripe = new \Stripe\StripeClient((string) config('services.stripe.secret'));
        $session = $stripe->checkout->sessions->create([
            'mode' => 'payment',
            'customer_email' => $request->user()->email,
            'line_items' => [[
                'price_data' => [
                    'currency' => 'pkr',
                    'unit_amount' => $unitAmount,
                    'product_data' => [
                        'name' => ($ticketType->event?->title ?? 'Event') . ' — ' . $ticketType->name,
                    ],
                ],
                'quantity' => $validated['quantity'],
            ]],
            'success_url' => url('/tickets?checkout=success&session_id={CHECKOUT_SESSION_ID}&ticket_type_id=' . $ticketType->id . '&quantity=' . $validated['quantity']),
            'cancel_url' => url('/events/' . $ticketType->event_id . '?checkout=cancelled'),
        ]);

        return response()->json([
            'id' => $session->id,
            'url' => $session->url,
        ]);
    }

    public function store(StoreBookingRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $booking = DB::transaction(function () use ($request, $validated) {
            /** @var TicketType $ticketType */
            $ticketType = TicketType::where('id', $validated['ticket_type_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $available = $ticketType->capacity - $ticketType->sold_count;

            if ($available < $validated['quantity']) {
                throw ValidationException::withMessages([
                    'quantity' => ["Only {$available} seat(s) remaining for {$ticketType->name}."],
                ]);
            }

            $ticketType->increment('sold_count', $validated['quantity']);

            $booking = Booking::create([
                'user_id' => $request->user()->id,
                'ticket_type_id' => $ticketType->id,
                'quantity' => $validated['quantity'],
                'total_amount' => bcmul((string) $ticketType->price, (string) $validated['quantity'], 2),
                'status' => 'confirmed',
                'payment_intent_id' => $validated['payment_intent_id'] ?? null,
            ]);

            $tickets = [];
            for ($i = 0; $i < $validated['quantity']; $i++) {
                $tickets[] = [
                    'ticket_type_id' => $ticketType->id,
                    'user_id' => $request->user()->id,
                ];
            }
            $booking->tickets()->createMany($tickets);

            return $booking->load(['ticketType.event:id,title,venue,starts_at', 'tickets']);
        });

        Mail::to($request->user())->queue(new BookingTicketsMail($booking));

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

    public function destroy(Request $request, Booking $booking): JsonResponse
    {
        if ($booking->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        if ($booking->tickets()->whereNotNull('checked_in_at')->exists()) {
            return response()->json(['message' => 'Cannot cancel a booking that already has checked-in tickets.'], 422);
        }

        DB::transaction(function () use ($booking) {
            $ticketType = TicketType::where('id', $booking->ticket_type_id)
                ->lockForUpdate()
                ->first();

            if ($ticketType) {
                $ticketType->decrement('sold_count', min($ticketType->sold_count, $booking->quantity));
            }

            $booking->delete();
        });

        return response()->json(['message' => 'Booking cancelled and seats released.']);
    }

    public function ticketQr(string $token): Response
    {
        $svg = QrCode::format('svg')->size(220)->margin(1)->generate($token);

        return response((string) $svg, 200, [
            'Content-Type' => 'image/svg+xml',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }
}
