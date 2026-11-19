# CODEBASE_GUIDE.md — Human Walkthrough

A file-by-file tour of the IT Asset Management MVP. Read this alongside `KNOWLEDGE.md` (rules/conventions) and `README.md` (setup).

---

## 1. Request lifecycle

```
Browser
  │  GET /assets?search=dell&status=In+Stock
  ▼
public/index.php
  ▼
bootstrap/app.php  (routing + middleware configuration)
  ▼
routes/web.php  ──►  auth middleware  ──►  AssetController@index
                                              │
                                              ├─ Asset::with(['category','supplier'])
                                              ├─ WHERE asset_tag/serial/model LIKE …
                                              ├─ paginate(10)->withQueryString()
                                              ▼
                                        resources/views/assets/index.blade.php
                                              │ @extends layouts.app
                                              │ @include partials.*
                                              ▼
                                        HTML + Vite CSS/JS
```

`bootstrap/app.php` uses the Laravel 11+ application builder. Routing points at `routes/web.php`, `routes/console.php`, and `/up` health. Middleware is default (web group with sessions/CSRF; `auth` and `guest` aliases are built in).

---

## 2. Database & ERD

```
┌────────────────────┐          ┌─────────────────┐
│  asset_categories  │          │    suppliers    │
├────────────────────┤          ├─────────────────┤
│ id (PK)            │          │ id (PK)         │
│ name               │          │ company_name    │
│ expected_lifespan_ │          │ contact_person  │
│   months           │          │ phone           │
│ timestamps         │          │ timestamps      │
└─────────┬──────────┘          └────────┬────────┘
          │ 1                            │ 1
          │                              │
          │ N                            │ N
          └──────────┐        ┌──────────┘
                     ▼        ▼
                 ┌──────────────────────────┐
                 │          assets          │
                 ├──────────────────────────┤
                 │ id (PK)                  │
                 │ category_id (FK, cascade)│
                 │ supplier_id (FK, cascade)│
                 │ asset_tag (unique)       │
                 │ serial_number (unique)   │
                 │ model_name               │
                 │ purchase_cost decimal    │
                 │ purchase_date date       │
                 │ photo (nullable)         │
                 │ condition                │
                 │ status                   │
                 │ timestamps               │
                 └────────────┬─────────────┘
                              │ 1
                              │
                              │ N
                 ┌────────────▼─────────────┐        ┌──────────────────┐
                 │     asset_assignments    │  N   1 │   departments    │
                 ├──────────────────────────┤◄───────├──────────────────┤
                 │ id (PK)                  │        │ id (PK)          │
                 │ asset_id (FK, cascade)   │        │ name             │
                 │ department_id (FK,cascade)│       │ floor            │
                 │ employee_name            │        │ timestamps       │
                 │ assigned_date date       │        └──────────────────┘
                 │ return_date (nullable)   │
                 │ status                   │
                 │ notes (nullable)         │
                 │ timestamps               │
                 └──────────────────────────┘

┌────────────────────┐
│       users        │
├────────────────────┤
│ id (PK)            │
│ username (unique)  │
│ password           │
│ remember_token     │
│ timestamps         │
└────────────────────┘
```

### Table breakdown

#### `users`
| Column | Type | Notes |
|---|---|---|
| `id` | bigint unsigned PK | |
| `username` | string, unique | login identifier; replaces email |
| `password` | string | bcrypt hash |
| `remember_token` | string nullable | “remember me” support |
| timestamps | | |

The same migration also creates Laravel's `password_reset_tokens` (keyed by `username`) and `sessions` tables. No `role` column exists by design.

#### `asset_categories`
| Column | Type | Notes |
|---|---|---|
| `id` | PK | |
| `name` | string | e.g. Laptops |
| `expected_lifespan_months` | integer | replacement planning |
| timestamps | | |

#### `suppliers`
| Column | Type | Notes |
|---|---|---|
| `id` | PK | |
| `company_name` | string | |
| `contact_person` | string | |
| `phone` | string | |
| timestamps | | |

#### `departments`
| Column | Type | Notes |
|---|---|---|
| `id` | PK | |
| `name` | string | |
| `floor` | string | free text (“3rd Floor”) |
| timestamps | | |

