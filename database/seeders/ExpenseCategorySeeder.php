<?php

namespace Database\Seeders;

use App\Models\ExpenseCategory;
use Illuminate\Database\Seeder;

class ExpenseCategorySeeder extends Seeder
{
    /**
     * Seeds global system categories.
     * These have tenant_id = null and is_system = true.
     * They appear in every tenant's category selector but cannot be modified.
     * This seeder is idempotent — safe to run multiple times.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Office Rent',       'color' => '#1A2B4B', 'icon' => 'home_work'],
            ['name' => 'Utilities',          'color' => '#0EA5E9', 'icon' => 'bolt'],
            ['name' => 'Salaries & Staff',   'color' => '#10B981', 'icon' => 'group'],
            ['name' => 'Court Fees',         'color' => '#7C3AED', 'icon' => 'gavel'],
            ['name' => 'Legal Research',     'color' => '#F59E0B', 'icon' => 'menu_book'],
            ['name' => 'Travel & Transport', 'color' => '#EF4444', 'icon' => 'flight_takeoff'],
            ['name' => 'Marketing',          'color' => '#EC4899', 'icon' => 'campaign'],
            ['name' => 'Software & IT',      'color' => '#6366F1', 'icon' => 'computer'],
            ['name' => 'Insurance',          'color' => '#14B8A6', 'icon' => 'shield'],
            ['name' => 'Office Supplies',    'color' => '#8B5CF6', 'icon' => 'inventory_2'],
            ['name' => 'Other',              'color' => '#64748B', 'icon' => 'more_horiz'],
        ];

        foreach ($categories as $cat) {
            ExpenseCategory::withoutGlobalScopes()->updateOrCreate(
                ['name' => $cat['name'], 'is_system' => true, 'tenant_id' => null],
                ['color' => $cat['color'], 'icon' => $cat['icon'], 'is_system' => true, 'tenant_id' => null]
            );
        }

        $this->command->info('✅ ' . count($categories) . ' system expense categories seeded.');
    }
}
