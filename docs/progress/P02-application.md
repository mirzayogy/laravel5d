# P02 Progress Report: Migrations, Models, Factories, Seeders, and Booking Rules

| | |
|---|---|
| **Student** | Luchyana Desi Safitri |
| **NPM** | 2410010230 |
| **Class** | TI 5D REG BJB |
| **Project** | Kost Area |
| **Phase** | P02: Migrations, Models, Factories, Seeders, and Booking Rules |
| **Status** | Done (10 December 2026) |

## Summary

Turned the P01 design into working code: 11 migrations, Eloquent models with every relationship type, factories, seeders with realistic sample data, a `BookingService` holding the business rules, and feature tests for those rules.

## Jobs

| Job | Description | Status |
|---|---|---|
| J1 | 11 migrations for all tables (soft deletes on `properties` and `rooms`, unique booking code, self-reference on `bookings`) | Done |
| J2 | Eloquent models and relationships: One-to-One, One-to-Many, Many-to-Many (+ pivot via `bookings`), Has-Many-Through, Polymorphic (`images`), Self-referencing | Done |
| J3 | Factories and seeders: 2 kosts (putra/putri), 10 rooms, facilities, 6 tenants, bookings in every state, overdue payment with late fee, maintenance requests | Done |
| J4 | `BookingService`: gender check, availability by date overlap, price snapshot, monthly vs daily billing, extension, check-in/out with deposit refund, pending expiry, overdue and late fee | Done |
| J5 | 9 feature tests for the booking rules (`tests/Feature/BookingServiceTest.php`) | Done |
| J6 | Progress report (this file) | Done |

## How to verify

1. `php artisan migrate:fresh --seed` runs without errors and creates 11 tables plus sample data.
2. `php artisan test` passes (9 tests).
3. `php artisan tinker`: `App\Models\Property::first()->bookings` (Has-Many-Through) and `App\Models\Room::first()->images` (polymorphic) return collections.

## Not done yet

- Web pages (UI, CRUD, dashboard): next phases
- Authentication and role restriction
- PDF reports and scheduler command
