# Gantangan: Songbird Contest Registry

| | |
|---|---|
| **Name** | Sahrawardi |
| **NPM** | 2410010497 |
| **Class** | TI 5C REG BJB |
| **GitHub** | [Sahrawardi-Dev](https://github.com/Sahrawardi-Dev) |
| **Assignment** | Assignment 5: Login and User Levels |

Gantangan is a registry for songbird contests. Owners register their birds, organizers hold contests, judges are certified per species, and each bird's entry carries a number, a division, a score and a final rank. The project is built on Laravel 13 and AdminLTE 4. It currently covers the database layer, a dashboard, and complete CRUD menus for species, organizers, judges, birds and contests, with search, filters and pagination. Birds can be registered in a contest, scored and ranked, and the results can be printed as a PDF. Users log in as an administrator or as a bird owner.

## Documentation

- [Entity Relationship Diagram](docs/database/erd.md)
- [Progress report P01: Database Design](docs/progress/P01-database-design.md)
- [Progress report P02: Application UI and CRUD](docs/progress/P02-ui-and-crud.md)
- [Progress report P03: CRUD for Birds, Judges and Contests](docs/progress/P03-birds-judges-contests.md)
- [Progress report P04: Contest Entries, Scores and Results Report](docs/progress/P04-entries-and-results.md)
- [Progress report P05: Login, User Levels and User Management](docs/progress/P05-login-and-levels.md)

## Running the project

Requires PHP 8.4.1 or newer (the locked Symfony packages need it) and MySQL. Create an empty database named `db_gantangan` first. `migrate:fresh` deletes every table in the database set in `.env`.

```
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test
php artisan serve
```

The seeded demo accounts both have the password `password`. Use them on a local computer only.

| Email | Level |
|---|---|
| `admin@example.com` | Administrator |
| `test@example.com` | Bird owner |

---

<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
