<?php

namespace App\Mail;

use App\Models\TicketType;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class WaitlistSeatAvailableMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $user,
        public TicketType $ticketType,
        public int $availableSeats,
    ) {}

    public function envelope(): Envelope
    {
        $title = $this->ticketType->event?->title ?? 'your waitlisted event';

        return new Envelope(
            subject: "Seat Available: {$title} ({$this->ticketType->name})",
        );
    }

    public function content(): Content
    {
        $event = $this->ticketType->event;
        $url = url('/events/' . $this->ticketType->event_id);

        return new Content(
            htmlString: "<h2>Good news, {$this->user->name}!</h2>"
                . "<p>A cancellation freed up <strong>{$this->availableSeats}</strong> seat(s) for <strong>{$event?->title}</strong> — <strong>{$this->ticketType->name}</strong>.</p>"
                . "<p><a href=\"{$url}\">Claim your pass now on StagePass &rarr;</a></p>",
        );
    }
}
