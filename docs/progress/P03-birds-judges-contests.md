# P03: CRUD for Birds, Judges and Contests

| | |
|---|---|
| **Status** | Done |
| **Started** | 2026-12-25 |
| **Completed** | 2026-12-25 |
| **Branch** | `feature/p03-birds-judges-contests` |

## Goal

Complete the master data of Gantangan with the three menus that depend on other tables, using combobox, radio button and checkbox inputs, and make the longer lists usable with search, filters and pagination.

## Jobs

| Code | Job | Status | Completed | Proof |
|------|-----|--------|-----------|-------|
| J1 | Shared form components | Done | 2026-12-25 | [resources/views/components](../../resources/views/components) |
| J2 | CRUD for birds | Done | 2026-12-25 | [BirdController.php](../../app/Http/Controllers/BirdController.php) |
| J3 | CRUD for judges | Done | 2026-12-25 | [JudgeController.php](../../app/Http/Controllers/JudgeController.php) |
| J4 | CRUD for contests | Done | 2026-12-25 | [ContestController.php](../../app/Http/Controllers/ContestController.php) |
| J5 | Search, filters and pagination | Done | 2026-12-25 | [Controller.php](../../app/Http/Controllers/Controller.php) |
| J6 | Feature tests | Done | 2026-12-25 | [tests/Feature/ContestDataTest.php](../../tests/Feature/ContestDataTest.php) |

---

### J1: Shared form components
- **What:** `<x-input>`, `<x-select>` and `<x-radio>` show the label, keep the old input and show the validation message. The species and organizer forms from P02 use them too.

### J2: CRUD for birds
- **What:** The owner and species are chosen from a combobox, the sex and status with radio buttons. The ring number is unique.
- **Rules:** A bird that has entered a contest cannot be deleted, because that would erase past results. It can be set to inactive instead. The delete dialog warns when health records and training logs are deleted too.
- **Proof:** ![Bird validation](../screenshots/p03-bird-validation.jpg)

### J3: CRUD for judges
- **What:** The certified species are chosen with checkboxes and saved in the `judge_species` pivot table with `sync()`.
- **Rules:** A judge who is the chief judge of a contest cannot be deleted.

### J4: CRUD for contests
- **What:** The organizer and chief judge are chosen from a combobox, the status with radio buttons. The fee is shown in rupiah.
- **Rules:** A contest that has entries cannot be deleted.
- **Proof:** ![Contest list](../screenshots/p03-contests.jpg)

### J5: Search, filters and pagination
- **What:** Birds are searched by name or ring number and filtered by species. Judges are searched by name, license or city. Contests are searched by name or city and filtered by status. Each page shows 10 rows, and the page links keep the search.
- **Proof:** ![Bird search](../screenshots/p03-bird-search.jpg)

### J6: Feature tests
- **What:** 14 new tests for the pages, validation, search, pagination and delete rules.
- **Verified:** `php artisan test` passes: 46 tests, 215 assertions.
- **Not done:** The parents of a bird (`sire_id`, `dam_id`), health records and training logs have no form yet.

## Next

Registering birds in a contest, recording scores and ranks, and a PDF report of the results.
