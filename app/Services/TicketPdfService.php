<?php

namespace App\Services;

use App\Models\Booking;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class TicketPdfService
{
    public function generateForBooking(Booking $booking): string
    {
        $booking->loadMissing(['user', 'ticketType.event', 'tickets']);

        $ticketsWithQr = $booking->tickets->map(function ($ticket) {
            $svg = QrCode::format('svg')->size(180)->generate($ticket->token);

            return [
                'ticket' => $ticket,
                'qr_base64' => base64_encode($svg),
            ];
        });

        return Pdf::loadView('pdf.booking-tickets', [
            'booking' => $booking,
            'ticketsWithQr' => $ticketsWithQr,
        ])->output();
    }
}
