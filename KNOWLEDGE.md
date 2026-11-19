# KNOWLEDGE.md — IT Asset Management System

This document captures the **domain rules, architecture, audit history, and gotchas** of the IT Asset Management MVP. It is written for maintainers who need to change the system without breaking its invariants.

---

## 1. What the system does

A single-tenant Laravel application for tracking physical IT hardware:

- Register hardware with a category, supplier, purchase data, photo, condition and lifecycle status.
- Check an available asset out to an employee in a department.
- Record the return and automatically free the asset.
- See live inventory KPIs and the latest registered hardware.
- Manage the three lookup tables (categories, suppliers, departments) used by the asset form.

Authentication is **username + password**. There is deliberately **no `role` column** and no registration screen: the only user is the seeded administrator (`admin` / `password123`).

---

## 2. Codebase audit log (Phase 0)

The repository already contained migrations, five of six models, three CRUD controllers, a seeder, two layouts, a login view, and an empty dashboard. Every relevant file was inspected before changes.

| Existing file | Finding | Decision |
|---|---|---|
| `database/migrations/0001_01_01_000000_create_users_table.php` | Correct username-based schema; `password_reset_tokens` correctly keyed by `username`; sessions table present. | **Keep** |
| `database/migrations/2026_11_06_122925_create_asset_categories_table.php` | Correct `name`, `expected_lifespan_months`; no FK dependencies. | **Keep** (Pint formatting only) |
| `database/migrations/2026_11_06_122947_create_suppliers_table.php` | Correct `company_name`, `contact_person`, `phone`. | **Keep** (Pint formatting only) |
| `database/migrations/2026_11_06_122956_create_departments_table.php` | Correct `name`, `floor`. | **Keep** (Pint formatting only) |
| `database/migrations/2026_11_06_123004_create_assets_table.php` | Correct columns, unique tag/serial, cascade FKs to categories and suppliers. | **Keep** |
| `database/migrations/2026_11_06_123011_create_asset_assignments_table.php` | Correct columns and cascade FKs to assets and departments. | **Keep** |
| `app/Models/User.php` | `$fillable` and hidden fields correct; no casts/typed docs. | **Improve** — added `password => hashed` cast and PHPDoc |
| `app/Models/Asset.php` | `$fillable` and all three relationships correct; no casts/constants. | **Improve** — added `CONDITIONS`, `STATUSES`, date/decimal casts, typed relations, `activeAssignment()` |
| `app/Models/AssetAssignment.php` | `$fillable` and both relations correct. | **Improve** — status constants, date casts, `isActive()` |
| `app/Models/AssetCategory.php` | Correct `assets()` relation. | **Improve** — typed relation + PHPDoc |
| `app/Models/Supplier.php` | Correct `assets()` relation. | **Improve** — typed relation + PHPDoc |
| `app/Models/Department.php` | Correct `assignments()` relation. | **Improve** — typed relation + PHPDoc |
| `app/Http/Controllers/AuthController.php` | Login/logout flow worked; missing types, PHPDoc, and named-route redirect. | **Improve** |
| `app/Http/Controllers/DashboardController.php` | KPI queries mostly correct, but the maintenance count included the nonexistent status `Maintenance`. | **Improve** — now `Repairs` + `Damaged` only |
| `app/Http/Controllers/AssetController.php` | CRUD, search, filters and photo lifecycle worked; `condition`/`status` accepted any string and unique rules used string concatenation. | **Improve** — `Rule::in`, `Rule::unique()->ignore()`, shared `rules()`, typed returns, PHPDoc |
| `app/Http/Controllers/AssetAssignmentController.php` | Checkout/return worked, but did not guard against checking out an unavailable asset, used no transaction, and had **no `show()` method while the resource route declared one**. | **Improve** — `In Stock` scoped exists rule, row locking, transactions, return guard, active-row cleanup on delete |
| `routes/web.php` | Login/dashboard/resources present; assignment resource exposed an unimplemented `show`; no lookup routes. | **Improve** — assignment `show` removed, lookup routes added, comments added |
| `resources/views/layouts/app.blade.php` | Usable layout, but Assets/Assignments/Categories/Suppliers/Departments were dead `#` links. | **Improve** — real named routes, active states, mobile menu, validation summary |
| `resources/views/layouts/guest.blade.php` | Bare wrapper, no flash/error display. | **Improve** — centered card shell + flash alerts |
| `resources/views/auth/login.blade.php` | Worked but minimal styling and no password error display. | **Improve** |
| `resources/views/dashboard.blade.php` | **Completely empty content section.** | **Replace** — KPI cards + recent assets table |
| `resources/views/assets/*` | **Did not exist.** | **Create** — index, create, edit, show, shared `_form` |
| `resources/views/assignments/*` | **Did not exist.** | **Create** — index with inline return, create checkout form |
| `resources/views/partials/*` | **Did not exist.** | **Create** — status and condition badges |
| `app/Http/Controllers/AssetCategoryController.php` | **Did not exist.** | **Create** — index/store/destroy |
| `app/Http/Controllers/SupplierController.php` | **Did not exist.** | **Create** — index/store/destroy |
| `app/Http/Controllers/DepartmentController.php` | **Did not exist.** | **Create** — index/store/destroy |
| `resources/views/categories|suppliers|departments/index.blade.php` | **Did not exist.** | **Create** |
| `database/seeders/DatabaseSeeder.php` | Used `create()` (fails on re-run), only 3 assets, and seeded password `hema88` instead of the required `password123`. | **Replace** — idempotent `firstOrCreate()`, 12 assets, 5 assignments, documented credentials |
| `database/factories/UserFactory.php` | Correct username-based factory. | **Keep** (Pint formatting only) |
| `resources/css/app.css` | Correct Tailwind v4 entrypoint with pagination source glob. | **Keep** |
| `vite.config.js` | Correct Laravel + Tailwind v4 + font plugin config. | **Keep** |
| `composer.json` / `package.json` | Laravel 13 / PHP 8.3+, Tailwind 4, Vite 8. | **Keep** |
| `README.md` | Described only the assignment and the old password. | **Replace** |
| `tests/Feature/UserLoginTest.php` | Asserted `GET /` returns 200, but `/` redirects; imports were unused. | **Replace** — real auth + checkout/return tests |
| `test/Unit/ExampleTest.php` | Harmless framework placeholder. | **Keep** |

