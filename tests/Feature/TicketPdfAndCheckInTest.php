<?php

use App\Enums\UserRole;
use App\Mail\BookingTicketsMail;
use App\Models\Event;
use App\Models\TicketType;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

it('queues ticket pdf email on booking and allows pdf download', function () {
    Mail::fake();

    $organizer = User::factory()->create(['role' => UserRole::Organizer]);
    $attendee = User::factory()->create(['role' => UserRole::Attendee]);

    $event = Event::create([
        'organizer_id' => $organizer->id,
        'title' => 'PDF Event',
        'venue' => 'Islamabad',
        'starts_at' => now()->addDays(5),
        'ends_at' => now()->addDays(6),
    ]);

    $ticketType = TicketType::create([
        'event_id' => $event->id,
        'name' => 'Standard',
        'price' => 1000.00,
        'capacity' => 10,
    ]);

    $bookingResponse = $this->actingAs($attendee)->postJson('/api/bookings', [
        'ticket_type_id' => $ticketType->id,
        'quantity' => 1,
    ]);

    $bookingResponse->assertCreated();
    Mail::assertQueued(BookingTicketsMail::class);

    $bookingId = $bookingResponse->json('id');
    $pdfResponse = $this->actingAs($attendee)->get("/api/bookings/{$bookingId}/pdf");

    $pdfResponse->assertOk()
        ->assertHeader('content-type', 'application/pdf');
});

it('checks in a valid ticket once and blocks duplicate check-in atomically', function () {
    $organizer = User::factory()->create(['role' => UserRole::Organizer]);
    $attendee = User::factory()->create(['role' => UserRole::Attendee]);
    $staff = User::factory()->create(['role' => UserRole::Staff]);

    $event = Event::create([
        'organizer_id' => $organizer->id,
        'title' => 'CheckIn Conf',
        'venue' => 'Karachi',
        'starts_at' => now()->addDays(2),
        'ends_at' => now()->addDays(3),
    ]);

    $ticketType = TicketType::create([
        'event_id' => $event->id,
        'name' => 'VIP',
        'price' => 2000.00,
        'capacity' => 5,
    ]);

    $booking = $this->actingAs($attendee)->postJson('/api/bookings', [
        'ticket_type_id' => $ticketType->id,
        'quantity' => 1,
    ])->json();

    $token = $booking['tickets'][0]['token'];

    $this->actingAs($attendee)->postJson('/api/check-in', ['token' => $token])
        ->assertForbidden();

    $this->actingAs($staff)->postJson('/api/check-in', ['token' => $token])
        ->assertOk()
        ->assertJsonPath('message', 'Check-in successful.');

    $this->actingAs($staff)->postJson('/api/check-in', ['token' => $token])
        ->assertStatus(409)
        ->assertJsonPath('message', 'Ticket already checked in.');
});
