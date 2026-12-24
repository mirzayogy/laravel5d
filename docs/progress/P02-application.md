# P02: Migrations, Models, Factories, Seeders, and Service

| | |
|---|---|
| **Status** | Done |
| **Started** | 2026-12-24 |
| **Completed** | 2026-12-24 |
| **Branch** | `feature/p02-application` |
| **Repository** | <https://github.com/Fajri-Mubaraq/laravel5d> |

## Goal

Implement the 11-table **LaundryKu** schema in Laravel migrations, Eloquent models covering every relationship type, factories, realistic seed data, a transaction calculation service, and automated relationship tests.

## Jobs

| Code | Job | Status | Completed | Proof |
|---|---|---|---|---|
| J1 | 11 migrations (10 new tables + `users` role fields) | Done | 2026-12-24 | [`database/migrations`](../../database/migrations) |
| J2 | Eloquent models and all 5 relationship types | Done | 2026-12-24 | [`app/Models`](../../app/Models) |
| J3 | `TransaksiService` for automatic totals, discounts, and points | Done | 2026-12-24 | [`app/Services/TransaksiService.php`](../../app/Services/TransaksiService.php) |
| J4 | Factories and `LaundrySeeder` linked in `DatabaseSeeder` | Done | 2026-12-24 | [`database/factories`](../../database/factories), [`database/seeders`](../../database/seeders) |
| J5 | Feature tests for relationships and calculation logic | Done | 2026-12-24 | [`tests/Feature/LaundryRelationshipTest.php`](../../tests/Feature/LaundryRelationshipTest.php) |

## Verification

- `php artisan migrate:fresh --seed` executes cleanly with zero errors.
- `php artisan test --filter=LaundryRelationshipTest` passes all assertions.

## Next

- `P03`: AdminLTE 4 UI, Indonesian dashboard, list pages with search/filter/pagination, and detail views (`feature/p03-ui-and-features`).
