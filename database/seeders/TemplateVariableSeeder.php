<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TemplateVariable;

class TemplateVariableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $variables = [
            // Client CRM Variables
            [
                'key' => 'client_name',
                'label_en' => 'Client Full Name',
                'label_ar' => 'اسم الموكل الكامل',
                'label_fr' => 'Nom Complet du Client',
                'source_model' => 'Client',
                'source_path' => 'full_name',
                'category' => 'client'
            ],
            [
                'key' => 'client_address',
                'label_en' => 'Client Address',
                'label_ar' => 'عنوان الموكل',
                'label_fr' => 'Adresse du Client',
                'source_model' => 'Client',
                'source_path' => 'address',
                'category' => 'client'
            ],
            [
                'key' => 'client_cin',
                'label_en' => 'Client CIN',
                'label_ar' => 'رقم بطاقة التعريف الوطنية',
                'label_fr' => 'CIN du Client',
                'source_model' => 'Client',
                'source_path' => 'cin',
                'category' => 'client'
            ],
            // Court Variables
            [
                'key' => 'court_name',
                'label_en' => 'Court Name',
                'label_ar' => 'اسم المحكمة',
                'label_fr' => 'Nom du Tribunal',
                'source_model' => 'Court',
                'source_path' => 'name',
                'category' => 'court'
            ],
            [
                'key' => 'court_city',
                'label_en' => 'Court City',
                'label_ar' => 'مدينة المحكمة',
                'label_fr' => 'Ville du Tribunal',
                'source_model' => 'Court',
                'source_path' => 'city',
                'category' => 'court'
            ],
            // Lawyer Variables
            [
                'key' => 'lawyer_name',
                'label_en' => 'Lawyer Name',
                'label_ar' => 'اسم المحامي',
                'label_fr' => 'Nom de l\'Avocat',
                'source_model' => 'LawyerProfile',
                'source_path' => 'user.name',
                'category' => 'lawyer'
            ],
            [
                'key' => 'lawyer_bar_number',
                'label_en' => 'Bar Number',
                'label_ar' => 'رقم التسجيل في الهيئة',
                'label_fr' => 'Numéro de Toque',
                'source_model' => 'LawyerProfile',
                'source_path' => 'bar_number',
                'category' => 'lawyer'
            ],
            // Case Variables
            [
                'key' => 'case_reference',
                'label_en' => 'Case Reference',
                'label_ar' => 'رقم الملف',
                'label_fr' => 'Référence du Dossier',
                'source_model' => 'LegalCase',
                'source_path' => 'id',
                'category' => 'case'
            ],
            [
                'key' => 'case_subject',
                'label_en' => 'Case Subject',
                'label_ar' => 'موضوع القضية',
                'label_fr' => 'Objet du Dossier',
                'source_model' => 'LegalCase',
                'source_path' => 'title',
                'category' => 'case'
            ],
        ];

        foreach ($variables as $variable) {
            TemplateVariable::updateOrCreate(['key' => $variable['key']], $variable);
        }
    }
}
