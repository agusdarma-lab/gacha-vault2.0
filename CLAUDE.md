# GachaVault: Laravel refactor

Marketplace for anime collectibles with a points-based gacha. Legacy app (native PHP + MySQL) will be moved to `_legacy/` as read-only reference and deleted in S5. Target: Laravel app at repo root.

## Stack and decisions
- Latest stable Laravel (check composer), PHP 8.3+, MySQL database `gacha_laravel`, Blade + Tailwind (Laravel default Vite setup). No Breeze, Jetstream, Livewire, or Inertia. Plain controllers, FormRequests, Policies, Services, Enums.
- Code, identifiers, comments: English. User-facing UI copy: Indonesian (keep the light isekai tone). Timezone Asia/Makassar, locale id.
- Icons: Font Awesome 6.5.1 via CDN only. NO emoji anywhere (UI, seeds, flash messages, code, docs).
- ZERO inline style attributes. Reusable Blade components in resources/views/components.
- Money: unsigned integer IDR, displayed as Rp 1.250.000.

## Palette (Tailwind @theme tokens)
shikkoku #0B131A (text, dark) | geppaku #ECEEF2 (page background) | akane-iro #C22B38 (primary CTA, danger) | ai-iro #0E5B8E (links, secondary) | tetsukon #0C2B40 (navbar, headings). Neutrals: white cards, border #D8DCE3, muted #64748B. Use as bg-shikkoku, text-akane-iro, etc.

## Domain rules
- User: unique username, password min 8, role user|admin. One account is both buyer and seller.
- Item: status available|booked|sold, condition MIB|BIB|Loose, is_mystery (image blurred), soft delete. 6 categories.
- Order flow (OrderStatus enum): pending -> paid (buyer, dummy payment) -> shipping (seller) -> completed (buyer). cancelled: buyer while pending; seller while pending or paid. Pending expires after config hours via scheduled command. Item: booked on checkout, sold on completed, available again on cancel or expiry.
- Points: ledger table point_transactions. users.gacha_points is a cached balance changed ONLY by PointService inside a transaction. Completed order awards buyer and seller once per order, only if price >= config min_order_price, capped per user per day (config). Never store points in session.
- Gacha: cost from config. gacha_rewards(kind physical|wallpaper|zonk, weight). Seed weights 5/15/30/50 (legacy: Nendoroid physical, keychain physical, wallpaper, zonk). Pick with random_int over the weight sum. Draw = one DB transaction: lock user row, check balance, debit via PointService, insert gacha_draws row (reward name snapshot). Physical: user claims with address, admin marks shipped. Wallpaper: random row of gacha_wallpapers, downloaded through an authenticated owner-only route. Zonk: status none.
- Match percentage: share of the viewer wishlist entries that match at least one available item of the seller (same category AND series contains or is contained by the other, case-insensitive). One SQL query using normalized series_key. Shown on seller profile to logged-in non-owners.
- Profiles are public; points balance visible only to the owner.

## Target schema
users(id, username unique, password, role, gacha_points uint, timestamps)
categories(id, name)
items(id, seller_id, category_id, title, series, series_key, price uint, condition, image_path null, is_mystery, status, timestamps, softDeletes)
orders(id, buyer_id, item_id, status, paid_at, shipped_at, completed_at, cancelled_at, timestamps)
wishlists(id, user_id, category_id, series, series_key, timestamps), unique(user_id, category_id, series_key)
point_transactions(id, user_id, amount signed int, reason enum registration_bonus|order_completed|gacha_draw|admin_adjustment, order_id null, gacha_draw_id null, balance_after, timestamps)
gacha_rewards(id, name, kind, weight, is_active)
gacha_wallpapers(id, title, image_url)
gacha_draws(id, user_id, gacha_reward_id, reward_name, kind, download_url null, shipping_address null, status none|unclaimed|claimed|shipped, claimed_at, shipped_at, timestamps)
Indexes: items(status, created_at), items(seller_id), items(category_id, series_key), orders(buyer_id, status). Foreign keys restrictOnDelete (never cascade away order history). Do NOT recreate legacy tables mahasiswa or prodi.

