<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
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

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'ticket_type_id' => ['required', 'integer', 'exists:ticket_types,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:10'],
        ]);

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

    public function ticketQr(string $token): Response
    {
        $svg = QrCode::format('svg')->size(220)->margin(1)->generate($token);

        return response((string) $svg, 200, [
            'Content-Type' => 'image/svg+xml',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }
}
