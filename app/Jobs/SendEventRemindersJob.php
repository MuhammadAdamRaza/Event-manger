<?php

namespace App\Jobs;

use App\Mail\EventReminderMail;
use App\Models\Booking;
use App\Models\Event;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class SendEventRemindersJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public int $hoursBefore = 24) {}

    public function handle(): void
    {
        $now = now();
        $windowEnd = $now->copy()->addHours($this->hoursBefore);

        $events = Event::where('status', 'approved')
            ->whereNull('reminder_sent_at')
            ->whereBetween('starts_at', [$now, $windowEnd])
            ->get();

        foreach ($events as $event) {
            $ticketTypeIds = $event->ticketTypes()->pluck('id');

            $attendees = Booking::with('user')
                ->whereIn('ticket_type_id', $ticketTypeIds)
                ->where('status', 'confirmed')
                ->get()
                ->pluck('user')
                ->filter()
                ->unique('id');

            foreach ($attendees as $attendee) {
                Mail::to($attendee)->queue(new EventReminderMail($event, $attendee));
            }

            $event->update(['reminder_sent_at' => now()]);
        }
    }
}