No duplicate classes, routes, or conflicting migrations were introduced. The `assets` and `assignments` resource routes are the only CRUD entry points.

---

## 3. Architecture

```
HTTP request
   │
   ├── routes/web.php
   │     ├── guest middleware  → AuthController (login)
   │     └── auth middleware   → Dashboard / Assets / Assignments / Lookups
   │
   ├── Controller (validation, orchestration, redirects)
   │     └── Eloquent models (relationships, casts, constants)
   │           └── MySQL tables (cascade constraints)
   │
   └── Blade view @extends layouts.app / layouts.guest
         └── Tailwind CSS compiled by Vite
```

There is no service/repository layer: the MVP keeps queries and transitions in controllers, which is appropriate for this size. All write paths are synchronous; no queues or events are involved.

### Directory map (application code)

```
app/
  Http/Controllers/
    AssetAssignmentController.php
    AssetCategoryController.php
    AssetController.php
    AuthController.php
    DashboardController.php
    DepartmentController.php
    SupplierController.php
  Models/
    Asset.php  AssetAssignment.php  AssetCategory.php
    Department.php  Supplier.php  User.php
database/
  factories/UserFactory.php
  migrations/*.php
  seeders/DatabaseSeeder.php
resources/
  css/app.css
  js/app.js
  views/
    assets/  assignments/  auth/  categories/
    departments/  layouts/  partials/  suppliers/
    dashboard.blade.php
routes/web.php
```

---

## 4. Business logic rules

### 4.1 Asset lifecycle

Asset status is one of exactly three values (`App\Models\Asset::STATUSES`):

```
                 checkout (assignment store)
   ┌───────────┐ ───────────────────────────► ┌──────────┐
   │ In Stock  │                              │ Deployed │
   └───────────┘ ◄─────────────────────────── └──────────┘
        │            return (assignment return)
        │
        │ manual edit / damage
        ▼
   ┌──────────┐
   │ Repairs  │
   └──────────┘
```

