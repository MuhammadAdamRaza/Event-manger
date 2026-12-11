<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Event;
use App\Models\Ticket;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class EventController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Event::with(['organizer:id,name,email', 'ticketTypes'])
            ->where('status', 'approved');

        if ($request->filled('category') && $request->string('category')->toString() !== 'All') {
            $query->where('category', $request->string('category')->toString());
        }

        if ($request->filled('city') && $request->string('city')->toString() !== 'All') {
            $query->where('city', $request->string('city')->toString());
        }

        if ($request->filled('search')) {
            $term = '%' . $request->string('search')->toString() . '%';
            $query->where(function ($q) use ($term) {
                $q->where('title', 'like', $term)
                    ->orWhere('venue', 'like', $term)
                    ->orWhere('city', 'like', $term)
                    ->orWhere('category', 'like', $term);
            });
        }

        $perPage = min(24, max(1, (int) $request->integer('per_page', 9)));
        $events = $query->orderBy('starts_at', 'asc')->paginate($perPage);

        return response()->json($events);
    }

    public function myEvents(Request $request): JsonResponse
    {
        $user = $request->user();
        $perPage = min(24, max(1, (int) $request->integer('per_page', 4)));

        $allEvents = Event::with(['ticketTypes'])
            ->where('organizer_id', $user->id)
            ->get();

        $ticketTypeIds = $allEvents->pluck('ticketTypes')->flatten()->pluck('id');
        $totalCapacity = (int) $allEvents->pluck('ticketTypes')->flatten()->sum('capacity');
        $totalSold = (int) $allEvents->pluck('ticketTypes')->flatten()->sum('sold_count');
        $grossRevenue = (float) Booking::whereIn('ticket_type_id', $ticketTypeIds)
            ->where('status', 'confirmed')
            ->sum('total_amount');
        $totalCheckedIn = (int) Ticket::whereIn('ticket_type_id', $ticketTypeIds)
            ->whereNotNull('checked_in_at')
            ->count();

        $paginated = Event::with(['ticketTypes', 'promoCodes'])
            ->withCount([
                'tickets as checked_in_count' => fn ($q) => $q->whereNotNull('checked_in_at'),
            ])
            ->where('organizer_id', $user->id)
            ->orderBy('starts_at', 'asc')
            ->paginate($perPage);

        return response()->json([
            'stats' => [
                'events_count' => $allEvents->count(),
                'total_capacity' => $totalCapacity,
                'total_sold' => $totalSold,
                'gross_revenue' => round($grossRevenue, 2),
                'checked_in_count' => $totalCheckedIn,
            ],
            'events' => $paginated,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        Gate::authorize('create', Event::class);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['sometimes', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'image_url' => ['nullable', 'url', 'max:1024'],
            'venue' => ['required', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'starts_at' => ['required', 'date', 'after:now'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'ticket_types' => ['sometimes', 'array', 'min:1'],
            'ticket_types.*.name' => ['required_with:ticket_types', 'string', 'max:255'],
            'ticket_types.*.price' => ['required_with:ticket_types', 'numeric', 'min:0'],
            'ticket_types.*.capacity' => ['required_with:ticket_types', 'integer', 'min:1'],
        ]);

        $event = DB::transaction(function () use ($request, $validated) {
            $tiers = $validated['ticket_types'] ?? [];
            unset($validated['ticket_types']);

            $validated['status'] = $request->user()->isOrganizer() ? 'approved' : 'pending';
            $event = $request->user()->events()->create($validated);

            foreach ($tiers as $tier) {
                $event->ticketTypes()->create($tier);
            }

            return $event;
        });

        return response()->json($event->load('ticketTypes'), 201);
    }

    public function mySubmissions(Request $request): JsonResponse
    {
        $perPage = min(24, max(1, (int) $request->integer('per_page', 5)));

        $events = Event::with('ticketTypes')
            ->where('organizer_id', $request->user()->id)
            ->latest()
            ->paginate($perPage);

        return response()->json($events);
    }

    public function pending(Request $request): JsonResponse
    {
        $perPage = min(24, max(1, (int) $request->integer('per_page', 4)));

        $events = Event::with(['organizer:id,name,email', 'ticketTypes'])
            ->where('status', 'pending')
            ->latest()
            ->paginate($perPage);

        return response()->json($events);
    }

    public function approve(Event $event): JsonResponse
    {
        $event->update(['status' => 'approved']);

        return response()->json($event->fresh(['organizer:id,name,email', 'ticketTypes']));
    }

    public function reject(Event $event): JsonResponse
    {
        $event->update(['status' => 'rejected']);

        return response()->json($event->fresh(['organizer:id,name,email', 'ticketTypes']));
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
            'category' => ['sometimes', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'image_url' => ['nullable', 'url', 'max:1024'],
            'venue' => ['sometimes', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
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
