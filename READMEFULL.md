# GachaVault: Dokumentasi Lengkap Proyek

Dokumen ini menjelaskan seluruh proyek GachaVault secara menyeluruh: apa aplikasinya, teknologi yang dipakai, struktur folder, struktur database, alur bisnis, aturan domain, keamanan, pengujian, dan konvensi kode. Dokumen ditulis agar manusia maupun AI lain bisa memahami dan melanjutkan proyek tanpa membaca seluruh kode lebih dulu.

Semua nama file, kelas, method, kolom, dan route di dokumen ini sesuai dengan kode yang ada saat dokumen ditulis.

---

## Daftar Isi

1. [Ringkasan Proyek](#1-ringkasan-proyek)
2. [Teknologi dan Versi](#2-teknologi-dan-versi)
3. [Cara Menjalankan](#3-cara-menjalankan)
4. [Struktur Folder](#4-struktur-folder)
5. [Arsitektur Aplikasi](#5-arsitektur-aplikasi)
6. [Struktur Database](#6-struktur-database)
7. [Enum dan Mesin Status](#7-enum-dan-mesin-status)
8. [Alur Bisnis Lengkap](#8-alur-bisnis-lengkap)
9. [Daftar Route](#9-daftar-route)
10. [Otorisasi dan Hak Akses](#10-otorisasi-dan-hak-akses)
11. [Services: Kontrak dan Perilaku](#11-services-kontrak-dan-perilaku)
12. [Penanganan Error](#12-penanganan-error)
13. [Keamanan](#13-keamanan)
14. [Tampilan, Komponen, dan Desain](#14-tampilan-komponen-dan-desain)
15. [Konfigurasi](#15-konfigurasi)
16. [Data Seed (Demo)](#16-data-seed-demo)
17. [Pengujian](#17-pengujian)
18. [Konvensi Kode dan Aturan untuk Kontributor/AI](#18-konvensi-kode-dan-aturan-untuk-kontributorai)
19. [Riwayat: Dari Aplikasi Lama ke Laravel](#19-riwayat-dari-aplikasi-lama-ke-laravel)
20. [Catatan dan Batasan yang Diketahui](#20-catatan-dan-batasan-yang-diketahui)

---

## 1. Ringkasan Proyek

**GachaVault** adalah marketplace (pasar jual beli) barang koleksi anime, seperti action figure, akrilik, plushie, artbook, kartu TCG, dan pin badge, yang dilengkapi sistem **gacha berbasis poin**.

Konsep utamanya:

- **Satu akun bisa menjadi pembeli sekaligus penjual.** Tidak ada akun khusus penjual.
- Penjual memajang barang. Pembeli memesan, membayar (pembayaran **dummy**, tanpa payment gateway sungguhan), penjual mengirim, lalu pembeli mengonfirmasi barang diterima.
- Setiap transaksi yang **selesai** memberi **poin gacha** kepada pembeli dan penjual, dengan aturan anti-kecurangan: hanya sekali per pesanan, ada harga minimum, dan ada batas poin per hari.
- Poin dipakai untuk **menarik gacha**. Hadiahnya bisa barang fisik (dikirim admin setelah pengguna mengisi alamat), wallpaper digital (diunduh lewat route khusus pemilik), atau zonk (tidak dapat apa-apa).
- Pengguna bisa membuat **wishlist** (kategori + seri anime). Di profil penjual, pengguna yang login melihat **persentase kecocokan** antara wishlist-nya dengan **barang tersedia** milik penjual tersebut **dan wishlist** penjual tersebut (minat yang sama).
- Tarikan gacha punya **animasi** (altar bergetar, kapsul terbuka, efek berbeda per jenis hadiah).
- Ada **panel admin** untuk melihat ringkasan dan menandai hadiah fisik sudah dikirim.

Bahasa: kode, nama variabel, dan komentar memakai **bahasa Inggris**. Semua teks yang dilihat pengguna memakai **bahasa Indonesia** dengan nada ringan bertema isekai (petualang, guild, altar, dunia lain).

Zona waktu aplikasi **Asia/Makassar (WITA)** dan locale **id**. Mata uang **Rupiah**, disimpan sebagai integer tanpa desimal dan ditampilkan seperti `Rp 1.250.000`.

---

## 2. Teknologi dan Versi

| Komponen | Versi / Keterangan |
|---|---|
| Framework | Laravel **13** (`laravel/framework ^13.17`) |
| PHP | `composer.json` meminta `^8.3`, tetapi `composer.lock` saat ini berisi Symfony 8.2 yang butuh **PHP 8.4.1 atau lebih baru** (lihat bagian 20) |
| Database | MySQL 8 (dikembangkan di MySQL 8.4.3 milik Laragon). Database utama `gacha_laravel`, database test `gacha_laravel_test` |
| Template | Blade, tanpa Livewire/Inertia/Vue/React |
| CSS | Tailwind CSS 4 lewat plugin Vite (`@tailwindcss/vite`), token warna di `@theme` |
| Build tool | Vite 8 dengan `laravel-vite-plugin` |
| Ikon | Font Awesome **6.5.1** via CDN cdnjs |
| Font | Plus Jakarta Sans via Google Fonts |
| Test | PHPUnit 12 (`php artisan test`) |
| Auth | Ditulis manual (controller + FormRequest), **tanpa** Breeze/Jetstream/Fortify |

Driver bawaan dari `.env`: `SESSION_DRIVER=database`, `CACHE_STORE=database`, `QUEUE_CONNECTION=database`, `FILESYSTEM_DISK=public`.

---

## 3. Cara Menjalankan

### Prasyarat
- PHP 8.4+ (karena isi `composer.lock` saat ini), Composer 2, Node.js 20+ dan npm, MySQL 8.
- Di Windows proyek ini dikembangkan dengan **Laragon** (MySQL 8.4.3, PHP 8.5.8 untuk CLI).

### Langkah instalasi
```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
# isi kredensial DB di .env
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve          # http://localhost:8000
php artisan schedule:work  # terminal terpisah, untuk kedaluwarsa pesanan
```

### Pembuatan database otomatis
`php artisan migrate` di Laravel 13 akan **bertanya apakah database dibuat** kalau `gacha_laravel` belum ada (dengan `--force` langsung dibuat tanpa bertanya). Kalau sudah ada, database itu langsung dipakai. Menjalankan aplikasi lewat browser **tidak** membuat database. `migrate:fresh` **menghapus semua tabel** lalu membuat ulang.

### Scheduler (production)
```cron
* * * * * cd /path/to/gacha-vault && php artisan schedule:run >> /dev/null 2>&1
```

### Akun demo (hanya lokal, password semua `password`)
`admin` (admin), `sakura`, `ren`, `yuki`, `hiro`, `mei` (user). Detail di bagian 16.

---

## 4. Struktur Folder

Hanya file milik proyek yang dicantumkan. File bawaan Laravel yang tidak diubah dihilangkan.

```
gacha-vault/
├── app/
│   ├── Console/Commands/
│   │   └── ExpirePendingOrders.php     # artisan orders:expire
│   ├── Enums/                          # semua status dan jenis, string-backed enum
│   │   ├── GachaDrawStatus.php         # none | unclaimed | claimed | shipped
│   │   ├── GachaRewardKind.php         # physical | wallpaper | zonk
│   │   ├── ItemCondition.php           # MIB | BIB | Loose
│   │   ├── ItemStatus.php              # available | booked | sold
│   │   ├── OrderStatus.php             # pending | paid | shipping | completed | cancelled
│   │   ├── PointReason.php             # registration_bonus | order_completed | gacha_draw | admin_adjustment
│   │   └── UserRole.php                # user | admin
│   ├── Exceptions/                     # error domain, dipetakan jadi flash error
│   │   ├── DomainException.php
│   │   ├── InsufficientPointsException.php
│   │   ├── InvalidOrderTransitionException.php
│   │   └── ItemUnavailableException.php
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/ClaimController.php
│   │   │   ├── Auth/LoginController.php
│   │   │   ├── Auth/RegisterController.php
│   │   │   ├── BuyerDashboardController.php    # invokable
│   │   │   ├── CatalogController.php
│   │   │   ├── GachaController.php
│   │   │   ├── ItemController.php
│   │   │   ├── OrderController.php
│   │   │   ├── SellerController.php            # profil publik penjual
│   │   │   ├── SellerDashboardController.php   # invokable
│   │   │   └── WishlistController.php
│   │   ├── Middleware/EnsureUserIsAdmin.php    # alias 'admin'
│   │   └── Requests/                           # validasi (FormRequest)
│   │       ├── Auth/LoginRequest.php
│   │       ├── Auth/RegisterRequest.php
│   │       ├── ClaimGachaRewardRequest.php
│   │       ├── StoreItemRequest.php
│   │       ├── StoreOrderRequest.php
│   │       ├── StoreWishlistRequest.php
│   │       └── UpdateItemRequest.php           # extends StoreItemRequest
│   ├── Models/
│   │   ├── Concerns/HasSeriesKey.php   # trait normalisasi series -> series_key
│   │   ├── Category.php
│   │   ├── GachaDraw.php
│   │   ├── GachaReward.php
│   │   ├── GachaWallpaper.php
│   │   ├── Item.php
│   │   ├── Order.php
│   │   ├── PointTransaction.php
│   │   ├── User.php
│   │   └── Wishlist.php
│   ├── Policies/                       # auto-discovered berdasarkan nama model
│   │   ├── GachaDrawPolicy.php
│   │   ├── ItemPolicy.php
│   │   ├── OrderPolicy.php
│   │   └── WishlistPolicy.php
│   ├── Providers/AppServiceProvider.php # locale Carbon + rate limiter
│   ├── Services/                       # SEMUA logika bisnis ada di sini
│   │   ├── GachaService.php
│   │   ├── ItemService.php
│   │   ├── MatchService.php
│   │   ├── OrderService.php
│   │   └── PointService.php
│   └── Support/Money.php               # format Rupiah
├── bootstrap/app.php                   # routing, alias middleware, penanganan exception
├── config/gacha.php                    # semua angka aturan poin dan gacha
├── database/
│   ├── factories/                      # Category, GachaDraw, GachaReward, Item, Order, User, Wishlist
│   ├── migrations/                     # lihat bagian 6
│   └── seeders/
│       ├── images/                     # 6 foto barang demo (dipakai DemoSeeder)
│       ├── CategorySeeder.php
│       ├── DatabaseSeeder.php
│       ├── DemoSeeder.php
│       └── GachaSeeder.php
├── lang/
│   ├── id.json                         # teks pagination
│   └── id/{auth,pagination,validation}.php
├── public/images/item-placeholder.svg  # gambar cadangan barang tanpa foto
├── resources/
│   ├── css/app.css                     # Tailwind + token warna
│   ├── js/app.js                       # hanya mengimpor gacha.js
│   ├── js/gacha.js                     # animasi altar gacha (bagian 8.13a)
│   └── views/
│       ├── layouts/app.blade.php       # layout utama
│       ├── partials/{navbar,footer}.blade.php
│       ├── components/                 # komponen Blade yang dipakai ulang (bagian 14)
│       ├── auth/{login,register}.blade.php
│       ├── catalog/index.blade.php
│       ├── items/{show,create,edit,_form}.blade.php
│       ├── sellers/show.blade.php
│       ├── dashboard/{buyer,seller}.blade.php
│       ├── gacha/{index,history}.blade.php
│       ├── gacha/partials/{charge-dialog,reveal-dialog}.blade.php  # dialog animasi gacha
│       ├── admin/claims.blade.php
│       └── errors/{layout,403,404,419,429,500}.blade.php
├── routes/
│   ├── web.php                         # semua route HTTP
│   └── console.php                     # jadwal orders:expire
├── tests/Feature/
│   ├── AuthorizationTest.php
│   ├── GachaTest.php
│   ├── OrderFlowTest.php
│   ├── PointsAwardTest.php
│   └── WishlistMatchTest.php
├── CLAUDE.md                           # aturan proyek dan problem register
├── README.md                           # panduan singkat setup
└── READMEFULL.md                       # dokumen ini
```

---

## 5. Arsitektur Aplikasi

### Pola lapisan

```
Browser
  │  (form HTML + CSRF, metode POST/PATCH/DELETE untuk perubahan)
  ▼
routes/web.php ── middleware: web, auth, guest, admin, throttle:*
  ▼
FormRequest (validasi + authorize)  ──►  Policy (siapa boleh)
  ▼
Controller (tipis: panggil service, redirect, flash pesan)
  ▼
Service (aturan bisnis, DB::transaction, lockForUpdate)
  ▼
Model Eloquent (relasi, cast enum, accessor)  ──►  MySQL
```

Prinsip yang dipegang:

1. **Controller tipis.** Controller tidak berisi aturan bisnis. Tugasnya memanggil `Gate::authorize(...)` atau memakai FormRequest, memanggil satu method service, lalu `redirect()->with('success'|'error', ...)`.
2. **Semua aturan bisnis di `app/Services`.** Perubahan status pesanan, poin, gacha, dan file upload hanya lewat service.
3. **`users.gacha_points` hanya diubah oleh `PointService`.** Kolom ini adalah saldo cache; sumber kebenarannya tabel ledger `point_transactions`. Jumlah `amount` per user di ledger harus selalu sama dengan `gacha_points`.
4. **Konkurensi aman.** Setiap operasi yang membaca lalu mengubah data penting berjalan di dalam `DB::transaction` dengan `lockForUpdate()` pada baris yang relevan (user, order, item), atau memakai *conditional update* atomik (`UPDATE ... WHERE status = ...` lalu cek jumlah baris).
5. **Error domain = exception khusus.** Pelanggaran aturan bisnis melempar turunan `App\Exceptions\DomainException` berisi pesan bahasa Indonesia yang aman ditampilkan. Pesan ini diubah jadi flash error secara global di `bootstrap/app.php`.
6. **Enum untuk semua status.** Tidak ada string status yang ditulis langsung (*magic string*) di logika; semuanya memakai enum di `app/Enums`.
7. **Tidak ada angka ajaib.** Biaya gacha, poin, harga minimum, batas harian, dan jam kedaluwarsa ada di `config/gacha.php`.

---

## 6. Struktur Database

Database: **`gacha_laravel`** (MySQL, `utf8mb4_unicode_ci`). Semua foreign key memakai **`restrictOnDelete`**, artinya induk tidak bisa dihapus selama masih dirujuk, sehingga riwayat pesanan tidak pernah ikut terhapus. Barang memakai **soft delete**.

### 6.1 Diagram relasi (ERD teks)

```
users 1───* items            (items.seller_id)
users 1───* orders           (orders.buyer_id)
users 1───* wishlists        (wishlists.user_id)
users 1───* point_transactions
users 1───* gacha_draws

categories 1───* items
categories 1───* wishlists

items 1───* orders           (satu barang bisa punya banyak pesanan historis,
                              tapi hanya satu yang aktif karena status barang)

orders 1───* point_transactions   (order_id, nullable)

gacha_rewards 1───* gacha_draws
gacha_draws   1───* point_transactions   (gacha_draw_id, nullable)

gacha_wallpapers   (berdiri sendiri; URL-nya disalin ke gacha_draws.download_url)
```

### 6.2 Tabel per tabel

#### `users`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint unsigned PK | |
| username | varchar(50) **unique** | 4-50 karakter, `alpha_dash:ascii` |
| password | varchar(255) | hash bcrypt (cast `hashed`) |
| role | varchar(10) default `user` | enum `UserRole`: `user`, `admin` |
| gacha_points | int unsigned default 0 | **saldo cache**, hanya diubah `PointService` |
| remember_token | varchar(100) nullable | fitur "ingat saya" |
| created_at, updated_at | timestamp | `created_at` dipakai sebagai tanggal bergabung |

Model `User`: `$fillable = ['username', 'password']`. `role` dan `gacha_points` **sengaja tidak fillable** supaya tidak bisa diisi lewat input form. Relasi: `items()`, `orders()` (sebagai pembeli), `sales()` (HasManyThrough order lewat item milik penjual, termasuk item yang di-soft-delete), `wishlists()`, `pointTransactions()`, `gachaDraws()`. Method: `isAdmin()`.

Migration yang sama juga membuat tabel `sessions` (session disimpan di DB). Tabel `password_reset_tokens` bawaan Laravel **dihapus** karena aplikasi tidak memakai email.

#### `categories`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| name | varchar(60) unique | |

Tanpa timestamps. Ada 6 kategori tetap (id 1-6): Action Figure, Acrylic & Keychain, Plushies, Media Cetak & Artbook, Kartu / TCG, Pin Kaleng / Badge. Method `Category::icon()` memetakan nama kategori ke ikon Font Awesome.

#### `items`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| seller_id | FK -> users.id, restrict | pemilik/penjual |
| category_id | FK -> categories.id, restrict | |
| title | varchar(150) | |
| series | varchar(100) | nama seri asli, contoh `Jujutsu Kaisen` |
| series_key | varchar(100) | **otomatis**: `lower(squish(series))`, contoh `jujutsu kaisen` |
| price | int unsigned | Rupiah, min 1.000, max 1.000.000.000 |
| condition | varchar(10) | enum `ItemCondition`: `MIB`, `BIB`, `Loose` |
| image_path | varchar(255) nullable | path relatif di disk `public`, contoh `items/<hash>.jpg`. **Bukan URL** |
| is_mystery | boolean default false | foto diburamkan di tampilan |
| status | varchar(20) default `available` | enum `ItemStatus` |
| created_at, updated_at | timestamp | |
| deleted_at | timestamp nullable | soft delete |

Index: `(status, created_at)` untuk katalog, `(category_id, series_key)` untuk pencocokan wishlist, `seller_id` (dari foreign key).

Model `Item`: trait `HasSeriesKey` dan `SoftDeletes`. `$fillable` = title, series, category_id, price, condition, image_path, is_mystery. `seller_id` dan `status` tidak fillable (diisi lewat relasi atau service). Accessor:
- `image_url`: URL storage publik kalau ada `image_path`, kalau tidak `asset('images/item-placeholder.svg')`.
- `formatted_price`: `Rp 1.250.000`.
- `hasImage()`: boolean.
- Scope `available()`.

#### `orders`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| buyer_id | FK -> users.id, restrict | |
| item_id | FK -> items.id, restrict | |
| status | varchar(20) default `pending` | enum `OrderStatus` |
| paid_at | timestamp nullable | diisi saat `pay` |
| shipped_at | timestamp nullable | diisi saat `ship` |
| completed_at | timestamp nullable | diisi saat `complete` |
| cancelled_at | timestamp nullable | diisi saat `cancel` atau kedaluwarsa |
| created_at, updated_at | timestamp | `created_at` = waktu checkout, dasar perhitungan kedaluwarsa |

Index: `(buyer_id, status)`, `(status, created_at)` untuk command kedaluwarsa, `item_id` (FK). Relasi `item()` memakai `withTrashed()` supaya riwayat pesanan tetap tampil walau barang sudah dihapus.

#### `wishlists`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| user_id | FK -> users.id, restrict | |
| category_id | FK -> categories.id, restrict | |
| series | varchar(100) | |
| series_key | varchar(100) | otomatis dinormalisasi (trait `HasSeriesKey`) |
| created_at, updated_at | timestamp | |

**Unique** `(user_id, category_id, series_key)`, sehingga duplikat ditolak di level database juga, bukan hanya di aplikasi.

#### `point_transactions` (ledger poin)
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| user_id | FK -> users.id, restrict | |
| amount | int (signed) | positif = kredit, negatif = debit |
| reason | varchar(30) | enum `PointReason` |
| order_id | FK nullable -> orders.id | terisi untuk `order_completed` |
| gacha_draw_id | FK nullable -> gacha_draws.id | terisi untuk `gacha_draw` |
| balance_after | int unsigned | saldo user setelah transaksi ini |
| created_at, updated_at | timestamp | dipakai untuk batas poin harian |

Index: `(user_id, reason, created_at)` untuk hitung poin hari ini. **Unique** `(user_id, order_id, reason)` sebagai jaring pengaman agar poin satu pesanan tidak pernah dobel (MySQL mengizinkan banyak `NULL`, jadi baris tanpa order tidak terganggu).

Invarian: `SUM(amount) WHERE user_id = X` **harus sama** dengan `users.gacha_points` milik X.

#### `gacha_rewards`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| name | varchar(100) | |
| kind | varchar(20) | enum `GachaRewardKind` |
| weight | int unsigned | bobot peluang relatif |
| is_active | boolean default true | |

Tanpa timestamps. Scope `active()` = `is_active = true AND weight > 0`. Seed: Nendoroid Eksklusif (physical, 5), Gantungan Kunci Akrilik (physical, 15), Wallpaper HD Eksklusif (wallpaper, 30), Zonk (zonk, 50). Total bobot 100, sehingga peluangnya 5% / 15% / 30% / 50%.

#### `gacha_wallpapers`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| title | varchar(150) | |
| image_url | varchar(255) | URL gambar eksternal (Unsplash) |

Tanpa timestamps. 10 baris seed.

#### `gacha_draws`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| user_id | FK -> users.id, restrict | |
| gacha_reward_id | FK -> gacha_rewards.id, restrict | |
| reward_name | varchar(100) | **snapshot** nama hadiah saat ditarik (untuk wallpaper: `Wallpaper HD Eksklusif: <judul>`) |
| kind | varchar(20) | snapshot jenis hadiah |
| download_url | varchar(255) nullable | URL wallpaper; atribut **hidden** di model |
| shipping_address | text nullable | diisi saat klaim hadiah fisik |
| status | varchar(20) default `none` | enum `GachaDrawStatus` |
| claimed_at | timestamp nullable | |
| shipped_at | timestamp nullable | diisi admin |
| created_at, updated_at | timestamp | |

Index: `(user_id, created_at)` untuk riwayat, `(kind, status)` untuk antrean admin.

#### Tabel bawaan Laravel
`sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `migrations`.

#### Tabel yang sengaja TIDAK dibuat
`mahasiswa` dan `prodi` ada di dump database lama tetapi tidak terkait aplikasi, jadi tidak dibuat ulang.

### 6.3 Urutan migration
1. `0001_01_01_000000_create_users_table` (users + sessions)
2. `0001_01_01_000001_create_cache_table`
3. `0001_01_01_000002_create_jobs_table`
4. `..._create_categories_table`
5. `..._create_items_table`
6. `..._create_orders_table`
7. `..._create_wishlists_table`
8. `..._create_gacha_rewards_table`
9. `..._create_gacha_wallpapers_table`
10. `..._create_gacha_draws_table`
11. `..._create_point_transactions_table` (terakhir karena merujuk `orders` dan `gacha_draws`)

### 6.4 Normalisasi `series_key`
Trait `App\Models\Concerns\HasSeriesKey` (dipakai `Item` dan `Wishlist`) memasang event `saving`:
- `series` dirapikan dengan `Str::squish` (spasi ganda dan spasi di tepi dihapus).
- `series_key = Str::lower(Str::squish(series))`.
- Method statis `normalizeSeries(?string)` tersedia untuk validasi.

Contoh: input `"  jujutsu   KAISEN "` menjadi `series = "jujutsu KAISEN"` dan `series_key = "jujutsu kaisen"`.

---

## 7. Enum dan Mesin Status

Semua enum ada di `app/Enums`, bertipe string-backed, dan punya method `label()` (teks Indonesia). Enum yang tampil sebagai badge juga punya `tone()` (`success`, `warning`, `danger`, `info`, `primary`, `neutral`) yang dipakai komponen `<x-badge>`.

| Enum | Nilai -> label |
|---|---|
| `UserRole` | user -> Petualang, admin -> Admin |
| `ItemStatus` | available -> Tersedia, booked -> Dipesan, sold -> Terjual |
| `ItemCondition` | MIB (Mint in Box, segel utuh), BIB (Box in Box, pernah dibuka), Loose (tanpa box). Punya `description()` dan `options()` untuk select |
| `OrderStatus` | pending -> Menunggu Pembayaran, paid -> Dibayar, shipping -> Dikirim, completed -> Selesai, cancelled -> Dibatalkan. Punya `canTransitionTo()` dan `isOpen()` |
| `PointReason` | registration_bonus, order_completed, gacha_draw, admin_adjustment |
| `GachaRewardKind` | physical, wallpaper, zonk. Punya `icon()` |
| `GachaDrawStatus` | none -> Tanpa Hadiah, unclaimed -> Belum Diklaim, claimed -> Menunggu Pengiriman, shipped -> Dikirim |

### 7.1 Mesin status pesanan (`OrderStatus::canTransitionTo`)

```
            pay (pembeli)        ship (penjual)        complete (pembeli)
pending ───────────────► paid ───────────────► shipping ───────────────► completed
   │                      │
   │ cancel               │ cancel
   │ (pembeli/penjual)    │ (hanya penjual)
   │ atau kedaluwarsa     │
   ▼                      ▼
cancelled ◄───────────────┘
```

Transisi yang sah:
- `pending -> paid`, `pending -> cancelled`
- `paid -> shipping`, `paid -> cancelled`
- `shipping -> completed`
- `completed` dan `cancelled` adalah status akhir (tidak bisa berubah lagi).

Aturan pembatalan tambahan (dicek di `OrderService::cancel` di dalam lock):
- **Pembeli** hanya boleh membatalkan saat `pending`.
- **Penjual** boleh membatalkan saat `pending` atau `paid`.
- Pesanan `shipping` tidak bisa dibatalkan siapa pun.

### 7.2 Status barang mengikuti pesanan

| Kejadian | Status barang |
|---|---|
| Barang baru dipajang | `available` |
| Checkout | `available -> booked` |
| Pesanan dibayar / dikirim | tetap `booked` |
| Pesanan selesai | `booked -> sold` |
| Pesanan dibatalkan / kedaluwarsa | `booked -> available` |

Barang hanya bisa diubah atau dihapus penjual selama `available`.

### 7.3 Status hasil gacha

```
zonk      -> none (selesai, tidak ada aksi)
physical  -> unclaimed ──(pemilik isi alamat)──► claimed ──(admin tandai)──► shipped
wallpaper -> unclaimed ──(unduhan pertama)──► claimed
```

---

## 8. Alur Bisnis Lengkap

### 8.1 Registrasi
1. `GET /register` menampilkan form.
2. `POST /register` (middleware `guest`, `throttle:register` 10/menit per IP) divalidasi `RegisterRequest`: username wajib, 4-50, `alpha_dash:ascii`, unik; password wajib, min 8, `confirmed`.
3. Di dalam `DB::transaction`: user dibuat, lalu `PointService::credit(user, config('gacha.start_points') = 100, RegistrationBonus)`, sehingga ledger dan saldo langsung konsisten.
4. Login otomatis, session diregenerasi, redirect ke katalog dengan pesan sukses.

### 8.2 Login dan logout
- `POST /login` (`throttle:login`: 5/menit per kombinasi username + IP). Gagal: error validasi `Username atau kata sandi tidak cocok.` Berhasil: session diregenerasi, redirect ke halaman tujuan sebelumnya (`intended`) atau katalog.
- Kalau melebihi batas, pengguna dikembalikan ke form dengan flash `Terlalu banyak percobaan masuk...`.
- `POST /logout` (bukan GET): logout, session diinvalidasi, token CSRF diganti.

### 8.3 Katalog (`/`)
- Hanya barang `available` (yang sudah soft-delete otomatis tidak ikut).
- Filter kategori lewat query `?category=<id>` (pill kategori).
- Pencarian `?q=` di `title` OR `series`, maksimal 100 karakter. Karakter `\`, `%`, `_` di-escape (`addcslashes`) sebelum dipakai di `LIKE`, sehingga mencari `%` tidak mengembalikan semua barang.
- Urut terbaru (`created_at desc, id desc`), **12 per halaman**, query string dipertahankan saat pindah halaman.

### 8.4 Detail barang (`/items/{item}`)
- Menampilkan foto (diburamkan kalau `is_mystery`), harga, kondisi, kategori, seri, penjual.
- Tombol **Beli Sekarang** hanya muncul kalau: user login, **bukan** penjualnya, barang `available`, dan route `orders.store` ada.
- Tamu melihat tombol "Masuk untuk membeli". Penjual melihat info "Ini barang milikmu" dan link ubah.
- Barang yang sudah di-soft-delete menghasilkan 404.

### 8.5 Profil penjual publik (`/sellers/{username}`)
- Route di-bind lewat `username`, bukan id.
- Menampilkan tanggal bergabung, jumlah barang tersedia, jumlah penjualan selesai, dan etalase barang tersedia (12 per halaman).
- **Saldo poin hanya tampil kalau yang melihat adalah pemilik profil.**
- Untuk pengunjung yang login, bukan pemilik, dan punya minimal satu wishlist: tampil komponen **kecocokan wishlist** (bagian 8.12).

### 8.6 Kelola barang (penjual)
- `GET /dashboard/seller`: statistik (tersedia, dipesan, terjual, perlu dikirim), tabel pesanan masuk, tabel etalase.
- `GET /items/create` dan `POST /items`: `StoreItemRequest` memvalidasi title 3-150, series 2-100, category_id ada di tabel, price integer 1.000 sampai 1.000.000.000, condition enum, is_mystery boolean, dan image opsional. Gambar dicek dengan `image`, `mimes:jpg,jpeg,png,webp`, `mimetypes:image/jpeg,image/png,image/webp`, dan `max:2048` KB.
- `ItemService::create` menyimpan file ke disk `public` folder `items/` dengan **nama hash** (`store()`). Kalau penyimpanan ke DB gagal, file baru dihapus lagi.
- `GET /items/{item}/edit` dan `PATCH /items/{item}`: `UpdateItemRequest` (aturan sama ditambah `remove_image`). `ItemService::update` mengunci baris barang, memastikan masih `available`, lalu mengganti atau menghapus foto. **File lama dihapus setelah update berhasil.**
- `DELETE /items/{item}`: `ItemService::delete` mengunci baris, memastikan `available`, lalu **soft delete** (file foto disimpan karena riwayat pesanan bisa merujuknya).
- `ItemPolicy`: update dan delete hanya untuk pemilik **dan** saat barang `available`. Selain itu 403.

### 8.7 Checkout
1. `POST /orders` (auth, `throttle:checkout` 10/menit per user) dengan `item_id`.
2. `OrderService::checkout` di dalam transaksi:
   - Kunci baris barang (`lockForUpdate`). Kalau tidak ada atau soft-deleted, lempar `ItemUnavailableException`.
   - Kalau `seller_id == buyer`, lempar `DomainException('Kamu tidak bisa membeli barang milikmu sendiri.')`.
   - Kalau status bukan `available`, lempar `ItemUnavailableException`. Ini yang mencegah dua orang membeli barang yang sama bersamaan.
   - Status barang menjadi `booked`, lalu dibuat order `pending` dengan `buyer_id`.
3. Redirect ke dashboard pembeli dengan pesan untuk membayar dalam 24 jam.

### 8.8 Pembayaran, pengiriman, penyelesaian
Semua lewat `PATCH /orders/{order}/{pay|ship|complete|cancel}` dan method privat `OrderService::transition()`:
1. Transaksi DB, kunci baris **order**, lalu kunci baris **item** (termasuk yang sudah di-soft-delete).
2. Cek `status->canTransitionTo(next)`. Kalau tidak sah, lempar `InvalidOrderTransitionException`, yang tampil sebagai flash error.
3. Jalankan perubahan khusus (isi timestamp, ubah status barang).
4. Simpan order dan item, lalu jalankan callback lanjutan (pemberian poin untuk `complete`).

| Aksi | Siapa (Policy) | Efek |
|---|---|---|
| pay | pembeli | `paid_at = now()`, status `paid` (pembayaran dummy) |
| ship | penjual | `shipped_at = now()`, status `shipping` |
| complete | pembeli | `completed_at = now()`, barang `sold`, poin diberikan |
| cancel | pembeli atau penjual (aturan detail di service) | `cancelled_at = now()`, barang kembali `available` |

### 8.9 Pemberian poin saat pesanan selesai
Di `OrderService::awardCompletion`, masih di dalam transaksi yang sama dengan `complete`:
1. Kalau `price < config('gacha.min_order_price')` (100.000), tidak ada poin.
2. Untuk pembeli dan penjual (masing-masing):
   - Kunci baris user.
   - Kalau sudah ada ledger `order_completed` untuk order ini, lewati (**sekali per pesanan**).
   - Hitung `earnedToday` = jumlah `amount` `order_completed` user ini sejak awal hari (zona waktu aplikasi).
   - `amount = min(order_points (50), daily_points_cap (200) - earnedToday)`.
   - Kalau `amount > 0`, `PointService::credit(user, amount, OrderCompleted, order)`.

Hasilnya: maksimal 200 poin dari transaksi per user per hari. Ini mencegah *point farming* dengan dua akun yang saling jual beli.

### 8.10 Kedaluwarsa pesanan
- Command `php artisan orders:expire` (`ExpirePendingOrders`) dijadwalkan **setiap 10 menit** (`routes/console.php`, `withoutOverlapping`).
- Mencari order `pending` dengan `created_at <= now() - pending_order_hours (24 jam)`, diproses per 100 baris (`chunkById`).
- Tiap order diproses `OrderService::expire(order, cutoff)`, yang di dalam lock mengecek ulang masih `pending` dan masih lewat batas. Order menjadi `cancelled` dan barang kembali `available`.
- Order yang sudah berubah di tengah jalan dilewati tanpa error.

### 8.11 Wishlist
- Di dashboard pembeli (`/dashboard/buyer`, bagian kanan).
- `POST /wishlists`: `StoreWishlistRequest` memvalidasi kategori dan seri 2-100, plus aturan closure yang menolak duplikat (user + kategori + `series_key` hasil normalisasi) dengan pesan ramah. Kalau duplikat lolos karena race condition, `UniqueConstraintViolationException` ditangkap dan diubah menjadi `DomainException` dengan pesan yang sama.
- Input seri punya `<datalist>` berisi nama seri yang ada di tabel `items` (maksimal 200) sebagai saran.
- `DELETE /wishlists/{wishlist}`: hanya pemilik (`WishlistPolicy`).

### 8.12 Persentase kecocokan (`MatchService::forViewer`)
Definisi: persentase wishlist milik **pengunjung** yang cocok dengan user yang profilnya dibuka. Satu baris wishlist pengunjung dihitung **cocok** kalau memenuhi **salah satu**:
1. **Ada di etalase**: user itu punya minimal satu barang `available` (tidak soft-deleted), **atau**
2. **Ada di wishlist-nya**: user itu juga punya wishlist dengan minat yang sama.

Pada kedua kasus, "sama" berarti `category_id` sama **dan** `series_key` salah satunya mengandung yang lain (case-insensitive karena keduanya sudah dinormalisasi lowercase + squish). Contoh: wishlist `naruto` cocok dengan barang `Naruto Shippuden`; `Chainsaw Man` cocok dengan `  chainsaw   MAN `.

Satu wishlist yang cocok lewat dua jalur tetap dihitung **satu kali**.

Dihitung dengan **satu query SQL**:
```sql
SELECT COUNT(*) AS total,
  COALESCE(SUM(t.in_items OR t.in_wishlist), 0) AS matched,
  COALESCE(SUM(t.in_items), 0)    AS in_items,
  COALESCE(SUM(t.in_wishlist), 0) AS in_wishlist
FROM (
  SELECT
    EXISTS (SELECT 1 FROM items i
            WHERE i.seller_id = :seller AND i.status = 'available' AND i.deleted_at IS NULL
              AND i.category_id = w.category_id
              AND <overlap(i.series_key, w.series_key)>) AS in_items,
    EXISTS (SELECT 1 FROM wishlists sw
            WHERE sw.user_id = :seller AND sw.category_id = w.category_id
              AND <overlap(sw.series_key, w.series_key)>) AS in_wishlist
  FROM wishlists w WHERE w.user_id = :viewer
) t
```
- `overlap(a, b)` = `a LIKE CONCAT('%', escape(b), '%') ESCAPE '!' OR b LIKE CONCAT('%', escape(a), '%') ESCAPE '!'`.
- `escape(x)` = `REPLACE(REPLACE(REPLACE(x,'!','!!'),'%','!%'),'_','!_')`, sehingga wishlist berisi `%` atau `_` tidak menjadi wildcard.

Hasil: `null` kalau pengunjung tidak punya wishlist. Selain itu `['matched', 'total', 'percentage', 'in_items', 'in_wishlist']`, dengan persentase dibulatkan. Ditampilkan oleh komponen `<x-match-meter>` memakai elemen `<progress>` dan dua chip rincian: "N ada di etalasenya" dan "N juga ada di wishlist-nya".

**Riwayat bug (sudah diperbaiki):** versi awal hanya membandingkan wishlist dengan **barang tersedia**. Akibatnya, dua user dengan wishlist identik (misal Action Figure + Chainsaw Man) tetap mendapat 0% kalau salah satunya tidak sedang menjual barang itu. Sekarang wishlist yang sama juga dihitung (jalur 2).

Contoh data demo:

| Pengunjung, lalu profil | Hasil | Penjelasan |
|---|---|---|
| `mei` ke `sakura` | 50% (2 dari 4) | Jujutsu Kaisen action figure dan One Piece kartu ada di etalase |
| `ren` ke `sakura` | 33% (1 dari 3) | keduanya punya wishlist Action Figure Chainsaw Man |
| `sakura` ke `ren` | 100% (1 dari 1) | ren menjual dan juga menginginkan Action Figure Chainsaw Man |
| `yuki` ke `ren` | 100% (2 dari 2) | Hololive badge di etalase; Naruto Shippuden cocok dengan wishlist Naruto milik ren |

### 8.13 Gacha: menarik
1. `GET /gacha` (publik): biaya per tarikan, saldo (kalau login), dan tabel peluang yang **dihitung dari bobot DB** (`GachaService::rates()`, persentase 1 desimal). Tombol tarik `disabled` kalau saldo kurang. Tamu melihat tombol login.
2. `POST /gacha/draw` (auth, `throttle:gacha-draw` 10/menit per user). `GachaService::draw(user)` dalam **satu transaksi**:
   - Kunci baris user. Kalau `gacha_points < draw_cost (500)`, lempar `InsufficientPointsException`.
   - `pickReward()`: ambil reward aktif urut id, `roll = random_int(1, totalBobot)`, kurangi bobot satu per satu sampai `roll <= 0`. Kalau total bobot 0, altar ditutup (`DomainException`).
   - Kalau jenisnya wallpaper, `pickWallpaper()` memilih baris acak (`random_int` sebagai offset).
   - Insert `gacha_draws` dengan snapshot nama, `kind`, `download_url`, dan status (`none` untuk zonk, selain itu `unclaimed`).
   - `PointService::debit(user, cost, GachaDraw, draw)`, sehingga ledger mencatat `gacha_draw_id`.
3. Redirect ke `/gacha` dengan `session('gacha_result') = draw_id` dan flash sukses (atau flash error untuk zonk). Halaman menampilkan kartu "Hasil tarikan terakhir" setelah memverifikasi draw itu milik user. **Poin tidak pernah disimpan di session**, hanya id hasil tarikan.
4. **Animasi** (lihat 8.13a). Hasil **selalu ditentukan server**; animasi hanya tampilan.

### 8.13a Animasi gacha
File: `resources/js/gacha.js` (diimpor `resources/js/app.js`), `resources/views/gacha/partials/charge-dialog.blade.php`, `resources/views/gacha/partials/reveal-dialog.blade.php`, dan keyframe di `resources/css/app.css`.

Alurnya dua tahap, keduanya memakai elemen `<dialog>` (`showModal()`):

1. **Pengisian altar (sebelum request).** Form tarik punya atribut `data-gacha-form`. Saat submit, JavaScript menahan submit, menonaktifkan tombol (mencegah klik ganda), lalu membuka dialog `data-gacha-charge`:
   - Ikon dadu bergoyang (`animate-altar-shake`), lingkaran cahaya berdenyut (`animate-ping`), tiga bintang mengorbit (`animate-altar-orbit`), dan tiga titik memantul.
   - Teks berganti setiap 650 ms dari atribut `data-lines`: "Menyalakan lingkaran sihir...", "Roh altar sedang memilih takdirmu...", "Kapsul mulai bergetar...", "Sedikit lagi, tahan napas...".
   - Setelah 1,9 detik baru `form.submit()` dipanggil. Tombol Escape diabaikan karena tarikan sedang diproses. Kalau halaman dikembalikan dari back/forward cache (`pageshow`), tombol diaktifkan lagi.
2. **Pembukaan kapsul (setelah redirect).** Kalau ada `$result` (draw baru, dari flash `gacha_result`), `reveal-dialog` dirender dan langsung dibuka:
   - Fase 1, `data-gacha-capsule`: kapsul (`fa-egg`) berguncang sekitar 0,95 detik (`animate-capsule-rattle`).
   - Fase 2, `data-gacha-prize`: kelas `hidden` diganti `flex`. Ikon hadiah muncul memantul (`animate-capsule-pop`), lalu teks naik (`animate-reveal-rise`).
   - Tombol "Lanjut" (`<form method="dialog">`) atau klik di backdrop menutup dialog. Kartu hasil biasa tetap ada di halaman.

Efek per jenis hadiah:

| Jenis | Warna orb | Efek | Teks |
|---|---|---|---|
| Physical | amber/emas | cincin putus-putus berputar (`animate-rays-spin`), cahaya berdenyut, 8 percikan memancar (`animate-sparkle-burst`) | "Cahaya emas memancar!" |
| Wallpaper | `ai-iro` | 8 percikan biru | "Gulungan lukisan terbuka!" |
| Zonk | slate | ikon `fa-face-dizzy` bergoyang (`animate-zonk-wobble`) dan awan asap naik (`animate-smoke-puff`); tanpa percikan | "Puff! Altarnya cuma batuk." |

Percikan dibuat dari 8 pembungkus dengan kelas rotasi Tailwind (`rotate-0` sampai `rotate-[315deg]`). Masing-masing berisi titik yang bergerak `translateY(-92px)` lalu memudar, jadi tidak perlu `style=`.

Aturan:
- Semua kelas animasi memakai varian `motion-safe:`. Pengguna dengan `prefers-reduced-motion` tidak melihat gerakan, dan jeda JS dipersingkat (300 ms dan 0 ms).
- **Tanpa JavaScript** form tetap submit biasa dan kartu hasil tetap tampil.
- Token animasi didefinisikan di blok `@theme` (`--animate-*` + `@keyframes`), sehingga bisa dipakai sebagai kelas `animate-*`.

### 8.14 Gacha: riwayat, klaim, unduh
- `GET /gacha/history`: daftar tarikan (15 per halaman) dengan badge status.
- **Klaim hadiah fisik**: `PATCH /gacha/draws/{draw}/claim` dengan `shipping_address` (wajib, 10-500 karakter). `ClaimGachaRewardRequest::authorize` memakai `GachaDrawPolicy::claim` (pemilik dan jenis physical). `GachaService::claim` menjalankan conditional update atomik `UPDATE gacha_draws SET status='claimed', shipping_address=?, claimed_at=now() WHERE id=? AND user_id=? AND kind='physical' AND status='unclaimed'`. Kalau baris terpengaruh bukan 1, lempar `DomainException` (klaim kedua ditolak).
- **Unduh wallpaper**: `GET /gacha/draws/{draw}/wallpaper` (auth, `GachaDrawPolicy::download` = pemilik dan jenis wallpaper). Unduhan pertama mengubah status `unclaimed -> claimed`, lalu redirect ke URL tersimpan. User lain mendapat 403, tamu diarahkan ke login.

### 8.15 Admin
- `GET /admin/claims` (middleware `auth` + `admin`):
  - Ringkasan: jumlah user, barang (tanpa yang dihapus), pesanan aktif (pending/paid/shipping), klaim menunggu.
  - Tabel hadiah fisik berstatus `claimed` (urut `claimed_at` terlama), berisi user dan alamat.
  - 10 hadiah terakhir yang sudah `shipped`.
- `PATCH /admin/claims/{draw}/ship`: `GachaService::markShipped`, conditional update `claimed -> shipped` dengan `shipped_at = now()`.
- Middleware `EnsureUserIsAdmin` menjalankan `abort_unless($user?->isAdmin(), 403)`. Link "Admin" di navbar hanya muncul untuk admin.

---

## 9. Daftar Route

Parameter `{item}`, `{order}`, `{wishlist}`, `{draw}` dibatasi angka (`Route::pattern`), sehingga `/items/create` tidak bentrok dengan `/items/{item}`.

| Metode | URI | Nama | Controller | Middleware |
|---|---|---|---|---|
| GET | `/` | home | CatalogController@index | web |
| GET | `/items/{item}` | items.show | ItemController@show | web |
| GET | `/sellers/{user:username}` | sellers.show | SellerController@show | web |
| GET | `/gacha` | gacha.index | GachaController@index | web |
| GET | `/login` | login | Auth\LoginController@create | guest |
| POST | `/login` | login.store | Auth\LoginController@store | guest, throttle:login |
| GET | `/register` | register | Auth\RegisterController@create | guest |
| POST | `/register` | register.store | Auth\RegisterController@store | guest, throttle:register |
| POST | `/logout` | logout | Auth\LoginController@destroy | auth |
| GET | `/dashboard/buyer` | dashboard.buyer | BuyerDashboardController | auth |
| GET | `/dashboard/seller` | dashboard.seller | SellerDashboardController | auth |
| GET | `/items/create` | items.create | ItemController@create | auth |
| POST | `/items` | items.store | ItemController@store | auth |
| GET | `/items/{item}/edit` | items.edit | ItemController@edit | auth |
| PATCH | `/items/{item}` | items.update | ItemController@update | auth |
| DELETE | `/items/{item}` | items.destroy | ItemController@destroy | auth |
| POST | `/orders` | orders.store | OrderController@store | auth, throttle:checkout |
| PATCH | `/orders/{order}/pay` | orders.pay | OrderController@pay | auth |
| PATCH | `/orders/{order}/ship` | orders.ship | OrderController@ship | auth |
| PATCH | `/orders/{order}/complete` | orders.complete | OrderController@complete | auth |
| PATCH | `/orders/{order}/cancel` | orders.cancel | OrderController@cancel | auth |
| POST | `/wishlists` | wishlists.store | WishlistController@store | auth |
| DELETE | `/wishlists/{wishlist}` | wishlists.destroy | WishlistController@destroy | auth |
| POST | `/gacha/draw` | gacha.draw | GachaController@draw | auth, throttle:gacha-draw |
| GET | `/gacha/history` | gacha.history | GachaController@history | auth |
| PATCH | `/gacha/draws/{draw}/claim` | gacha.claim | GachaController@claim | auth |
| GET | `/gacha/draws/{draw}/wallpaper` | gacha.wallpaper | GachaController@download | auth |
| GET | `/admin/claims` | admin.claims.index | Admin\ClaimController@index | auth, admin |
| PATCH | `/admin/claims/{draw}/ship` | admin.claims.ship | Admin\ClaimController@ship | auth, admin |
| GET | `/up` | (health) | bawaan Laravel | |

Form HTML memakai `@method('PATCH')` atau `@method('DELETE')` dan `@csrf`.

---

## 10. Otorisasi dan Hak Akses

| Aksi | Tamu | User biasa | Pemilik | Admin |
|---|---|---|---|---|
| Lihat katalog, detail, profil, halaman gacha | ya | ya | ya | ya |
| Lihat saldo poin di profil | tidak | tidak (milik orang lain) | ya (milik sendiri) | hanya milik sendiri |
| Pajang barang | tidak | ya | | ya |
| Ubah/hapus barang | tidak | tidak (403) | ya, hanya saat `available` | tidak, kecuali pemilik |
| Beli barang | tidak (ke login) | ya, kecuali milik sendiri | | ya |
| Bayar / konfirmasi selesai | | | pembeli | |
| Kirim pesanan | | | penjual barang | |
| Batalkan | | | pembeli (saat pending), penjual (saat pending/paid) | |
| Hapus wishlist | | | pemilik | |
| Klaim hadiah fisik | | | pemilik draw | |
| Unduh wallpaper | ke login | 403 | pemilik draw | |
| Panel admin | ke login | 403 | | ya |

Policy terdaftar otomatis (Laravel auto-discovery): `ItemPolicy` (create, update, delete), `OrderPolicy` (pay, complete, ship, cancel), `WishlistPolicy` (delete), `GachaDrawPolicy` (claim, download).

Policy hanya mengecek **peran** (pembeli/penjual/pemilik). Validitas **status** dicek ulang oleh service di dalam lock, supaya hasilnya tetap benar walaupun ada request bersamaan, dan kesalahan status tampil sebagai flash error, bukan 403. Pengecualian: `ItemPolicy` juga mengecek `available` sesuai aturan proyek, dan `ItemService` mengeceknya lagi di dalam lock.

---

## 11. Services: Kontrak dan Perilaku

### `PointService`
```php
credit(User $user, int $amount, PointReason $reason, ?Order $order = null, ?GachaDraw $draw = null): PointTransaction
debit (User $user, int $amount, PointReason $reason, ?Order $order = null, ?GachaDraw $draw = null): PointTransaction
```
- `$amount` harus > 0 (kalau tidak, `InvalidArgumentException`); debit disimpan sebagai angka negatif.
- Di dalam transaksi: kunci user, hitung saldo baru, tolak kalau < 0 (`InsufficientPointsException`), simpan saldo, insert ledger dengan `balance_after`.
- Objek `$user` yang dikirim ikut diperbarui `gacha_points`-nya.
- **Satu-satunya** tempat yang boleh mengubah `users.gacha_points`.

### `OrderService`
```php
checkout(User $buyer, int $itemId): Order
pay(Order $order): Order
ship(Order $order): Order
complete(Order $order): Order          // + barang sold + awardCompletion
cancel(Order $order, User $actor): Order
expire(Order $order, Carbon $cutoff): Order
```
Melempar `ItemUnavailableException`, `DomainException`, atau `InvalidOrderTransitionException`.

### `ItemService`
```php
create(User $seller, array $data, ?UploadedFile $image): Item
update(Item $item, array $data, ?UploadedFile $image, bool $removeImage): Item
delete(Item $item): void               // soft delete
```
Disk `public`, folder `items`. Melempar `DomainException` kalau barang tidak `available`.

### `GachaService`
```php
cost(): int
rates(): Collection                    // [['reward' => GachaReward, 'percentage' => float], ...]
draw(User $user): GachaDraw
claim(User $user, GachaDraw $draw, string $address): void
markShipped(GachaDraw $draw): void
wallpaperUrl(User $user, GachaDraw $draw): string
```

### `MatchService`
```php
forViewer(User $viewer, User $seller): ?array
// ['matched' => int, 'total' => int, 'percentage' => int, 'in_items' => int, 'in_wishlist' => int] atau null
// cocok = ada di etalase (barang available) ATAU ada di wishlist user tersebut
```

### `App\Support\Money`
```php
Money::format(int $amount): string     // "Rp 1.250.000"
```

---

## 12. Penanganan Error

Didefinisikan di `bootstrap/app.php` (`withExceptions`):

1. **`DomainException` dan turunannya** tidak dilaporkan ke log (`dontReport`, karena ini kesalahan wajar pengguna). Request web di-redirect `back()->withInput()->with('error', $pesan)`; request JSON mendapat respons 422.
2. **Exception tak terduga pada request non-GET** (saat `APP_DEBUG=false`, dan bukan HTTP/validasi/auth/CSRF/model-not-found) tetap dicatat di log oleh Laravel. Pengguna di-redirect kembali dengan flash umum: `Maaf, terjadi kendala di sistem. Silakan coba lagi beberapa saat lagi.`
3. **Halaman error bergaya** di `resources/views/errors`: 403, 404, 419 (sesi/CSRF kedaluwarsa), 429 (terlalu banyak permintaan), 500. Semuanya memakai `errors/layout.blade.php`, yang mandiri (tidak bergantung pada user login atau database).
4. Pesan exception mentah **tidak pernah** ditampilkan ke pengguna. Tidak ada `die()` atau `dd()` di kode.

Flash message hanya memakai dua kunci session, `success` dan `error`, yang dirender oleh satu komponen `<x-flash>` di layout.

---

## 13. Keamanan

| Aspek | Implementasi |
|---|---|
| CSRF | `@csrf` di semua form; middleware web Laravel. Logout lewat POST |
| Password | bcrypt (cast `hashed`), minimal 8 karakter, seed memakai `Hash::make` |
| Mass assignment | `role`, `gacha_points`, `seller_id`, `status`, `buyer_id` tidak fillable |
| Rate limit | didefinisikan di `AppServiceProvider` (tabel di bawah) |
| Upload | validasi `image` + `mimes` + `mimetypes` (cek isi file, bukan hanya ekstensi), max 2 MB, nama file hash, disk publik |
| SQL injection | Eloquent/Query Builder dengan binding; satu raw query di `MatchService` memakai binding `?` |
| LIKE wildcard | di-escape di katalog dan MatchService |
| Otorisasi | Policy + middleware `admin`; dicek ulang di service dalam lock |
| Kebocoran data | poin hanya untuk pemilik; `download_url` hidden; URL wallpaper hanya lewat route pemilik |
| Konkurensi | `lockForUpdate` dan conditional update, sehingga tidak ada saldo minus atau barang terjual dua kali |
| Kredensial | hanya di `.env` (di-ignore git); `.env.example` memakai user DB khusus `gacha_app` dan `APP_DEBUG=false` |
| Session | diregenerasi saat login/registrasi, diinvalidasi saat logout |

Rate limiter:

| Nama | Batas | Kunci |
|---|---|---|
| `login` | 5 / menit | username (lowercase) + IP |
| `register` | 10 / menit | IP |
| `checkout` | 10 / menit | user id (atau IP) |
| `gacha-draw` | 10 / menit | user id (atau IP) |

Saat batas terlampaui, pengguna diarahkan kembali dengan flash error, bukan halaman 429 polos.

---

## 14. Tampilan, Komponen, dan Desain

### Aturan desain
- **Tidak ada atribut `style=` sama sekali.** Semua styling memakai kelas Tailwind.
- **Tidak ada emoji** di UI, seed, pesan, kode, maupun dokumen. Ikon hanya dari Font Awesome (`<i class="fa-solid fa-...">` dengan `aria-hidden="true"`).
- Layout responsif. Menu mobile memakai elemen `<details>` sehingga tidak butuh JavaScript.
- Konfirmasi hapus barang juga memakai `<details>`, tanpa `onclick`/`confirm()`.
- Satu-satunya JavaScript adalah `resources/js/gacha.js` (animasi gacha, progressive enhancement). Tidak ada handler inline (`onclick`), semuanya lewat atribut `data-*`.

### Token warna (Tailwind `@theme` di `resources/css/app.css`)
| Token | Hex | Dipakai untuk |
|---|---|---|
| `shikkoku` | #0B131A | teks utama, footer |
| `geppaku` | #ECEEF2 | latar halaman |
| `akane-iro` | #C22B38 | tombol utama, harga, bahaya |
| `ai-iro` | #0E5B8E | link, tombol sekunder |
| `tetsukon` | #0C2B40 | navbar, heading |
| `line` | #D8DCE3 | border |
| `muted` | #64748B | teks sekunder |

Dipakai sebagai kelas biasa, misalnya `bg-tetsukon`, `text-akane-iro`, `border-line`.

Token animasi di blok yang sama: `altar-shake`, `altar-orbit`, `altar-float`, `capsule-rattle`, `capsule-pop`, `reveal-rise`, `rays-spin`, `sparkle-burst`, `zonk-wobble`, `smoke-puff` (dipakai sebagai `motion-safe:animate-<nama>`, lihat 8.13a).

### Komponen Blade (`resources/views/components`)
| Komponen | Props utama | Fungsi |
|---|---|---|
| `<x-button>` | `variant` (primary, secondary, dark, outline, danger, ghost), `size` (sm, md, lg), `href`, `type`, `icon` | Render `<a>` kalau ada `href`, kalau tidak `<button>` |
| `<x-card>` | `padding` (bool); slot `header`, `footer` | Kartu putih ber-border |
| `<x-badge>` | `value` (enum dengan `label()`/`tone()`), `tone`, `icon` | Label status berwarna |
| `<x-input>` | `name`, `label`, `type` (termasuk `textarea`), `value`, `hint`, `icon` | Input dengan `old()` dan pesan `@error` |
| `<x-select>` | `name`, `label`, `options`, `selected`, `placeholder` | Select (menerima enum sebagai `selected`) |
| `<x-item-card>` | `item` | Kartu barang di katalog/etalase |
| `<x-placeholder-image>` | `icon`, `label` | Gradien + ikon untuk barang tanpa foto |
| `<x-empty-state>` | `icon`, `title`, `message`; slot aksi | Keadaan kosong |
| `<x-page-header>` | `title`, `subtitle`, `icon`; slot aksi | Judul halaman |
| `<x-flash>` | (tanpa props) | Menampilkan `session('success')` dan `session('error')` |
| `<x-nav-link>` | `route`, `icon` | Link navbar; tidak dirender kalau route belum ada (`Route::has`) |
| `<x-match-meter>` | `matched`, `total`, `percentage`, `seller`, `in-items`, `in-wishlist` | Kartu kecocokan wishlist dengan `<progress>` dan rincian etalase/wishlist |

### Halaman
| View | URL |
|---|---|
| `catalog/index` | `/` |
| `items/show` | `/items/{id}` |
| `items/create`, `items/edit` (+ `_form`) | form barang |
| `sellers/show` | `/sellers/{username}` |
| `dashboard/buyer` | pesanan, wishlist, mutasi poin |
| `dashboard/seller` | statistik, pesanan masuk, etalase |
| `gacha/index`, `gacha/history` | altar dan riwayat gacha |
| `gacha/partials/charge-dialog`, `gacha/partials/reveal-dialog` | dialog animasi gacha (di-include `gacha/index`) |
| `admin/claims` | panel admin |
| `auth/login`, `auth/register` | auth |
| `errors/*` | halaman error |

Navbar (`partials/navbar.blade.php`) untuk user login menampilkan badge poin dari `auth()->user()->gacha_points` (dibaca dari database setiap request, bukan dari session).

---

## 15. Konfigurasi

### `config/gacha.php`
| Key | Env | Default | Arti |
|---|---|---|---|
| `start_points` | `GACHA_START_POINTS` | 100 | bonus registrasi |
| `order_points` | `GACHA_ORDER_POINTS` | 50 | poin per transaksi selesai, untuk pembeli dan penjual |
| `min_order_price` | `GACHA_MIN_ORDER_PRICE` | 100000 | harga minimum barang agar dapat poin |
| `daily_points_cap` | `GACHA_DAILY_POINTS_CAP` | 200 | batas poin transaksi per user per hari |
| `draw_cost` | `GACHA_DRAW_COST` | 500 | biaya satu tarikan |
| `pending_order_hours` | `GACHA_PENDING_ORDER_HOURS` | 24 | batas waktu bayar sebelum kedaluwarsa |

### `.env` penting
`APP_LOCALE=id`, `APP_FALLBACK_LOCALE=en`, `APP_FAKER_LOCALE=id_ID`, `APP_TIMEZONE=Asia/Makassar` (dibaca `config/app.php`), `DB_CONNECTION=mysql`, `DB_DATABASE=gacha_laravel`, `FILESYSTEM_DISK=public`.

### Lokalisasi
`lang/id/validation.php` (pesan validasi Indonesia dan nama atribut), `lang/id/auth.php`, `lang/id/pagination.php`, `lang/id.json` (teks pagination Tailwind). `Carbon::setLocale('id')` di `AppServiceProvider`, sehingga `translatedFormat('d F Y')` menghasilkan nama bulan Indonesia.

---

## 16. Data Seed (Demo)

`DatabaseSeeder` memanggil `CategorySeeder`, `GachaSeeder`, lalu `DemoSeeder`. Data diambil dan disesuaikan dari dump database aplikasi lama.

### Pengguna (password semua `password`, hanya untuk lokal)
| Username | Role | Saldo akhir | Asal poin |
|---|---|---|---|
| admin | admin | 100 | bonus registrasi |
| sakura | user | 150 | 100 + 50 (beli Kurama) |
| ren | user | 150 | 100 + 50 (jual artbook Bleach) |
| yuki | user | 150 | 100 + 50 (beli artbook Bleach) |
| hiro | user | 200 | 100 + 50 (jual Naruto) + 50 (jual Kurama) |
| mei | user | 650 | 100 + 50 (beli Naruto) + 500 (penyesuaian admin, agar bisa mencoba gacha) |

Semua saldo dibentuk lewat baris ledger, jadi ledger dan saldo konsisten.

### Barang (12)
| id | Penjual | Judul | Kategori | Harga | Status | Foto |
|---|---|---|---|---|---|---|
| 1 | sakura | Nendoroid Gojo Satoru | Action Figure | 620.000 | available | ya |
| 2 | sakura | One Piece Card Game OP-05 Booster Box | Kartu / TCG | 1.150.000 | available | ya |
| 3 | ren | Scale Figure 1/7 Makima | Action Figure | 450.000 | available | ya |
| 4 | yuki | Acrylic Stand Yor Forger | Acrylic & Keychain | 110.000 | available | ya |
| 5 | hiro | Action Figure Naruto | Action Figure | 1.000.000 | sold | ya |
| 6 | hiro | Action Figure Kurama (misteri) | Action Figure | 1.200.000 | sold | ya |
| 7 | sakura | Mystery Box Spesial Akrilik (misteri) | Acrylic & Keychain | 125.000 | available | tidak |
| 8 | sakura | Nesoberi Anya Forger | Plushies | 320.000 | booked | tidak |
| 9 | ren | Blind Box Can Badge Hololive (misteri) | Pin Kaleng / Badge | 65.000 | available | tidak |
| 10 | ren | Artbook Bleach: JET | Media Cetak & Artbook | 850.000 | sold | tidak |
| 11 | yuki | Plushie Mini Pochita | Plushies | 135.000 | booked | tidak |
| 12 | ren | Plushie Frieren | Plushies | 280.000 | booked | tidak |

Enam foto berasal dari `database/seeders/images` dan disalin ke `storage/app/public/items` dengan nama hash setiap kali seeding.

### Pesanan (7, semua konsisten dengan status barang)
| Pembeli | Barang | Status |
|---|---|---|
| yuki | 1 Gojo | cancelled (barang kembali available) |
| yuki | 10 Bleach | completed |
| mei | 5 Naruto | completed |
| sakura | 6 Kurama | completed |
| mei | 12 Frieren | shipping |
| ren | 11 Pochita | paid |
| mei | 8 Anya | pending (dibuat 3 jam sebelum seeding) |

### Wishlist
- mei: Action Figure "Jujutsu Kaisen", Plushies "Chainsaw Man", Kartu / TCG "One Piece", Acrylic & Keychain "Spy x Family"
- ren: Plushies "Spy x Family", Action Figure "Naruto"
- yuki: Action Figure "Naruto Shippuden", Pin Kaleng / Badge "Hololive"

### Gacha
4 reward (bobot 5/15/30/50) dan 10 wallpaper. Tidak ada riwayat tarikan bawaan.

---

## 17. Pengujian

- Runner: PHPUnit (`php artisan test`).
- Database test: **MySQL `gacha_laravel_test`** (diatur di `phpunit.xml`), bukan SQLite, karena service memakai `lockForUpdate` dan SQL khusus MySQL (`CONCAT ... ESCAPE`). Database ini harus dibuat dulu dan bisa diakses user di `.env`.
- Semua test memakai `RefreshDatabase`.
- Hasil terakhir: **22 test, 95 assertion, semua lulus.**

| File | Yang diuji |
|---|---|
| `OrderFlowTest` | checkout ganda barang yang sama ditolak; penjual tidak bisa beli barang sendiri; transisi tidak sah (kirim saat pending, bayar dua kali, pembeli batal saat paid); hanya penjual yang bisa kirim; pembatalan pembeli dan penjual mengembalikan barang; `orders:expire` hanya membatalkan yang kedaluwarsa |
| `PointsAwardTest` | poin diberikan sekali per pesanan dengan baris ledger yang benar; di bawah harga minimum tidak dapat poin; batas harian 200 |
| `GachaTest` | saldo kurang ditolak tanpa perubahan; tarikan normal memotong 500 poin dan mencatat ledger `gacha_draw` + `gacha_draw_id`; klaim hanya oleh pemilik dan hanya sekali; unduh wallpaper hanya untuk pemilik |
| `AuthorizationTest` | non-pemilik tidak bisa ubah/hapus barang; pemilik tidak bisa ubah barang booked; route admin ditolak untuk user biasa; admin menandai klaim dikirim; poin tersembunyi di profil orang lain |
| `WishlistMatchTest` | wishlist identik dua user dihitung cocok (termasuk normalisasi spasi/huruf besar) dan tampil di profil; barang available dihitung, barang sold dan kategori berbeda tidak; tanpa wishlist hasilnya `null` |

---

## 18. Konvensi Kode dan Aturan untuk Kontributor/AI

Aturan ini juga tercatat di `CLAUDE.md`. Patuhi saat mengubah proyek:

1. **Bahasa**: kode, identifier, dan komentar dalam bahasa Inggris. Teks UI, flash, dan validasi dalam bahasa Indonesia dengan nada ringan isekai.
2. **Tanpa emoji** di mana pun. **Tanpa atribut `style=`**. Ikon hanya Font Awesome 6.5.1 CDN.
3. **Controller tipis**: logika di `app/Services`. Validasi di FormRequest, otorisasi di Policy (`Gate::authorize`), admin lewat middleware `admin`.
4. **Poin**: jangan pernah mengubah `users.gacha_points` langsung; selalu lewat `PointService` di dalam transaksi. Jangan simpan poin di session.
5. **Status**: pakai enum, jangan string mentah. Perubahan status pesanan hanya lewat `OrderService` (yang memakai `canTransitionTo`).
6. **Konkurensi**: operasi baca-lalu-ubah wajib di dalam `DB::transaction` dengan `lockForUpdate`, atau memakai conditional update dan cek jumlah baris terpengaruh.
7. **Error domain**: lempar turunan `App\Exceptions\DomainException` dengan pesan Indonesia yang aman ditampilkan. Jangan tampilkan pesan exception mentah; jangan pakai `die()`/`dd()`.
8. **Perubahan state** hanya lewat POST/PATCH/DELETE dengan `@csrf`.
9. **Angka aturan** ditaruh di `config/gacha.php`, bukan ditulis langsung di kode.
10. **Foreign key** baru memakai `restrictOnDelete`. Barang memakai soft delete. Jangan memakai cascade yang menghapus riwayat.
11. **Uang** disimpan integer Rupiah; tampilkan dengan `Money::format` atau accessor `formatted_price`.
12. **Gambar barang**: simpan path relatif di disk `public` (`items/<hash>.ext`), jangan URL. Tampilkan lewat `image_url` atau `<x-placeholder-image>`.
13. **UI**: pakai komponen di `resources/views/components` dan token warna tema. Satu komponen flash untuk `success`/`error`.
14. Setiap perubahan logika penting sebaiknya disertai feature test di `tests/Feature`.

---

## 19. Riwayat: Dari Aplikasi Lama ke Laravel

Proyek awalnya adalah aplikasi **PHP native + MySQL** (file seperti `index.php`, `detail.php`, `gacha.php`, folder `actions/`, `includes/`). Aplikasi itu di-refactor ke Laravel dalam 5 sesi:

| Sesi | Isi |
|---|---|
| S1 | scaffold Laravel, skema database, seeder, layout dan komponen |
| S2 | auth, PointService, katalog, detail, profil, halaman error |
| S3 | kelola barang, OrderService, pemberian poin, kedaluwarsa |
| S4 | wishlist, persentase kecocokan, gacha |
| S5 | admin, test, README, pembersihan |

Kode lama sudah dihapus dari repo (masih ada di riwayat git, commit `956e7f5` dan `7614783`). Masalah utama aplikasi lama yang diperbaiki (lengkapnya di "Problem register" `CLAUDE.md`):

- **Keamanan**: tidak ada CSRF dan logout lewat GET; pesan error PDO tampil ke pengguna; DB memakai root tanpa password yang ditulis di kode; upload hanya dicek ekstensinya; otorisasi tidak konsisten; tidak ada rate limit; poin orang lain terlihat; poin disalin ke session dan jadi basi; hash password palsu di seed.
- **Logika**: saldo gacha dicek di luar transaksi (bisa minus kalau request bersamaan); aturan gacha ditulis langsung di kode; point farming dengan dua akun; pesanan pending tidak pernah kedaluwarsa (barang terkunci selamanya); transisi status tersebar dengan `die()`; cascade delete menghapus riwayat; hadiah fisik tidak pernah dikirim; kecocokan dihitung dengan loop PHP bertingkat; tidak ada pagination; wildcard LIKE tidak di-escape; `image_path` mencampur URL dan nama file; wallpaper di-hotlink tanpa kontrol akses; klaim gacha tidak atomik; index kurang.
- **Kualitas**: sekitar 200 inline style; hack `base_url`; tabel tak terkait (`mahasiswa`, `prodi`); tidak ada README, `.gitignore`, maupun test.

Semua ID di problem register sudah ditandai terselesaikan.

---

## 20. Catatan dan Batasan yang Diketahui

1. **Versi PHP**: `composer install` dijalankan dengan PHP 8.5, sehingga `composer.lock` berisi Symfony 8.2 yang butuh **PHP 8.4.1 atau lebih baru**. Kalau web server memakai PHP 8.3, muncul error `Composer detected issues in your platform`. Solusinya pilih salah satu:
   - Jalankan dengan PHP 8.4+ (misal ganti versi PHP di Laragon, atau pakai `php artisan serve`), atau
   - Kunci ke PHP 8.3: `composer config platform.php 8.3.0` lalu `composer update` (Symfony turun ke 7.x; Laravel 13 tetap mendukung 8.3).
2. **Pembayaran dummy**: tombol "Bayar" langsung mengubah status menjadi `paid`, tanpa payment gateway.
3. **Wallpaper** adalah URL eksternal Unsplash. Route unduh hanya mengontrol **siapa** yang bisa mendapatkan URL; file aslinya tetap bisa diakses publik kalau URL-nya diketahui. Untuk kontrol penuh, simpan file di disk privat dan alirkan lewat `Storage::download`.
4. **Scheduler** harus berjalan (`schedule:work` atau cron), kalau tidak pesanan pending tidak kedaluwarsa otomatis.
5. **Test butuh MySQL** (`gacha_laravel_test`), tidak bisa dijalankan dengan SQLite in-memory.
6. **Tidak ada fitur**: reset password, upload banyak foto, chat, ulasan, notifikasi email, ongkir, maupun pengaturan reward gacha lewat UI (reward diubah lewat database/seeder).
7. **Batas poin harian** dihitung per hari kalender zona waktu aplikasi (Asia/Makassar).
8. **Akun demo** tidak boleh di-seed di server publik; `DemoSeeder` hanya untuk pengembangan lokal.
