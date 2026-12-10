<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CheckInController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'token' => ['required', 'uuid'],
        ]);

        $updated = Ticket::where('token', $validated['token'])
            ->whereNull('checked_in_at')
            ->update(['checked_in_at' => now()]);

        if ($updated === 0) {
            $ticket = Ticket::where('token', $validated['token'])->first();

            if (! $ticket) {
                return response()->json(['message' => 'Ticket not found.'], 404);
            }

            return response()->json([
                'message' => 'Ticket already checked in.',
                'checked_in_at' => $ticket->checked_in_at,
            ], 409);
        }

        $ticket = Ticket::with(['user:id,name,email', 'ticketType.event:id,title,venue'])
            ->where('token', $validated['token'])
            ->first();

        return response()->json([
            'message' => 'Check-in successful.',
            'ticket' => $ticket,
        ]);
    }
}