#### `assets`
| Column | Type | Notes |
|---|---|---|
| `id` | PK | |
| `category_id` | FK → `asset_categories.id` | `ON DELETE CASCADE` |
| `supplier_id` | FK → `suppliers.id` | `ON DELETE CASCADE` |
| `asset_tag` | string unique | human inventory tag |
| `serial_number` | string unique | manufacturer serial |
| `model_name` | string | |
| `purchase_cost` | decimal(10,2) | currency |
| `purchase_date` | date | |
| `photo` | string nullable | relative path on the `public` disk |
| `condition` | string default `New` | `New`, `Good`, `Damaged` |
| `status` | string default `In Stock` | `Deployed`, `In Stock`, `Repairs` |
| timestamps | | |

#### `asset_assignments`
| Column | Type | Notes |
|---|---|---|
| `id` | PK | |
| `asset_id` | FK → `assets.id` | `ON DELETE CASCADE` |
| `department_id` | FK → `departments.id` | `ON DELETE CASCADE` |
| `employee_name` | string | person holding the asset |
| `assigned_date` | date | checkout date |
| `return_date` | date nullable | null while open |
| `status` | string default `Assigned` | `Assigned`, `Returned` |
| `notes` | text nullable | free-form |
| timestamps | | |

### Migration order

`0001_01_01_000000` users → `2026_11_06_122925` asset categories → `_122947` suppliers → `_122956` departments → `_123004` assets → `_123011` asset assignments. This parent-to-child order is why `migrate:fresh --seed` needs no FK workarounds. The cache/jobs migrations between users and the domain tables are framework defaults and have no domain dependencies.

---

## 3. Models and relationships

All six models live in `app/Models` and use `HasFactory`. Domain models declare `$fillable`; `Asset` and `AssetAssignment` add constants, casts, and helper relationships.

### `User` (`app/Models/User.php`)

```php
protected $fillable = ['username', 'password'];
protected $hidden   = ['password', 'remember_token'];

protected function casts(): array
{
    return ['password' => 'hashed'];
}
```

- Extends `Illuminate\Foundation\Auth\User` so `Auth::attempt()` works.
- `hashed` cast hashes plain values but detects an existing bcrypt hash (so the seeder can pass `Hash::make(...)` safely).
- No relationships, no role. Every authenticated user is an administrator.

### `Asset` (`app/Models/Asset.php`)

Constants:

```php
public const CONDITIONS = ['New', 'Good', 'Damaged'];
public const STATUSES   = ['Deployed', 'In Stock', 'Repairs'];
```

These are imported by `AssetController` validation and both asset forms, so allowed values exist in one place.

```php
protected $fillable = [
    'category_id', 'supplier_id', 'asset_tag', 'serial_number',
    'model_name', 'purchase_cost', 'purchase_date', 'photo',
    'condition', 'status',
];

protected function casts(): array
{
    return [
        'purchase_cost' => 'decimal:2',
        'purchase_date' => 'date',
    ];
}
```

Relationships:

| Method | Type | Meaning |
|---|---|---|
| `category()` | `belongsTo(AssetCategory::class, 'category_id')` | parent type |
| `supplier()` | `belongsTo(Supplier::class, 'supplier_id')` | vendor |
| `assignments()` | `hasMany(AssetAssignment::class, 'asset_id')` | full history |
| `activeAssignment()` | `hasMany(...)->where('status','Assigned')` | open checkout(s) |

Blade uses `$asset->category?->name` and `$asset->supplier?->company_name` instead of joins.

### `AssetAssignment` (`app/Models/AssetAssignment.php`)

```php
public const STATUS_ASSIGNED = 'Assigned';
public const STATUS_RETURNED = 'Returned';

protected $fillable = [
    'asset_id', 'department_id', 'employee_name',
    'assigned_date', 'return_date', 'status', 'notes',
];

protected function casts(): array
{
    return [
        'assigned_date' => 'date',
        'return_date'   => 'date',
    ];
}
```

- `asset()` → `belongsTo(Asset::class, 'asset_id')`
- `department()` → `belongsTo(Department::class, 'department_id')`
- `isActive(): bool` → `status === 'Assigned'`; used by the return guard and delete cleanup.

