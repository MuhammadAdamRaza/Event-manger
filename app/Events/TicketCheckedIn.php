<?php

namespace App\Events;

use App\Models\Ticket;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TicketCheckedIn implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public int $eventId;
    public int $checkedInCount;
    public array $ticketSummary;

    public function __construct(Ticket $ticket)
    {
        $ticket->loadMissing(['user:id,name,email', 'ticketType:id,event_id,name']);

        $this->eventId = (int) $ticket->ticketType->event_id;
        $this->checkedInCount = Ticket::whereHas(
            'ticketType',
            fn ($q) => $q->where('event_id', $this->eventId)
        )->whereNotNull('checked_in_at')->count();

        $this->ticketSummary = [
            'id' => $ticket->id,
            'token' => $ticket->token,
            'attendee' => $ticket->user?->name ?? 'Guest',
            'tier' => $ticket->ticketType?->name ?? 'Pass',
            'checked_in_at' => $ticket->checked_in_at?->toIso8601String(),
        ];
    }

    public function broadcastOn(): array
    {
        return [
            new Channel("event.{$this->eventId}"),
            new Channel('check-ins'),
        ];
    }

    public function broadcastAs(): string
    {
        return 'ticket.checked_in';
    }
}
