# P01 Progress Report: Database Design and Table Relationships

| | |
|---|---|
| **Student** | Luchyana Desi Safitri |
| **NPM** | 2410010230 |
| **Class** | TI 5D REG BJB |
| **Project** | Kost Area |
| **Phase** | P01: Database Design and Table Relationships |
| **Status** | Done (9 December 2026) |

## Summary

Designed the Kost Area database (11 tables) and documented every relationship with Mermaid
diagrams. This phase covers design and documentation only, no code yet.

## Jobs

| Job | Description | Status |
|---|---|---|
| J1 | Project README with feature list, ERD diagram, relationship types, and business rules | Done |
| J2 | ERD documentation (`docs/database/erd.md`): 11 tables with columns, keys, and relationships; README kept in sync | Done |
| J3 | Progress report (this file) | Done |

## Relationship Types Covered

| Type | Example |
|---|---|
| One-to-One | `User` ↔ `Profile` |
| One-to-Many | `User` → `Property`, `Property` → `Room`, `Room` → `Booking`, `Booking` → `Payment`, `Room` → `MaintenanceRequest` |
| Many-to-Many | `Room` ↔ `Facility` (`facility_room`), `Property` ↔ `Facility` (`facility_property`) |
| Many-to-Many with pivot data | `User` (tenant) ↔ `Room` through `bookings` |
| Has-Many-Through | `Property` → `Booking` through `Room`, `User` (owner) → `Room` through `Property` |
| Polymorphic One-to-Many | `Image` belongs to `Property`, `Room`, or `MaintenanceRequest` |
| Self-referencing | `Booking` → `Booking` through `previous_booking_id` (rental extension) |

## Design Decisions

- Kosts are men-only or women-only (`properties.gender_type`), and a tenant can only book a kost that matches their `profiles.gender`.
- Room availability is derived from booking dates instead of a single status column. `rooms.status` only says whether a room is operational (`available`) or under repair (`maintenance`).
- The booking stores the rate at booking time (`price_per_unit`), so a later price change does not affect old bookings.
- Late fees and deposit refunds are separate rows in `payments`, with their own type.
- `properties` and `rooms` use soft deletes so booking and payment history stay intact.
- Photos use one polymorphic `images` table for properties, rooms, and maintenance requests instead of three separate tables.

## Not Done Yet

- Migrations, Eloquent models, factories, and seeders
- Automated tests
- Authentication and role-based access
- CRUD pages and the booking flow
- Scheduled tasks (auto-cancel pending bookings, mark overdue payments)
