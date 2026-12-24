# P10: Prepaid Weight Subscriptions, Outlet Expenses, Profit/Loss, and Price Estimator

| | |
|---|---|
| **Status** | Done |
| **Started** | 2026-12-24 |
| **Completed** | 2026-12-24 |
| **Branch** | `feature/p10-subscriptions-expenses-and-estimator` |
| **Repository** | <https://github.com/Fajri-Mubaraq/laravel5d> |

## Goal

Extend **LaundryKu** with prepaid weight quota subscriptions for repeat customers, operational expense tracking paired with net profit/loss PDF and CSV reporting for admins, and a public live price estimator for prospective customers.

## Jobs

| Code | Job | Status | Completed | Proof |
|---|---|---|---|---|
| J1 | Prepaid weight packages (`paket_langganans`) and customer quota tracking (`langganan_pelanggans`) with deduction guards (`/langganan`) | Done | 2026-12-24 | [`LanggananController.php`](../../app/Http/Controllers/LanggananController.php) |
| J2 | Admin outlet expense tracker (`pengeluarans`), net profit/loss summary, PDF report, and formula-safe CSV export (`/pengeluaran`, `/laporan/laba-rugi/pdf`, `/export/pengeluaran/csv`) | Done | 2026-12-24 | [`PengeluaranController.php`](../../app/Http/Controllers/PengeluaranController.php), [`ReportController.php`](../../app/Http/Controllers/ReportController.php) |
| J3 | Public live laundry price estimator (`/estimasi`) linked from login, tracking, and sidebar | Done | 2026-12-24 | [`EstimasiController.php`](../../app/Http/Controllers/EstimasiController.php), [`estimasi/index.blade.php`](../../resources/views/estimasi/index.blade.php) |
| J4 | Daily scheduler check marking expired active subscriptions as `kedaluwarsa` | Done | 2026-12-24 | [`LaundryDailyCommand.php`](../../app/Console/Commands/LaundryDailyCommand.php) |
| J5 | Feature tests for subscriptions, expenses, PDF/CSV reporting, public estimator, and scheduler | Done | 2026-12-24 | [`SubscriptionExpenseAndEstimatorTest.php`](../../tests/Feature/SubscriptionExpenseAndEstimatorTest.php) |

## Verification

- `php artisan migrate:fresh --seed` succeeds cleanly across all 30 migrations and 8 seeders.
- `php artisan laundry:daily` marks expired active subscriptions and prints operational counts.
- `php artisan test` passes all automated unit and feature tests across P01-P10.
