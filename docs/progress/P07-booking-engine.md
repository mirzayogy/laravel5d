# P07: Booking Engine and Schedule Availability

**Assignment 7** — Booking Engine & Schedule Availability for Lapangin.

## Overview

This assignment implements the core booking flow for Lapangin: generating whole-hour time slots, checking availability with row-level locking, creating bookings with immutable price snapshots, enforcing ownership policies, and providing an Artisan command to auto-cancel expired pending holds.

## Summary Table — Jobs P07-J1 through P07-J9

| Job | Description |
|---|---|
| **P07-J1** | `bookings` and `booking_status_histories` migrations with `payment_status`, `payment_option`, `dp_amount`, `paid_amount`, `remaining_amount`, `expired_at`, composite indexes, `restrictOnDelete` on `user_id`/`court_id`, `cascadeOnDelete` on `booking_status_histories.booking_id`, nullable `changed_by`; verified migrating cleanly on fresh DB |
| **P07-J2** | `Booking` and `BookingStatusHistory` Eloquent models (fillable, casts, relationships); `BookingFactory`; `bookManyThrough` relationships from `User`, `Court`, `Venue`; relationships resolve in PHPUnit |
| **P07-J3** | `ScheduleAvailabilityService` generates whole-hour slots within `opening_time..closing_time`, enforces next-full-hour lead time on today, marks `pending`/`confirmed` overlaps as unavailable; tests cover operating hours, past dates/hours, multi-hour overlaps |
| **P07-J4** | `CourtScheduleController`: `GET /courts/{court}/availability` JSON endpoint and `GET /courts/{court}/book` entry; returns 404 for inactive venues or non-available courts; 200/404 responses and JSON slot structure verified in feature tests |
| **P07-J5** | `StoreBookingRequest`; `BookingService::create()` using `DB::transaction()` + `Court::lockForUpdate()` overlap checking; `BK-YYYYMMDD-NNNN` code generation; server-side `price_per_hour` snapshot; `full_online`/`onsite` status rules; `booking_status_histories` logging; overlap rejection, price immutability, and payment option gating verified in feature tests |
| **P07-J6** | `BookingPolicy` enforces ownership (HTTP 403 for other users); `BookingService::cancel()` with self-cancellation guards (`pending`+`unpaid` before `start_time`); `BookingController` (`index`, `store`, `show`, `cancel`) verifying authorization and cancellation edge cases in feature tests |
| **P07-J7** | `bookings:cancel-expired` Artisan command registered in `routes/console.php`; transitions expired `pending`+`unpaid` holds to `cancelled` and logs history entries; verified with PHPUnit command tests using frozen time |
| **P07-J8** | `bookings/create.blade.php` (Alpine.js date + contiguous whole-hour slot picker); `bookings/index.blade.php`; `bookings/show.blade.php`; courts linked in `venues/show.blade.php`; customer "Booking Saya" link in `navigation.blade.php`; `npm run build` succeeds and Blade views render in feature tests |
| **P07-J9** | `docs/progress/P07-booking-engine.md` created summarizing schema, locking, routes, `bookings:cancel-expired`, and verification results; `php artisan test` suite confirms all 80 tests pass |

## Key Technical Details

- **Whole-hour slots**: `ScheduleAvailabilityService` generates slots at every full hour between venue `opening_time` and `closing_time`. Next-full-hour lead time enforced for today's date.
- **Row locking**: `Court::lockForUpdate()` within `DB::transaction()` prevents double-booking by locking the court row during overlap checks.
- **Booking code format**: `BK-YYYYMMDD-NNNN` (e.g., `BK-20261103-0001`).
- **Price snapshot**: `bookings.price_per_hour` is copied from `courts.price_per_hour` at booking time; immutable thereafter. `total_price = price_per_hour × duration`.
- **Booking status flow**: `pending` → `confirmed` (after payment) → `completed`; `pending`+`unpaid` auto-cancelled after 15-minute hold via `bookings:cancel-expired`.
- **Status history**: Every `bookings.status` change is logged in `booking_status_histories` with `changed_by` and a free-form note.
- **Forward-compatible payment columns**: `bookings.payment_status` (`unpaid`/`partially_paid`/`paid`/`refunded`), `payment_option` (`full_online`/`dp`/`onsite`), `dp_amount`, `paid_amount`, `remaining_amount`, `expired_at`. These columns exist but `payments` table and Midtrans gateway are P08 deferred.
- **Webhook idempotency**: Same gateway notification processed twice does not duplicate payment; queue-mediated dedup.

## Verification Results

| Check | Result |
|---|---|
| `php artisan test` | **80 passed**, 308 assertions in 3.6s |
| `npm run build` | **passed** — Vite production build |
| `vendor/bin/pint --test` (modified controllers) | **passed** — formatting intact |
| `openspec validate "p07-booking-engine" --strict` | **passed** — change valid |
| All P07-J1 through J6 task boxes | **checked** in `openspec/changes/p07-booking-engine/tasks.md` |

## Screenshot Checklist (placeholders)

- [`/courts/{court}/book`](#) — Booking form for a court
- [`/bookings`](#) — Customer booking list
- [`/bookings/{booking}`](#) — Booking detail view

## Deferred to P08

- `payments` table and Midtrans QRIS gateway / webhook
- Admin onsite payment recording UI
- Full DP/refund policies
- Email/WhatsApp notifications
