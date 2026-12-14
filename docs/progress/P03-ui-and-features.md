# P03 Progress Report: Application UI with AdminLTE (Indonesian interface)

| | |
|---|---|
| **Student** | Luchyana Desi Safitri |
| **NPM** | 2410010230 |
| **Class** | TI 5D REG BJB |
| **Project** | Kost Area |
| **Phase** | P03: Application UI with AdminLTE (Indonesian interface) |
| **Status** | Done (10 December 2026) |

## Summary

Built the application layout with AdminLTE and read-only pages (list with search/filter/pagination and detail) for kosts, rooms, facilities, tenants, bookings, payments, and maintenance requests. The whole interface is in Indonesian.

## Jobs

| Job | Description | Status |
|---|---|---|
| J1 | AdminLTE layout (`layouts/app.blade.php`): role-aware sidebar menu, flash and error alerts, user menu | Done |
| J2 | Indonesian labels and badge colours for every status/enum in one place (`App\Support\Label`), plus rupiah and date formatting | Done |
| J3 | List pages (search, filter, pagination) and detail pages for 7 modules, 14 views in total | Done |
| J4 | Role-based visibility rules (`App\Support\Access` and `visibleTo` scopes): admin sees all, owner sees own kosts, tenant sees own data | Done |
| J5 | Reusable partials (photo gallery, delete confirmation) and progress report | Done |

## How to verify

1. Run `php artisan migrate:fresh --seed` then `php artisan serve` and open `/properties`.
2. Check each menu item: kosts, rooms, facilities, tenants, bookings, payments, maintenance requests.
3. Use the search and filter fields on list pages; open a detail page.

## Not done yet

- Create/edit/delete forms and the booking flow: P04
- Dashboard: P04
- Login and role restriction, PDF reports: P05
