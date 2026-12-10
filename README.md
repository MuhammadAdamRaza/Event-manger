# StagePass — Event Manager & Digital Ticketing Platform

A full-stack **Laravel 13 + Vue 3 + MySQL** event management, concurrency-safe ticketing, QR PDF delivery, and real-time check-in platform.

## Key Features
- **Auth & Roles (`Sanctum`)**: `organizer`, `attendee`, and `staff` roles with Gmail SMTP password recovery.
- **Interactive Event Calendar (`Vue 3`)**: Schedule List, Grid Cards, and Monthly Calendar views with category/city filtering and `.ics` export.
- **Concurrency-Safe Booking**: `DB::transaction()` + `lockForUpdate()` prevents overbooking on the last seat.
- **QR & PDF Tickets**: Unique UUID tokens per ticket, SVG QR codes (`simple-qrcode`), DomPDF generation, and queued email delivery.
- **Atomic Gate Check-In & Reverb Live Broadcast**: `whereNull('checked_in_at')->update(...)` blocks duplicate check-ins at the DB level (`409 Conflict`), while `TicketCheckedIn` broadcasts live counts via Laravel Reverb.
- **Stripe Test Mode & Rate Limiting**: `PaymentGateway` interface (`StripePaymentGateway` / `MockPaymentGateway`) + `throttle:bookings` and `throttle:check-in` rate limiters.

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
