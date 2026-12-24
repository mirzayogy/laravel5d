# P01: Database Design and Table Relationships

| | |
|---|---|
| **Status** | Done |
| **Started** | 2026-12-24 |
| **Completed** | 2026-12-24 |
| **Branch** | `feature/p01-database-design` |
| **Repository** | <https://github.com/Fajri-Mubaraq/laravel5d> |

## Goal

Design the database schema of **LaundryKu** using 11 normalized tables covering every Eloquent relationship type: One-to-One, One-to-Many, Many-to-Many, Many-to-Many with pivot data, and Has-Many-Through.

## Jobs

| Code | Job | Status | Completed | Proof |
|---|---|---|---|---|
| J1 | Project README with identity, features, and compact ERD | Done | 2026-12-24 | [`README.md`](../../README.md) |
| J2 | Complete Mermaid ERD documentation (11 tables) | Done | 2026-12-24 | [`docs/database/erd.md`](../database/erd.md) |
| J3 | Phase progress report | Done | 2026-12-24 | [`docs/progress/P01-database-design.md`](P01-database-design.md) |

---

### J1: Project README
- **Status:** Done, 2026-12-24
- **What:** Replaced the default starter README with LaundryKu documentation including author details (M. Fajri Mubaraq, NPM 2410010117, TI 5C REG BJB), feature summary, compact Mermaid ERD, relationship table, tech stack, setup steps, and roadmap.
- **Proof:** [`README.md`](../../README.md)

### J2: Complete ERD Documentation
- **Status:** Done, 2026-12-24
- **What:** Expanded the initial 6-table laundry schema into 11 tables by adding `kartu_members`, `kategori_layanans`, `pewangis`, `layanan_pewangi`, and `pengantarans`, plus linking `pelanggans` to `users` so all 5 Eloquent relationship types are covered cleanly.
- **Proof:** [`docs/database/erd.md`](../database/erd.md)
- **Verified:** Checked cardinality, foreign keys, unique constraints, cascade/restrict rules, and Mermaid syntax.

### J3: Phase Progress Report
- **Status:** Done, 2026-12-24
- **What:** Documented P01 goals, completed jobs, and proofs.
- **Proof:** [`docs/progress/P01-database-design.md`](P01-database-design.md)

## Next

- `P02`: Migrations, Eloquent models with all relationships, `TransaksiService`, factories, seeders, and relationship tests (`feature/p02-application`).
