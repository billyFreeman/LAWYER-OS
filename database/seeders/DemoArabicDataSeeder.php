<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Client;
use App\Models\LegalCase;
use App\Models\CaseBilling;
use App\Models\CaseBillingItem;
use App\Models\Document;
use App\Models\User;
use App\Models\Tenant;
use Illuminate\Support\Str;
use Carbon\Carbon;

class DemoArabicDataSeeder extends Seeder
{
    public function run()
    {
        $tenantId = 1;
        $userId = 2;

        // 🧹 Cleanup existing demo data for this tenant to allow re-runs
        Document::where('tenant_id', $tenantId)->forceDelete();
        CaseBillingItem::whereHas('billing', fn($q) => $q->where('tenant_id', $tenantId))->forceDelete();
        CaseBilling::where('tenant_id', $tenantId)->forceDelete();
        LegalCase::where('tenant_id', $tenantId)->forceDelete();
        Client::where('tenant_id', $tenantId)->forceDelete();

        $clients = [
            [
                'name' => 'شركة الأطلس للتجارة',
                'email' => 'contact@atlas-trade.ma',
                'phone' => '0522001122',
                'address' => 'شارع محمد الخامس، الدار البيضاء',
                'type' => 'corporate',
            ],
            [
                'name' => 'أحمد العلمي',
                'email' => 'ahmed.alami@email.com',
                'phone' => '0661223344',
                'address' => 'حي الرياض، الرباط',
                'type' => 'individual',
            ],
            [
                'name' => 'مؤسسة العمران العقارية',
                'email' => 'info@alimrane.ma',
                'phone' => '0537112233',
                'address' => 'شارع النخيل، حي الفتح، الرباط',
                'type' => 'corporate',
            ],
            [
                'name' => 'فاطمة الزهراء الإدريسي',
                'email' => 'f.idrissi@email.com',
                'phone' => '0662998877',
                'address' => 'جليز، مراكش',
                'type' => 'individual',
            ],
            [
                'name' => 'بنك إفريقيا - فرع طنجة',
                'email' => 'tanger.branch@bankofafrica.ma',
                'phone' => '0539112233',
                'address' => 'شارع المقاومة، طنجة',
                'type' => 'corporate',
            ],
        ];

        $caseTitles = [
            'نزاع تجاري حول عقود التوريد',
            'دعوى استحقاق ملكية عقارية',
            'قضية جنحية - خيانة الأمانة',
            'نزاع شغل - فصل تعسفي',
            'تحصيل ديون بنكية متعثرة',
        ];

        $caseDescriptions = [
            'خلاف حول جودة السلع الموردة وتأخير في الأداء المالي لمدة 6 أشهر.',
            'مطالبة باسترجاع بقعة أرضية محفظة تم الترامي عليها بدون وجه حق.',
            'متابعة في حالة سراح بخصوص اختفاء مبالغ مالية من عهدة المسير.',
            'تعويضات عن الفصل المفاجئ بدون احترام المساطر القانونية المعمول بها.',
            'تنفيذ حكم نهائي لاسترجاع قرض استهلاكي بضمانات شخصية.',
        ];

        foreach ($clients as $index => $clientData) {
            $client = Client::create(array_merge($clientData, [
                'tenant_id' => $tenantId,
                'status' => 'active',
            ]));

            $case = LegalCase::create([
                'tenant_id' => $tenantId,
                'client_id' => $client->id,
                'title' => $caseTitles[$index],
                'description' => $caseDescriptions[$index],
                'status' => 'open',
                'started_at' => now()->subDays(rand(10, 60)),
                'reference_number' => 'LC-' . date('Y') . '-' . str_pad($index + 1, 4, '0', STR_PAD_LEFT),
            ]);

            // Create Invoice
            $subtotal = rand(5000, 20000);
            $taxRate = 20;
            $taxAmount = ($subtotal * $taxRate) / 100;
            $totalAmount = $subtotal + $taxAmount;

            $billing = CaseBilling::create([
                'uuid' => (string) Str::uuid(),
                'tenant_id' => $tenantId,
                'case_id' => $case->id,
                'client_id' => $client->id,
                'invoice_number' => 'INV-' . date('Y') . '-' . str_pad($index + 1, 5, '0', STR_PAD_LEFT),
                'sequence_number' => $index + 1,
                'fiscal_year' => date('Y'),
                'prefix' => 'INV',
                'title' => 'أتعاب المحاماة - ' . $case->title,
                'subtotal' => $subtotal,
                'tax_rate' => $taxRate,
                'tax_amount' => $taxAmount,
                'total_amount' => $totalAmount,
                'balance_due' => $totalAmount,
                'status' => 'sent',
                'due_date' => now()->addDays(15),
                'created_by' => $userId,
            ]);

            CaseBillingItem::create([
                'billing_id' => $billing->id,
                'type' => 'service',
                'description' => 'دراسة الملف وإعداد المقال الافتتاحي',
                'quantity' => 1,
                'unit_price' => $subtotal,
                'total' => $subtotal,
            ]);

            // Create Document
            Document::create([
                'tenant_id' => $tenantId,
                'case_id' => $case->id,
                'name' => 'مقال افتتاحي - ' . $case->title,
                'file_path' => 'documents/demo_doc_' . ($index + 1) . '.pdf',
                'mime_type' => 'application/pdf',
                'is_generated' => true,
                'generation_metadata' => ['is_demo' => true],
            ]);
        }
    }
}
