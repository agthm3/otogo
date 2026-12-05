# AGENTS.md — Otogo

## Project Overview

**Otogo** is a Laravel 10 web application for public transportation / route & ride management (jalur/rute, driver, tiket, pembayaran, carter, dan panduan/pengaturan).

### Tech Stack
- **Backend:** PHP 8.1+ (requires `^8.1`; note: `composer.lock` pins `nette/utils v4.0.4` which requires PHP `<8.4`, so use PHP 8.1–8.3 when running Composer), Laravel Framework `^10.10`, Laravel Breeze `^1.29`, Laravel Sanctum `^3.3`
- **Frontend:** Vite `^5.0.0`, Tailwind CSS `^3.1.0` (`@tailwindcss/forms`), Alpine.js `^3.4.2`, Axios `^1.6.4`
- **Database:** MySQL (default in `.env.example`) or SQLite (supported for local development)
- **Testing / Quality:** PHPUnit `^10.1`, Laravel Pint `^1.0`

## Local Development Setup

1. **Install PHP dependencies** (use PHP 8.3 if PHP 8.4 is default):
   ```bash
   composer install --no-interaction
   ```
   *(If your default `composer` uses PHP 8.4, run `/opt/homebrew/Cellar/php@8.3/8.3.32/bin/php /opt/homebrew/bin/composer install --no-interaction`.)*

2. **Install Node dependencies & build assets:**
   ```bash
   npm install
   npm run build   # or `npm run dev` for Vite HMR
   ```

3. **Environment & Database:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   - For **SQLite** (quickest local setup), set `DB_CONNECTION=sqlite` in `.env`, create `database/database.sqlite`, and run:
     ```bash
     php artisan migrate
     ```
   - For **MySQL**, configure `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` in `.env` and run `php artisan migrate`.

4. **Run the local server:**
   ```bash
   php artisan serve --host=127.0.0.1 --port=8000
   ```

## Common Commands

| Task | Command |
| :--- | :--- |
| Start dev server | `php artisan serve` |
| Vite dev (HMR) | `npm run dev` |
| Build frontend assets | `npm run build` |
| Run migrations | `php artisan migrate` |
| Run tests | `php artisan test` (or `./vendor/bin/phpunit`) |
| Code formatting | `./vendor/bin/pint` |

## Architecture & Directory Structure

- **Controllers (`app/Http/Controllers/`):**
  - `HomeController`, `DirectionController` (including `/search-routes`), `RouteController` (CRUD `/jalur`), `DashboardController` (admin/dashboard views, `/dashboard`, `/pending-driver`, `/all-driver`, `/report-driver`), `DriverController`, `CarterController`, `TicketController`, `PaymentController`, `SettingController` (`/setting`, `/panduan`, `/qna`, `/account`), `ProfileController`, and `Auth/` (Breeze auth controllers).
- **Models (`app/Models/`):**
  - `User`, `Route`, `Street`, `RouteStreet`, `Carter`, `Payment`, `direction`, `driver`, `home`, `setting`, `ticket` *(note: some model filenames/classes are lowercase)*.
- **Routes (`routes/`):**
  - `web.php` — Main web routes; `/ticket/*`, `/payment/*`, `/account`, and `/profile` are behind `auth` middleware.
  - `auth.php` — Laravel Breeze authentication routes.
  - `api.php` — Sanctum-authenticated `/api/user` endpoint.
- **Database Migrations (`database/migrations/`):**
  - Core Laravel tables (`users`, `password_reset_tokens`, `failed_jobs`, `personal_access_tokens`) plus domain tables: `tickets`, `homes`, `payments`, `carters`, `settings`, `drivers`, `routes`, `streets`, `route_street`.
- **Frontend (`resources/`):**
  - Blade views in `resources/views/`, CSS in `resources/css/app.css`, JS in `resources/js/app.js`, configured via `vite.config.js` and `tailwind.config.js`.
