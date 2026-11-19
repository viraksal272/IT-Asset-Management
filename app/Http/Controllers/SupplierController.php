<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Manages hardware vendors used by the asset registration form.
 */
class SupplierController extends Controller
{
    /**
     * List suppliers with the number of assets purchased from each.
     */
    public function index(): View
    {
        $suppliers = Supplier::withCount('assets')->orderBy('company_name')->get();

        return view('suppliers.index', compact('suppliers'));
    }

    /**
     * Create a supplier from the validated lookup form.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255', 'unique:suppliers,company_name'],
            'contact_person' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
        ]);

        Supplier::create($validated);

        return redirect()
            ->route('suppliers.index')
            ->with('success', 'Supplier created successfully.');
    }

    /**
     * Delete a supplier. The database cascade also deletes its assets.
     */
    public function destroy(Supplier $supplier): RedirectResponse
    {
        $supplier->delete();

        return redirect()
            ->route('suppliers.index')
            ->with('success', 'Supplier deleted successfully.');
    }
}
