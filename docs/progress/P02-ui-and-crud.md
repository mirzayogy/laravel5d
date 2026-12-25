# P02: Application UI and CRUD

| | |
|---|---|
| **Status** | Done |
| **Started** | 2026-12-25 |
| **Completed** | 2026-12-25 |
| **Branch** | `feature/p02-ui-and-crud` |

## Goal

Put the AdminLTE template from the class material on top of the P01 database, and build the first two complete CRUD menus: species and organizers. The interface is in Indonesian.

## Jobs

| Code | Job | Status | Completed | Proof |
|------|-----|--------|-----------|-------|
| J1 | Merge the class material | Done | 2026-12-25 | [database/seeders/DatabaseSeeder.php](../../database/seeders/DatabaseSeeder.php) |
| J2 | AdminLTE layout and dashboard | Done | 2026-12-25 | [resources/views/layouts](../../resources/views/layouts) |
| J3 | CRUD for species | Done | 2026-12-25 | [SpeciesController.php](../../app/Http/Controllers/SpeciesController.php) |
| J4 | CRUD for organizers | Done | 2026-12-25 | [OrganizerController.php](../../app/Http/Controllers/OrganizerController.php) |
| J5 | Feature tests | Done | 2026-12-25 | [tests/Feature/MasterDataTest.php](../../tests/Feature/MasterDataTest.php) |

---

### J1: Merge the class material
- **What:** Merged `main` of the class repository (up to meeting 9). The only conflict was `DatabaseSeeder`, which now calls the class seeders and the Gantangan seeders. The class sample pages (`/periode`, `/prodi`, `/praktikum`) keep their routes but are not in the Gantangan menu.
- **Verified:** All seeders run on an empty database.

### J2: AdminLTE layout and dashboard
- **What:** The class layout was adapted for Gantangan: own menu, page titles and breadcrumb. Images use `asset()`, so they also load on nested pages such as `/species/create`, and the unbalanced `</div>` in the layout is fixed. The dashboard shows the number of birds, contests, species and organizers from the database.
- **Proof:** ![Dashboard](../screenshots/p02-dashboard.jpg)

### J3: CRUD for species
- **What:** List, create, edit and delete with a confirmation dialog. The slug is made from the name, and two names that give the same slug are rejected.
- **Rules:** A species that still has birds cannot be deleted. If judges are certified for a species, the dialog warns that those certifications are deleted too.
- **Proof:** ![Species list](../screenshots/p02-species.jpg)

### J4: CRUD for organizers
- **What:** List, create, edit and delete, with validation of the name, city, phone number and email.
- **Rules:** An organizer that still has contests cannot be deleted.
- **Proof:** ![Organizer validation](../screenshots/p02-organizer-validation.jpg)

### J5: Feature tests
- **What:** 15 new tests for the pages, the validation messages and the delete rules.
- **Verified:** `php artisan test` passes: 32 tests, 119 assertions.

## Next

CRUD for birds, judges and contests with combobox and radio button inputs, search and pagination.
