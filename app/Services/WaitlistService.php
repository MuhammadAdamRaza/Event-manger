<?php

namespace App\Services;

use App\Mail\WaitlistSeatAvailableMail;
use App\Models\TicketType;
use App\Models\Waitlist;
use Illuminate\Support\Facades\Mail;

class WaitlistService
{
    public function offerNextSeats(TicketType $ticketType): int
    {
        $ticketType->loadMissing('event');
        $available = $ticketType->availableSeats();

        if ($available <= 0) {
            return 0;
        }

        $notified = 0;
        $entries = Waitlist::with('user')
            ->where('ticket_type_id', $ticketType->id)
            ->where('status', 'waiting')
            ->orderBy('created_at', 'asc')
            ->get();

        foreach ($entries as $entry) {
            if ($available < $entry->quantity) {
                continue;
            }

            $entry->update([
                'status' => 'offered',
                'notified_at' => now(),
            ]);

            if ($entry->user) {
                Mail::to($entry->user)->queue(new WaitlistSeatAvailableMail($entry->user, $ticketType, $available));
            }

            $available -= $entry->quantity;
            $notified++;

            if ($available <= 0) {
                break;
            }
        }

        return $notified;
    }
}