### `AssetCategory`, `Supplier`, `Department`

```php
AssetCategory::assets()      // hasMany(Asset::class, 'category_id')
Supplier::assets()           // hasMany(Asset::class, 'supplier_id')
Department::assignments()    // hasMany(AssetAssignment::class, 'department_id')
```

Each declares only its natural columns in `$fillable` (`name`/`expected_lifespan_months`, `company_name`/`contact_person`/`phone`, `name`/`floor`).

### `UserFactory`

Generates a unique `username` via `fake()->unique()->userName()` and a shared hashed password (`password` by default, or a plain value passed by tests, which the `hashed` cast converts).

---

## 4. Routes and middleware

`routes/web.php` contains 26 application routes in two middleware groups.

### Root

```php
Route::get('/', fn () => redirect()->route('dashboard'));
```

Signed-in users land on the dashboard; guests follow the redirect and are then sent to login by `auth`.

### Guest group

```php
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});
```

The GET route is named `login`, which is the name Laravel's default `auth` redirect targets. Authenticated users who visit `/login` are redirected onward by `guest`.

### Authenticated group

| Verb | URI | Action | Name | Purpose |
|---|---|---|---|---|
| POST | `/logout` | `AuthController@logout` | `logout` | destroy session |
| GET | `/dashboard` | `DashboardController@index` | `dashboard` | analytics |
| GET | `/assets` | `AssetController@index` | `assets.index` | list/search/filter |
| POST | `/assets` | `AssetController@store` | `assets.store` | create |
| GET | `/assets/create` | `AssetController@create` | `assets.create` | form |
| GET | `/assets/{asset}` | `AssetController@show` | `assets.show` | details/history |
| PUT/PATCH | `/assets/{asset}` | `AssetController@update` | `assets.update` | update |
| DELETE | `/assets/{asset}` | `AssetController@destroy` | `assets.destroy` | delete |
| GET | `/assets/{asset}/edit` | `AssetController@edit` | `assets.edit` | edit form |
| GET | `/assignments` | `AssetAssignmentController@index` | `assignments.index` | log |
| POST | `/assignments` | `AssetAssignmentController@store` | `assignments.store` | checkout |
| GET | `/assignments/create` | `AssetAssignmentController@create` | `assignments.create` | checkout form |
| DELETE | `/assignments/{assignment}` | `AssetAssignmentController@destroy` | `assignments.destroy` | delete log |
| PUT | `/assignments/{assignment}/return` | `AssetAssignmentController@returnAsset` | `assignments.return` | return |
| GET/POST/DELETE | `/categories` | `AssetCategoryController` | `categories.*` | lookup |
| GET/POST/DELETE | `/suppliers` | `SupplierController` | `suppliers.*` | lookup |
| GET/POST/DELETE | `/departments` | `DepartmentController` | `departments.*` | lookup |

Assignments intentionally expose no `show`, `edit`, or `update`: history is immutable correction-by-delete, and the checkout is created once.

Route-model binding resolves `{asset}`, `{assignment}`, `{category}`, `{supplier}`, `{department}` to model instances; a missing ID becomes a 404 automatically.

---

## 5. Controllers line-by-line

### `AuthController`

**`showLogin(): View`** — returns `auth.login`, which extends the guest layout.

**`login(Request): RedirectResponse`**
1. `$request->validate(['username' => ['required','string'], 'password' => ['required','string']])`.
2. `Auth::attempt($credentials)`; on success `$request->session()->regenerate()` (session-fixation defence) and `redirect()->intended(route('dashboard'))`.
3. On failure: `back()->withErrors(['username' => 'These credentials do not match our records.'])->onlyInput('username')`. The error is deliberately on `username`, and the password is never flashed back.

**`logout(Request): RedirectResponse`** — `Auth::logout()`, `session()->invalidate()`, `session()->regenerateToken()`, redirect to named `login` with `success` flash “Goodbye! You have been logged out.”

### `DashboardController@index(): View`

Five queries, then `compact(...)` into `dashboard`:

