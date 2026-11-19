# IT Asset Management System

A Laravel 13 + Blade + Tailwind CSS MVP for tracking physical IT hardware: registration, searchable inventory, photo uploads, employee/department checkouts, returns, and a live analytics dashboard.

Authentication is username-based. There is a single seeded administrator account; no registration or role management is included.

---

## Features

- **Username/password login** with CSRF-protected forms, session regeneration, and secure logout.
- **Asset register** with unique asset tags and serial numbers, category/supplier links, purchase cost and date, condition, lifecycle status, and optional photo.
- **Search and filters** across asset tag, serial number and model name, plus category and status dropdowns; pagination preserves the query string.
- **Photo lifecycle** on the `public` disk: upload, replace (old file deleted), and delete with the asset.
- **Checkout workflow**: only `In Stock` assets can be checked out; checkout marks the asset `Deployed`.
- **Return workflow**: records the return date, closes the assignment, and resets the asset to `In Stock`.
- **Assignment history** per asset plus a global checkout/return log.
- **Dashboard KPIs**: total assets, deployed investment, assets under maintenance/damaged, active assignments, and the five newest assets.
- **Lookup management** for categories, suppliers and departments, with cascade warnings.

---

## Requirements

- PHP **8.3+** with the usual Laravel extensions (`pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `tokenizer`, `xml`, `ctype`, `json`)
- Composer 2
- MySQL 8+ (or MariaDB 10.4+)
- Node.js 20+ and npm

The project was built and verified with PHP 8.4, Laravel 13, MySQL/MariaDB 10.4, Node 26, and Tailwind CSS 4.

---

## Installation

### 1. Install PHP dependencies

```bash
composer install
```

### 2. Create the environment file

```bash
cp .env.example .env
php artisan key:generate
```

### 3. Configure MySQL

Create the database:

```sql
CREATE DATABASE it_asset_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

The example environment file already targets MySQL. Adjust these values in `.env` if your database name or credentials differ:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=it_asset_management
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Migrate and seed

```bash
php artisan migrate:fresh --seed
```

The seeder is idempotent; `php artisan db:seed` can be run again safely without duplicate-key errors.

### 5. Link public storage

```bash
php artisan storage:link
```

This creates `public/storage → storage/app/public` so uploaded asset photos are reachable at `/storage/...`.

### 6. Build frontend assets

```bash
npm install
npm run build
```

For development with hot reload, run `npm run dev` in a second terminal instead of `npm run build`.

### 7. Serve the application

```bash
php artisan serve
```

Open the printed URL (normally <http://127.0.0.1:8000>).

---

## Default login

| Field | Value |
|---|---|
| Username | `admin` |
| Password | `password123` |

The account is created by `DatabaseSeeder` with `Hash::make('password123')`.

---

## Typical workflow

1. Sign in as `admin`.
2. Create any missing **Categories**, **Suppliers**, or **Departments** from the navigation bar.
3. Register hardware under **Assets → + Register Asset**. Upload a photo if available.
4. Open **Assignments → + Check Out Asset**, choose an `In Stock` asset, employee, department and date.
   - The asset automatically becomes `Deployed`.
5. On the Assignments list, enter a return date and press **Return**.
   - The assignment becomes `Returned`; the asset returns to `In Stock`.
6. Review live totals and the latest hardware on **Dashboard**.

---

## Directory tree (application code)

```
app/
├── Http/Controllers/
│   ├── AssetAssignmentController.php   Checkout, return, log index, delete
│   ├── AssetCategoryController.php     Category lookup index/store/destroy
│   ├── AssetController.php             Asset CRUD, search, photo lifecycle
│   ├── AuthController.php              Username login/logout
│   ├── DashboardController.php         KPI + recent-asset queries
│   ├── DepartmentController.php        Department lookup index/store/destroy
│   └── SupplierController.php          Supplier lookup index/store/destroy
└── Models/
    ├── Asset.php                       status/condition constants, relations, casts
    ├── AssetAssignment.php             checkout history, status helpers
    ├── AssetCategory.php               hasMany assets
    ├── Department.php                  hasMany assignments
    ├── Supplier.php                    hasMany assets
    └── User.php                        username authentication

database/
├── factories/UserFactory.php
├── migrations/
│   ├── 0001_01_01_000000_create_users_table.php
│   ├── 0001_01_01_000001_create_cache_table.php
│   ├── 0001_01_01_000002_create_jobs_table.php
│   ├── 2026_11_06_122925_create_asset_categories_table.php
│   ├── 2026_11_06_122947_create_suppliers_table.php
│   ├── 2026_11_06_122956_create_departments_table.php
│   ├── 2026_11_06_123004_create_assets_table.php
│   └── 2026_11_06_123011_create_asset_assignments_table.php
└── seeders/DatabaseSeeder.php           idempotent demo data

resources/
├── css/app.css                          Tailwind v4 entrypoint
├── js/app.js                            Vite JS entrypoint
└── views/
    ├── assets/                          index, create, edit, show, _form
    ├── assignments/                     index, create
    ├── auth/login.blade.php
    ├── categories/index.blade.php
    ├── departments/index.blade.php
    ├── layouts/app.blade.php            authenticated shell
    ├── layouts/guest.blade.php          login shell
    ├── partials/                        status + condition badges
    ├── suppliers/index.blade.php
    └── dashboard.blade.php

routes/web.php                           guest/auth groups and resource routes
tests/Feature/UserLoginTest.php          auth + checkout/return feature tests
```

---

## Verification commands

Run these to confirm a healthy installation:

```bash
php artisan migrate:fresh --seed   # zero migration or FK errors
php artisan storage:link           # storage symlink
php artisan route:list             # 26 application routes
php artisan view:cache             # every Blade template compiles
php artisan test --compact         # 5 tests, 22 assertions
npm run build                      # Tailwind/Vite production bundle
```

---

## Seeded demo data

- **Users:** 1 (`admin`)
- **Categories:** 4 (Laptops, Monitors, Networking, Peripherals)
- **Suppliers:** 3 (Dell Technologies, Apple Inc., Cisco Systems)
- **Departments:** 3 (IT Support, Human Resources, Finance)
- **Assets:** 12 across `Deployed`, `In Stock`, and `Repairs`, with mixed conditions
- **Assignments:** 5 (4 active `Assigned`, 1 historical `Returned`)

---

## Documentation

- **[KNOWLEDGE.md](KNOWLEDGE.md)** — audit decisions, domain rules, state transitions, delete cascades, photo lifecycle, conventions, known limitations.
- **[CODEBASE_GUIDE.md](CODEBASE_GUIDE.md)** — ERD, table-by-table schema, model/relationship walkthrough, route/middleware map, controller line-by-line notes, and Blade architecture.
