<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\EventBroadcastMail;
use App\Models\Booking;
use App\Models\Event;
use App\Models\Ticket;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OrganizerAttendeeController extends Controller
{
    public function index(Request $request, Event $event): JsonResponse
    {
        Gate::authorize('update', $event);

        $perPage = min(50, max(1, (int) $request->integer('per_page', 8)));
        $ticketTypeIds = $event->ticketTypes()->pluck('id');

        $bookings = Booking::with([
            'user:id,name,email',
            'ticketType:id,name,price',
            'promoCode:id,code',
            'tickets:id,booking_id,token,checked_in_at',
        ])
            ->whereIn('ticket_type_id', $ticketTypeIds)
            ->latest()
            ->paginate($perPage);

        return response()->json($bookings);
    }

    public function exportCsv(Event $event): StreamedResponse
    {
        Gate::authorize('update', $event);

        $ticketTypeIds = $event->ticketTypes()->pluck('id');
        $filename = "attendees-event-{$event->id}.csv";

        return response()->streamDownload(function () use ($ticketTypeIds) {
            $out = fopen('php://output', 'w');
            fputcsv($out, [
                'Booking ID',
                'Attendee Name',
                'Email',
                'Ticket Tier',
                'Ticket Token',
                'Booking Status',
                'Amount Paid',
                'Discount',
                'Checked In At',
            ]);

            Ticket::with(['user:id,name,email', 'ticketType:id,name', 'booking:id,status,total_amount,discount_amount'])
                ->whereIn('ticket_type_id', $ticketTypeIds)
                ->orderBy('id')
                ->chunk(200, function ($tickets) use ($out) {
                    foreach ($tickets as $ticket) {
                        fputcsv($out, [
                            $ticket->booking_id,
                            $ticket->user?->name ?? 'Guest',
                            $ticket->user?->email ?? '',
                            $ticket->ticketType?->name ?? '',
                            $ticket->token,
                            $ticket->booking?->status ?? 'confirmed',
                            $ticket->booking?->total_amount ?? '0.00',
                            $ticket->booking?->discount_amount ?? '0.00',
                            $ticket->checked_in_at?->toDateTimeString() ?? '',
                        ]);
                    }
                });

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function broadcast(Request $request, Event $event): JsonResponse
    {
        Gate::authorize('update', $event);

        $validated = $request->validate([
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        $ticketTypeIds = $event->ticketTypes()->pluck('id');

        $recipients = Booking::with('user')
            ->whereIn('ticket_type_id', $ticketTypeIds)
            ->where('status', 'confirmed')
            ->get()
            ->pluck('user')
            ->filter()
            ->unique('id')
            ->values();

        foreach ($recipients as $recipient) {
            Mail::to($recipient)->queue(new EventBroadcastMail(
                $event,
                $recipient,
                $validated['subject'],
                $validated['message'],
            ));
        }

        return response()->json([
            'message' => "Broadcast email queued for {$recipients->count()} attendee(s).",
            'recipients_count' => $recipients->count(),
        ]);
    }
}