```php
$totalAssets        = Asset::count();
$totalDeployedValue = Asset::where('status', 'Deployed')->sum('purchase_cost');
$maintenanceCount   = Asset::whereIn('status', ['Repairs', 'Damaged'])->count();
$activeAssignments  = AssetAssignment::where('status', AssetAssignment::STATUS_ASSIGNED)->count();
$recentAssets       = Asset::with(['category', 'supplier'])->latest()->take(5)->get();
```

The maintenance query originally included a nonexistent `Maintenance` status; it is now `Repairs` + `Damaged`.

### `AssetController`

**`index(Request): View`**
- Starts with `Asset::with(['category','supplier'])`.
- `search`: grouped closure across `asset_tag`, `serial_number`, `model_name` so filters cannot escape the OR group.
- `category_id`, `status`: exact filters when the query string is filled.
- `paginate(10)->withQueryString()`; loads categories for the filter dropdown.

**`create(): View`** — loads categories and suppliers alphabetically for the form.

**`store(Request): RedirectResponse`**
- Validates through private `rules()`.
- If `photo` exists: `$request->file('photo')->store('assets', 'public')`.
- `Asset::create($validated)`; redirect to `assets.index` with success.

**`show(Asset): View`** — `$asset->load(['category','supplier','assignments.department'])`, then the detail view.

**`edit(Asset): View`** — same lookup data, current asset passed for pre-selection.

**`update(Request, Asset)`**
- Validates `rules($asset)` so unique tag/serial ignore the current row.
- New photo: delete the old file if it exists, then store the new one.
- `$asset->update($validated)`; redirect with success.

**`destroy(Asset)`**
- Delete the photo file if present.
- `$asset->delete()`; the DB cascade removes assignments.

**`rules(?Asset $asset = null): array`**
- `category_id`/`supplier_id`: `exists`.
- `asset_tag`/`serial_number`: `Rule::unique(...)->ignore($asset?->id)`.
- `purchase_cost`: numeric 0–99,999,999.99.
- `condition`: `Rule::in(Asset::CONDITIONS)`.
- `status`: `Rule::in(Asset::STATUSES)`.
- `photo`: `nullable|image|mimes:jpg,jpeg,png,webp|max:2048`.

### `AssetAssignmentController`

**`index(): View`** — `AssetAssignment::with(['asset','department'])->latest()->paginate(10)`.

**`create(): View`** — only `Asset::where('status','In Stock')`, eager loads category, ordered by tag; departments ordered by name.

**`store(Request)`**
1. Validation:
   - `asset_id`: `Rule::exists('assets','id')->where('status','In Stock')` plus a custom message “That asset is no longer available for checkout.”
   - `department_id`: exists.
   - `employee_name`: required, ≤255.
   - `assigned_date`: required date.
   - `notes`: nullable, ≤2000.
2. `DB::transaction`:
   - `Asset::lockForUpdate()->findOrFail(...)` locks the asset row.
   - Creates the assignment with status `Assigned`.
   - Sets asset status to `Deployed`.
3. Redirect to `assignments.index`.

**`returnAsset(Request, AssetAssignment)`**
1. Validates `return_date`: required, date, `after_or_equal:{assigned_date}`.
2. If `! $assignment->isActive()` → redirect with error (double-return guard).
3. Transaction: updates `return_date` + status `Returned`; if the asset is still `Deployed`, sets it to `In Stock`.
4. Redirect with success.

**`destroy(AssetAssignment)`** — transaction: if the row is active and the asset is `Deployed`, release the asset to `In Stock`; then delete the log row.

### Lookup controllers

Each has three actions:

| Controller | `index()` query | `store()` validation | `destroy()` |
|---|---|---|---|
| `AssetCategoryController` | `withCount('assets')->orderBy('name')` | unique name; lifespan integer 1–600 | delete (cascades assets) |
| `SupplierController` | `withCount('assets')->orderBy('company_name')` | unique company; contact; phone | delete (cascades assets) |
| `DepartmentController` | `withCount('assignments')->orderBy('name')` | unique name; floor | delete (cascades assignments) |

Each `store()` redirects back to its index with a success flash; each `destroy()` does the same.

---

## 6. Views and Blade architecture

### Layout inheritance

```
layouts/app.blade.php          layouts/guest.blade.php
  @yield('title')                @yield('title')
  @yield('content')              @yield('content')
       ▲                              ▲
       │ @extends                     │ @extends
  dashboard, assets/*,            auth/login
  assignments/*, lookups
```

