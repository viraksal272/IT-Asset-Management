# Prompt for Slide Presentation Generation

Use the following as the complete brief. The source context is the file
`Laravel_Final_Project_Assignment Modified for topic 18.pdf` (the capstone
assignment) plus this repository (IT Asset Management System). Generate a
professional slide deck (PowerPoint/PDF, 16:9) that **shows the problem and
how this project solves it**, highlights the most important parts of the
implementation, and includes small HTML/Blade snippets as visual evidence.

---

## Deck parameters

- Title: **IT Asset Management System — Laravel Capstone**
- Subtitle: *Tracking corporate IT hardware: registration, checkout/return, and live analytics*
- Author placeholder: `[Student Name] · [Student ID]`
- Course: Backend Web Development with PHP & Laravel — Final Project Capstone
- Slide count target: 12–16 slides
- Visual style: clean, modern, dark-slate + indigo accent (Tailwind palette:
  `slate-900`, `indigo-600`, `emerald`, `amber`, `red`), generous whitespace,
  code snippets in monospace on a dark `slate-900` panel with syntax
  highlighting. Use the HTML snippets below as slide visuals, not screenshots.
- Tone: confident, technical but accessible; written for a live defense.

---

## Slide-by-slide outline (follow this order)

### 1. Title
- Project name, one-line value proposition, author/course/date.
- Hero visual: a small HTML card mock of the dashboard KPI strip (use snippet A).

### 2. The problem (business pain)
- IT departments lose track of who holds which laptop/monitor/network gear.
- No single source of truth for asset tag, serial, cost, condition, status.
- Checkouts and returns are done on paper/spreadsheets → stale data, lost equipment, no audit trail.
- No visibility into total investment or items under repair.
- Bulleted pain points with a "before" illustration (spreadsheet icon, broken link).

### 3. The objective (from the assignment PDF)
- Quote the assignment: *"design, develop, and present a complete,
  database-driven web application using Laravel that solves a real-world
  business or management problem."*
- Topic #18 — **IT Asset Management System**: manage corporate IT equipment,
  hardware categories, vendors, company departments, and hardware assignments.
- The 3 mandatory core pillars the assignment requires:
  1. Authentication (Login/Logout)
  2. Relational CRUD Operations
  3. Dashboard Analytics

### 4. How the project solves it (solution overview)
- One Laravel app, MySQL, Blade + Tailwind, Vite.
- Single seeded admin (`admin` / `password123`) — no registration, no roles (by design).
- End-to-end flow: register hardware → check out to employee → record return → dashboard reflects reality.
- Five related tables with cascade rules; photo lifecycle on the `public` disk.

### 5. Step 1 — Authentication (Login/Logout)
- Username/password, CSRF on every form, session regeneration, secure logout.
- Snippet B (login form) as visual.
- Highlight: password never flashed back; failure error is on `username` field.

### 6. Step 2 — Database & ERD (5+ tables)
- Show the ERD (from CODEBASE_GUIDE) as a visual: `asset_categories`, `suppliers`, `departments` → `assets` → `asset_assignments`, plus `users`.
- Foreign keys: `foreignId()->constrained()->onDelete('cascade')`.
- Migration order is parent-to-child so `migrate:fresh --seed` runs cleanly.

### 7. Step 2 — Eloquent relationships (no raw joins)
- `Asset belongsTo Category/Supplier`, `hasMany assignments`, `activeAssignment()`.
- `AssetAssignment belongsTo Asset/Department`.
- Snippet C: Blade access `$asset->category?->name`.

### 8. Step 2 — Full CRUD + validation + photo upload
- Asset CRUD (create/read index+show/update/delete) with search & filters.
- Snippet D (search/filter bar) as visual.
- Validation: `Rule::unique()->ignore()`, `Rule::in(Asset::CONDITIONS/STATUSES)`, photo `mimes:jpg,png,webp|max:2048`.
- Photo lifecycle: store on `public` disk, replace (delete old), delete with row.

### 9. Checkout / Return state machine
- Only `In Stock` assets can be checked out; checkout marks asset `Deployed`.
- Return records date, closes assignment, resets asset to `In Stock`.
- Transaction + `lockForUpdate()` to prevent race conditions; scoped `exists` rule rejects stale forms.
- Double-return guard (`isActive()`), delete releases asset if active.

### 10. Step 3 — Dashboard Analytics
- Four KPI cards: Total IT Hardware Assets; Deployed Investment; Under Maintenance/Damaged; Active Assignments.
- Recent 5 assets table with category/supplier via relationships.
- Snippet A (KPI cards) as visual; snippet E (recent assets table).

### 11. Lookup management & cascades
- Categories, suppliers, departments with `withCount`, cascade warnings in confirm dialogs.
- Snippet F (lookup index with delete cascade warning).

### 12. Architecture & request lifecycle
- Browser → `public/index.php` → `bootstrap/app.php` → `routes/web.php` → middleware → controller → Eloquent → Blade → Vite.
- No service/repository layer (MVP-appropriate); all writes synchronous.

### 13. Verification & quality
- Table of checks: `migrate:fresh --seed` (9 migrations, zero FK errors), `view:cache` (all templates compile), `npm run build` (Tailwind/Vite), `php artisan test --compact` (5 tests, 22 assertions), Pint.
- Seeded demo data counts: 1 user, 4 categories, 3 suppliers, 3 departments, 12 assets, 5 assignments.

### 14. Lessons learned
- Grouped search closures to keep OR conditions from leaking.
- Idempotent seeders with `firstOrCreate` keyed on natural fields.
- `hashed` cast detects already-hashed values (safe re-seed).
- Status as constants shared by model, controller, and both forms.

