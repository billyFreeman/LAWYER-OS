<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Lang;

class DocumentVariablesExplorer extends Component
{
    public $search = '';
    public $selectedGroup = 'all';

    public function render()
    {
        $variables = $this->getVariables();

        if ($this->selectedGroup !== 'all') {
            $variables = array_filter($variables, fn($v) => $v['group'] === $this->selectedGroup);
        }

        if (!empty($this->search)) {
            $variables = array_filter($variables, function($v) {
                return str_contains(strtolower($v['key']), strtolower($this->search)) || 
                       str_contains(strtolower($v['label']), strtolower($this->search)) ||
                       str_contains(strtolower($v['description']), strtolower($this->search));
            });
        }

        $groups = [
            'all' => ['label' => 'الكل', 'icon' => 'apps'],
            'court' => ['label' => 'المحكمة', 'icon' => 'gavel'],
            'parties' => ['label' => 'الأطراف', 'icon' => 'groups'],
            'case' => ['label' => 'القضية', 'icon' => 'folder'],
            'lawyer' => ['label' => 'المحامي', 'icon' => 'person_pin'],
            'claims' => ['label' => 'الطلبات', 'icon' => 'payments'],
            'custom' => ['label' => 'الحقول الديناميكية', 'icon' => 'extension'],
        ];

        return view('livewire.document-variables-explorer', [
            'variables' => $variables,
            'groups' => $groups
        ]);
    }

    protected function getVariables(): array
    {
        return [
            // Court
            ['key' => 'court_name', 'group' => 'court', 'label' => 'اسم المحكمة', 'description' => 'الاسم الكامل للمحكمة المختصة', 'example' => 'المحكمة الابتدائية بالدار البيضاء'],
            ['key' => 'court_city', 'group' => 'court', 'label' => 'مدينة المحكمة', 'description' => 'مقر المحكمة', 'example' => 'الدار البيضاء'],
            ['key' => 'court_type_ar', 'group' => 'court', 'label' => 'نوع المحكمة', 'description' => 'تصنيف المحكمة (ابتدائية، استئناف...)', 'example' => 'المحكمة الابتدائية'],

            // Parties
            ['key' => 'plaintiff_names', 'group' => 'parties', 'label' => 'أسماء المدعين', 'description' => 'قائمة كاملة بأسماء المدعين مفصولة بفاصلة', 'example' => 'أحمد العلمي، فاطمة الزهراء'],
            ['key' => 'defendant_names', 'group' => 'parties', 'label' => 'أسماء المدعى عليهم', 'description' => 'قائمة كاملة بأسماء المدعى عليهم', 'example' => 'شركة المقاولات ش.م'],
            ['key' => 'plaintiff_count', 'group' => 'parties', 'label' => 'عدد المدعين', 'description' => 'إجمالي عدد المدعين في القضية', 'example' => '2'],
            ['key' => 'defendant_count', 'group' => 'parties', 'label' => 'عدد المدعى عليهم', 'description' => 'إجمالي عدد المدعى عليهم', 'example' => '1'],

            // Case
            ['key' => 'case.reference_number', 'group' => 'case', 'label' => 'رقم الملف', 'description' => 'الرقم القضائي للملف', 'example' => '2024/1203/45'],
            ['key' => 'case.started_at', 'group' => 'case', 'label' => 'تاريخ الافتتاح', 'description' => 'تاريخ تسجيل القضية', 'example' => '2024-05-10'],
            ['key' => 'case.status', 'group' => 'case', 'label' => 'حالة القضية', 'description' => 'الحالة الراهنة للملف', 'example' => 'رائجة'],
            ['key' => 'facts', 'group' => 'case', 'label' => 'الوقائع', 'description' => 'سرد وقائع النازلة', 'example' => 'حيث أن المدعي سبق له...'],

            // Lawyer
            ['key' => 'lawyer_full_name', 'group' => 'lawyer', 'label' => 'اسم المحامي', 'description' => 'الاسم الكامل للمحامي النائب', 'example' => 'الأستاذ محمد الوفا'],
            ['key' => 'lawyer_bar_number', 'group' => 'lawyer', 'label' => 'رقم الجدول', 'description' => 'رقم القيد في الهيئة', 'example' => '1234'],
            ['key' => 'lawyer_office_address', 'group' => 'lawyer', 'label' => 'عنوان المكتب', 'description' => 'العنوان المهني للمحامي', 'example' => 'شارع محمد الخامس، الدار البيضاء'],

            // Claims
            ['key' => 'claims_list', 'group' => 'claims', 'label' => 'قائمة الطلبات', 'description' => 'قائمة مرقمة بطلبات المدعي', 'example' => '1. الحكم بأداء...'],
            ['key' => 'claim_count', 'group' => 'claims', 'label' => 'عدد الطلبات', 'description' => 'إجمالي عدد الطلبات المقدمة', 'example' => '3'],
            ['key' => 'total_claim_amount', 'group' => 'claims', 'label' => 'مجموع المبالغ', 'description' => 'إجمالي المبالغ المالية المطالب بها', 'example' => '50,000.00'],
        ];
    }
}