Both layouts call `@vite(['resources/css/app.css', 'resources/js/app.js'])` in `<head>`. There is no separate `@stack('styles')`/`@stack('scripts')`; page scripts are inline and minimal.

### `layouts/app.blade.php`

- Dark slate navbar with brand and six links: Dashboard, Assets, Assignments, Categories, Suppliers, Departments.
- Active state: `request()->routeIs(...)` paints the current section indigo; the resources also match child routes (`assets.*`).
- Desktop links are hidden below `md`; a hamburger toggles `#mobile-menu`, handled by a tiny inline script at the bottom (no JS framework).
- Right side: authenticated username and a **POST** logout form containing `@csrf`.
- Flash area renders `session('success')` and `session('error')`, plus a global `$errors->any()` list for errors not shown inline.
- `<main>` yields content; footer is pinned with `mt-auto` in a flex column body.

### `layouts/guest.blade.php`

- Full-screen slate background, centered `max-w-md` column.
- Renders success/error flashes (e.g. the logout goodbye) above `@yield('content')`.
- Used only by the login page.

### `auth/login.blade.php`

- White rounded card, brand mark, heading.
- `@csrf` on the POST form.
- Username input uses `value="{{ old('username') }}"`; password is never repopulated.
- Inline `@error('username')` and `@error('password')` paragraphs; red border when the field has an error.
- Displays the default demo credentials in small text.

### `dashboard.blade.php`

- Header with “+ New Asset” and “Check Out Hardware” actions.
- Four KPI cards bound to the controller variables; deployed value is formatted with `number_format((float) $totalDeployedValue, 2)`.
- Recent assets table: asset tag links to `assets.show`, category/supplier via relationships, purchase date via Carbon cast, status through the badge partial. Empty state links to asset creation.

### `assets/` views

**`_form.blade.php`** — shared field grid:
- `$asset = $asset ?? null` so create can include it with `null`.
- Every input uses `old('field', $asset->field ?? '')`; selects use `@selected(old(...) == $id)`.
- `@error('field')` under each control; error fields get a red border.
- Date value: `old('purchase_date', isset($asset) ? $asset->purchase_date?->format('Y-m-d') : '')`.
- Condition/status options iterate `Asset::CONDITIONS` / `Asset::STATUSES`.
- Photo input accepts JPEG/PNG/WebP; when editing an existing photo, a thumbnail preview explains replacement.

**`create.blade.php`** — `<form method="POST" action="{{ route('assets.store') }}" enctype="multipart/form-data">`, `@csrf`, include `_form` with `asset => null`.

**`edit.blade.php`** — same form posting to `assets.update`, with `@csrf` + `@method('PUT')`.

**`index.blade.php`**
- GET filter form: `search`, `category_id`, `status`, Filter button, Reset link.
- Table columns: photo thumb (or “N/A” tile), tag/serial, model, category, supplier, cost, condition badge, status badge, View/Edit/Delete.
- Delete form: `@csrf` + `@method('DELETE')` + `onsubmit="return confirm(...)"`.
- Pagination block renders `$assets->links()` only when `hasPages()`; query string is preserved by the controller.

**`show.blade.php`**
- Header: back link, asset tag with status badge, model; Edit and Delete actions.
- Left card: photo (or dashed placeholder), condition badge, serial.
- Right card: category (with lifespan), supplier (contact + phone), cost, purchase date, created/updated timestamps.
- Assignment history table: employee, department, assigned date, return date, status badge, notes; sorted by `assigned_date` descending in the view. Empty state when never checked out.

### `assignments/` views

**`create.blade.php`**
- If `$availableAssets->isEmpty()`, shows an amber notice and no form.
- Otherwise a POST form with `@csrf`:
  - Asset select lists `tag — model (category)` only for In Stock assets.
  - Employee text, department select (`name (floor)`), assigned date defaulting to today, optional notes.
  - Inline `@error` under each field; submit posts to `assignments.store`.

