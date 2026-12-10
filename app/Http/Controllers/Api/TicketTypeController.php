<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\TicketType;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TicketTypeController extends Controller
{
    public function index(Event $event): JsonResponse
    {
        return response()->json($event->ticketTypes);
    }

    public function store(Request $request, Event $event): JsonResponse
    {
        Gate::authorize('update', $event);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'capacity' => ['required', 'integer', 'min:1'],
        ]);

        $ticketType = $event->ticketTypes()->create($validated);

        return response()->json($ticketType, 201);
    }

    public function update(Request $request, Event $event, TicketType $ticketType): JsonResponse
    {
        Gate::authorize('update', $event);

        if ($ticketType->event_id !== $event->id) {
            return response()->json(['message' => 'Ticket type does not belong to this event.'], 404);
        }

        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'price' => ['sometimes', 'numeric', 'min:0'],
            'capacity' => ['sometimes', 'integer', 'min:' . $ticketType->sold_count],
        ]);

        $ticketType->update($validated);

        return response()->json($ticketType);
    }

    public function destroy(Event $event, TicketType $ticketType): JsonResponse
    {
        Gate::authorize('update', $event);

        if ($ticketType->event_id !== $event->id) {
            return response()->json(['message' => 'Ticket type does not belong to this event.'], 404);
        }

        if ($ticketType->sold_count > 0) {
            return response()->json(['message' => 'Cannot delete ticket type with sold tickets.'], 422);
        }

        $ticketType->delete();

        return response()->json(['message' => 'Ticket type deleted successfully.']);
    }
}
