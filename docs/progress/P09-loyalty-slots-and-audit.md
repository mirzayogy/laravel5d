# P09: Loyalty Point Redemption, Pickup Rack Slots, and Activity Audit Log

| | |
|---|---|
| **Status** | Done |
| **Started** | 2026-12-24 |
| **Completed** | 2026-12-24 |
| **Branch** | `feature/p09-loyalty-slots-and-audit` |
| **Repository** | <https://github.com/Fajri-Mubaraq/laravel5d> |

## Goal

Extend **LaundryKu** with a traceable member loyalty point ledger and voucher redemption flow, finished-order storage rack and pickup time-slot scheduling, and an admin operational audit log with safe CSV export.

## Jobs

| Code | Job | Status | Completed | Proof |
|---|---|---|---|---|
| J1 | Member loyalty point ledger (`poin_mutasis`) and voucher redemption (`/poin`, `/poin/tukar`) | Done | 2026-12-24 | [`PoinController.php`](../../app/Http/Controllers/PoinController.php) |
| J2 | Finished-order storage rack and pickup time slots (`pengambilans`) with payment-cleared handoff (`/pengambilan`) | Done | 2026-12-24 | [`PengambilanController.php`](../../app/Http/Controllers/PengambilanController.php) |
| J3 | Operational activity audit log (`aktivitas_logs`) hooked into key workflows and admin CSV export (`/aktivitas`, `/export/aktivitas/csv`) | Done | 2026-12-24 | [`AktivitasController.php`](../../app/Http/Controllers/AktivitasController.php), [`ActivityLogger.php`](../../app/Support/ActivityLogger.php) |
| J4 | Daily scheduler check marking overdue pickup slots as `lewat_jadwal` | Done | 2026-12-24 | [`LaundryDailyCommand.php`](../../app/Console/Commands/LaundryDailyCommand.php) |
| J5 | Feature tests for point ledger, redemption guards, rack handoff, audit export safety, and scheduler | Done | 2026-12-24 | [`LoyaltyPickupAndAuditTest.php`](../../tests/Feature/LoyaltyPickupAndAuditTest.php) |

## Verification

- `php artisan migrate:fresh --seed` succeeds cleanly across all migrations and 7 seeders.
- `php artisan laundry:daily` marks overdue scheduled pickup slots and prints operational counts.
- `php artisan test` passes all automated unit and feature tests across P01-P09.
