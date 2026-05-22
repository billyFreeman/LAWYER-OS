<?php

namespace Database\Seeders;

use App\Models\TemplateCategory;
use Illuminate\Database\Seeder;

class TemplateTaxonomySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'slug' => 'civil_claim',
                'name_ar' => 'المقالات الافتتاحية',
                'name_fr' => 'Requêtes Introductives',
                'icon' => 'gavel',
                'color' => '#1A2B4B',
                'required_placeholders' => ['court_name', 'plaintiff_names', 'defendant_names'],
                'sort_order' => 1
            ],
            [
                'slug' => 'urgent_request',
                'name_ar' => 'المساطر الاستعجالية',
                'name_fr' => 'Procédures de Référé',
                'icon' => 'bolt',
                'color' => '#B45309',
                'required_placeholders' => ['court_name', 'plaintiff_names'],
                'sort_order' => 2
            ],
            [
                'slug' => 'conservatory_seizure',
                'name_ar' => 'الحجوزات التحفظية',
                'name_fr' => 'Saisies Conservatoires',
                'icon' => 'lock',
                'color' => '#047857',
                'required_placeholders' => ['court_name', 'plaintiff_names', 'defendant_names'],
                'sort_order' => 3
            ],
            [
                'slug' => 'third_party_intervention',
                'name_ar' => 'إدخال الغير والتدخل',
                'name_fr' => 'Intervention de Tiers',
                'icon' => 'group_add',
                'color' => '#4338CA',
                'required_placeholders' => ['court_name', 'plaintiff_names', 'defendant_names'],
                'sort_order' => 4
            ],
            [
                'slug' => 'expertise_request',
                'name_ar' => 'طلبات الخبرة',
                'name_fr' => 'Demandes d\'Expertise',
                'icon' => 'psychology',
                'color' => '#7C3AED',
                'required_placeholders' => ['court_name'],
                'sort_order' => 5
            ],
            [
                'slug' => 'hearing_postponement',
                'name_ar' => 'مذكرات التأخير',
                'name_fr' => 'Demandes de Report',
                'icon' => 'schedule',
                'color' => '#64748B',
                'required_placeholders' => ['court_name', 'case_reference'],
                'sort_order' => 6
            ],
            [
                'slug' => 'witness_request',
                'name_ar' => 'استدعاء الشهود',
                'name_fr' => 'Assignation de Témoins',
                'icon' => 'record_voice_over',
                'color' => '#DB2777',
                'required_placeholders' => ['court_name'],
                'sort_order' => 7
            ],
            [
                'slug' => 'execution_request',
                'name_ar' => 'طلبات التنفيذ',
                'name_fr' => 'Demandes d\'Exécution',
                'icon' => 'task_alt',
                'color' => '#059669',
                'required_placeholders' => ['court_name', 'case_reference'],
                'sort_order' => 8
            ]
        ];

        foreach ($categories as $category) {
            TemplateCategory::updateOrCreate(['slug' => $category['slug']], $category);
        }
    }
}
