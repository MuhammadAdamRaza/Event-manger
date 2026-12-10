<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Event Tickets - Booking #{{ $booking->id }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #1f2937; margin: 24px; }
        .header { border-bottom: 2px solid #4f46e5; padding-bottom: 12px; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 20px; color: #111827; }
        .meta { font-size: 12px; color: #4b5563; margin-top: 4px; }
        .ticket { border: 1px solid #d1d5db; border-radius: 8px; padding: 16px; margin-bottom: 16px; page-break-inside: avoid; }
        .ticket-table { width: 100%; border-collapse: collapse; }
        .ticket-info { vertical-align: top; width: 70%; }
        .ticket-qr { text-align: right; vertical-align: middle; width: 30%; }
        .badge { display: inline-block; background: #eef2ff; color: #4338ca; padding: 3px 8px; border-radius: 4px; font-size: 11px; font-weight: bold; }
        .token { font-family: monospace; font-size: 11px; color: #6b7280; margin-top: 8px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $booking->ticketType->event->title }}</h1>
        <div class="meta">
            Venue: {{ $booking->ticketType->event->venue }} |
            Starts: {{ $booking->ticketType->event->starts_at->format('M d, Y H:i') }} |
            Booking #{{ $booking->id }}
        </div>
    </div>

    @foreach ($ticketsWithQr as $item)
        <div class="ticket">
            <table class="ticket-table">
                <tr>
                    <td class="ticket-info">
                        <span class="badge">{{ $booking->ticketType->name }}</span>
                        <p style="margin: 10px 0 4px;"><strong>Attendee:</strong> {{ $booking->user->name }}</p>
                        <p style="margin: 0 0 4px;"><strong>Price:</strong> {{ number_format((float) $booking->ticketType->price, 2) }}</p>
                        <div class="token">Token: {{ $item['ticket']->token }}</div>
                    </td>
                    <td class="ticket-qr">
                        <img src="data:image/svg+xml;base64,{{ $item['qr_base64'] }}" width="120" height="120" alt="QR Code">
                    </td>
                </tr>
            </table>
        </div>
    @endforeach
</body>
</html>
