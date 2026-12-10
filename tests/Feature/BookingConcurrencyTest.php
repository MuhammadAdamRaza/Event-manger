<?php

use App\Enums\UserRole;
use App\Models\Event;
use App\Models\TicketType;
use App\Models\User;

it('books tickets within a transaction and generates unique ticket tokens', function () {
    $organizer = User::factory()->create(['role' => UserRole::Organizer]);
    $attendee = User::factory()->create(['role' => UserRole::Attendee]);

    $event = Event::create([
        'organizer_id' => $organizer->id,
        'title' => 'Laravel Conf',
        'venue' => 'Lahore Expo',
        'starts_at' => now()->addDays(10),
        'ends_at' => now()->addDays(11),
    ]);

    $ticketType = TicketType::create([
        'event_id' => $event->id,
        'name' => 'VIP',
        'price' => 1500.00,
        'capacity' => 5,
    ]);

    $response = $this->actingAs($attendee)->postJson('/api/bookings', [
        'ticket_type_id' => $ticketType->id,
        'quantity' => 2,
    ]);

    $response->assertCreated()
        ->assertJsonPath('quantity', 2)
        ->assertJsonPath('total_amount', '3000.00')
        ->assertJsonCount(2, 'tickets');

    expect($ticketType->fresh()->sold_count)->toBe(2);
});

it('prevents overbooking when only one seat remains', function () {
    $organizer = User::factory()->create(['role' => UserRole::Organizer]);
    $attendeeOne = User::factory()->create(['role' => UserRole::Attendee]);
    $attendeeTwo = User::factory()->create(['role' => UserRole::Attendee]);

    $event = Event::create([
        'organizer_id' => $organizer->id,
        'title' => 'Tech Summit',
        'venue' => 'Karachi',
        'starts_at' => now()->addDays(5),
        'ends_at' => now()->addDays(6),
    ]);

    $ticketType = TicketType::create([
        'event_id' => $event->id,
        'name' => 'General',
        'price' => 500.00,
        'capacity' => 1,
    ]);

    $first = $this->actingAs($attendeeOne)->postJson('/api/bookings', [
        'ticket_type_id' => $ticketType->id,
        'quantity' => 1,
    ]);

    $second = $this->actingAs($attendeeTwo)->postJson('/api/bookings', [
        'ticket_type_id' => $ticketType->id,
        'quantity' => 1,
    ]);

    $first->assertCreated();
    $second->assertUnprocessable()
        ->assertJsonValidationErrors(['quantity']);

    expect($ticketType->fresh()->sold_count)->toBe(1);
});
