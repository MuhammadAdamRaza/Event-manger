<?php

namespace App\Http\Controllers\Api;

use App\Events\TicketCheckedIn;
use App\Http\Controllers\Controller;
use App\Http\Requests\CheckInRequest;
use App\Models\Ticket;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CheckInController extends Controller
{
    public function recent(Request $request): JsonResponse
    {
        $perPage = min(50, max(1, (int) $request->integer('per_page', 8)));

        $recent = Ticket::with(['user:id,name,email', 'ticketType.event:id,title,venue'])
            ->whereNotNull('checked_in_at')
            ->latest('checked_in_at')
            ->paginate($perPage);

        $totalCheckedIn = Ticket::whereNotNull('checked_in_at')->count();
        $totalIssued = Ticket::count();

        return response()->json([
            'stats' => [
                'checked_in' => $totalCheckedIn,
                'total_issued' => $totalIssued,
            ],
            'recent' => $recent,
        ]);
    }

    public function store(CheckInRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $updated = Ticket::where('token', $validated['token'])
            ->whereNull('checked_in_at')
            ->update(['checked_in_at' => now()]);

        if ($updated === 0) {
            $ticket = Ticket::with(['user:id,name,email', 'ticketType.event:id,title,venue'])
                ->where('token', $validated['token'])
                ->first();

            if (! $ticket) {
                return response()->json(['message' => 'Ticket not found.'], 404);
            }

            return response()->json([
                'message' => 'Ticket already checked in.',
                'checked_in_at' => $ticket->checked_in_at,
                'ticket' => $ticket,
            ], 409);
        }

        $ticket = Ticket::with(['user:id,name,email', 'ticketType.event:id,title,venue'])
            ->where('token', $validated['token'])
            ->first();

        TicketCheckedIn::dispatch($ticket);

        return response()->json([
            'message' => 'Check-in successful.',
            'ticket' => $ticket,
        ]);
    }
}
