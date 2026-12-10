<?php

use App\Contracts\PaymentGateway;
use App\Enums\UserRole;
use App\Events\TicketCheckedIn;
use App\Models\Event;
use App\Models\TicketType;
use App\Models\User;
use App\Services\MockPaymentGateway;
use Illuminate\Support\Facades\Event as EventFacade;

it('broadcasts TicketCheckedIn event when staff checks in a ticket', function () {
    EventFacade::fake([TicketCheckedIn::class]);

    $organizer = User::factory()->create(['role' => UserRole::Organizer]);
    $attendee = User::factory()->create(['role' => UserRole::Attendee]);
    $staff = User::factory()->create(['role' => UserRole::Staff]);

    $event = Event::create([
        'organizer_id' => $organizer->id,
        'title' => 'Reverb Live Conf',
        'venue' => 'Lahore',
        'starts_at' => now()->addDays(3),
        'ends_at' => now()->addDays(4),
    ]);

    $ticketType = TicketType::create([
        'event_id' => $event->id,
        'name' => 'VIP',
        'price' => 1000,
        'capacity' => 10,
    ]);

    $booking = $this->actingAs($attendee)->postJson('/api/bookings', [
        'ticket_type_id' => $ticketType->id,
        'quantity' => 1,
    ])->json();

    $this->actingAs($staff)->postJson('/api/check-in', [
        'token' => $booking['tickets'][0]['token'],
    ])->assertOk();

    EventFacade::assertDispatched(TicketCheckedIn::class);
});

it('returns organizer dashboard stats and creates payment intent', function () {
    app()->bind(PaymentGateway::class, MockPaymentGateway::class);

    $organizer = User::factory()->create(['role' => UserRole::Organizer]);
    $attendee = User::factory()->create(['role' => UserRole::Attendee]);

    $event = Event::create([
        'organizer_id' => $organizer->id,
        'title' => 'Stripe Summit',
        'venue' => 'Karachi',
        'starts_at' => now()->addDays(5),
        'ends_at' => now()->addDays(6),
    ]);

    $ticketType = TicketType::create([
        'event_id' => $event->id,
        'name' => 'General',
        'price' => 1500,
        'capacity' => 20,
    ]);

    $this->actingAs($attendee)->postJson('/api/payments/intent', [
        'ticket_type_id' => $ticketType->id,
        'quantity' => 2,
    ])->assertOk()
        ->assertJsonPath('amount', 3000)
        ->assertJsonPath('intent.provider', 'mock');

    $this->actingAs($organizer)->getJson('/api/organizer/events')
        ->assertOk()
        ->assertJsonPath('stats.events_count', 1)
        ->assertJsonPath('stats.total_capacity', 20);
});
