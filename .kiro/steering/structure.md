# Structure Steering

## Core Application Structure
This project follows the standard Laravel application structure:
- `app/`: Core application logic (HTTP controllers, middleware, models, providers, rules).
- `bootstrap/`: Framework bootstrapping.
- `config/`: Configuration files.
- `database/`: Database migrations, factories, seeders.
- `public/`: Web server entry point and compiled assets.
- `resources/`: Frontend assets (CSS, JS) and Blade templates (views).
- `routes/`: Web and console routes.
- `storage/`: Application-managed files (logs, cache, sessions, user uploads).
- `tests/`: Unit and feature tests.
- `vendor/`: Composer dependencies.

## Module Organization
- **Controllers**: Located in `app/Http/Controllers`, organized by resource or domain (e.g., `IssueController`, `ProfileController`).
- **Models**: Located in `app/Models`, representing database entities (e.g., `Feature`, `Issue`, `User`).
- **Views**: Blade templates in `resources/views`, organized into logical directories (e.g., `auth`, `components`, `profile`).

## Naming Conventions
- **Controllers**: `[Resource]Controller.php` (e.g., `UserController.php`).
- **Models**: `[Resource].php` (singular, e.g., `User.php`).
- **Migrations**: `[timestamp]_[action]_[table]_table.php` (e.g., `2025_01_01_000000_create_users_table.php`).
- **Blade Views**: `[name].blade.php` (e.g., `home.blade.php`).

## Localization
- Multi-language support is implemented using the `lang/` directory, with JSON and PHP files for different locales (e.g., `en.json`, `ja.json`, `vi.json`).

## Frontend Assets
- Main entry points are `resources/css/app.css` and `resources/js/app.js`, processed and bundled by Vite.

## Configuration
- Environment-specific variables are managed via `.env` (from `.env.example`).
- Application configuration is defined in `config/*.php` files.
