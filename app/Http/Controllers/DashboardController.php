<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetAssignment;
use Illuminate\View\View;

/**
 * Builds the analytics landing page from live Eloquent aggregates.
 *
 * Every figure is computed on each request; there is no cached reporting table
 * in the MVP, so the dashboard always reflects the current database state.
 */
class DashboardController extends Controller
{
    /**
     * Render the four KPI cards and the five most recently added assets.
     */
    public function index(): View
    {
        // KPI 1: every tracked piece of hardware.
        $totalAssets = Asset::count();

        // KPI 2: capital tied up in hardware that is currently deployed.
        $totalDeployedValue = Asset::where('status', 'Deployed')->sum('purchase_cost');

        // KPI 3: hardware awaiting or undergoing repair (Damaged is included
        // because a damaged asset is effectively out of service).
        $maintenanceCount = Asset::whereIn('status', ['Repairs', 'Damaged'])->count();

        // KPI 4: open checkouts that have not been returned.
        $activeAssignments = AssetAssignment::where('status', AssetAssignment::STATUS_ASSIGNED)->count();

        // Recent activity: newest five assets with their parent labels eager
        // loaded to avoid one query per row in the table.
        $recentAssets = Asset::with(['category', 'supplier'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalAssets',
            'totalDeployedValue',
            'maintenanceCount',
            'activeAssignments',
            'recentAssets',
        ));
    }
}
