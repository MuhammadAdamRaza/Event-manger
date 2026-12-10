# StagePass — Event Manager & Digital Ticketing Platform

A full-stack **Laravel 13 + Vue 3 + MySQL** event management, concurrency-safe ticketing, Stripe checkout, QR PDF delivery, and real-time check-in platform.

## Features
- **Auth & Roles (`Sanctum`)**: `organizer`, `attendee`, and `staff` roles with Gmail SMTP password reset (`/forgot-password`, `/reset-password`).
- **Interactive Event Calendar (`Vue 3`)**: Schedule List, Grid Cards, and Monthly Calendar views with category/city filtering, `.ics` export, and quick-book drawer.
- **Attendee Event Hosting & Moderation**: Attendees can submit event proposals (`/host-event`), and Organizers can **Approve** or **Reject** them in `/organizer`.
- **Concurrency-Safe Booking**: `DB::transaction()` + `lockForUpdate()` prevents overbooking on the last seat, with attendee booking cancellation (`DELETE /api/bookings/{booking}`).
- **Stripe Hosted Checkout**: Redirects to Stripe Checkout (`POST /api/payments/checkout-session`) and records `payment_intent_id` on confirmed orders.
- **QR & PDF Tickets**: Unique UUID tokens per ticket, SVG QR codes (`simple-qrcode`), DomPDF generation, and queued email delivery.
- **Atomic Gate Check-In & Reverb Live Broadcast**: `whereNull('checked_in_at')->update(...)` blocks duplicate check-ins at the DB level (`409 Conflict`), while `TicketCheckedIn` broadcasts live counts via Laravel Reverb.
- **Rate Limiting & Validation**: `throttle:bookings` (10/min) and `throttle:check-in` (60/min) with FormRequest validation.

## Local Setup
```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run build
```

Run dev server, queue worker, and Vite:
```bash
composer run dev
```

Run Reverb WebSocket server (for live check-in updates):
```bash
php artisan reverb:start
```

Run Pest test suite:
```bash
php vendor/bin/pest
```

## Demo Accounts (Password: `password123`)
- **Organizer**: `organizer@stagepass.pk`
- **Attendee**: `attendee@stagepass.pk`
- **Gate Staff**: `staff@stagepass.pk`
