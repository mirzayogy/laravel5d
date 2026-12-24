# LaundryKu — Laundry Management System

LaundryKu is a web-based laundry management system built with **Laravel**, **Blade**, and **AdminLTE 4 (Bootstrap 5)**. It is developed for the *Object-Oriented Programming 2 (PBO2)* course, covering complete database design, Eloquent table relationships, CRUD workflows, role-based access control, PDF reporting, scheduled tasks, and operational dashboards.

## Features

- Customer management with optional **membership cards** (`reguler`, `silver`, `gold`) and automatic discount calculation
- Service catalog grouped by category (kiloan, satuan, express, perawatan khusus) with selectable fragrances
- Multi-item laundry transactions with unique invoice codes, automatic total calculation, and status progression (`diterima` → `dicuci` → `disetrika` → `selesai` → `diambil`)
- Partial or full payments (`tunai`, `transfer`, `qris`) with payment proof upload and verification
- Optional pickup and delivery scheduling (`jemput`, `antar`, `jemput_antar`)
- Role-based access control (`admin`, `kasir`, `pelanggan`)
- Printable PDF receipts and filtered transaction/revenue reports
- Daily scheduled checks for overdue orders, pickup reminders, and expired memberships
- Public order tracking by invoice code and dashboard analytics charts

## Database Design

The full schema and every relationship are documented in [`docs/database/erd.md`](docs/database/erd.md).

```mermaid
erDiagram
    USERS ||--o| PELANGGANS : "has one"
    USERS ||--o{ TRANSAKSIS : handles
    USERS ||--o{ PENGANTARANS : delivers
    PELANGGANS ||--o| KARTU_MEMBERS : "has one"
    PELANGGANS ||--o{ TRANSAKSIS : places
    KATEGORI_LAYANANS ||--o{ LAYANANS : groups
    LAYANANS }o--o{ PEWANGIS : "supports"
    PEWANGIS ||--o{ TRANSAKSIS : "used in"
    TRANSAKSIS }o--o{ LAYANANS : "detail_transaksis"
    TRANSAKSIS ||--o{ PEMBAYARANS : "paid via"
    TRANSAKSIS ||--o| PENGANTARANS : "may have"
```

### Relationships Covered

| Type | Example |
|---|---|
| One-to-One | `Pelanggan` ↔ `KartuMember`, `User` ↔ `Pelanggan`, `Transaksi` ↔ `Pengantaran` |
| One-to-Many | `KategoriLayanan` → `Layanan`, `Pelanggan` → `Transaksi`, `User` → `Transaksi`, `Transaksi` → `Pembayaran` |
| Many-to-Many | `Layanan` ↔ `Pewangi` (pivot `layanan_pewangi`) |
| Many-to-Many with pivot data | `Transaksi` ↔ `Layanan` (pivot `detail_transaksis`: `jumlah`, `harga_satuan`, `subtotal`, `catatan`) |
| Has-Many-Through | `Pelanggan` → `Pembayaran` through `Transaksi`, `KategoriLayanan` → `DetailTransaksi` through `Layanan` |

## Tech Stack

- PHP 8.3+ and Laravel 13
- Blade templates with AdminLTE 4 / Bootstrap 5
- MySQL or SQLite
- `spipu/html2pdf` for PDF reports and receipts

## Getting Started

```bash
# Clone the repository
git clone https://github.com/Fajri-Mubaraq/laravel5d.git
cd laravel5d

# Install dependencies
composer install

# Configure the environment
cp .env.example .env
php artisan key:generate

# Run migrations and seed sample data
php artisan migrate:fresh --seed

# Start the development server
php artisan serve
```

Then open <http://localhost:8000>.

## Demo Accounts

All seeded accounts use the password `password`:

| Role | Email | Username |
|---|---|---|
| Admin | `admin@laundryku.test` | `admin` |
| Kasir | `kasir@laundryku.test` | `kasir` |
| Pelanggan | `budi@laundryku.test` | `budi` |

Public tracking page (no login required): <http://localhost:8000/tracking>

## Progress

Phase progress (`P01`–`P11`) tracked with jobs, status, and proof links:
- [P01: Database Design and Table Relationships](docs/progress/P01-database-design.md)
- [P02: Migrations, Models, Factories, and Seeders](docs/progress/P02-application.md)
- [P03: Application UI (AdminLTE 4)](docs/progress/P03-ui-and-features.md)
- [P04: Dashboard and Full CRUD](docs/progress/P04-dashboard-and-crud.md)
- [P05: Authentication, Access Levels, PDF Reports, and Scheduler](docs/progress/P05-auth-reports-scheduler.md)
- [P06: Daily Schedule, Public Tracking, and Dashboard Charts](docs/progress/P06-schedule-and-charts.md)
- [P07: Promos, Supply Inventory, and Wash-Guarantee Claims](docs/progress/P07-promos-inventory-and-claims.md)
- [P08: Workshop Machines, Cashier Shifts, CSV Exports, and Analytics](docs/progress/P08-machines-shifts-and-exports.md)
- [P09: Loyalty Point Redemption, Pickup Rack Slots, and Activity Audit Log](docs/progress/P09-loyalty-slots-and-audit.md)
- [P10: Prepaid Weight Subscriptions, Outlet Expenses, Profit/Loss, and Price Estimator](docs/progress/P10-subscriptions-expenses-and-estimator.md)
- [P11: Customer Reviews, In-App Notifications, and Outlet Profile Settings](docs/progress/P11-reviews-notifications-and-settings.md)

## Project Structure

```text
app/
  Console/Commands/    Scheduled commands
  Http/Controllers/    Request handlers
  Http/Middleware/     Role and access checks
  Models/              Eloquent models and relationships
  Services/            Business logic services
  Support/             Formatting and label helpers
database/
  migrations/          Table definitions
  factories/           Fake data generators
  seeders/             Initial and sample data
resources/views/       Blade templates (AdminLTE 4)
docs/
  database/            ERD and relationship documentation
  progress/            Phase progress tracker
tests/Feature/         Automated feature tests
```

## Roadmap

- [x] P01: Database design and ERD documentation
- [x] P02: Migrations, models, factories, seeders, and relationship tests
- [x] P03: AdminLTE 4 UI, dashboard, list and detail pages
- [x] P04: Full CRUD, validation, business rules, and payment proof upload
- [x] P05: Authentication, role middleware, PDF reports, and daily scheduler
- [x] P06: Daily schedule, public tracking, dashboard charts, and WITA timezone
- [x] P07: Promos/vouchers, supply stock mutations, and wash-guarantee claims
- [x] P08: Workshop machines, cashier shifts, CSV exports, and outlet analytics
- [x] P09: Member loyalty point redemption, pickup rack slots, and admin activity audit log
- [x] P10: Prepaid weight subscriptions, outlet expenses & profit/loss reports, and public price estimator
- [x] P11: Customer reviews & ratings, in-app notifications, and outlet profile settings

## Author

M. Fajri Mubaraq — NPM 2410010117 — TI 5C REG BJB

## License

Released under the [MIT License](https://opensource.org/licenses/MIT).
