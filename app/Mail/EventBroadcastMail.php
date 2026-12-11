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

class EventBroadcastMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(
        public Event $event,
        public User $recipient,
        public string $broadcastSubject,
        public string $broadcastMessage,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "[{$this->event->title}] {$this->broadcastSubject}",
        );
    }

    public function content(): Content
    {
        $escaped = nl2br(e($this->broadcastMessage));

        return new Content(
            htmlString: "<p>Hi {$this->recipient->name},</p>"
                . "<p>Message from the organizer of <strong>{$this->event->title}</strong>:</p>"
                . "<blockquote style=\"border-left:3px solid #FF4422;padding-left:12px;margin:16px 0;\">{$escaped}</blockquote>"
                . "<p>Venue: {$this->event->venue} &bull; Starts: {$this->event->starts_at->format('M j, Y g:i A')}</p>",
        );
    }
}
