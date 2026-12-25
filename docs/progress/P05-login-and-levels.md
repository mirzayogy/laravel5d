# P05: Login, User Levels and User Management

| | |
|---|---|
| **Status** | Done |
| **Started** | 2026-12-25 |
| **Completed** | 2026-12-25 |
| **Branch** | `feature/p05-login-and-levels` |

## Goal

Close the application behind a login, and give administrators and bird owners their own access.

## Jobs

| Code | Job | Status | Completed | Proof |
|------|-----|--------|-----------|-------|
| J1 | Login and logout | Done | 2026-12-25 | [AuthController.php](../../app/Http/Controllers/AuthController.php) |
| J2 | User levels | Done | 2026-12-25 | [CekLevel.php](../../app/Http/Middleware/CekLevel.php), [routes/web.php](../../routes/web.php) |
| J3 | Access for bird owners | Done | 2026-12-25 | [User.php](../../app/Models/User.php), [Bird.php](../../app/Models/Bird.php) |
| J4 | User management | Done | 2026-12-25 | [UserController.php](../../app/Http/Controllers/UserController.php) |
| J5 | Feature tests | Done | 2026-12-25 | [tests/Feature/AccessTest.php](../../tests/Feature/AccessTest.php) |

---

| Menu | Admin | Bird owner |
|------|-------|------------|
| Birds | All birds | Own birds only |
| Contests | Create, edit, delete, record scores | View contests and results |
| Contest registration | All birds | Own birds only |
| Species, organizers, judges, users | Yes | No (403) |

### J1: Login and logout
- **What:** Every page except the login page needs a login. The session id is renewed after login, and at most ten attempts per minute are accepted.
- **Proof:** ![Login](../screenshots/p05-login.jpg)

### J2: User levels
- **What:** A new `level` column on `users` (`admin` or `owner`, default `owner`) and the `level` middleware on the admin routes. The menu only shows what a level can open.

### J3: Access for bird owners
- **What:** An owner sees, edits and registers only their own birds. The check runs on the server, so changing the address or the form does not get around it.
- **Proof:** ![Birds of one owner](../screenshots/p05-owner-birds.jpg)

### J4: User management
- **What:** Administrators create, edit, search and delete users. An empty password on the edit form keeps the old password.
- **Rules:** Administrators cannot delete their own account or change their own level. A user who still has birds cannot be deleted, because that would erase the birds and their contest results.
- **Proof:** ![Users](../screenshots/p05-users.jpg)

### J5: Feature tests
- **What:** 10 new tests. One of them checks that every route except the login page sends guests to the login page.
- **Verified:** `php artisan test` passes: 65 tests, 489 assertions.
- **Not done:** Owners cannot sign up or change their own password. An administrator does that for them.
