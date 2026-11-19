<?php

namespace App\Http\Controllers;

use App\Models\AssetCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Manages hardware categories (also called asset types).
 *
 * Only index/store/destroy are exposed: existing rows can be created and
 * removed from one screen, which is enough to drive the asset form dropdowns
 * without a separate edit page.
 */
class AssetCategoryController extends Controller
{
    /**
     * List categories with a count of the assets using each one.
     */
    public function index(): View
    {
        $categories = AssetCategory::withCount('assets')->orderBy('name')->get();

        return view('categories.index', compact('categories'));
    }

    /**
     * Create a category after validating its name and lifespan.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:asset_categories,name'],
            'expected_lifespan_months' => ['required', 'integer', 'min:1', 'max:600'],
        ]);

        AssetCategory::create($validated);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category created successfully.');
    }

    /**
     * Delete a category. The database cascade also deletes its assets.
     */
    public function destroy(AssetCategory $category): RedirectResponse
    {
        $category->delete();

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category deleted successfully.');
    }
}
