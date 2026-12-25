# P04: Contest Entries, Scores and Results Report

| | |
|---|---|
| **Status** | Done |
| **Started** | 2026-12-25 |
| **Completed** | 2026-12-25 |
| **Branch** | `feature/p04-entries-and-results` |

## Goal

Use the many-to-many relationship with pivot data between birds and contests in the application: register birds, record scores, work out the ranks and print the results as a PDF.

## Jobs

| Code | Job | Status | Completed | Proof |
|------|-----|--------|-----------|-------|
| J1 | Contest page and registration | Done | 2026-12-25 | [ContestEntryController.php](../../app/Http/Controllers/ContestEntryController.php) |
| J2 | Scores and automatic ranks | Done | 2026-12-25 | [Contest.php](../../app/Models/Contest.php) |
| J3 | Results report in PDF | Done | 2026-12-25 | [report.blade.php](../../resources/views/contests/report.blade.php) |
| J4 | Feature tests | Done | 2026-12-25 | [tests/Feature/ContestEntryTest.php](../../tests/Feature/ContestEntryTest.php) |

---

The contest status decides what can be done:

| Status | Action |
|--------|--------|
| Akan datang | Register birds and cancel registrations |
| Berlangsung | Record scores |
| Selesai | Read the results and print the PDF |

### J1: Contest page and registration
- **What:** The page of a contest shows its data and its entries. A bird is registered with a division and gets the next entry number of that contest.
- **Rules:** Only active birds can be registered, and each bird once per contest. The contest row is locked while the number is taken, so two registrations at the same time do not get the same number.
- **Proof:** ![Registration](../screenshots/p04-registration.jpg)

### J2: Scores and automatic ranks
- **What:** All scores are entered in one form, from 0 to 100 with at most two decimals. Saving works out the ranks of the whole contest again.
- **Rules:** Equal scores share a rank and the next rank is skipped (1, 1, 3). A bird without a score has no rank. Ranks count over the whole contest, not per division, the same as in the seeded data.
- **Proof:** ![Scores](../screenshots/p04-scores.jpg)

### J3: Results report in PDF
- **What:** The "Cetak Hasil" button opens the results as a PDF made with html2pdf, as in the class material. The application time zone is now `Asia/Makassar`, so the print time matches the local time.
- **Proof:** ![Results](../screenshots/p04-results.jpg)

### J4: Feature tests
- **What:** 9 new tests for registration, the status rules, scores, equal ranks and the PDF.
- **Verified:** `php artisan test` passes: 55 tests, 270 assertions.

## Next

Login, user levels (admin and bird owner) and user management.