### 15. Live demo plan / Q&A
- Walk through the 3 core steps live: login → CRUD+photo+search → dashboard.
- Default credentials shown.

### 16. Closing
- Thank you + repository link placeholder.

---

## HTML/Blade snippets to embed as slide visuals

Use these verbatim (trimmed) inside dark code panels. Label each as
"Blade (Tailwind)".

### Snippet A — Dashboard KPI cards (dashboard.blade.php)
```html
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-8">
  <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Total IT Hardware Assets</p>
    <p class="mt-2 text-3xl font-bold text-slate-900">{{ number_format($totalAssets) }}</p>
  </div>
  <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Deployed Investment</p>
    <p class="mt-2 text-3xl font-bold text-slate-900">${{ number_format((float) $totalDeployedValue, 2) }}</p>
  </div>
  <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Under Maintenance / Damaged</p>
    <p class="mt-2 text-3xl font-bold text-amber-600">{{ number_format($maintenanceCount) }}</p>
  </div>
  <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Active Assignments</p>
    <p class="mt-2 text-3xl font-bold text-indigo-600">{{ number_format($activeAssignments) }}</p>
  </div>
</div>
```

### Snippet B — Login form (auth/login.blade.php)
```html
<form method="POST" action="{{ route('login') }}">
    @csrf
    <input type="text" name="username" value="{{ old('username') }}"
           class="... @error('username') border-red-500 @enderror">
    @error('username') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror

    <input type="password" name="password">
    @error('password') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror

    <button type="submit">Sign in</button>
</form>
```

### Snippet C — Relationship access without joins (assets/show.blade.php)
```blade
<td>{{ $asset->category?->name ?? '—' }}</td>
<td>{{ $asset->supplier?->company_name ?? '—' }}</td>
```
```php
// Asset model
public function category(): BelongsTo { return $this->belongsTo(AssetCategory::class, 'category_id'); }
public function supplier(): BelongsTo { return $this->belongsTo(Supplier::class, 'supplier_id'); }
public function assignments(): HasMany { return $this->hasMany(AssetAssignment::class, 'asset_id'); }
```

### Snippet D — Search & filter bar (assets/index.blade.php)
```html
<form method="GET" action="{{ route('assets.index') }}">
  <input type="text" name="search" value="{{ request('search') }}"
         placeholder="Asset tag, serial number or model">
  <select name="category_id">…All categories…</select>
  <select name="status">…All statuses…</select>
  <button type="submit">Filter</button>
  <a href="{{ route('assets.index') }}">Reset</a>
</form>
```
```php
// AssetController@index
$assets = Asset::with(['category','supplier'])
    ->when($request->filled('search'), fn ($q) => $q->where(function ($q) use ($request) {
        $q->where('asset_tag','like','%'.$request->search.'%')
          ->orWhere('serial_number','like','%'.$request->search.'%')
          ->orWhere('model_name','like','%'.$request->search.'%');
    }))
    ->when($request->filled('category_id'), fn ($q) => $q->where('category_id', $request->category_id))
    ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
    ->latest()->paginate(10)->withQueryString();
```

### Snippet E — Recent assets table (dashboard.blade.php)
```blade
@forelse ($recentAssets as $asset)
  <tr>
    <td><a href="{{ route('assets.show', $asset) }}">{{ $asset->asset_tag }}</a></td>
    <td>{{ $asset->model_name }}</td>
    <td>{{ $asset->category?->name ?? '—' }}</td>
    <td>{{ $asset->supplier?->company_name ?? '—' }}</td>
    <td>{{ $asset->purchase_date?->format('M j, Y') ?? '—' }}</td>
    <td>@include('partials.status-badge', ['status' => $asset->status])</td>
  </tr>
@empty
  <tr><td colspan="6">No assets registered yet.</td></tr>
@endforelse
```

### Snippet F — Lookup index with cascade warning (categories/index.blade.php)
```html
<form method="POST" action="{{ route('categories.destroy', $category) }}"
      onsubmit="return confirm('Delete {{ $category->name }}? All assets in this category will also be deleted.')">
    @csrf
    @method('DELETE')
    <button type="submit">Delete</button>
</form>
```

### Snippet G — Photo upload field (_form.blade.php)
```html
<form method="POST" action="{{ route('assets.store') }}" enctype="multipart/form-data">
    @csrf
    <input type="file" name="photo" accept="image/jpeg,image/png,image/webp">
    @error('photo') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
</form>
```
```php
// AssetController::rules()
'photo' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
```

---

## Design & formatting instructions for the generator

1. Each slide: one headline + 3–6 bullets max; move detail into speaker notes.
2. Use the Tailwind palette for color coding: indigo = primary actions, emerald = success/returned, amber = maintenance, red = destructive, slate = neutral.
3. Code panels: dark background (`#0f172a`), monospace 12–13px, max ~25 lines per slide; if longer, split across two slides.
4. ERD slide: render the ASCII ERD from CODEBASE_GUIDE as a styled diagram, not raw text.
5. Include a "Problem → Solution" two-column slide early (slide 4) contrasting before/after.
6. Add speaker notes with the exact verification commands and demo credentials for the live defense.
7. Footer on every slide: project name + slide number.

## Evaluation alignment (from the PDF rubric)

Make sure the deck visibly maps to the rubric categories so the grader can tick them off:
- Step 1 Authentication & Security
- Database Migrations & Relationships
- Step 2 Full CRUD & Validation
- Image/File Upload Handling
- Search, Filter & Blade Master Layout
- Step 3 Dashboard Analytics
- Project Presentation & Live Demo Defense

---

End of prompt. Generate the deck now.