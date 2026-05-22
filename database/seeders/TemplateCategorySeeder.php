<?php

namespace Database\Seeders;

use App\Models\TemplateCategory;
use Illuminate\Database\Seeder;

class TemplateCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'slug' => 'civil_claim',
                'name_ar' => 'مقال افتتاحي لدعوى مدنية',
                'name_fr' => 'Requête Introductive d\'Instance Civile',
                'name_en' => 'Civil Complaint / Claim',
                'icon' => 'gavel',
                'color' => '#2563eb', // Blue
                'required_placeholders' => [
                    'court_name',
                    'plaintiff_names',
                    'defendant_names',
                    'facts',
                    'legal_basis',
                    'claims_list'
                ]
            ],
            [
                'slug' => 'urgent_request',
                'name_ar' => 'طلب استعجالي',
                'name_fr' => 'Requête en Référé',
                'name_en' => 'Urgent / Summary Request',
                'icon' => 'emergency',
                'color' => '#dc2626', // Red
                'required_placeholders' => [
                    'court_name',
                    'plaintiff_names',
                    'defendant_names',
                    'urgent_reason'
                ]
            ],
            [
                'slug' => 'conservatory_seizure',
                'name_ar' => 'طلب حجز تحفظي',
                'name_fr' => 'Saisie Conservatoire',
                'name_en' => 'Conservatory Seizure',
                'icon' => 'lock',
                'color' => '#d97706', // Amber
                'required_placeholders' => [
                    'court_name',
                    'debt_amount',
                    'debt_basis',
                    'assets_to_seize'
                ]
            ],
            [
                'slug' => 'third_party_intervention',
                'name_ar' => 'طلب إدخال الغير في الدعوى',
                'name_fr' => 'Intervention Forcée de Tiers',
                'name_en' => 'Third-Party Intervention',
                'icon' => 'person_add',
                'color' => '#7c3aed', // Purple
                'required_placeholders' => [
                    'case_reference',
                    'third_party_name',
                    'intervention_reason'
                ]
            ],
            [
                'slug' => 'expertise_request',
                'name_ar' => 'طلب إجراء خبرة',
                'name_fr' => 'Demande d\'Expertise',
                'name_en' => 'Expertise Request',
                'icon' => 'microscope',
                'color' => '#059669', // Emerald
                'required_placeholders' => [
                    'expertise_type',
                    'technical_questions'
                ]
            ],
            [
                'slug' => 'hearing_postponement',
                'name_ar' => 'طلب تأجيل الجلسة',
                'name_fr' => 'Demande de Report d\'Audience',
                'name_en' => 'Hearing Postponement',
                'icon' => 'schedule',
                'color' => '#4b5563', // Gray
                'required_placeholders' => [
                    'hearing_date',
                    'case_reference',
                    'postponement_reason'
                ]
            ],
            [
                'slug' => 'witness_request',
                'name_ar' => 'طلب استدعاء شاهد أو سماعه',
                'name_fr' => 'Audition de Témoins',
                'name_en' => 'Witness Summons',
                'icon' => 'record_voice_over',
                'color' => '#db2777', // Pink
                'required_placeholders' => [
                    'witness_name',
                    'witness_address',
                    'facts_to_testify'
                ]
            ],
            [
                'slug' => 'execution_request',
                'name_ar' => 'طلب تنفيذ حكم أو إيقاف التنفيذ',
                'name_fr' => 'Demande d\'Exécution',
                'name_en' => 'Execution Request',
                'icon' => 'task_alt',
                'color' => '#16a34a', // Green
                'required_placeholders' => [
                    'judgment_reference',
                    'execution_reference',
                    'court_name'
                ]
            ]
        ];

        foreach ($categories as $index => $cat) {
            TemplateCategory::updateOrCreate(
                ['slug' => $cat['slug']],
                array_merge($cat, ['sort_order' => $index])
            );
        }
    }
}
