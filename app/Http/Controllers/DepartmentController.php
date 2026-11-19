<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Manages the organisational departments hardware can be checked out to.
 */
class DepartmentController extends Controller
{
    /**
     * List departments with the number of assignments addressed to each.
     */
    public function index(): View
    {
        $departments = Department::withCount('assignments')->orderBy('name')->get();

        return view('departments.index', compact('departments'));
    }

    /**
     * Create a department from the validated lookup form.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:departments,name'],
            'floor' => ['required', 'string', 'max:255'],
        ]);

        Department::create($validated);

        return redirect()
            ->route('departments.index')
            ->with('success', 'Department created successfully.');
    }

    /**
     * Delete a department. The database cascade also deletes its assignments.
     */
    public function destroy(Department $department): RedirectResponse
    {
        $department->delete();

        return redirect()
            ->route('departments.index')
            ->with('success', 'Department deleted successfully.');
    }
}
