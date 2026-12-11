# P05 Progress Report: Login with Access Levels, PDF Reports, and Scheduler

| | |
|---|---|
| **Student** | Luchyana Desi Safitri |
| **NPM** | 2410010230 |
| **Class** | TI 5D REG BJB |
| **Project** | Kost Area |
| **Phase** | P05: Login with Access Levels, PDF Reports, and Scheduler |
| **Status** | Done (10 December 2026) |

## Summary

Added login/register/logout, three access levels (admin, owner, tenant) enforced by middleware, a profile page, PDF reports with spipu/html2pdf, and a daily scheduled command for booking expiry, overdue payments, and late fees.

## Jobs

| Job | Description | Status |
|---|---|---|
| J1 | Login, logout, and tenant self-registration (`AuthController`), profile page (`ProfileController`) | Done |
| J2 | Access levels with `RoleMiddleware` and route groups: admin (everything), owner (own kosts, bookings, payments, reports), tenant (own bookings, payments, requests) | Done |
| J3 | PDF reports with `spipu/html2pdf`: bookings, payments, and revenue summary, filtered by month and kost | Done |
| J4 | Command `php artisan kost:daily` scheduled daily: cancel expired pending bookings, mark overdue payments, create late fees | Done |
| J5 | README and progress report updated | Done |

## How to verify

1. Run `composer require spipu/html2pdf`, `php artisan migrate:fresh --seed`, `php artisan serve`.
2. Open `/dashboard` without logging in: redirected to `/login`.
3. Log in as `admin@kostarea.test`, `owner@kostarea.test`, and `budi@kostarea.test` (password `password`) and compare menus.
4. Logged in as a tenant, open `/facilities`: 403. As owner, open `/reports` and download the three PDFs.
5. Run `php artisan kost:daily` and read the printed counts.

## Not done yet

- Online payment gateway (payments are confirmed by manual verification)
- Email and WhatsApp notifications
- Automated browser tests
