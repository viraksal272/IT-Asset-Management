<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetCategory;
use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Full CRUD for physical IT hardware, including photo lifecycle management.
 *
 * Photos are stored on the `public` disk under the `assets/` directory. The
 * database only keeps the relative path; the public symlink created by
 * `php artisan storage:link` makes it web-accessible.
 */
class AssetController extends Controller
{
    /**
     * List assets with keyword search plus category/status filters.
     *
     * Pagination keeps the current query string so filters survive page links.
     */
    public function index(Request $request): View
    {
        $query = Asset::with(['category', 'supplier']);

        // Keyword search spans the three human-identifiable fields.
        if ($request->filled('search')) {
            $search = $request->string('search')->trim()->toString();

            $query->where(function ($builder) use ($search): void {
                $builder->where('asset_tag', 'like', "%{$search}%")
                    ->orWhere('serial_number', 'like', "%{$search}%")
                    ->orWhere('model_name', 'like', "%{$search}%");
            });
        }

        // Exact-match dropdown filters.
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $assets = $query->latest()->paginate(10)->withQueryString();
        $categories = AssetCategory::orderBy('name')->get();

        return view('assets.index', compact('assets', 'categories'));
    }

    /**
     * Show the registration form for a new asset.
     */
    public function create(): View
    {
        $categories = AssetCategory::orderBy('name')->get();
        $suppliers = Supplier::orderBy('company_name')->get();

        return view('assets.create', compact('categories', 'suppliers'));
    }

    /**
     * Validate and persist a new asset, storing an optional photo.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());

        // Store the upload on the public disk; only the relative path is saved.
        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('assets', 'public');
        }

        Asset::create($validated);

        return redirect()
            ->route('assets.index')
            ->with('success', 'Hardware asset registered successfully.');
    }

    /**
     * Show full hardware details and the asset's checkout history.
     */
    public function show(Asset $asset): View
    {
        // Eager load every relation used by the view in one round trip each.
        $asset->load(['category', 'supplier', 'assignments.department']);

        return view('assets.show', compact('asset'));
    }

    /**
     * Show the edit form with the current values pre-selected.
     */
    public function edit(Asset $asset): View
    {
        $categories = AssetCategory::orderBy('name')->get();
        $suppliers = Supplier::orderBy('company_name')->get();

        return view('assets.edit', compact('asset', 'categories', 'suppliers'));
    }

    /**
     * Update an asset, replacing and deleting the old photo when a new one is
     * uploaded. Keeping only one file prevents orphaned uploads on disk.
     */
    public function update(Request $request, Asset $asset): RedirectResponse
    {
        $validated = $request->validate($this->rules($asset));

        if ($request->hasFile('photo')) {
            // Replace: remove the previous file before writing the new one.
            if ($asset->photo && Storage::disk('public')->exists($asset->photo)) {
                Storage::disk('public')->delete($asset->photo);
            }

            $validated['photo'] = $request->file('photo')->store('assets', 'public');
        }

        $asset->update($validated);

        return redirect()
            ->route('assets.index')
            ->with('success', 'Asset information updated successfully.');
    }

    /**
     * Delete an asset (cascading its assignment history) and its photo file.
     */
    public function destroy(Asset $asset): RedirectResponse
    {
        if ($asset->photo && Storage::disk('public')->exists($asset->photo)) {
            Storage::disk('public')->delete($asset->photo);
        }

        // Database-level ON DELETE CASCADE removes linked assignment rows.
        $asset->delete();

        return redirect()
            ->route('assets.index')
            ->with('success', 'Hardware asset deleted successfully.');
    }

    /**
     * Shared validation rules for create and update.
     *
     * Unique rules ignore the current model on update so saving an unchanged
     * tag/serial pair does not fail against its own row.
     *
     * @return array<string, array<int, mixed>>
     */
    private function rules(?Asset $asset = null): array
    {
        return [
            'category_id' => ['required', 'exists:asset_categories,id'],
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'asset_tag' => [
                'required',
                'string',
                'max:255',
                Rule::unique('assets', 'asset_tag')->ignore($asset?->id),
            ],
            'serial_number' => [
                'required',
                'string',
                'max:255',
                Rule::unique('assets', 'serial_number')->ignore($asset?->id),
            ],
            'model_name' => ['required', 'string', 'max:255'],
            'purchase_cost' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'purchase_date' => ['required', 'date'],
            'condition' => ['required', Rule::in(Asset::CONDITIONS)],
            'status' => ['required', Rule::in(Asset::STATUSES)],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
