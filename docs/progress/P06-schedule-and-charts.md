# P06: Daily Schedule, Public Tracking, and Dashboard Charts

| | |
|---|---|
| **Status** | Done |
| **Started** | 2026-12-24 |
| **Completed** | 2026-12-24 |
| **Branch** | `feature/p06-schedule-and-charts` |
| **Repository** | <https://github.com/Fajri-Mubaraq/laravel5d> |

## Goal

Configure WITA timezone (`Asia/Makassar`), add a daily operational schedule view for staff, a public invoice tracking page with masked customer privacy, and role-tailored dashboard analytics charts.

## Jobs

| Code | Job | Status | Completed | Proof |
|---|---|---|---|---|
| J1 | Set application timezone to `Asia/Makassar` (WITA) and default locale to `id` | Done | 2026-12-24 | [`config/app.php`](../../config/app.php) |
| J2 | Daily operational schedule page (`/jadwal`) for due orders, deliveries, and overdue alerts | Done | 2026-12-24 | [`JadwalController.php`](../../app/Http/Controllers/JadwalController.php), [`resources/views/jadwal/index.blade.php`](../../resources/views/jadwal/index.blade.php) |
| J3 | Public order tracking page (`/tracking`) with masked customer name and phone | Done | 2026-12-24 | [`TrackingController.php`](../../app/Http/Controllers/TrackingController.php), [`resources/views/tracking/index.blade.php`](../../resources/views/tracking/index.blade.php) |
| J4 | Dashboard charts (6-month revenue bar chart, top 5 services, status distribution) and customer dashboard | Done | 2026-12-24 | [`DashboardController.php`](../../app/Http/Controllers/DashboardController.php), [`resources/views/dashboard.blade.php`](../../resources/views/dashboard.blade.php) |
| J5 | Feature tests for timezone, schedule, tracking, and charts | Done | 2026-12-24 | [`ScheduleTrackingAndChartsTest.php`](../../tests/Feature/ScheduleTrackingAndChartsTest.php) |

## Verification

- `php artisan migrate:fresh --seed` succeeds cleanly.
- `php artisan laundry:daily` succeeds cleanly.
- `php artisan test` passes all feature and unit tests across P01–P06.
