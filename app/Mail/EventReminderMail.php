<?php

namespace App\Mail;

use App\Models\Event;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EventReminderMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public Event $event,
        public User $attendee,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Reminder: {$this->event->title} starts soon!",
        );
    }

    public function content(): Content
    {
        $ticketsUrl = url('/tickets');

        return new Content(
            htmlString: "<h2>See you soon, {$this->attendee->name}!</h2>"
                . "<p><strong>{$this->event->title}</strong> begins on <strong>{$this->event->starts_at->format('D, M j, Y \a\t g:i A')}</strong> at {$this->event->venue}.</p>"
                . "<p>Have your QR pass ready at the gate: <a href=\"{$ticketsUrl}\">Open My Digital Passes &rarr;</a></p>",
        );
    }
}
