<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class EventController extends Controller
{
    public function index(): JsonResponse
    {
        $events = Event::with(['organizer:id,name,email', 'ticketTypes'])
            ->latest('starts_at')
            ->paginate(15);

        return response()->json($events);
    }

    public function store(Request $request): JsonResponse
    {
        Gate::authorize('create', Event::class);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'venue' => ['required', 'string', 'max:255'],
            'starts_at' => ['required', 'date', 'after:now'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
        ]);

        $event = $request->user()->events()->create($validated);

        return response()->json($event->load('ticketTypes'), 201);
    }

    public function show(Event $event): JsonResponse
    {
        return response()->json($event->load(['organizer:id,name,email', 'ticketTypes']));
    }

    public function update(Request $request, Event $event): JsonResponse
    {
        Gate::authorize('update', $event);

        $validated = $request->validate([
            'title' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'venue' => ['sometimes', 'string', 'max:255'],
            'starts_at' => ['sometimes', 'date'],
            'ends_at' => ['sometimes', 'date', 'after:starts_at'],
        ]);

        $event->update($validated);

        return response()->json($event->fresh('ticketTypes'));
    }

    public function destroy(Event $event): JsonResponse
    {
        Gate::authorize('delete', $event);

        $event->delete();

        return response()->json(['message' => 'Event deleted successfully.']);
    }
}
