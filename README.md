# StagePass — Event Manager & Digital Ticketing Platform

A full-stack **Laravel 13 + Vue 3 + MySQL** event management, concurrency-safe ticketing, Stripe checkout, QR PDF delivery, and real-time check-in platform.

## End-to-End Application Flow & Working

### 1. Authentication & Roles (`Laravel Sanctum`)
- Users register or sign in via `/register` and `/login` (`/api/auth/register`, `/api/auth/login`) with one of three roles: **`attendee`**, **`organizer`**, or **`staff`**.
- Password recovery (`/forgot-password`, `/reset-password/{token}`) dispatches reset links via **Gmail SMTP**.

### 2. Event Discovery & Community Hosting
- **Public Calendar (`/`)**: Displays all **`approved`** events in **Schedule List**, **Grid Cards**, and **Monthly Calendar** views with category/city filters and `.ics` export.
- **Organizer Publishing (`/organizer`)**: Organizers create events (`status = approved`) with multiple ticket tiers (`name`, `price`, `capacity`).
- **Attendee Event Hosting (`/host-event`)**: Attendees can submit event proposals (`status = pending`). Organizers review them in `/organizer` and **Approve** (`POST /api/events/{id}/approve`) or **Reject** (`POST /api/events/{id}/reject`).

### 3. Stripe Checkout & Concurrency-Safe Booking
- **Paid Events (`/events/{id}`)**: Clicking **Proceed to Pay →** calls `POST /api/payments/checkout-session` and redirects to **Stripe Hosted Checkout**. On success, Stripe redirects to `/tickets?checkout=success&session_id=...` which finalizes the booking with `payment_intent_id`.
- **Free Events**: Clicking **Confirm Free Pass →** books directly via `POST /api/bookings`.
- **Overbooking Protection**: `BookingController::store()` wraps the reservation in `DB::transaction()` and locks the `TicketType` row with `lockForUpdate()`, ensuring parallel requests cannot oversell the last seat.
- **Cancellation**: Attendees can cancel un-checked-in bookings (`DELETE /api/bookings/{booking}`), atomically releasing seats back to `sold_count`.

### 4. QR Codes, PDF Tickets & Queued Email
- Every booked ticket receives a unique **UUID `token`**.
- `BookingTicketsMail` (`ShouldQueue`) generates a PDF via **DomPDF** + **simple-qrcode** (SVG QR codes) and emails it to the attendee.
- Attendees can also view QR passes and download PDFs anytime from `/tickets` (`GET /api/bookings/{booking}/pdf`).

### 5. Atomic Gate Check-In & Real-Time Dashboard (`Laravel Reverb`)
- **Gate Scanner (`/scanner`)**: Staff or Organizers scan attendee QR codes using the device camera (`html5-qrcode`) or enter the UUID manually.
- **DB-Level Duplicate Block**: `CheckInController::store()` executes an atomic update:
  ```php
  Ticket::where('token', $token)->whereNull('checked_in_at')->update(['checked_in_at' => now()]);
  ```
  If `0` rows are updated for an existing ticket, it returns **`409 Conflict`** (`Ticket already checked in`), blocking duplicate entry across all gates.
- **Live Broadcast**: Successful check-ins dispatch `TicketCheckedIn` (`ShouldBroadcastNow`) over **Laravel Reverb** (`check-ins` channel), updating the live check-in count and rate in `/organizer` in real time.

### 6. Rate Limiting & Validation
- `throttle:bookings` (10 requests/min) protects `POST /api/bookings` and `POST /api/payments/checkout-session`.
- `throttle:check-in` (60 requests/min) protects `POST /api/check-in`.
- Dedicated `FormRequest` classes (`StoreBookingRequest`, `CheckInRequest`) validate all inputs.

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
