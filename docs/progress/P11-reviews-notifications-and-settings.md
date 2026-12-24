# P11: Customer Reviews, In-App Notifications, and Outlet Profile Settings

| | |
|---|---|
| **Status** | Done |
| **Started** | 2026-12-24 |
| **Completed** | 2026-12-24 |
| **Branch** | `feature/p11-reviews-notifications-and-settings` |
| **Repository** | <https://github.com/Fajri-Mubaraq/laravel5d> |

## Goal

Enhance **LaundryKu** with post-pickup customer reviews and ratings, an in-app notification center tied to key order/voucher/claim events, and admin-configurable outlet profile settings propagated across receipts and public pages.

## Jobs

| Code | Job | Status | Completed | Proof |
|---|---|---|---|---|
| J1 | Customer reviews & star rating distribution (`ulasans`) with outlet replies and ownership guards (`/ulasan`) | Done | 2026-12-24 | [`UlasanController.php`](../../app/Http/Controllers/UlasanController.php) |
| J2 | In-app notifications (`notifikasi_penggunas`), navbar unread counter, and automated triggers on order status, voucher redemption, claims, and review replies (`/notifikasi`) | Done | 2026-12-24 | [`NotifikasiController.php`](../../app/Http/Controllers/NotifikasiController.php), [`NotifikasiHelper.php`](../../app/Support/NotifikasiHelper.php) |
| J3 | Admin outlet profile settings (`pengaturan_outlets`) applied to PDF receipts, `/tracking`, and `/estimasi` (`/pengaturan`) | Done | 2026-12-24 | [`PengaturanOutletController.php`](../../app/Http/Controllers/PengaturanOutletController.php), [`nota-pdf.blade.php`](../../resources/views/laporan/nota-pdf.blade.php) |
| J4 | Feature tests for reviews, notifications, access guards, and outlet profile propagation | Done | 2026-12-24 | [`ReviewNotificationAndSettingsTest.php`](../../tests/Feature/ReviewNotificationAndSettingsTest.php) |

## Verification

- `php artisan migrate:fresh --seed` succeeds cleanly across all 33 migrations and 9 seeders.
- `php artisan laundry:daily` succeeds cleanly.
- `php artisan test` passes all automated unit and feature tests across P01-P11.
