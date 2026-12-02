# GachaVault

A marketplace for anime collectibles with a points-based gacha. Every account can buy and sell. Completed orders earn gacha points for both buyer and seller, and points are spent on draws for physical prizes, digital wallpapers, or nothing at all.

Built with Laravel 13, PHP 8.3+, MySQL 8, Blade and Tailwind CSS 4 (Vite). There is no frontend framework and no auth starter kit.

## Requirements

- PHP 8.3 or newer with `pdo_mysql`, `mbstring`, `fileinfo`, `openssl`
- Composer 2
- Node.js 20 or newer and npm
- MySQL 8 (or MariaDB 10.6+)

## Setup

```bash
git clone <repo-url> gacha-vault
cd gacha-vault

composer install
npm install

cp .env.example .env
php artisan key:generate
```

### Database: use a dedicated user, not root

Create the database and a user that only has access to it. Never run the app as MySQL `root`.

```sql
CREATE DATABASE gacha_laravel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'gacha_app'@'localhost' IDENTIFIED BY 'choose-a-strong-password';
GRANT SELECT, INSERT, UPDATE, DELETE, CREATE, ALTER, INDEX, DROP, REFERENCES ON gacha_laravel.* TO 'gacha_app'@'localhost';
FLUSH PRIVILEGES;
```

Then put the credentials in `.env`. Credentials live only in `.env`, which is git-ignored:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gacha_laravel
DB_USERNAME=gacha_app
DB_PASSWORD=choose-a-strong-password
```

For local development set `APP_ENV=local` and `APP_DEBUG=true`. In production keep `APP_DEBUG=false` so that exception details are never shown to users.

### Migrate, seed, link storage, build assets

```bash
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

Open http://localhost:8000.

### Scheduler

Pending orders that are not paid within `GACHA_PENDING_ORDER_HOURS` (default 24) are cancelled by `orders:expire`, which is scheduled every ten minutes. Add one cron entry on the server:

```cron
* * * * * cd /path/to/gacha-vault && php artisan schedule:run >> /dev/null 2>&1
```

For local development run `php artisan schedule:work` instead.

## Demo accounts (local only)

`php artisan migrate --seed` creates these accounts. All of them use the password `password`. Never seed them on a public server.

| Username | Role  | Notes                                       |
|----------|-------|---------------------------------------------|
| admin    | admin | Access to `/admin/claims`                   |
| sakura   | user  | Seller with available items                 |
| ren      | user  | Seller, has a paid order to process         |
| yuki     | user  | Seller, has a wishlist                      |
| hiro     | user  | Seller with sold items                      |
| mei      | user  | Buyer with 650 points, wishlist and orders  |

## Configuration

Gacha and points rules live in `config/gacha.php` and can be overridden in `.env`:

| Key                         | Default | Meaning                                          |
|-----------------------------|---------|--------------------------------------------------|
| `GACHA_START_POINTS`        | 100     | Registration bonus                               |
| `GACHA_ORDER_POINTS`        | 50      | Points per completed order, for buyer and seller |
| `GACHA_MIN_ORDER_PRICE`     | 100000  | Minimum item price (IDR) that earns points       |
| `GACHA_DAILY_POINTS_CAP`    | 200     | Max order points per user per day                |
| `GACHA_DRAW_COST`           | 500     | Cost of one gacha draw                           |
| `GACHA_PENDING_ORDER_HOURS` | 24      | Payment window before a pending order expires    |

Reward chances come from the `weight` column of active `gacha_rewards` rows.

## Tests

The feature tests run against MySQL because the services rely on row locks. Create an empty `gacha_laravel_test` database that the same user can access, then run:

```bash
php artisan test
```

## Architecture overview

- **Controllers** (`app/Http/Controllers`) stay thin. They validate through FormRequests (`app/Http/Requests`), authorize through Policies (`app/Policies`), call a service and redirect with a flash message.
- **Services** (`app/Services`) hold all business rules:
  - `PointService` is the only code that changes `users.gacha_points`. Every credit or debit locks the user row, refuses a negative balance and writes a `point_transactions` ledger row with `balance_after`.
  - `OrderService` is a state machine over the `OrderStatus` enum (pending, paid, shipping, completed, cancelled) with row locks on the order and item. Completing an order marks the item sold and awards points once per order, respecting the minimum price and daily cap. Cancellation and expiry return the item to available.
  - `GachaService` draws in one transaction: lock user, check balance, weighted `random_int` pick, insert the draw with a reward-name snapshot, then debit. Claims and admin shipping are atomic conditional updates.
  - `MatchService` computes the wishlist match percentage on a profile with a single SQL query over normalized `series_key` columns. A wishlist entry matches when the other user sells an available item for it or has the same entry on their own wishlist.
  - `ItemService` stores uploads on the `public` disk with hashed names and removes replaced files.
- **Enums** (`app/Enums`) carry the labels and badge tones used in the UI.
- **Domain errors** extend `App\Exceptions\DomainException` and are turned into flash errors in `bootstrap/app.php`. Unexpected exceptions are logged and users see a generic message or a styled 403, 404, 419, 429 or 500 page.
- **Security**: CSRF on every form, POST logout, rate limits on login (5/min), register, checkout and gacha draws (10/min), the `admin` middleware alias, owner-only wallpaper downloads, and points visible only to their owner.
- **Views**: Blade layout plus reusable components in `resources/views/components`, styled with Tailwind theme tokens (shikkoku, geppaku, akane-iro, ai-iro, tetsukon). Icons come from Font Awesome 6.5.1. There are no inline styles.