- **In Stock → Deployed** happens inside `AssetAssignmentController@store`, in a transaction with `lockForUpdate()`. The selected asset must still have status `In Stock` at validation time; the scoped `exists` rule rejects stale forms.
- **Deployed → In Stock** happens inside `returnAsset()`. It only resets the asset if its status is still `Deployed`, so hardware moved to `Repairs` during a checkout is not silently marked available.
- **Repairs** is set manually through the asset edit form. The dashboard treats `Repairs` and `Damaged`-condition assets as “under maintenance” (status `Damaged` is not a valid status, but the query is defensive).
- Returns cannot be processed twice: `returnAsset()` checks `isActive()` and flashes an error instead of overwriting the original return date.

### 4.2 Assignment lifecycle

`asset_assignments.status` is `Assigned` or `Returned` (`AssetAssignment::STATUS_*`).

- Created as `Assigned` with a null `return_date`.
- Closed by setting `return_date` and `Returned`.
- Rows are **history**, not current-state flags. Deleting a row removes history; deleting an **active** row first releases its asset (`Deployed → In Stock`) so the asset does not become permanently stuck.
- `return_date` must be `after_or_equal` the assignment's `assigned_date`.

### 4.3 Deletion / cascade rules

All foreign keys use `onDelete('cascade')`:

| Delete | Also deletes |
|---|---|
| `asset_categories` row | every `assets` row in that category → those assets' `asset_assignments` |
| `suppliers` row | every `assets` row from that supplier → those assignments |
| `departments` row | every `asset_assignments` row for that department |
| `assets` row | its `asset_assignments` rows (and the photo file is removed by the controller) |

The lookup pages warn about cascades in the confirmation prompt. The asset delete also removes the stored image before deleting the row.

### 4.4 Photo storage lifecycle

- Location: `storage/app/public/assets/{random-name}.{ext}`.
- Public URL: `/storage/assets/...`, available only after `php artisan storage:link`.
- Validation: `nullable|image|mimes:jpg,jpeg,png,webp|max:2048` (2 MB).
- **Create:** store only if a file was uploaded; `photo` stays null otherwise.
- **Update:** if a new file is uploaded, the old file is deleted first, then the new path is saved.
- **Delete:** the file is deleted before the database row.
- If a file is missing on disk, the `Storage::disk('public')->exists()` guard prevents errors.
- Not handled: photo removal without replacement, and cleanup if the DB insert fails after the file was written. Both are acceptable MVP limitations.

### 4.5 Authentication and session design

- `users` has a unique `username`, a hashed `password`, `remember_token`, timestamps. No `email`, no `role`.
- `AuthController@login` validates both fields, calls `Auth::attempt()`, and regenerates the session on success.
- Failure returns `back()->withErrors(['username' => 'These credentials do not match our records.'])->onlyInput('username')`; the password is never flashed.
- Logout calls `Auth::logout()`, invalidates the session, regenerates the CSRF token, and redirects to the named `login` route with a goodbye flash.
- `guest` protects login; `auth` protects everything else. Laravel redirects unauthenticated requests to the named `login` route automatically.
- All state-changing forms include `@csrf`; PUT/DELETE verbs are spoofed with `@method`.

### 4.6 Search, filters and pagination

`AssetController@index` builds an Eloquent query with `with(['category', 'supplier'])`:

1. `search` uses a grouped `where(... orWhere ...)` across `asset_tag`, `serial_number`, `model_name`, so the OR conditions cannot leak outside the search group.
2. `category_id` and `status` are exact-match filters.
3. `latest()->paginate(10)->withQueryString()` keeps filters in pagination links.

### 4.7 Dashboard aggregations

- Total assets: `Asset::count()`.
- Deployed investment: `Asset::where('status','Deployed')->sum('purchase_cost')`.
- Maintenance/damaged: `Asset::whereIn('status',['Repairs','Damaged'])->count()`.
- Active assignments: `AssetAssignment::where('status','Assigned')->count()`.
- Recent assets: `Asset::with(['category','supplier'])->latest()->take(5)->get()`.

All values are recomputed per request; there is no cache to invalidate.

---

## 5. Data model invariants

| Table | Invariant |
|---|---|
| `users` | `username` unique; password always a bcrypt hash |
| `asset_categories` | `name` unique at validation level (no DB unique index); lifespan ≥ 1 month |
| `suppliers` | `company_name` unique at validation level |
| `departments` | `name` unique at validation level |
| `assets` | `asset_tag` and `serial_number` unique; FKs required; condition/status limited to model constants by validation |
| `asset_assignments` | FK asset + department required; status limited to `Assigned`/`Returned` by workflow |

