# P05: Authentication, Access Levels, PDF Reports, and Scheduler

| | |
|---|---|
| **Status** | Done |
| **Started** | 2026-12-24 |
| **Completed** | 2026-12-24 |
| **Branch** | `feature/p05-auth-reports-scheduler` |
| **Repository** | <https://github.com/Fajri-Mubaraq/laravel5d> |

## Goal

Add login/logout/registration, role-based access control (`admin`, `kasir`, `pelanggan`), PDF reports using `spipu/html2pdf`, and a daily scheduled maintenance command.

## Jobs

| Code | Job | Status | Completed | Proof |
|---|---|---|---|---|
| J1 | Login (email/username), rate limit, customer registration, and profile/password page | Done | 2026-12-24 | [`AuthController.php`](../../app/Http/Controllers/AuthController.php), [`ProfileController.php`](../../app/Http/Controllers/ProfileController.php) |
| J2 | `RoleMiddleware`, route protection, customer data scoping, and admin user CRUD | Done | 2026-12-24 | [`RoleMiddleware.php`](../../app/Http/Middleware/RoleMiddleware.php), [`UserController.php`](../../app/Http/Controllers/UserController.php) |
| J3 | PDF reports for transactions, verified revenue, and printable invoices (`spipu/html2pdf`) | Done | 2026-12-24 | [`ReportController.php`](../../app/Http/Controllers/ReportController.php), [`resources/views/laporan`](../../resources/views/laporan) |
| J4 | Daily scheduled command `laundry:daily` (overdue check & expired member downgrade) | Done | 2026-12-24 | [`LaundryDailyCommand.php`](../../app/Console/Commands/LaundryDailyCommand.php), [`routes/console.php`](../../routes/console.php) |
| J5 | Feature tests for auth, roles, PDF output, and scheduler | Done | 2026-12-24 | [`AuthAndRoleTest.php`](../../tests/Feature/AuthAndRoleTest.php), [`ReportAndSchedulerTest.php`](../../tests/Feature/ReportAndSchedulerTest.php) |

## Demo Accounts (Password: `password`)

| Role | Email | Username |
|---|---|---|
| Admin | `admin@laundryku.test` | `admin` |
| Kasir | `kasir@laundryku.test` | `kasir` |
| Pelanggan | `budi@laundryku.test` | `budi` |

## Verification

- `php artisan laundry:daily` and `php artisan schedule:list` run cleanly.
- `php artisan test` passes all authentication, role, PDF generation, and scheduler tests.

## Next

- `P06`: Daily operational schedule, public order tracking, dashboard analytics charts, and `Asia/Makassar` timezone (`feature/p06-schedule-and-charts`).
