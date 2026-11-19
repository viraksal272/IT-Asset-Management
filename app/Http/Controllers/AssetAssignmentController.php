<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetAssignment;
use App\Models\Department;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Manages equipment checkouts and returns.
 *
 * The parent Asset.status is kept in sync with the assignment lifecycle:
 * checking out an `In Stock` asset makes it `Deployed`, and returning the
 * hardware makes it `In Stock` again. Both transitions run inside a database
 * transaction with a row lock so two operators cannot check out the same asset
 * concurrently.
 */
class AssetAssignmentController extends Controller
{
    /**
     * List all checkout/return records, newest first.
     */
    public function index(): View
    {
        $assignments = AssetAssignment::with(['asset', 'department'])
            ->latest()
            ->paginate(10);

        return view('assignments.index', compact('assignments'));
    }

    /**
     * Show the checkout form, offering only assets that are available.
     */
    public function create(): View
    {
        $availableAssets = Asset::with('category')
            ->where('status', 'In Stock')
            ->orderBy('asset_tag')
            ->get();

        $departments = Department::orderBy('name')->get();

        return view('assignments.create', compact('availableAssets', 'departments'));
    }

    /**
     * Record a checkout and mark the parent asset as Deployed.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            // The exists rule is scoped to In Stock so a stale form cannot
            // check out an asset that was taken by someone else meanwhile.
            'asset_id' => [
                'required',
                Rule::exists('assets', 'id')->where('status', 'In Stock'),
            ],
            'department_id' => ['required', 'exists:departments,id'],
            'employee_name' => ['required', 'string', 'max:255'],
            'assigned_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ], [
            'asset_id.exists' => 'That asset is no longer available for checkout.',
        ]);

        DB::transaction(function () use ($validated): void {
            // Lock the row while the status transition is decided.
            $asset = Asset::lockForUpdate()->findOrFail($validated['asset_id']);

            AssetAssignment::create([
                ...$validated,
                'status' => AssetAssignment::STATUS_ASSIGNED,
            ]);

            $asset->update(['status' => 'Deployed']);
        });

        return redirect()
            ->route('assignments.index')
            ->with('success', 'Equipment checked out successfully.');
    }

    /**
     * Process a return: close the assignment and free the asset again.
     */
    public function returnAsset(Request $request, AssetAssignment $assignment): RedirectResponse
    {
        $validated = $request->validate([
            'return_date' => ['required', 'date', 'after_or_equal:'.$assignment->assigned_date->toDateString()],
        ]);

        // Guard against processing the same return twice.
        if (! $assignment->isActive()) {
            return redirect()
                ->route('assignments.index')
                ->with('error', 'This assignment has already been returned.');
        }

        DB::transaction(function () use ($assignment, $validated): void {
            $assignment->update([
                'return_date' => $validated['return_date'],
                'status' => AssetAssignment::STATUS_RETURNED,
            ]);

            // The hardware is available again only if it was not moved to
            // Repairs while it was checked out.
            if ($assignment->asset->status === 'Deployed') {
                $assignment->asset->update(['status' => 'In Stock']);
            }
        });

        return redirect()
            ->route('assignments.index')
            ->with('success', 'Hardware asset marked as returned.');
    }

    /**
     * Delete an assignment log row.
     *
     * If the row is still open, deleting it would otherwise leave the asset
     * stuck as Deployed forever, so the asset is released first.
     */
    public function destroy(AssetAssignment $assignment): RedirectResponse
    {
        DB::transaction(function () use ($assignment): void {
            if ($assignment->isActive() && $assignment->asset->status === 'Deployed') {
                $assignment->asset->update(['status' => 'In Stock']);
            }

            $assignment->delete();
        });

        return redirect()
            ->route('assignments.index')
            ->with('success', 'Assignment record deleted.');
    }
}
