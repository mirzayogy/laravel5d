# P04 Progress Report: CRUD, Photos, Booking and Payment Flow, Dashboard

| | |
|---|---|
| **Student** | Luchyana Desi Safitri |
| **NPM** | 2410010230 |
| **Class** | TI 5D REG BJB |
| **Project** | Kost Area |
| **Phase** | P04: CRUD, Photos, Booking and Payment Flow, Dashboard |
| **Status** | Done (10 December 2026) |

## Summary

Added full CRUD for kosts, rooms, facilities, tenants, and maintenance requests, photo upload (polymorphic), the booking and payment workflow, and a dashboard with summary cards and a revenue chart.

## Jobs

| Job | Description | Status |
|---|---|---|
| J1 | CRUD for kosts, rooms, facilities, tenants with shared create/edit forms using combobox, radio button, and checkbox inputs, plus validation | Done |
| J2 | Photo upload for kosts, rooms, and maintenance requests (`ImageService`, cover photo, delete) | Done |
| J3 | Booking flow: create (tenant combobox, rooms grouped by kost, price estimate), confirm, check-in, check-out with deposit deduction, extend, cancel | Done |
| J4 | Payments: upload proof, verify, reject, record cash; maintenance requests with status handling | Done |
| J5 | Dashboard: summary cards (room availability, pending, overdue), revenue chart for the last 6 months (Chart.js), latest bookings, payments needing attention, open requests | Done |

## How to verify

1. Run `php artisan storage:link`, `php artisan migrate:fresh --seed`, `php artisan serve`.
2. Add a kost and a room with photos, then create a booking for a tenant (gender rule is enforced).
3. Open a pending payment, upload a proof, then verify it; the booking becomes confirmed.
4. Open `/dashboard` and check the cards and the chart.

## Not done yet

- Login and role restriction (until P05 every visitor acts as admin)
- PDF reports and scheduler command: P05