**`index.blade.php`**
- Table: asset tag/model (links to asset), employee, department, assigned, returned, status badge, actions.
- Active rows show an inline return form: POST to `assignments.return` with `@csrf` + `@method('PUT')`, a date input defaulting to today and min = assigned date, and a green Return button.
- Every row has a delete form with `@csrf` + `@method('DELETE')` and a confirmation prompt.
- Pagination via `$assignments->links()`.

### Lookup views (`categories/`, `suppliers/`, `departments/`)

Each is a two-column page:
- Left: create card with `@csrf`, required fields, old() retention, inline errors.
- Right: table with `withCount` values and a delete form (`@csrf` + `@method('DELETE')`) whose confirmation message states exactly what the cascade will remove.

### Partial views

**`partials/status-badge.blade.php`**
- `match ($status)` maps Deployed/In Stock/Repairs/Assigned/Returned to Tailwind color classes; unknown values fall back to gray.
- Used by dashboard, asset index/show, assignment index.

**`partials/condition-badge.blade.php`**
- `match ($condition)` maps New/Good/Damaged to emerald/sky/red.
- Used by asset index/show.

### Frontend assets

- `resources/css/app.css`: `@import 'tailwindcss';` plus `@source` globs for Laravel pagination views and compiled Blade cache; `@theme` defines the Instrument Sans font stack.
- `resources/js/app.js`: empty entrypoint (no framework).
- `vite.config.js`: Laravel plugin with `resources/css/app.css` + `resources/js/app.js`, refresh, Bunny font loading, and `@tailwindcss/vite`.
- `public/build/` is generated by `npm run build`; the layouts fail without a manifest.

---

## 7. Seeder walkthrough

`database/seeders/DatabaseSeeder.php` runs in four phases and is safe to repeat:

1. **Admin user** — `User::firstOrCreate(['username' => 'admin'], ['password' => Hash::make('password123')])`.
2. **Lookups** — four categories, three suppliers, three departments. Each is collected and keyed by its natural name so later phases can resolve foreign IDs without extra queries.
3. **Assets** — 12 rows keyed by `asset_tag`, mapped from friendly category/supplier names to IDs. Mix: 4 Deployed, 6 In Stock, 2 Repairs; conditions New/Good/Damaged.
4. **Assignments** — keyed by `asset_id + employee_name + assigned_date`: four active `Assigned` rows aligned with the Deployed assets, plus one historical `Returned` row for an In Stock peripheral.

Because `firstOrCreate` only supplies the second array on creation, re-seeding leaves existing values untouched. Verified counts after a second run: 1 user, 4 categories, 3 suppliers, 3 departments, 12 assets, 5 assignments.

---

## 8. Tests

`tests/Feature/UserLoginTest.php` uses `RefreshDatabase` (in-memory SQLite per `phpunit.xml`):

1. `test_guests_are_redirected_to_login` — `/dashboard` → `/login`; `/` → `/dashboard`.
2. `test_user_can_login_with_username` — valid credentials redirect to dashboard and authenticate the user.
3. `test_login_fails_with_invalid_password` — session error on `username`, still a guest.
4. `test_checkout_and_return_keep_asset_status_in_sync` — creates category/supplier/department/asset, checks out (asset becomes Deployed, assignment Assigned), returns it (asset In Stock, assignment Returned, return date set).

Run with:

```bash
php artisan test --compact
```

Result: **5 passed, 22 assertions** (includes the framework's unit example test).

---

## 9. Where to change what

| Task | File(s) |
|---|---|
| Add an asset field | migration, `Asset::$fillable` + casts, `AssetController::rules()`, `assets/_form.blade.php`, `assets/show.blade.php` |
| Add a status | `Asset::STATUSES`, badge partial `match`, dashboard query if it counts |
| Change checkout rules | `AssetAssignmentController::store()` validation/transaction |
| Change return rules | `AssetAssignmentController::returnAsset()` |
| Change photo limits | `AssetController::rules()` and the file input `accept` attribute |
| Add navigation | `layouts/app.blade.php` (desktop and mobile arrays) + `routes/web.php` |
| Change KPI math | `DashboardController@index` + `dashboard.blade.php` |
| Change seed data | `DatabaseSeeder.php` (keep natural-key `firstOrCreate`) |
| Restyle a component | the relevant Blade file; then `npm run build` |
