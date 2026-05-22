<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

class PlansSeeder extends Seeder
{
    public function run(): void
    {
        Cache::forget('billing.public_plans');

        $plans = [
            [
                'name'                       => 'Starter',
                'slug'                       => 'starter',
                'description'                => 'Perfect for solo lawyers and small practices.',
                'monthly_price'              => 299.00,
                'yearly_price'               => 2868.00, // 20% discount
                'lawyer_limit'               => 1,
                'case_limit'                 => 20,
                'storage_limit_mb'           => 1024,   // 1 GB
                'document_generation_limit'  => 20,
                'ai_generation_limit'        => 0,       // no AI
                'features'                   => [
                    'basic_templates',
                    'client_management',
                    'case_tracking',
                    'task_management',
                    'pdf_generation',
                ],
                'is_active'                  => true,
                'is_public'                  => true,
                'sort_order'                 => 1,
            ],
            [
                'name'                       => 'Professional',
                'slug'                       => 'professional',
                'description'                => 'For growing law firms needing advanced tools.',
                'monthly_price'              => 799.00,
                'yearly_price'               => 7668.00, // 20% discount
                'lawyer_limit'               => 5,
                'case_limit'                 => null,    // unlimited
                'storage_limit_mb'           => 10240,  // 10 GB
                'document_generation_limit'  => null,   // unlimited
                'ai_generation_limit'        => 100,
                'features'                   => [
                    'basic_templates',
                    'advanced_templates',
                    'client_management',
                    'case_tracking',
                    'task_management',
                    'pdf_generation',
                    'ai_generation',
                    'clause_library',
                    'invoice_management',
                    'expense_analytics',
                    'notifications',
                ],
                'is_active'                  => true,
                'is_public'                  => true,
                'sort_order'                 => 2,
            ],
            [
                'name'                       => 'Enterprise',
                'slug'                       => 'enterprise',
                'description'                => 'Full-scale legal operating system for large firms.',
                'monthly_price'              => 1999.00,
                'yearly_price'               => 19188.00, // 20% discount
                'lawyer_limit'               => null,   // unlimited
                'case_limit'                 => null,   // unlimited
                'storage_limit_mb'           => null,   // unlimited
                'document_generation_limit'  => null,   // unlimited
                'ai_generation_limit'        => null,   // unlimited
                'features'                   => [
                    'basic_templates',
                    'advanced_templates',
                    'client_management',
                    'case_tracking',
                    'task_management',
                    'pdf_generation',
                    'ai_generation',
                    'clause_library',
                    'invoice_management',
                    'expense_analytics',
                    'notifications',
                    'e_signature',
                    'client_portal',
                    'advanced_reports',
                    'analytics',
                    'api_access',
                    'priority_support',
                    'unlimited_storage',
                    'custom_branding',
                    'audit_trails',
                ],
                'is_active'                  => true,
                'is_public'                  => true,
                'sort_order'                 => 3,
            ],
        ];

        foreach ($plans as $planData) {
            Plan::updateOrCreate(
                ['slug' => $planData['slug']],
                $planData
            );
        }

        $this->command->info('✅ Plans seeded: Starter, Professional, Enterprise');
    }
}
