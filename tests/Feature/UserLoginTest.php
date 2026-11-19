<?php

namespace Tests\Feature;

use App\Models\Asset;
use App\Models\AssetAssignment;
use App\Models\AssetCategory;
use App\Models\Department;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Covers the username-based session flow and the checkout/return status
 * transitions that keep Asset.status in sync with its assignments.
 */
class UserLoginTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Guests must never reach the protected dashboard.
     */
    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/')->assertRedirect('/dashboard');
    }

    /**
     * A valid username/password pair starts a session.
     */
    public function test_user_can_login_with_username(): void
    {
        $user = User::factory()->create(['password' => 'password123']);

        $response = $this->post('/login', [
            'username' => $user->username,
            'password' => 'password123',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    /**
     * A bad password returns the username-scoped error and keeps the user out.
     */
    public function test_login_fails_with_invalid_password(): void
    {
        $user = User::factory()->create(['password' => 'password123']);

        $this->post('/login', [
            'username' => $user->username,
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    /**
     * Every authenticated screen renders without undefined-variable or
     * relationship errors.
     */
    public function test_authenticated_pages_render(): void
    {
        $this->actingAs(User::factory()->create());

        $urls = [
            route('dashboard'),
            route('assets.index'),
            route('assets.create'),
            route('assignments.index'),
            route('assignments.create'),
            route('categories.index'),
            route('suppliers.index'),
            route('departments.index'),
        ];

        foreach ($urls as $url) {
            $this->get($url)->assertOk();
        }
    }

    /**
     * Checking out an In Stock asset marks it Deployed; returning it restores
     * In Stock and closes the assignment record.
     */
    public function test_checkout_and_return_keep_asset_status_in_sync(): void
    {
        $user = User::factory()->create();

        $category = AssetCategory::create(['name' => 'Laptops', 'expected_lifespan_months' => 36]);
        $supplier = Supplier::create([
            'company_name' => 'Dell Technologies',
            'contact_person' => 'Sarah Connor',
            'phone' => '+1-555-0199',
        ]);
        $department = Department::create(['name' => 'IT Support', 'floor' => '3rd Floor']);

        $asset = Asset::create([
            'category_id' => $category->id,
            'supplier_id' => $supplier->id,
            'asset_tag' => 'AST-TEST-001',
            'serial_number' => 'SN-TEST-001',
            'model_name' => 'Dell XPS 15',
            'purchase_cost' => 1899.50,
            'purchase_date' => '2026-02-10',
            'condition' => 'Good',
            'status' => 'In Stock',
        ]);

        // Detail and edit screens render against a persisted asset.
        $this->actingAs($user)->get(route('assets.show', $asset))->assertOk();
        $this->actingAs($user)->get(route('assets.edit', $asset))->assertOk();

        $this->actingAs($user)->post(route('assignments.store'), [
            'asset_id' => $asset->id,
            'department_id' => $department->id,
            'employee_name' => 'John Doe',
            'assigned_date' => '2026-06-01',
            'notes' => 'Test checkout',
        ])->assertRedirect(route('assignments.index'));

        $this->assertSame('Deployed', $asset->fresh()->status);

        $assignment = AssetAssignment::firstOrFail();
        $this->assertSame('Assigned', $assignment->status);

        $this->actingAs($user)->put(route('assignments.return', $assignment), [
            'return_date' => '2026-06-15',
        ])->assertRedirect(route('assignments.index'));

        $this->assertSame('In Stock', $asset->fresh()->status);
        $this->assertSame('Returned', $assignment->fresh()->status);
        $this->assertNotNull($assignment->fresh()->return_date);
    }
}
