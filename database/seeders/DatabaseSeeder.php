<?php

namespace Database\Seeders;

use App\Models\Asset;
use App\Models\AssetAssignment;
use App\Models\AssetCategory;
use App\Models\Department;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Idempotent demo dataset for the IT Asset Management MVP.
 *
 * Every insert uses firstOrCreate() keyed on the natural unique field, so
 * `php artisan db:seed` can be re-run against an existing database without
 * duplicate-key crashes or duplicate demo rows.
 */
class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Default operator account required by the brief.
        User::firstOrCreate(
            ['username' => 'admin'],
            ['password' => Hash::make('password123')],
        );

        // Lookup tables -----------------------------------------------------------------
        $categories = collect([
            ['name' => 'Laptops', 'expected_lifespan_months' => 36],
            ['name' => 'Monitors', 'expected_lifespan_months' => 48],
            ['name' => 'Networking', 'expected_lifespan_months' => 60],
            ['name' => 'Peripherals', 'expected_lifespan_months' => 24],
        ])->mapWithKeys(fn (array $row) => [
            $row['name'] => AssetCategory::firstOrCreate(['name' => $row['name']], $row),
        ]);

        $suppliers = collect([
            [
                'company_name' => 'Dell Technologies',
                'contact_person' => 'Sarah Connor',
                'phone' => '+1-555-0199',
            ],
            [
                'company_name' => 'Apple Inc.',
                'contact_person' => 'Tim Cook',
                'phone' => '+1-555-0144',
            ],
            [
                'company_name' => 'Cisco Systems',
                'contact_person' => 'Priya Nair',
                'phone' => '+1-555-0177',
            ],
        ])->mapWithKeys(fn (array $row) => [
            $row['company_name'] => Supplier::firstOrCreate(
                ['company_name' => $row['company_name']],
                $row,
            ),
        ]);

        $departments = collect([
            ['name' => 'IT Support', 'floor' => '3rd Floor'],
            ['name' => 'Human Resources', 'floor' => '2nd Floor'],
            ['name' => 'Finance', 'floor' => '1st Floor'],
        ])->mapWithKeys(fn (array $row) => [
            $row['name'] => Department::firstOrCreate(['name' => $row['name']], $row),
        ]);

        // Hardware register -------------------------------------------------------------
        // Twelve assets spread across categories, conditions and lifecycle statuses.
        $assets = [
            [
                'asset_tag' => 'AST-2026-001', 'serial_number' => 'SN-MAC-9981',
                'category' => 'Laptops', 'supplier' => 'Apple Inc.',
                'model_name' => 'MacBook Pro 16"', 'purchase_cost' => 2499.99,
                'purchase_date' => '2026-01-15', 'condition' => 'New', 'status' => 'Deployed',
            ],
            [
                'asset_tag' => 'AST-2026-002', 'serial_number' => 'SN-DELL-4412',
                'category' => 'Laptops', 'supplier' => 'Dell Technologies',
                'model_name' => 'Dell XPS 15', 'purchase_cost' => 1899.50,
                'purchase_date' => '2026-02-10', 'condition' => 'Good', 'status' => 'In Stock',
            ],
            [
                'asset_tag' => 'AST-2026-003', 'serial_number' => 'SN-MON-7720',
                'category' => 'Monitors', 'supplier' => 'Dell Technologies',
                'model_name' => 'Dell UltraSharp 27"', 'purchase_cost' => 450.00,
                'purchase_date' => '2026-03-01', 'condition' => 'Damaged', 'status' => 'Repairs',
            ],
            [
                'asset_tag' => 'AST-2026-004', 'serial_number' => 'SN-MAC-1024',
                'category' => 'Laptops', 'supplier' => 'Apple Inc.',
                'model_name' => 'MacBook Air 13" M3', 'purchase_cost' => 1299.00,
                'purchase_date' => '2026-01-22', 'condition' => 'New', 'status' => 'Deployed',
            ],
            [
                'asset_tag' => 'AST-2026-005', 'serial_number' => 'SN-DELL-8821',
                'category' => 'Laptops', 'supplier' => 'Dell Technologies',
                'model_name' => 'Dell Latitude 5540', 'purchase_cost' => 1150.00,
                'purchase_date' => '2026-02-18', 'condition' => 'Good', 'status' => 'Deployed',
            ],
            [
                'asset_tag' => 'AST-2026-006', 'serial_number' => 'SN-MON-3390',
                'category' => 'Monitors', 'supplier' => 'Dell Technologies',
                'model_name' => 'Dell P2422H 24"', 'purchase_cost' => 219.99,
                'purchase_date' => '2026-03-12', 'condition' => 'Good', 'status' => 'In Stock',
            ],
            [
                'asset_tag' => 'AST-2026-007', 'serial_number' => 'SN-CIS-5501',
                'category' => 'Networking', 'supplier' => 'Cisco Systems',
                'model_name' => 'Cisco Catalyst 9200', 'purchase_cost' => 3200.00,
                'purchase_date' => '2025-11-30', 'condition' => 'Good', 'status' => 'Deployed',
            ],
            [
                'asset_tag' => 'AST-2026-008', 'serial_number' => 'SN-CIS-5502',
                'category' => 'Networking', 'supplier' => 'Cisco Systems',
                'model_name' => 'Cisco Meraki MX68', 'purchase_cost' => 895.00,
                'purchase_date' => '2025-12-14', 'condition' => 'Good', 'status' => 'In Stock',
            ],
            [
                'asset_tag' => 'AST-2026-009', 'serial_number' => 'SN-LOG-2201',
                'category' => 'Peripherals', 'supplier' => 'Dell Technologies',
                'model_name' => 'Logitech MX Master 3S', 'purchase_cost' => 99.99,
                'purchase_date' => '2026-04-02', 'condition' => 'New', 'status' => 'In Stock',
            ],
            [
                'asset_tag' => 'AST-2026-010', 'serial_number' => 'SN-KEY-7781',
                'category' => 'Peripherals', 'supplier' => 'Dell Technologies',
                'model_name' => 'Keychron K8 Pro', 'purchase_cost' => 119.00,
                'purchase_date' => '2026-04-05', 'condition' => 'New', 'status' => 'In Stock',
            ],
            [
                'asset_tag' => 'AST-2026-011', 'serial_number' => 'SN-DELL-9900',
                'category' => 'Laptops', 'supplier' => 'Dell Technologies',
                'model_name' => 'Dell Precision 3581', 'purchase_cost' => 2150.00,
                'purchase_date' => '2025-09-09', 'condition' => 'Damaged', 'status' => 'Repairs',
            ],
            [
                'asset_tag' => 'AST-2026-012', 'serial_number' => 'SN-MON-4410',
                'category' => 'Monitors', 'supplier' => 'Dell Technologies',
                'model_name' => 'Dell S2721HN 27"', 'purchase_cost' => 299.00,
                'purchase_date' => '2026-05-20', 'condition' => 'New', 'status' => 'In Stock',
            ],
        ];

        $seededAssets = collect($assets)->mapWithKeys(function (array $row) use ($categories, $suppliers): array {
            // Replace the friendly lookup names with the foreign keys.
            $asset = Asset::firstOrCreate(
                ['asset_tag' => $row['asset_tag']],
                [
                    'category_id' => $categories[$row['category']]->id,
                    'supplier_id' => $suppliers[$row['supplier']]->id,
                    'serial_number' => $row['serial_number'],
                    'model_name' => $row['model_name'],
                    'purchase_cost' => $row['purchase_cost'],
                    'purchase_date' => $row['purchase_date'],
                    'photo' => null,
                    'condition' => $row['condition'],
                    'status' => $row['status'],
                ],
            );

            return [$row['asset_tag'] => $asset];
        });

        // Checkout history --------------------------------------------------------------
        // Active checkouts must line up with the Deployed assets above.
        $assignments = [
            [
                'asset_tag' => 'AST-2026-001', 'department' => 'IT Support',
                'employee_name' => 'John Doe', 'assigned_date' => '2026-01-20',
                'return_date' => null, 'status' => 'Assigned',
                'notes' => 'Issued for developer workflow',
            ],
            [
                'asset_tag' => 'AST-2026-004', 'department' => 'Finance',
                'employee_name' => 'Amara Okafor', 'assigned_date' => '2026-01-28',
                'return_date' => null, 'status' => 'Assigned',
                'notes' => 'Monthly reporting laptop',
            ],
            [
                'asset_tag' => 'AST-2026-005', 'department' => 'Human Resources',
                'employee_name' => 'Miguel Santos', 'assigned_date' => '2026-02-24',
                'return_date' => null, 'status' => 'Assigned',
                'notes' => 'HR onboarding kit',
            ],
            [
                'asset_tag' => 'AST-2026-007', 'department' => 'IT Support',
                'employee_name' => 'Nina Patel', 'assigned_date' => '2025-12-05',
                'return_date' => null, 'status' => 'Assigned',
                'notes' => 'Core switch for the 3rd floor lab',
            ],
            // Historical returned checkout for a currently In Stock peripheral.
            [
                'asset_tag' => 'AST-2026-009', 'department' => 'Finance',
                'employee_name' => 'Elena Rossi', 'assigned_date' => '2026-04-10',
                'return_date' => '2026-06-01', 'status' => 'Returned',
                'notes' => 'Returned after temporary project',
            ],
        ];

        foreach ($assignments as $row) {
            AssetAssignment::firstOrCreate(
                [
                    'asset_id' => $seededAssets[$row['asset_tag']]->id,
                    'employee_name' => $row['employee_name'],
                    'assigned_date' => $row['assigned_date'],
                ],
                [
                    'department_id' => $departments[$row['department']]->id,
                    'return_date' => $row['return_date'],
                    'status' => $row['status'],
                    'notes' => $row['notes'],
                ],
            );
        }
    }
}
