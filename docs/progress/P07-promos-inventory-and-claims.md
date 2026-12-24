# P07: Promos, Supply Inventory, and Wash-Guarantee Claims

| | |
|---|---|
| **Status** | Done |
| **Started** | 2026-12-24 |
| **Completed** | 2026-12-24 |
| **Branch** | `feature/p07-promos-inventory-and-claims` |
| **Repository** | <https://github.com/Fajri-Mubaraq/laravel5d> |

## Goal

Add operational features tailored to a real laundry outlet: voucher/promo codes integrated with transaction billing, detergent and packaging stock tracking with movement history, and a wash-guarantee claim workflow with role ownership guards.

## Jobs

| Code | Job | Status | Completed | Proof |
|---|---|---|---|---|
| J1 | Promo/voucher tables, `Promo` model, admin CRUD, and `TransaksiService` integration | Done | 2026-12-24 | [`PromoController.php`](../../app/Http/Controllers/PromoController.php), [`TransaksiService.php`](../../app/Services/TransaksiService.php) |
| J2 | Laundry supply inventory (`bahan_bakus`) and stock movement ledger (`mutasi_bahans`) | Done | 2026-12-24 | [`BahanBakuController.php`](../../app/Http/Controllers/BahanBakuController.php) |
| J3 | Wash-guarantee claim module (`komplains`) with customer ownership and staff resolution | Done | 2026-12-24 | [`KomplainController.php`](../../app/Http/Controllers/KomplainController.php) |
| J4 | Dashboard low-stock and open-claim alerts plus `OperationalSeeder` | Done | 2026-12-24 | [`OperationalSeeder.php`](../../database/seeders/OperationalSeeder.php) |
| J5 | Feature tests for promos, stock mutations, and claim workflows | Done | 2026-12-24 | [`PromoInventoryClaimTest.php`](../../tests/Feature/PromoInventoryClaimTest.php) |

## Verification

- `php artisan migrate:fresh --seed` succeeds cleanly.
- `php artisan test` passes all tests including `PromoInventoryClaimTest`.

## Next

- `P08`: Workshop machines and production cycle logs, cashier shift closing, CSV exports, and outlet performance summary (`feature/p08-machines-shifts-and-exports`).
