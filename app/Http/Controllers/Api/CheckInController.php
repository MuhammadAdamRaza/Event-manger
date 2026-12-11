<?php

namespace App\Http\Controllers\Api;

use App\Events\TicketCheckedIn;
use App\Http\Controllers\Controller;
use App\Http\Requests\CheckInRequest;
use App\Models\Event;
use App\Models\Ticket;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CheckInController extends Controller
{
    public function recent(Request $request): JsonResponse
    {
        $perPage = min(50, max(1, (int) $request->integer('per_page', 6)));
        $eventId = $request->filled('event_id') ? (int) $request->integer('event_id') : null;
        $search = trim((string) $request->string('search', ''));

        $baseQuery = Ticket::query();
        if ($eventId) {
            $baseQuery->whereHas('ticketType', fn ($q) => $q->where('event_id', $eventId));
        }

        $totalIssued = (clone $baseQuery)->count();
        $totalCheckedIn = (clone $baseQuery)->whereNotNull('checked_in_at')->count();

        $recentQuery = Ticket::with(['user:id,name,email', 'ticketType.event:id,title,venue,city'])
            ->whereNotNull('checked_in_at');

        if ($eventId) {
            $recentQuery->whereHas('ticketType', fn ($q) => $q->where('event_id', $eventId));
        }

        if ($search !== '') {
            $term = '%' . $search . '%';
            $recentQuery->where(function ($q) use ($term) {
                $q->where('token', 'like', $term)
                    ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', $term)->orWhere('email', 'like', $term));
            });
        }

        $recent = $recentQuery->latest('checked_in_at')->paginate($perPage);

        $events = Event::where('status', 'approved')
            ->orderBy('starts_at', 'asc')
            ->get(['id', 'title', 'venue', 'city', 'starts_at']);

        return response()->json([
            'stats' => [
                'checked_in' => $totalCheckedIn,
                'total_issued' => $totalIssued,
                'remaining' => max(0, $totalIssued - $totalCheckedIn),
            ],
            'events' => $events,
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
            $ticket = Ticket::with(['user:id,name,email', 'ticketType.event:id,title,venue,city'])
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

        $ticket = Ticket::with(['user:id,name,email', 'ticketType.event:id,title,venue,city'])
            ->where('token', $validated['token'])
            ->first();

        TicketCheckedIn::dispatch($ticket);

        return response()->json([
            'message' => 'Check-in successful.',
            'ticket' => $ticket,
        ]);
    }
}
