<?php

namespace App\Mail;

use App\Models\Booking;
use App\Services\TicketPdfService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BookingTicketsMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public Booking $booking) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your Event Tickets - Booking #' . $this->booking->id,
        );
    }

    public function content(): Content
    {
        return new Content(
            htmlString: '<p>Thank you for your booking! Your tickets are attached as a PDF.</p>',
        );
    }

    public function attachments(): array
    {
        $pdfBinary = app(TicketPdfService::class)->generateForBooking($this->booking);

        return [
            Attachment::fromData(fn () => $pdfBinary, "tickets-booking-{$this->booking->id}.pdf")
                ->withMime('application/pdf'),
        ];
    }
}
