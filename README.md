# Restaurant Reservation System — “Dapur Senja”

A Laravel portfolio project for a fictional Indonesian restaurant, **Dapur Senja**.
Guests pick a date, a seating time, and a party size; the system only offers
tables that are active, large enough, and genuinely free for the whole
2-hour seating window. The core skill on display is **double-booking
prevention**: reservation creation runs inside a database transaction that
locks the table row (`lockForUpdate`) and re-checks for overlapping bookings
before inserting, backed by automated feature tests.

The UI language is Indonesian; this README is in English.

## Screenshots

![Availability search showing five free tables for four guests at 18:00](docs/screenshots/availability.svg)

*Availability search — only active tables that fit the party and are free for
the whole 2-hour window are offered.*

![Admin dashboard with today's reservations, pending count, occupancy, and upcoming bookings](docs/screenshots/admin-dashboard.svg)

*Admin dashboard — today's operations at a glance, including occupancy and
the waitlist.*

![Admin reservation list with date, status, and search filters plus status controls](docs/screenshots/admin-reservations.svg)

*Reservation management — filter by date/status/search and move bookings
through their lifecycle (only valid transitions are offered).*

## Features

- **Public booking flow** — landing page, availability search (date + seating
  slot + party size), table picker showing only suitable free tables, guest
  checkout without an account (name + phone), and a success page with a
  booking code (`DS-YYYYMMDD-XXXXXX`).
- **Waitlist** — when nothing fits, guests can join the waitlist; staff work
  the list from the admin panel.
- **Accounts & roles** — register / login / logout, `admin` and `customer`
  roles, admin middleware. Customers see “My reservations” and can cancel
  their own pending/confirmed bookings (never anyone else's).
- **Admin panel** — dashboard (today's reservations, pending count, active
  tables, today's occupancy, waitlist), table CRUD, reservation list with
  date/status/search filters and pagination, waitlist management.
- **Reservation lifecycle** — `pending → confirmed → checked_in → completed`,
  with `cancelled` and `no_show` reachable from `pending`/`confirmed`.
  Invalid transitions are rejected server-side; final states are locked.
- **Occupancy report** — per date, per seating slot, and a 7-day summary
  (definition below).
- **Validation** — no past dates/times, seating slots only (10:00–20:00,
  last seating ends 22:00), party size ≥ 1 and ≤ table capacity, friendly
  Indonesian error messages including “this table was just taken”.

## Tech stack

| Layer | Choice |
|---|---|
| Backend | PHP 8.3, Laravel 13 |
| Frontend | Blade + Tailwind CSS 4 via Vite (no external images/fonts) |
| Database | SQLite for the demo (MySQL-ready, see notes) |
| Tests | PHPUnit feature tests with `RefreshDatabase` on in-memory SQLite |

## How double-booking is prevented

Availability and booking use the same overlap rule. A reservation blocks its
table while its status is `pending`, `confirmed`, or `checked_in`, and two
windows overlap when:

```
existing.starts_at < new.ends_at AND existing.ends_at > new.starts_at
```

Touching edges (one booking ends 18:00, the next starts 18:00) do **not**
conflict. Cancelled / no-show / completed reservations never block.

Checking availability first is not enough, because two guests can submit at
the same moment. So `App\Services\ReservationService::create()` wraps the
whole decision in `DB::transaction(...)`:

1. `SELECT … FOR UPDATE` on the chosen `restaurant_tables` row
   (`lockForUpdate()`), serialising concurrent bookings for that table.
2. Re-validate inside the transaction: table still active, capacity enough.
3. Re-run the overlap query inside the transaction.
4. Insert the reservation with a unique booking code, or throw a friendly
   validation error if the table was just taken.

On MySQL/InnoDB the row lock gives true serialisation. On SQLite (demo) the
database-level write lock provides the same practical guarantee for a
single-node demo; the code path is identical.

## Occupancy definition

For a given date, **occupancy = distinct active tables holding at least one
reservation in `pending`/`confirmed`/`checked_in`/`completed` that day ÷
total active tables**. The per-slot rows count distinct tables whose
reservation window overlaps that slot's 2-hour window, so one reservation can
appear in two adjacent slots. The report page explains this in the UI too.

## Run it locally

Requirements: PHP 8.3+ (extensions: mbstring, xml, curl, sqlite3, zip,
bcmath, intl), Composer, Node 20+ / npm.

```bash
git clone <this-repo-url> 06-restaurant-reservation-system
cd 06-restaurant-reservation-system

composer install
cp .env.example .env
php artisan key:generate

touch database/database.sqlite
php artisan migrate:fresh --seed

npm install
npm run build

php artisan serve
# open http://127.0.0.1:8000
```

The seeder is idempotent (`updateOrCreate`): re-running `php artisan db:seed`
refreshes the demo rows and re-bases demo reservation dates to today/tomorrow
instead of duplicating them. It creates 8 tables (Indoor / Teras / Taman /
Privat, capacities 2–10), 7 demo reservations in mixed statuses, and
2 waitlist entries.

### Demo accounts

| Role | Email | Password |
|---|---|---|
| Admin | `admin@demo.test` | `password` |
| Customer | `customer@demo.test` | `password` |

## Tests

```bash
php artisan test
```

Feature tests cover: availability excluding too-small / inactive /
conflicting tables (and cancelled bookings not blocking), touching windows
not conflicting, guest booking with booking code, account-linked booking,
overlapping booking rejected, over-capacity rejected, past date and
non-operational time rejected, waitlist creation, customers blocked from
admin pages, guests redirected to login, admin status transitions (valid and
invalid), customers cancelling only their own reservation, admin table +
waitlist management, dashboard/occupancy rendering, and the
register/login/logout flow.

## Data model

- `users` — `name`, `email`, `password`, `role` (`admin` | `customer`)
- `restaurant_tables` — unique `code`, `name`, `capacity`, `area`,
  `description`, `is_active`
- `reservations` — nullable `user_id` (guest bookings), `restaurant_table_id`,
  unique `booking_code`, `guest_name`, `guest_phone`, nullable `guest_email`,
  `reservation_date`, `starts_at`, `ends_at`, `guests`, `status`, `notes`;
  indexed on `(restaurant_table_id, starts_at, ends_at)` for overlap checks
- `waitlist_entries` — nullable `user_id`, `name`, `phone`, `date`, `time`,
  `guests`, `status` (`waiting` | `contacted` | `seated` | `cancelled`), `notes`

Deleting a table that already has reservations deactivates it instead, so
booking history is never destroyed.

## SQLite vs MySQL

The demo ships on SQLite so it runs anywhere with zero database setup
(`DB_CONNECTION=sqlite` in `.env.example`). Nothing in the schema or queries
is SQLite-specific: to use MySQL, create a database, set
`DB_CONNECTION=mysql` plus `DB_HOST` / `DB_PORT` / `DB_DATABASE` /
`DB_USERNAME` / `DB_PASSWORD` in `.env`, and run
`php artisan migrate:fresh --seed` again. MySQL/InnoDB is the recommended
choice in production because `lockForUpdate()` then locks only the single
table row instead of relying on SQLite's coarser write locking.

## Project layout

```
app/Http/Controllers/          Public, auth, customer, and Admin/ controllers
app/Http/Middleware/EnsureAdmin.php
app/Models/                    User, RestaurantTable, Reservation, WaitlistEntry
app/Services/ReservationService.php   Availability + transactional booking
config/restaurant.php          Name, 2-hour duration, seating slots, areas
database/migrations|seeders|factories
resources/views/               Blade UI (Indonesian)
routes/web.php
tests/Feature/                 ReservationFlowTest, AdminAndCustomerTest
```