Note: uniqueness for category/supplier/department names is enforced by validation, not by a database index. Direct SQL inserts can create duplicates; this is a known MVP limitation.

---

## 6. Conventions and gotchas

### Tailwind / Vite
- Tailwind **v4** is configured through `@tailwindcss/vite`; `resources/css/app.css` starts with `@import 'tailwindcss';`.
- The scanner includes pagination views via `@source '../../vendor/laravel/.../Pagination/resources/views/*.blade.php'`.
- Blade class names are discovered at **build time**. After adding new utility classes, run `npm run build` (production) or `npm run dev`.
- Layouts load assets with `@vite(['resources/css/app.css', 'resources/js/app.js'])`. A missing Vite manifest means the build has not been run.
- `public/build/` is generated output; do not hand-edit it.

### Storage
- `php artisan storage:link` is mandatory once per environment. Without it, `/storage/...` images 404 even though files exist.
- The `public` disk root is `storage/app/public`.

### Database
- MySQL is the intended engine (`.env` `DB_CONNECTION=mysql`, database `it_asset_management`). Tests override to in-memory SQLite in `phpunit.xml`.
- Migration order is dependency-safe: users → categories → suppliers → departments → assets → assignments. `migrate:fresh --seed` has been verified.
- All foreign keys are `foreignId(...)->constrained(...)->onDelete('cascade')`.

### Seeding
- `DatabaseSeeder` is idempotent: every record uses `firstOrCreate()` keyed on a natural unique field (`username`, `name`, `company_name`, `asset_tag`, and asset+employee+date for assignments).
- Re-running `php artisan db:seed` leaves the counts unchanged (verified: 12 assets / 5 assignments / 4 categories / 3 suppliers / 3 departments / 1 user).
- The admin password is hashed with `Hash::make('password123')`. The `User` model also has a `hashed` cast, which detects an already-hashed value and does not double-hash it.

### Validation
- Asset: category/supplier must exist; tag/serial unique ignoring the current row on update; cost numeric 0–99,999,999.99; condition in `New|Good|Damaged`; status in `Deployed|In Stock|Repairs`; photo image ≤ 2 MB.
- Assignment checkout: asset must exist **and** be `In Stock`; department must exist; employee required; assigned date required; notes ≤ 2,000 characters.
- Return: `return_date` required, not before `assigned_date`.
- Lookups: names/floors/phone required and length-limited; category lifespan 1–600 months.

### Blade
- Layouts use `@yield('title')` and `@yield('content')`; pages use `@extends` + `@section`.
- The asset form is shared via `@include('assets._form', ['asset' => $asset])`; `old()` wins over stored values after a failed submission.
- Badges are shared partials: `@include('partials.status-badge', ['status' => ...])` and `partials.condition-badge`.
- Delete and other destructive actions use `onsubmit="return confirm(...)"`.

---

## 7. Verification performed

| Check | Result |
|---|---|
| `php artisan migrate:fresh --seed` | Pass — 9 migrations, zero FK errors |
| `php artisan db:seed` (second run) | Pass — row counts unchanged (idempotent) |
| `php artisan storage:link` | Pass — `public/storage` symlink created |
| `php artisan route:list` | Pass — 26 application routes, all controller actions exist |
| `php artisan view:cache` | Pass — all Blade templates compile |
| `vendor/bin/pint --dirty` | Pass |
| `npm run build` | Pass — Tailwind/Vite production bundle |
| `php artisan test --compact` | Pass — 5 tests, 22 assertions |
| Admin credentials | Pass — `Hash::check('password123', ...)` returns true |

---

## 8. Known limitations and sensible next steps

1. **No pagination on assignments by status/asset** — the index paginates all rows but does not filter; add query-string filters if the log grows.
2. **No edit screen for assignments** — intentional append-only history; corrections are made by delete + recreate.
3. **Lookup names are not DB-unique** — add unique indexes if direct DB writes are possible.
4. **No photo removal without replacement** — add a `remove_photo` checkbox if needed.
5. **No role/permission split** — all authenticated users are administrators by design.
6. **No audit of who performed a checkout** — `asset_assignments` records the employee, not the operator; add `created_by` if required.
7. **No automated browser tests** — feature tests cover auth and the checkout/return state machine; UI is verified by Blade compilation and manual use.
