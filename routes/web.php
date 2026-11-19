<?php

use App\Http\Controllers\AssetAssignmentController;
use App\Http\Controllers\AssetCategoryController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Public guests may only reach the login screen. Every management route sits
| behind the `auth` middleware; unauthenticated visitors are redirected to the
| named `login` route automatically.
|
*/

// Root sends signed-in operators to the analytics hub; guests bounce to login.
Route::get('/', fn () => redirect()->route('dashboard'));

// Guest-only authentication endpoints.
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Authenticated application area.
Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Hardware CRUD. All seven resource actions are implemented in the view.
    Route::resource('assets', AssetController::class);

    // Assignments are append-only logs: no edit/update/show screens.
    Route::resource('assignments', AssetAssignmentController::class)
        ->except(['edit', 'update', 'show']);

    // Dedicated action for closing an open checkout.
    Route::put('assignments/{assignment}/return', [AssetAssignmentController::class, 'returnAsset'])
        ->name('assignments.return');

    // Lightweight lookup-table management used to populate asset form dropdowns.
    Route::resource('categories', AssetCategoryController::class)
        ->only(['index', 'store', 'destroy'])
        ->parameters(['categories' => 'category']);

    Route::resource('suppliers', SupplierController::class)
        ->only(['index', 'store', 'destroy'])
        ->parameters(['suppliers' => 'supplier']);

    Route::resource('departments', DepartmentController::class)
        ->only(['index', 'store', 'destroy'])
        ->parameters(['departments' => 'department']);
});
