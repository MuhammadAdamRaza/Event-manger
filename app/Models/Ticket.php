<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

#[Fillable(['booking_id', 'ticket_type_id', 'user_id', 'token', 'checked_in_at'])]
class Ticket extends Model
{
    use HasFactory;

    protected static function booted(): void
    {
        static::creating(function (Ticket $ticket) {
            if (empty($ticket->token)) {
                $ticket->token = (string) Str::uuid();
            }
        });
    }

    protected function casts(): array
    {
        return [
            'checked_in_at' => 'datetime',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function ticketType(): BelongsTo
    {
        return $this->belongsTo(TicketType::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