## Conventions
- Thin controllers. Logic in app/Services (OrderService, PointService, GachaService, MatchService). Enums in app/Enums. Ownership via Policies. Admin via middleware alias `admin`.
- All state changes use POST/PATCH/DELETE with CSRF. Logout is POST.
- Throttle: login 5/min, register, checkout, gacha draw 10/min.
- Never show exception messages to users: log them, flash a generic message. Domain errors use custom exceptions mapped to flash errors. No die().
- One flash component for session success and error. Catalog pagination 12.
- Routes: / (catalog), /items/{item}, /sellers/{user}, /login, /register, /dashboard/buyer, /dashboard/seller, /gacha, /gacha/history, /admin/claims.

## Problem register (legacy -> required fix -> session)
SEC1 No CSRF on any POST form, logout is a GET link -> @csrf everywhere, POST logout -> S2
SEC2 Raw PDOException text shown to users, die() for errors -> log, generic message, styled 403/404/500 -> S2
SEC3 DB as root with empty password, credentials hard-coded -> .env only, .env.example, README note on dedicated DB user -> S1
SEC4 Upload validated by extension only, client extension kept -> FormRequest image + mimes + max 2048 KB, hashed name, public disk -> S3
SEC5 Authorization ad hoc per script, role column unused -> Policies and admin middleware -> S2 to S5
SEC6 No rate limiting on login, register, checkout, gacha -> throttle -> S2, S3, S4
SEC7 Other users points visible on public profile -> owner only -> S2
SEC8 Points copied into session, stale (seller never refreshed) -> read from DB only -> S2
SEC9 Fake seed password hashes, min password 6 -> Hash::make seeds, min 8 -> S1, S2
LOG1 Gacha balance checked outside transaction, no lock, concurrent overspend -> transaction + lockForUpdate + guarded debit -> S4
LOG2 Gacha rules hard-coded (cost in 3 places, reward id 3 = wallpaper, zonk found by name string, roll ranges) -> config, kind enum, weights, random_int -> S1, S4
LOG3 Points farming: two accounts trade for +50 each on dummy payment, then spend on gacha -> ledger, award once per order, min price, daily cap -> S3
LOG4 No cancel or expiry: abandoned Pending order keeps item Booked forever -> cancel flows + scheduled expiry -> S3
LOG5 Order transitions scattered in if/else with die(), no row locks -> OrderService enum state machine -> S3
LOG6 Cascade deletes wipe order history -> restrictOnDelete, soft-delete items -> S1, S3
LOG7 Physical rewards never fulfilled, admin role unused -> admin panel to mark shipped -> S5
LOG8 Match percentage via nested PHP loops, free-text series fragile -> series_key + single SQL -> S1, S4
LOG9 No catalog pagination, LIKE wildcards unescaped -> paginate, escape % and _ -> S2
LOG10 image_path mixes URLs and filenames, Unsplash fallback hard-coded in views -> storage paths only, Item::image_url accessor, placeholder component -> S1
LOG11 Wallpaper rewards are hotlinked URLs with no access control -> owner-only download route -> S4
LOG12 Footer loads missing assets/js/script.js (404) -> remove -> S1
LOG13 Gacha claim is check-then-update, not atomic -> conditional update in transaction -> S4
LOG14 Missing indexes, wishlist duplicates only checked in app, no updated_at -> add in migrations -> S1
LOG15 Magic numbers (start 100, reward 50, cost 500) -> config/gacha.php -> S1
QUA1 About 200 inline style attributes, duplicated markup -> Blade components + Tailwind tokens -> S1 to S5
QUA2 $is_subfolder base_url hack, repeated session_start, ad-hoc flash keys -> Laravel routing and one flash component -> S1, S2
QUA3 Unrelated tables mahasiswa and prodi in dump -> do not recreate -> S1
QUA4 No README, no .gitignore, uploads committed, no tests -> README, Laravel .gitignore, critical-flow tests -> S5

## Token rules for the agent
- Obey the current session scope strictly. Never begin the next session on your own.
- Read CLAUDE.md first. Read only the legacy files the session prompt names. Do not re-read files you just wrote. Never cat large files.
- Write each file once, completely. Batch independent files in one tool call. Use php artisan make:* with flags.
- No explanatory comments, no long summaries. Final message max 6 lines.
- Run migrations, build, or tests once at the end of a session, again only if something failed.
- Edit CLAUDE.md only to tick the progress checklist.

## Progress
- [x] S1 scaffold, schema, seeders, layout
- [x] S2 auth, PointService, catalog, detail, profile
- [x] S3 items, orders, points awards, expiry
- [x] S4 wishlist, match, gacha
- [x] S5 admin, tests, README, cleanup
