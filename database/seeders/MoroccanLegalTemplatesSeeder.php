<?php

namespace Database\Seeders;

use App\Models\DocumentTemplate;
use App\Models\TemplateCategory;
use Illuminate\Database\Seeder;

class MoroccanLegalTemplatesSeeder extends Seeder
{
    public function run(): void
    {
        $templates = [
            [
                'category_slug' => 'civil_claim',
                'name' => 'مقال افتتاحي لدعوى مدنية - نموذج عام',
                'content' => '
<div dir="rtl" style="text-align: right; font-family: \'Traditional Arabic\', serif;">
    <div style="text-align: center; margin-bottom: 30px;">
        <h2 style="margin: 0;">المملكة المغربية</h2>
        <h3 style="margin: 5px 0;">وزارة العدل</h3>
        <h3 style="margin: 5px 0;">المحكمة {{court_type_ar}} بـ {{court_city}}</h3>
    </div>

    <div style="margin-bottom: 20px;">
        <strong>لفائدة:</strong> {{plaintiff_names}}<br>
        <strong>العنوان:</strong> {{plaintiff_addresses}}<br>
        <strong>نائبه:</strong> الأستاذ {{lawyer_full_name}}، المحامي بهيئة {{lawyer_bar_number}}
    </div>

    <div style="margin-bottom: 20px;">
        <strong>ضد:</strong> {{defendant_names}}<br>
        <strong>العنوان:</strong> {{defendant_addresses}}
    </div>

    <div style="text-align: center; margin-bottom: 30px;">
        <h2 style="text-decoration: underline;">مقال افتتاحي للدعوى</h2>
    </div>

    <div style="margin-bottom: 20px;">
        <strong>الموضوع:</strong> {{case_title}}
    </div>

    <div style="margin-bottom: 20px;">
        <strong>إلى السيد الرئيس والمحترمين السادة القضاة،</strong>
    </div>

    <div style="margin-bottom: 20px;">
        <h4 style="text-decoration: underline;">الوقائـــع:</h4>
        <p>{{facts}}</p>
    </div>

    <div style="margin-bottom: 20px;">
        <h4 style="text-decoration: underline;">من حيث القانون:</h4>
        <p>{{legal_basis}}</p>
    </div>

    <div style="margin-bottom: 20px;">
        <h4 style="text-decoration: underline;">لأجلــــــــه:</h4>
        <p>نلتمس من المحكمة الموقرة بكل احترام:</p>
        <ul style="list-style-type: decimal;">
            {{claims_list}}
        </ul>
    </div>

    <div style="margin-bottom: 20px;">
        <strong>المرفقات:</strong><br>
        {{attachments_list}}
    </div>

    <div style="margin-top: 50px; text-align: left; margin-left: 50px;">
        <strong>توقيع الأستاذ {{lawyer_full_name}}</strong>
    </div>
</div>',
                'placeholders' => ['court_name', 'court_city', 'court_type_ar', 'plaintiff_names', 'defendant_names', 'lawyer_full_name', 'case_title', 'facts', 'legal_basis', 'claims_list', 'attachments_list']
            ],
            [
                'category_slug' => 'urgent_request',
                'name' => 'طلب استعجالي لرئيس المحكمة',
                'content' => '
<div dir="rtl" style="text-align: right;">
    <div style="text-align: center;">
        <h2>المملكة المغربية</h2>
        <h3>المحكمة {{court_type_ar}} بـ {{court_city}}</h3>
        <h3>مكتب السيد رئيس المحكمة بصفته قاضيا للمستعجلات</h3>
    </div>

    <div style="margin-top: 30px;">
        <strong>لفائدة:</strong> {{plaintiff_names}}<br>
        <strong>ضد:</strong> {{defendant_names}}
    </div>

    <div style="text-align: center; margin: 30px 0;">
        <h2 style="text-decoration: underline;">مقال من أجل طلب استعجالي</h2>
    </div>

    <p>بناء على حالة الاستعجال القصوى الناتجة عن {{procedural_notes}}.</p>

    <h4>الوقائـــع:</h4>
    <p>{{facts}}</p>

    <h4>لأجلــــــــه:</h4>
    <p>نلتمس من جنابكم السيد الرئيس إصدار أمركم الاستعجالي بـ:</p>
    <ul>
        {{claims_list}}
    </ul>

    <div style="margin-top: 50px; text-align: left;">
        <strong>توقيع نواب المدعي</strong>
    </div>
</div>',
                'placeholders' => ['court_type_ar', 'court_city', 'plaintiff_names', 'defendant_names', 'procedural_notes', 'facts', 'claims_list']
            ],
            [
                'category_slug' => 'conservatory_seizure',
                'name' => 'طلب حجز تحفظي على عقار أو منقول',
                'content' => '
<div dir="rtl" style="text-align: right;">
    <div style="text-align: center;">
        <h2>طلب حجز تحفظي</h2>
    </div>

    <p>بناء على المديونية الثابتة بموجب {{legal_basis}}.</p>
    <p>وحيث أن الدائن {{plaintiff_names}} يخشى ضياع ضمانة دينه.</p>

    <h4>المطلوب حجزه:</h4>
    <p>{{procedural_notes}}</p>

    <h4>التمسنا:</h4>
    <p>الإذن لنا بإيقاع حجز تحفظي على {{procedural_notes}} ضمانا للدين المترتب في ذمة {{defendant_names}}.</p>

    <div style="margin-top: 40px; text-align: left;">
        <strong>الأستاذ {{lawyer_full_name}}</strong>
    </div>
</div>',
                'placeholders' => ['plaintiff_names', 'defendant_names', 'legal_basis', 'procedural_notes', 'lawyer_full_name']
            ],
            [
                'category_slug' => 'third_party_intervention',
                'name' => 'مقال لإدخال الغير في الدعوى',
                'content' => '
<div dir="rtl" style="text-align: right;">
    <div style="text-align: center;">
        <h2>مقال إدخال الغير</h2>
        <p>المرجع: ملف رقم {{case_reference}}</p>
    </div>

    <p>نظرا لارتباط النزاع القائم بين {{plaintiff_names}} و {{defendant_names}} بمصالح الطرف المطلوب إدخاله.</p>
    <p>وحيث أن الفصل 103 وما يليه من قانون المسطرة المدنية يسمح بذلك.</p>

    <h4>لأجلــــــــه:</h4>
    <p>نلتمس استدعاء الطرف الثالث للحضور والمشاركة في الدعوى.</p>
</div>',
                'placeholders' => ['case_reference', 'plaintiff_names', 'defendant_names']
            ],
            [
                'category_slug' => 'expertise_request',
                'name' => 'طلب تعيين خبير قضائي',
                'content' => '
<div dir="rtl" style="text-align: right;">
    <div style="text-align: center;">
        <h2>طلب إجراء خبرة {{case_title}}</h2>
    </div>

    <p>حيث أن البت في النزاع يتطلب توضيحات تقنية لا تدخل في صميم القانون.</p>
    <p>نلتمس من المحكمة تعيين خبير في مجال {{procedural_notes}} للقيام بالمهمة التالية:</p>
    <ul>
        <li>الانتقال إلى عين المكان</li>
        <li>معاينة الوقائع</li>
        <li>تحديد الأضرار</li>
    </ul>
</div>',
                'placeholders' => ['case_title', 'procedural_notes']
            ],
            [
                'category_slug' => 'hearing_postponement',
                'name' => 'مذكرة طلب تأخير الجلسة',
                'content' => '
<div dir="rtl" style="text-align: right;">
    <p>إلى السيد رئيس الهيئة المحترم بالمحكمة {{court_name}}</p>
    <p>الموضوع: طلب تأخير الملف رقم {{case_reference}}</p>

    <p>نلتمس من عدالتكم تأخير الملف لجلسة مقبلة وذلك لـ:</p>
    <p>{{procedural_notes}}</p>

    <div style="margin-top: 30px;">
        مع خالص التقدير والاحترام
    </div>
</div>',
                'placeholders' => ['court_name', 'case_reference', 'procedural_notes']
            ],
            [
                'category_slug' => 'witness_request',
                'name' => 'طلب استدعاء شهود',
                'content' => '
<div dir="rtl" style="text-align: right;">
    <h2 style="text-align: center;">طلب استماع لشاهد</h2>
    <p>نلتمس من المحكمة الموقرة الإذن لنا بإحضار الشاهد (ة):</p>
    <p>الاسم الكامل: {{procedural_notes}}</p>
    <p>وذلك لإثبات الوقائع المتعلقة بـ {{facts}}.</p>
</div>',
                'placeholders' => ['procedural_notes', 'facts']
            ],
            [
                'category_slug' => 'execution_request',
                'name' => 'طلب تنفيذ حكم قضائي نهائي',
                'content' => '
<div dir="rtl" style="text-align: right;">
    <div style="text-align: center;">
        <h2>إلى السيد رئيس مصلحة التنفيذ</h2>
        <h3>بالمحكمة {{court_name}} بـ {{court_city}}</h3>
    </div>

    <p>نضع بين أيديكم النسخة التنفيذية للحكم رقم {{case_reference}} الصادر بتاريخ {{procedural_notes}}.</p>
    <p>نلتمس منكم المباشرة في إجراءات التنفيذ ضد {{defendant_names}}.</p>

    <div style="margin-top: 50px; text-align: left;">
        <strong>توقيع طالب التنفيذ</strong>
    </div>
</div>',
                'placeholders' => ['court_name', 'court_city', 'case_reference', 'procedural_notes', 'defendant_names']
            ],
        ];

        foreach ($templates as $t) {
            $category = TemplateCategory::where('slug', $t['category_slug'])->first();
            
            DocumentTemplate::updateOrCreate(
                ['name' => $t['name']],
                [
                    'template_category_id' => $category ? $category->id : null,
                    'category' => $t['category_slug'], // Backward compatibility
                    'content' => $t['content'],
                    'is_system' => true,
                    'is_active' => true,
                    'language' => 'ar',
                    'jurisdiction' => 'Morocco',
                    'placeholders' => $t['placeholders'],
                    'tags' => ['system', 'morocco', 'legal'],
                    'version' => 1
                ]
            );
        }
    }
}
