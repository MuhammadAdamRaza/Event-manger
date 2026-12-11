<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TicketType;
use App\Models\Waitlist;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WaitlistController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $perPage = min(24, max(1, (int) $request->integer('per_page', 5)));

        $entries = Waitlist::with(['ticketType.event:id,title,venue,city,starts_at'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate($perPage);

        return response()->json($entries);
    }

    public function store(Request $request, TicketType $ticketType): JsonResponse
    {
        $validated = $request->validate([
            'quantity' => ['sometimes', 'integer', 'min:1', 'max:5'],
        ]);

        $quantity = (int) ($validated['quantity'] ?? 1);

        if ($ticketType->availableSeats() >= $quantity) {
            return response()->json([
                'message' => 'Seats are currently available! You can book directly without joining the waitlist.',
            ], 422);
        }

        $entry = Waitlist::updateOrCreate(
            [
                'user_id' => $request->user()->id,
                'ticket_type_id' => $ticketType->id,
            ],
            [
                'quantity' => $quantity,
                'status' => 'waiting',
                'notified_at' => null,
            ]
        );

        return response()->json([
            'message' => 'You have been added to the waitlist. We will email you automatically if a seat opens up!',
            'waitlist' => $entry->load('ticketType.event:id,title,venue,starts_at'),
        ], 201);
    }

    public function destroy(Request $request, Waitlist $waitlist): JsonResponse
    {
        if ($waitlist->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $waitlist->delete();

        return response()->json(['message' => 'Removed from waitlist.']);
    }
}
