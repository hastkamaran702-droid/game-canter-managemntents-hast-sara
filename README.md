# Game Center Management

A full-featured web application for managing a gaming center (internet café / arcade-style venue). Track seats, gaming sessions, product sales, revenue, and business analytics from a single admin dashboard.

Built with **Laravel 12**, **Livewire 3**, and **Tailwind CSS**.

---

## Default Login Credentials

After running the database seeders, use these credentials to sign in:

| Field        | Value                  |
| ------------ | ---------------------- |
| **Email**    | `admin@gamecenter.com` |
| **Password** | `password`             |

Login URL: [http://127.0.0.1:8000/login](http://127.0.0.1:8000/login)

---

## Revenue & Analytics Password

Sensitive financial data on the **Dashboard** (today's revenue) and the **Analytics** page is protected by a separate password. Both pages use the same **Revenue Password** setting.

| Field        | Value      |
| ------------ | ---------- |
| **Password** | `admin123` |

- **Dashboard** — click to unlock today's revenue figures
- **Analytics** (`/analytics`) — enter the same password to view charts and reports

Unlock lasts **60 minutes** by default (configurable in Settings). You can change this password under **Settings → Security → Revenue Password**.

> **Note:** Change these default passwords before deploying to production.

---

## Project Description

Game Center Management helps , operators run a console/PC gaming venue day to day. The system covers the full workflow from seating customers and starting game sessions to selling snacks and drinks, ending sessions with billing, and reviewing business performance over time.

### Core Modules

| Module                 | Route                 | Description                                                                                                                             |
| ---------------------- | --------------------- | --------------------------------------------------------------------------------------------------------------------------------------- |
| **Dashboard**          | `/`                   | Live overview: total/available/occupied seats, active sessions, today's revenue, low-stock alerts, recent sessions and purchases        |
| **Seats**              | `/seats`              | Manage gaming stations (TV/PC seats), link them to consoles, set hourly rates, VIP vs normal types, and availability status             |
| **Sessions**           | `/sessions`           | Start/end gaming sessions, assign games, apply discounts, attach product purchases to sessions, track duration and pricing              |
| **Games**              | `/games`              | Configure games with tiered pricing (halftime, gametime, rounds, etc.), categories, multiplayer support, and per-seat availability      |
| **Game Categories**    | `/game-categories`    | Organize games into categories                                                                                                          |
| **Products**           | `/products`           | Manage snacks, drinks, and food inventory with stock levels and pricing                                                                 |
| **Product Categories** | `/product-categories` | Organize products into categories                                                                                                       |
| **Purchases**          | `/purchases`          | Record standalone or session-linked product sales                                                                                       |
| **Consoles**           | `/consoles`           | Manage hardware (PS5, Xbox, Switch, Gaming PC, etc.) assigned to seats                                                                  |
| **Analytics**          | `/analytics`          | Password-protected reports: revenue trends, top games, seat utilization, peak hours, product sales, discounts, and category performance |
| **Settings**           | `/settings`           | App name, currency (IQD), business hours, revenue password, and unlock duration                                                         |
| **Profile**            | `/profile`            | User account settings (Laravel Breeze)                                                                                                  |

### Key Features

- **Session lifecycle** — Start a session on a seat, select a game and pricing tier, add purchases during play, apply discounts, and end with automatic total calculation
- **Flexible game pricing** — Tier-based pricing by attribute value (e.g. minutes, halftimes) with separate normal/VIP rates where configured
- **Seat & console mapping** — Each seat is tied to a console; seats support natural numeric sorting (TV 1, TV 2, … TV 10)
- **Inventory tracking** — Product stock with low-stock warnings on the dashboard
- **Revenue protection** — Shared password lock for dashboard revenue and analytics (session-based unlock)
- **Analytics dashboard** — Date ranges (today, week, month, custom), revenue comparisons, peak-hour analysis, and game/category breakdowns
- **Demo / test data** — Seeders populate consoles, seats, games, products, and optional historical analytics data

### Tech Stack

- PHP 8.3+
- Laravel 12
- Livewire 3 + Livewire Volt
- Laravel Breeze (authentication)
- Tailwind CSS 3 + Vite 7
- SQLite (default local) / PostgreSQL / MySQL supported

---

## Installation

### Requirements

- PHP 8.3+ with extensions: `pdo_sqlite` (or `pdo_pgsql` / `pdo_mysql`), `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`
- Composer
- Node.js 18+ and npm

### Setup

```bash
# Clone and enter the project
cd game_center_management

# Install dependencies
composer install
npm install

# Environment
cp .env.example .env
php artisan key:generate

# Database (SQLite — default in .env.example)
touch database/database.sqlite

# Or configure PostgreSQL/MySQL in .env:
# DB_CONNECTION=pgsql
# DB_HOST=127.0.0.1
# DB_PORT=5432
# DB_DATABASE=game_center_management
# DB_USERNAME=postgres
# DB_PASSWORD=your_password

# Migrate and seed
php artisan migrate
php artisan db:seed
```

### Seed Demo / Analytics Data (Optional)

Populate the dashboard and analytics with sample sessions and purchases:

```bash
php artisan db:seed --class=AnalyticsTestDataSeeder
php artisan db:seed --class=DashboardDemoSeeder
```

`AnalyticsTestDataSeeder` creates ~13 months of completed sessions and purchases.  
`DashboardDemoSeeder` adds active sessions, occupied seats, and low-stock products for a live-looking dashboard.

### Run the Application

**Option A — All services (recommended):**

```bash
composer run dev
```

Starts the Laravel server, queue worker, log viewer (Pail), and Vite dev server together.

**Option B — Manual:**

```bash
# Terminal 1
php artisan serve

# Terminal 2
npm run dev
```

Open [http://127.0.0.1:8000](http://127.0.0.1:8000) and log in with the credentials above.

---

## Seeded Sample Data

Running `php artisan db:seed` creates:

- **1 admin user** — `admin@gamecenter.com` / `password`
- **6 consoles** — PS5, PS4, Xbox Series X, Xbox One, Nintendo Switch, Gaming PC
- **11 seats** — TV 1–10 (normal) + VIP TV 11
- **6 games** — e.g. FIFA 26, Call of Duty, with tiered pricing
- **18 products** — drinks, snacks, and food items
- **Settings** — revenue password `admin123`, currency IQD, unlock duration 60 minutes

---

## Project Structure (Overview)

```
app/
├── Livewire/           # UI components (Dashboard, Sessions, Analytics, etc.)
├── Models/             # Eloquent models (Seat, Session, Game, Product, …)
└── Services/           # Business logic (DataAnalysisService, PasswordLockService)

database/
├── migrations/         # Database schema
└── seeders/            # Sample data (DatabaseSeeder, AnalyticsTestDataSeeder, …)

resources/
├── views/livewire/     # Livewire Blade templates
└── css/                # Tailwind styles

routes/
├── web.php             # Application routes
└── auth.php            # Login, register, password reset
```

---

## Useful Commands

```bash
php artisan migrate              # Run migrations
php artisan db:seed              # Seed base data
php artisan test                 # Run tests
vendor/bin/pint --dirty          # Format changed PHP files
npm run build                    # Production frontend build
```

---

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
