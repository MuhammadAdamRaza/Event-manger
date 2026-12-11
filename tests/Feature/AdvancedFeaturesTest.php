<?php

use App\Contracts\PaymentGateway;
use App\Enums\UserRole;
use App\Jobs\SendEventRemindersJob;
use App\Mail\EventBroadcastMail;
use App\Mail\EventReminderMail;
use App\Mail\WaitlistSeatAvailableMail;
use App\Models\Booking;
use App\Models\Event;
use App\Models\PromoCode;
use App\Models\TicketType;
use App\Models\User;
use App\Models\Waitlist;
use App\Services\MockPaymentGateway;
use Illuminate\Support\Facades\Mail;

it('fulfills booking idempotently from Stripe checkout.session.completed webhook', function () {
    Mail::fake();

    $organizer = User::factory()->create(['role' => UserRole::Organizer]);
    $attendee = User::factory()->create(['role' => UserRole::Attendee]);

    $event = Event::create([
        'organizer_id' => $organizer->id,
        'title' => 'Webhook Conf',
        'venue' => 'Lahore',
        'starts_at' => now()->addDays(4),
        'ends_at' => now()->addDays(5),
    ]);

    $ticketType = TicketType::create([
        'event_id' => $event->id,
        'name' => 'General',
        'price' => 2000,
        'capacity' => 10,
    ]);

    $payload = [
        'type' => 'checkout.session.completed',
        'data' => [
            'object' => [
                'id' => 'cs_test_webhook_001',
                'payment_intent' => 'pi_test_webhook_001',
                'metadata' => [
                    'user_id' => (string) $attendee->id,
                    'ticket_type_id' => (string) $ticketType->id,
                    'quantity' => '2',
                    'promo_code' => '',
                ],
            ],
        ],
    ];

    $this->postJson('/api/webhooks/stripe', $payload)->assertOk()->assertJsonPath('received', true);
    // Replay same webhook to verify idempotency
    $this->postJson('/api/webhooks/stripe', $payload)->assertOk()->assertJsonPath('received', true);

    expect(Booking::where('stripe_session_id', 'cs_test_webhook_001')->count())->toBe(1);
    expect($ticketType->fresh()->sold_count)->toBe(2);
});

it('applies promo codes, processes refunds, and automatically notifies waitlisted attendees', function () {
    Mail::fake();
    app()->bind(PaymentGateway::class, MockPaymentGateway::class);

    $organizer = User::factory()->create(['role' => UserRole::Organizer]);
    $buyer = User::factory()->create(['role' => UserRole::Attendee]);
    $waiter = User::factory()->create(['role' => UserRole::Attendee]);

    $event = Event::create([
        'organizer_id' => $organizer->id,
        'title' => 'Sold Out Night',
        'venue' => 'Karachi',
        'starts_at' => now()->addDays(7),
        'ends_at' => now()->addDays(8),
    ]);

    $ticketType = TicketType::create([
        'event_id' => $event->id,
        'name' => 'VIP',
        'price' => 1000,
        'capacity' => 1,
    ]);

    // Organizer creates 20% promo code
    $this->actingAs($organizer)->postJson("/api/events/{$event->id}/promo-codes", [
        'code' => 'EARLY20',
        'discount_type' => 'percent',
        'discount_value' => 20,
        'max_uses' => 5,
    ])->assertCreated();

    // Buyer books last seat with promo code
    $bookingRes = $this->actingAs($buyer)->postJson('/api/bookings', [
        'ticket_type_id' => $ticketType->id,
        'quantity' => 1,
        'promo_code' => 'EARLY20',
        'payment_intent_id' => 'pi_mock_refund_test',
    ])->assertCreated();

    expect($bookingRes->json('total_amount'))->toBe('800.00');
    expect($bookingRes->json('discount_amount'))->toBe('200.00');
    expect(PromoCode::where('code', 'EARLY20')->first()->used_count)->toBe(1);

    // Waiter joins waitlist because tier is sold out
    $this->actingAs($waiter)->postJson("/api/ticket-types/{$ticketType->id}/waitlist", [
        'quantity' => 1,
    ])->assertCreated();

    // Buyer refunds booking -> seats released & waitlist notified
    $bookingId = $bookingRes->json('id');
    $this->actingAs($buyer)->postJson("/api/bookings/{$bookingId}/refund")
        ->assertOk()
        ->assertJsonPath('waitlist_notified', 1)
        ->assertJsonPath('booking.status', 'refunded');

    expect($ticketType->fresh()->sold_count)->toBe(0);
    expect(Waitlist::where('user_id', $waiter->id)->first()->status)->toBe('offered');
    Mail::assertQueued(WaitlistSeatAvailableMail::class);
});

it('exports attendee CSV, broadcasts organizer email, and dispatches scheduled event reminders', function () {
    Mail::fake();

    $organizer = User::factory()->create(['role' => UserRole::Organizer]);
    $attendee = User::factory()->create(['role' => UserRole::Attendee]);

    $event = Event::create([
        'organizer_id' => $organizer->id,
        'title' => 'Reminder & Export Summit',
        'venue' => 'Islamabad',
        'starts_at' => now()->addHours(12),
        'ends_at' => now()->addHours(16),
    ]);

    $ticketType = TicketType::create([
        'event_id' => $event->id,
        'name' => 'Pass',
        'price' => 500,
        'capacity' => 10,
    ]);

    $this->actingAs($attendee)->postJson('/api/bookings', [
        'ticket_type_id' => $ticketType->id,
        'quantity' => 1,
    ])->assertCreated();

    // CSV Export
    $csvRes = $this->actingAs($organizer)->get("/api/organizer/events/{$event->id}/attendees/export");
    $csvRes->assertOk();
    expect($csvRes->headers->get('content-type'))->toContain('text/csv');
    expect($csvRes->streamedContent())->toContain($attendee->email);

    // Organizer Email Broadcast
    $this->actingAs($organizer)->postJson("/api/organizer/events/{$event->id}/broadcast", [
        'subject' => 'Gate Opening Update',
        'message' => 'Doors open 30 minutes early!',
    ])->assertOk()->assertJsonPath('recipients_count', 1);

    Mail::assertQueued(EventBroadcastMail::class);

    // Queued Event Reminder Job
    (new SendEventRemindersJob(24))->handle();
    expect($event->fresh()->reminder_sent_at)->not->toBeNull();
    Mail::assertQueued(EventReminderMail::class);
});
